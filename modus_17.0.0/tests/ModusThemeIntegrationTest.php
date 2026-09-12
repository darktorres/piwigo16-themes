<?php

declare(strict_types=1);

namespace Piwigo\Tests\PortedExtensions\Modus;

use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use Latte\Runtime\Html;
use LogicException;
use Override;
use Piwigo\Asset\Event\GetPageAssets;
use Piwigo\Auth\AccessControl;
use Piwigo\Auth\AccessLevelChecker;
use Piwigo\Auth\CookieService;
use Piwigo\Caddie\CaddieRepository;
use Piwigo\Category\CategoryRepository;
use Piwigo\Category\CategoryService;
use Piwigo\Category\Event\IndexCategoryThumbnailsRendered;
use Piwigo\Category\Event\IndexThumbnailsRendered;
use Piwigo\Category\Projection\CategoryThumbnail;
use Piwigo\Category\Projection\ImageThumbnail;
use Piwigo\Common\ValueObject\ThemeId;
use Piwigo\Config\ConfigEntry;
use Piwigo\Config\ConfigLoader;
use Piwigo\Config\ConfigRepository;
use Piwigo\Config\ConfigService;
use Piwigo\Config\CurrentConfig;
use Piwigo\Config\DeploymentPolicy;
use Piwigo\Controller\Event\RenderElementContent;
use Piwigo\Controller\Projection\PictureElement;
use Piwigo\Controller\Projection\PictureHeaderPageContext;
use Piwigo\Controller\Projection\ThumbnailsView;
use Piwigo\Core\AdminContext;
use Piwigo\Core\ApiContext;
use Piwigo\Core\CurrentLogger;
use Piwigo\Core\FilterState;
use Piwigo\Core\HtmlRenderingInterface;
use Piwigo\Core\Kernel;
use Piwigo\Core\Lang;
use Piwigo\Core\Paths;
use Piwigo\Core\RedirectServiceInterface;
use Piwigo\Core\ThemeRepository;
use Piwigo\Core\UrlServiceInterface;
use Piwigo\Csrf\CsrfService;
use Piwigo\Db\DbConnection;
use Piwigo\Db\EntityManagerFactory;
use Piwigo\Db\TypedRepository;
use Piwigo\Html\HtmlService;
use Piwigo\Image\Event\GetIndexDerivativeParams;
use Piwigo\Image\ImageRepository;
use Piwigo\Image\ImageService;
use Piwigo\Image\ImageStdParams;
use Piwigo\Image\Projection\SrcImageInfo;
use Piwigo\Image\SrcImage;
use Piwigo\Lang\Translator;
use Piwigo\Listener\HtmlRenderingListener;
use Piwigo\Mail\MailService;
use Piwigo\Menu\MenubarRenderer;
use Piwigo\Permission\PermissionService;
use Piwigo\PluginConfig\EventDispatcher;
use Piwigo\PluginConfig\ExtensionContextFactory;
use Piwigo\PluginConfig\Facade\CategoryWriteFacade;
use Piwigo\PluginConfig\Facade\ImageReadFacade;
use Piwigo\PluginConfig\Facade\ImageWriteFacade;
use Piwigo\PluginConfig\Facade\ThemeReadFacade;
use Piwigo\PluginConfig\Facade\UserReadFacade;
use Piwigo\PluginConfig\ThemeRegistry;
use Piwigo\Section\SectionContextRegistry;
use Piwigo\Session\SessionService;
use Piwigo\Tag\TagService;
use Piwigo\Template\CurrentTemplate;
use Piwigo\Template\Event\GetColorscheme;
use Piwigo\Template\Renderer;
use Piwigo\Tests\Integration\IntegrationTestCase;
use Piwigo\Tests\Support\CurrentConfigServiceTestFactory;
use Piwigo\Tests\Support\CurrentConfigTestFactory;
use Piwigo\Tests\Support\CurrentTemplateTestFactory;
use Piwigo\Tests\Support\DbTransactionTestOverride;
use Piwigo\Tests\Support\PictureElementTestFactory;
use Piwigo\Tests\Support\TemplateTestFactory;
use Piwigo\Theme\Modus\ModusMasonryThumbItem;
use Piwigo\Theme\Modus\SkinCatalog;
use Piwigo\Users\CurrentUser;
use Piwigo\Users\User;
use Piwigo\Users\UserRepository;
use Piwigo\Users\UserService;
use ZipArchive;

/**
 * Covers the real `modus` port (`../piwigo16-themes/modus_17.0.0`,
 * piwigo17-rewrite's P29.6) end-to-end against a real DB + the real
 * sibling-repo filesystem (not a fixture copy) -- `install()`/
 * `activate()`/`uninstall()` via a real `ThemeRegistry` pointed at that
 * repo, and the real `GetColorscheme` override once `bootCurrent()` has
 * registered `Theme::onGetColorscheme()` against the live event
 * dispatcher.
 *
 * `../piwigo16-themes/modus_17.0.0.zip`'s own real internal folder is
 * bare `modus/` (the hard `id` === extracted-directory-basename
 * requirement `ThemeRegistry::loadManifest()` enforces) -- the
 * *versioned* `modus_17.0.0/` sibling directory this catalog repo keeps
 * it in is that catalog's own naming convention, not what a real
 * install's own `themes/` ever looks like. So this test extracts the
 * real zip into a throwaway temp `themes/`-shaped directory first,
 * exactly like a real PEM install's own fetch-extract step (minus the
 * HTTP fetch, using the local zip file directly) -- pointing
 * `ThemeRegistry` at the versioned source directory directly would
 * fail that basename check outright.
 *
 * Skipped entirely when `../piwigo16-themes/modus_17.0.0.zip` doesn't
 * exist on disk (a fresh checkout of this repo alone, without its
 * sibling porting-catalog repos checked out) -- this suite's whole
 * reason to exist is exercising that sibling content for real, not a
 * fixture substitute.
 */
final class ModusThemeIntegrationTest extends IntegrationTestCase
{
    private const string MODUS_PORT_ZIP = '../piwigo16-themes/modus_17.0.0.zip';

    private static bool $fixtureReady = false;

    private Connection $conn;

    private ThemeRepository $repository;

    private EventDispatcher $eventDispatcher;

    private ExtensionContextFactory $contextFactory;

    private CurrentConfig $currentConfig;

    private string $extractedThemesDir;

    #[Override]
    protected function setUp(): void
    {
        if (! is_file(self::MODUS_PORT_ZIP)) {
            self::markTestSkipped(self::MODUS_PORT_ZIP . ' not found -- sibling porting-catalog repo not checked out.');
        }

        $this->extractedThemesDir = sys_get_temp_dir() . '/modus_theme_integration_test_' . uniqid('', true);
        mkdir($this->extractedThemesDir, 0o777, true);
        $zip = new ZipArchive();
        if ($zip->open(self::MODUS_PORT_ZIP) !== true) {
            self::fail('Could not open ' . self::MODUS_PORT_ZIP);
        }
        $zip->extractTo($this->extractedThemesDir);
        $zip->close();

        parent::setUp();
        $this->setUpConnectionFromEnv();

        // modus's own theme.json declares no imgDir (inherits default's) --
        // ThemeChain::resolve()'s real parent-chain walk needs a real
        // sibling `default/` theme directory to inherit from, exactly like
        // a real themes/ directory has both side by side. Symlinked, not
        // copied: removeDirRecursive() above is symlink-aware specifically
        // so tearDown() never recurses into (and deletes) the real source.
        $defaultThemeSource = rtrim($this->containerGet(Paths::class)->root, '/') . '/themes/default';
        if (is_dir($defaultThemeSource)) {
            symlink($defaultThemeSource, $this->extractedThemesDir . '/default');
        }

        if (! self::$fixtureReady) {
            $this->reimportFixtureIfSharedStateUnknown(rtrim($this->containerGet(Paths::class)->root, '/') . '/tests/Fixtures/piwigo-17.0.sql');
            self::$fixtureReady = true;
        }

        DbTransactionTestOverride::begin();

        $this->conn = DbConnection::build();

        // Template's own constructor needs a populated CurrentConfigService
        // (testGetPageAssetsContributesMenuhScriptWithoutThrowing() builds a
        // real one) -- wired the same way MailGoldenHtmlSnapshotTest.php's
        // own setUp() does; IntegrationTestCase::tearDown() resets it after
        // every test.
        ConfigLoader::applyDefaults();
        ConfigLoader::applyEnvOverrides();
        $configRepo = TypedRepository::narrow(EntityManagerFactory::build($this->conn)->getRepository(ConfigEntry::class), ConfigRepository::class);
        $configService = new ConfigService($configRepo, CurrentConfigTestFactory::get());
        CurrentConfigServiceTestFactory::get()
            ->set($configService);
        $configService->loadConfFromDb();

        $currentUser = Kernel::container()->get(CurrentUser::class);
        if (! $currentUser instanceof CurrentUser) {
            throw new LogicException('Container returned an unexpected type for ' . CurrentUser::class);
        }
        $currentUser->attachGlobals();

        $this->repository = $this->containerGet(ThemeRepository::class);
        $this->eventDispatcher = $this->containerGet(EventDispatcher::class);
        $this->currentConfig = $this->containerGet(CurrentConfig::class);

        $imageReadFacade = new ImageReadFacade(
            $this->containerGet(CaddieRepository::class),
            $this->containerGet(ImageRepository::class),
            $this->containerGet(CategoryRepository::class),
        );
        $imageWriteFacade = new ImageWriteFacade(
            $this->containerGet(ImageService::class),
            $this->containerGet(TagService::class),
            $this->containerGet(UrlServiceInterface::class),
        );
        $categoryWriteFacade = new CategoryWriteFacade($this->containerGet(CategoryService::class));
        $this->contextFactory = new ExtensionContextFactory(
            $this->containerGet(CurrentTemplate::class),
            $this->currentConfig,
            $currentUser,
            $this->containerGet(UserService::class),
            $this->containerGet(Lang::class),
            $this->containerGet(UrlServiceInterface::class),
            $this->containerGet(RedirectServiceInterface::class),
            $this->containerGet(AdminContext::class),
            $this->containerGet(ApiContext::class),
            $this->eventDispatcher,
            $this->containerGet(SessionService::class),
            $imageReadFacade,
            $this->containerGet(Paths::class),
            $this->containerGet(ConfigService::class),
            $this->containerGet(EntityManagerInterface::class),
            $this->containerGet(MailService::class),
            new UserReadFacade($this->containerGet(UserRepository::class)),
            new ThemeReadFacade($this->repository),
            $this->containerGet(CsrfService::class),
            $this->containerGet(HtmlRenderingInterface::class),
            $this->containerGet(AccessControl::class),
            $imageWriteFacade,
            $categoryWriteFacade,
            new Renderer($this->containerGet(CurrentTemplate::class)),
            $this->containerGet(CookieService::class),
            $this->containerGet(ImageStdParams::class),
            $this->containerGet(SectionContextRegistry::class),
        );
    }

    #[Override]
    protected function tearDown(): void
    {
        if (! is_file(self::MODUS_PORT_ZIP)) {
            return;
        }

        $this->conn->executeStatement("DELETE FROM themes WHERE id = 'modus'");
        DbTransactionTestOverride::rollback();
        parent::tearDown();
        self::removeDirRecursive($this->extractedThemesDir);
    }

    private static function removeDirRecursive(string $dir): void
    {
        if (! is_dir($dir)) {
            return;
        }

        $items = scandir($dir);
        foreach ($items === false ? [] : $items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $dir . '/' . $item;
            // is_link() first: is_dir() follows a symlink and would recurse
            // straight into the real themes/default source tree this test
            // symlinks in below (setUp()'s own $defaultThemeSource), deleting
            // real repo content instead of the throwaway extraction dir.
            if (is_link($path)) {
                unlink($path);
            } elseif (is_dir($path)) {
                self::removeDirRecursive($path);
            } else {
                unlink($path);
            }
        }
        rmdir($dir);
    }

    public function testActivateSeedsDefaultSettingsAndUninstallDeletesThem(): void
    {
        $registry = $this->realRegistry();

        $registry->install('modus');
        $registry->activate('modus');

        $context = $this->contextFactory->build(ThemeId::from('modus'));
        self::assertSame(
            [
                'skin' => SkinCatalog::DEFAULT_SKIN_ID,
                'album_thumb_size' => 250,
                'index_photo_deriv' => ImageStdParams::XXSMALL,
                'index_photo_deriv_hdpi' => ImageStdParams::XSMALL,
                'display_page_banner' => false,
            ],
            $context->getSetting('modus_theme'),
        );

        $registry->uninstall('modus');
        self::assertNull($this->contextFactory->build(ThemeId::from('modus'))->getSetting('modus_theme'));
    }

    public function testActivateNeverResetsAnExistingSavedSettingToDefaults(): void
    {
        $registry = $this->realRegistry();

        $registry->install('modus');
        $registry->activate('modus');

        $context = $this->contextFactory->build(ThemeId::from('modus'));
        $context->setSetting('modus_theme', [
            'skin' => 'dark_sky',
            'album_thumb_size' => 300,
            'index_photo_deriv' => 'small',
            'index_photo_deriv_hdpi' => 'medium',
            'display_page_banner' => true,
        ]);

        // A real re-activation (deactivate() then activate() again) must
        // not reset a webmaster's own saved choice back to defaults.
        $registry->activate('modus');

        $saved = $context->getSetting('modus_theme');
        self::assertSame('dark_sky', is_array($saved) ? ($saved['skin'] ?? null) : null);
    }

    /**
     * Real end-to-end proof for P29.6 Phase 9 (item 40): `bootCurrent()`
     * already calls `$lang->load('theme.lang', $themeDir)` unconditionally
     * (confirmed real, pre-existing infrastructure) -- this only ever
     * found anything once `modus_17.0.0/language/<locale>/theme.po`
     * existed. Asserts a real *translated* string (not just "the load
     * call didn't throw"): `fr_FR`'s own "Explore" -> "Explorer" only
     * matches if the real .po file for that locale was actually read, not
     * a silent fallback to the untranslated English key (which would also
     * read "Explore" and hide a totally missing/broken .po file).
     */
    public function testBootCurrentLoadsTheRealPerLocaleThemePoFile(): void
    {
        $registry = $this->realRegistry();
        $registry->install('modus');
        $registry->activate('modus');

        // Real request wiring (LanguageMiddleware) never runs for a
        // service-level Integration test -- Lang::$defaultLanguageProvider
        // stays null without this, so getCurrentLanguage() short-circuits
        // via the nullsafe operator regardless of syncLanguageForRequest()'s
        // own CurrentUser write (real gap this exact test caught, fixed
        // the same way in core's own ThemeRegistryTest.php).
        $this->containerGet(Lang::class)
            ->setDefaultLanguageProvider($this->containerGet(UserService::class));

        $context = $this->contextFactory->build(ThemeId::from('modus'));
        $context->syncLanguageForRequest('fr_FR');

        $registry->bootCurrent(ThemeId::from('modus'));

        self::assertSame('Explorer', $context->lang()->t('Explore'));
    }

    public function testGetColorschemeReflectsTheActiveSkinOnceBootCurrentRegistersTheHandler(): void
    {
        $registry = $this->realRegistry();
        $registry->install('modus');
        $registry->activate('modus');

        $context = $this->contextFactory->build(ThemeId::from('modus'));
        $context->setSetting('modus_theme', [
            'skin' => 'newspaper',
        ]);

        $registry->bootCurrent(ThemeId::from('modus'));

        $event = $this->eventDispatcher->dispatch(new GetColorscheme(ThemeId::from('modus'), 'this-should-be-overridden'));
        self::assertSame('light', $event->colorscheme, 'newspaper is a real light skin (SkinCatalog)');

        $context->setSetting('modus_theme', [
            'skin' => 'dark_sky',
        ]);
        $registry->bootCurrent(ThemeId::from('modus'));
        $event = $this->eventDispatcher->dispatch(new GetColorscheme(ThemeId::from('modus'), 'this-should-be-overridden'));
        self::assertSame('dark', $event->colorscheme, 'dark_sky is a real dark skin (SkinCatalog)');
    }

    /**
     * Real legacy modus_get_index_photo_derivative_params() port (P29.6
     * Phase 8 groundwork) -- confirms the settings page's own
     * indexPhotoDeriv/indexPhotoDerivHdpi fields, saved but never
     * previously read by anything, actually drive the index thumbnail
     * grid's real derivative type once a caps session value (boot()'s own
     * cookie promotion) indicates a large/high-DPR viewport.
     */
    public function testGetIndexDerivativeParamsUsesHdpiVariantOnceCapsIndicatesALargeOrHighDprViewport(): void
    {
        $registry = $this->realRegistry();
        $registry->install('modus');
        $registry->activate('modus');

        $context = $this->contextFactory->build(ThemeId::from('modus'));
        $context->setSetting('modus_theme', [
            'index_photo_deriv' => ImageStdParams::XXSMALL,
            'index_photo_deriv_hdpi' => ImageStdParams::XSMALL,
        ]);

        $registry->bootCurrent(ThemeId::from('modus'));

        $_SESSION = [];
        $defaultParams = $this->containerGet(ImageStdParams::class)
            ->getByType(ImageStdParams::THUMB);

        $event = $this->eventDispatcher->dispatch(new GetIndexDerivativeParams($defaultParams));
        self::assertSame(ImageStdParams::XXSMALL, $event->params->type, 'no caps yet -- uses indexPhotoDeriv');

        $context->session()
            ->set('caps', [3.0, 1024, 768]);
        $event = $this->eventDispatcher->dispatch(new GetIndexDerivativeParams($defaultParams));
        self::assertSame(ImageStdParams::XSMALL, $event->params->type, 'DPR >= 3 -- uses indexPhotoDerivHdpi');

        $context->session()
            ->set('caps', [1.0, 1024, 768]);
        $event = $this->eventDispatcher->dispatch(new GetIndexDerivativeParams($defaultParams));
        self::assertSame(ImageStdParams::XXSMALL, $event->params->type, 'DPR 1, viewport not iPad-3-sized -- stays indexPhotoDeriv');
    }

    /**
     * A visitor's own explicit "Photo sizes" session choice
     * (coreIndexDeriv()) is never overridden -- matches legacy's own
     * `pwg_get_session_var('index_deriv')===null` guard exactly.
     */
    public function testGetIndexDerivativeParamsNeverOverridesAnExplicitSessionChoice(): void
    {
        $registry = $this->realRegistry();
        $registry->install('modus');
        $registry->activate('modus');

        $registry->bootCurrent(ThemeId::from('modus'));

        $_SESSION = [];
        $this->containerGet(SessionService::class)
            ->setSessionVar('index_deriv', ImageStdParams::LARGE);

        $defaultParams = $this->containerGet(ImageStdParams::class)
            ->getByType(ImageStdParams::THUMB);
        $event = $this->eventDispatcher->dispatch(new GetIndexDerivativeParams($defaultParams));

        self::assertSame($defaultParams, $event->params);
    }

    /**
     * Real legacy themeconf.inc.php boot-time behavior: the caps cookie
     * is a one-shot transfer into the session, then removed -- confirms
     * boot() actually performs it (js/caps.ts is this cookie's only real
     * writer, so this test sets it directly, the way a real request's
     * incoming $_COOKIE would).
     */
    public function testBootPromotesTheCapsCookieIntoTheSessionAndRemovesIt(): void
    {
        $registry = $this->realRegistry();
        $registry->install('modus');
        $registry->activate('modus');

        $_SESSION = [];
        $_COOKIE['pwg_ext_modus_caps'] = '2.5x1024x768';
        try {
            $registry->bootCurrent(ThemeId::from('modus'));
        } finally {
            unset($_COOKIE['pwg_ext_modus_caps']);
        }

        $context = $this->contextFactory->build(ThemeId::from('modus'));
        self::assertSame([2.5, 1024, 768], $context->session()->get('caps'));
    }

    /**
     * Real legacy modus_index_category_thumbnails() port (P29.6 Phase 8,
     * item 38): albumThumbSize === null (masonry off) must leave every
     * thumbnail alone -- no illustrations computed, template falls
     * through to default's own rendering (mainpage_categories.latte's
     * own {if $MODUS_ALBUM_THUMB_SIZE === null}{include parent}{/if}).
     */
    public function testIndexCategoryThumbnailsRenderedAssignsNullThumbSizeWhenMasonryOff(): void
    {
        $registry = $this->realRegistry();
        $registry->install('modus');
        $registry->activate('modus');

        $context = $this->contextFactory->build(ThemeId::from('modus'));
        // 0 is legacy's own "off" sentinel -- ModusThemeSettings::
        // fromArray() converts it to null (its own real default, absent
        // any saved value, is 250 -- masonry ON).
        $context->setSetting('modus_theme', [
            'album_thumb_size' => 0,
        ]);

        $this->buildTemplateForRenderElementContent();
        $registry->bootCurrent(ThemeId::from('modus'));

        $thumbnail = new CategoryThumbnail(
            id: 1,
            name: 'Test',
            url: 'index.php?/category/1',
            tnAlt: 'Test',
            captionNbImages: new Html('3 photos'),
            representative: null,
            description: null,
        );
        $this->eventDispatcher->dispatch(new IndexCategoryThumbnailsRendered([$thumbnail]));

        $template = CurrentTemplateTestFactory::get()
            ->get();
        self::assertNull($template->getTemplateVars('MODUS_ALBUM_THUMB_SIZE'));
        self::assertSame([], $template->getTemplateVars('MODUS_ALBUM_ILLUSTRATIONS'));
    }

    /**
     * The real fallback branch (no standard derivative type matches
     * albumThumbSize exactly, or the source isn't landscape/square): a
     * plain centered custom square derivative, matching legacy's own
     * `intval($wh-$dsize[0])/2` centering exactly.
     */
    public function testIndexCategoryThumbnailsRenderedComputesACenteredSquareCropForThePortraitFallback(): void
    {
        $registry = $this->realRegistry();
        $registry->install('modus');
        $registry->activate('modus');

        $context = $this->contextFactory->build(ThemeId::from('modus'));
        // 250 matches no real standard type's own max_height() exactly --
        // forces the fallback branch (custom getCustom(250,250,...)
        // derivative), not the alt_params exact-match branch.
        $context->setSetting('modus_theme', [
            'album_thumb_size' => 250,
        ]);

        $this->buildTemplateForRenderElementContent();
        $registry->bootCurrent(ThemeId::from('modus'));

        // Portrait source: src_size[0] >= src_size[1] is false, so the
        // alt_params branch is skipped regardless of whether one exists.
        $srcImage = new SrcImage(SrcImageInfo::fromRow([
            'id' => 1,
            'path' => 'upload/2026/08/01/photo.jpg',
            'file' => 'photo.jpg',
            'width' => 200,
            'height' => 400,
        ]));
        $thumbnail = new CategoryThumbnail(
            id: 7,
            name: 'Test',
            url: 'index.php?/category/7',
            tnAlt: 'Test',
            captionNbImages: new Html('3 photos'),
            representative: $srcImage,
            description: null,
            coi: 'TLBR',
        );

        $this->eventDispatcher->dispatch(new IndexCategoryThumbnailsRendered([$thumbnail]));

        $template = CurrentTemplateTestFactory::get()
            ->get();
        self::assertSame(250, $template->getTemplateVars('MODUS_ALBUM_THUMB_SIZE'));
        $illustrations = $template->getTemplateVars('MODUS_ALBUM_ILLUSTRATIONS');
        self::assertIsArray($illustrations);
        self::assertArrayHasKey(7, $illustrations);
        $illustration = $illustrations[7];
        self::assertIsArray($illustration);
        self::assertIsString($illustration['url'] ?? null);
        self::assertStringContainsString('.jpg', $illustration['url']);
    }

    /**
     * Real legacy `modus_thumbs()` port (P29.6 Phase 8, item 37): a
     * large, non-square, cropped effective index derivative type
     * (`large`: 1008x756, aspect 1.33 -- not > 1.5 -- and height >= 400)
     * fails legacy's own masonry heuristic, matching a real "standard"
     * grid config.
     */
    public function testIndexThumbnailsRenderedStaysStandardGridForALargeDerivativeType(): void
    {
        // $_SESSION persists across test methods within the same process
        // (DbTransactionTestOverride only isolates the DB) -- reset both
        // the real core index_deriv override and modus's own namespaced
        // caps value a sibling test may have left behind.
        $_SESSION = [];

        $registry = $this->realRegistry();
        $registry->install('modus');
        $registry->activate('modus');

        $context = $this->contextFactory->build(ThemeId::from('modus'));
        $context->setSetting('modus_theme', [
            'index_photo_deriv' => ImageStdParams::LARGE,
        ]);

        $this->buildTemplateForRenderElementContent();
        $registry->bootCurrent(ThemeId::from('modus'));

        $srcImage = new SrcImage(SrcImageInfo::fromRow([
            'id' => 1,
            'path' => 'upload/2026/08/01/photo.jpg',
            'file' => 'photo.jpg',
            'width' => 2000,
            'height' => 1500,
        ]));
        $thumbnail = new ImageThumbnail(
            id: 1,
            name: 'Test',
            url: 'picture.php?/1',
            tnAlt: 'Test',
            tnTitle: 'Test',
            srcImage: $srcImage,
        );

        $this->eventDispatcher->dispatch(new IndexThumbnailsRendered([$thumbnail], []));

        $template = CurrentTemplateTestFactory::get()
            ->get();
        self::assertFalse($template->getTemplateVars('MODUS_THUMB_GRID_MASONRY'));
        self::assertSame([], $template->getTemplateVars('MODUS_THUMB_GRID_ITEMS'));
    }

    /**
     * `xxsmall` (240x240, aspect 1.0, uncropped) is modus's own real
     * default `indexPhotoDeriv` -- height < 400 and uncropped satisfies
     * legacy's own masonry heuristic's second clause, matching real
     * modus's own default experience (masonry, not the standard grid).
     */
    public function testIndexThumbnailsRenderedComputesMasonryItemsForTheDefaultDerivativeType(): void
    {
        // See the sibling test's own comment: $_SESSION persists across
        // test methods within the same process.
        $_SESSION = [];

        $registry = $this->realRegistry();
        $registry->install('modus');
        $registry->activate('modus');

        $this->buildTemplateForRenderElementContent();
        $registry->bootCurrent(ThemeId::from('modus'));

        $srcImage = new SrcImage(SrcImageInfo::fromRow([
            'id' => 1,
            'path' => 'upload/2026/08/01/photo.jpg',
            'file' => 'photo.jpg',
            'width' => 2000,
            'height' => 1000,
        ]));
        $thumbnail = new ImageThumbnail(
            id: 9,
            name: 'Wide photo',
            url: 'picture.php?/1',
            tnAlt: 'Test',
            tnTitle: 'Test',
            srcImage: $srcImage,
        );

        $this->eventDispatcher->dispatch(new IndexThumbnailsRendered([$thumbnail], []));

        $template = CurrentTemplateTestFactory::get()
            ->get();
        self::assertTrue($template->getTemplateVars('MODUS_THUMB_GRID_MASONRY'));
        self::assertSame(240, $template->getTemplateVars('MODUS_THUMB_GRID_ROW_HEIGHT'));

        $items = $template->getTemplateVars('MODUS_THUMB_GRID_ITEMS');
        self::assertIsArray($items);
        self::assertCount(1, $items);
        $item = $items[0];
        self::assertInstanceOf(ModusMasonryThumbItem::class, $item);
        self::assertSame(9, $item->id);
        self::assertStringContainsString('.jpg', $item->imageUrl);
        self::assertGreaterThan(0, $item->imgWidth);
        self::assertGreaterThan(0, $item->imgHeight);
    }

    /**
     * Real bug this kind of test exists to catch (see
     * P29.6-T's own commit message): a `{block}`-wrapping template edit
     * can pass `tools/latte-lint.php` cleanly and still throw a real
     * `Latte\CompileException` ("Inconsistent indentation") against the
     * actual production compile path -- only a real render proves a
     * template edit is safe. Renders `ThumbnailsView` through modus's own
     * `thumbnails.latte` override end-to-end (real Latte compile, not
     * just template-var assertions).
     */
    public function testThumbnailsLatteRendersTheMasonryMarkupWithoutThrowing(): void
    {
        $_SESSION = [];

        $registry = $this->realRegistry();
        $registry->install('modus');
        $registry->activate('modus');

        $this->buildTemplateForRenderElementContent();
        $registry->bootCurrent(ThemeId::from('modus'));

        $srcImage = new SrcImage(SrcImageInfo::fromRow([
            'id' => 1,
            'path' => 'upload/2026/08/01/photo.jpg',
            'file' => 'photo.jpg',
            'width' => 2000,
            'height' => 1000,
        ]));
        $thumbnail = new ImageThumbnail(
            id: 9,
            name: 'Wide photo',
            url: 'picture.php?/1',
            tnAlt: 'Test',
            tnTitle: 'Test',
            srcImage: $srcImage,
        );

        $this->eventDispatcher->dispatch(new IndexThumbnailsRendered([$thumbnail], []));

        $context = $this->contextFactory->build(ThemeId::from('modus'));
        $view = new ThumbnailsView(
            derivativeParams: $this->containerGet(ImageStdParams::class)
                ->getByType(ImageStdParams::XXSMALL),
            maxRequests: 4,
            showThumbnailCaption: true,
            thumbnails: [$thumbnail],
            rootUrl: 'http://example.test/',
            iconDir: 'themes/default/icon',
            pluginThumbnailOverlays: [],
        );

        $html = (string) $context->render($view);

        self::assertStringContainsString('data-image-id="9"', $html);
        self::assertStringContainsString('#thumbnails {', $html);
    }

    /**
     * P29.6 Phase 11 (item 42): the closing end-to-end proof for the
     * menubar rewrite (items 32a/32b) -- everything so far exercised one
     * override template at a time (`$context->render(new
     * ModusXxxView(...))`). This is the first test in the whole port that
     * drives `MenubarRenderer::render()` itself, the *real* orchestrator
     * every actual page calls, through modus's real theme chain -- all 4
     * menubar overrides (`menubar.latte`/`menubar_identification.latte`/
     * `menubar_specials.latte`/`menubar_links.latte`) render together,
     * for real, against real DB-backed menu blocks, not individually and
     * not from a hand-built View. `BlockManager::apply()`'s own real
     * output path (`MenubarHtmlPageContext`, `Template::$vars['MENUBAR']`)
     * is what a real page actually reads.
     *
     * A full real `Controller\GalleryController` HTTP response (this
     * item's own further-reaching original scope) needs live
     * infrastructure this session cannot self-provision without
     * violating the "ported themes live only in the sibling catalog
     * repo" boundary the whole campaign has kept -- installing modus into
     * the real themes/ webroot, even temporarily, for a live request to
     * render it. That gap is real and stays open; see docs/PLAN.md's own
     * closing-verification note.
     */
    public function testMenubarRendererProducesTheRealHorizontalMenuMarkupEndToEnd(): void
    {
        $_SESSION = [];

        $registry = $this->realRegistry();
        $registry->install('modus');
        $registry->activate('modus');

        $this->buildTemplateForRenderElementContent();
        $registry->bootCurrent(ThemeId::from('modus'));

        // The 7 standard menu blocks (mbLinks/mbCategories/mbTags/
        // mbSpecials/mbMenu/mbIdentification/mbRelatedCategories) are
        // registered by HtmlRenderingListener subscribing to
        // BlockManager's own BlockManagerRegisterBlocks event --
        // real production wiring RequestBootstrap::finalize() does, which
        // this test never runs (no full HTTP-level bootstrap).
        $this->eventDispatcher->registerSubscriber(new HtmlRenderingListener(
            $this->containerGet(HtmlService::class),
            $this->currentConfig,
        ));

        $currentUser = $this->containerGet(CurrentUser::class);
        // attachGlobals()'s own bare synthetic guest (this class's shared
        // setUp()) is deliberately minimal -- its rawAttributes is
        // whatever raw row it's built from verbatim (User::fromUserArray()
        // never backfills missing keys into rawAttributes, only into its
        // own typed properties), and CategoryService::getCategoriesMenu()
        // (the real mbCategories block builder) reads
        // rawAttributes['expand'] directly, matching this codebase's own
        // "no defensive guard for a real DB row's own column" convention
        // -- so a realistic row needs every column that code path touches,
        // not just 'id'.
        $currentUser->set(User::fromUserArray([
            'id' => $this->currentConfig->guestId,
            'expand' => false,
        ]));
        $accessLevelChecker = new AccessLevelChecker($currentUser, $this->currentConfig);

        new MenubarRenderer()
            ->render(
                $this->containerGet(Lang::class),
                $accessLevelChecker,
                $this->containerGet(UrlServiceInterface::class),
                $this->containerGet(FilterState::class),
                $this->containerGet(SectionContextRegistry::class),
                $this->containerGet(SessionService::class),
                $this->containerGet(DeploymentPolicy::class),
                $currentUser,
                $this->containerGet(CurrentTemplate::class),
                $this->currentConfig,
                $this->eventDispatcher,
                $this->containerGet(Translator::class),
                $this->containerGet(CurrentLogger::class),
                $this->containerGet(PermissionService::class),
                $this->containerGet(EntityManagerInterface::class),
                new Renderer($this->containerGet(CurrentTemplate::class)),
            );

        $menubar = CurrentTemplateTestFactory::get()
            ->get()
            ->getTemplateVars('MENUBAR');
        self::assertInstanceOf(Html::class, $menubar);
        $html = (string) $menubar;

        // menubar.latte's own real horizontal-menu shell (not default's
        // plain <div>) and the quicksearch dl every real page shares.
        self::assertStringContainsString('<aside id="menubar">', $html);
        self::assertStringContainsString('id="quicksearch"', $html);
        // menubar_identification.latte's own real guest-branch markup
        // (the fixture DB's default/guest user is never logged in here).
        self::assertStringContainsString('id="quickconnect"', $html);
    }

    /**
     * Real bug this test locks in: `GetColorscheme` fires from inside
     * `Template`'s own constructor, *before* `CurrentTemplate::set()`
     * runs (`RequestBootstrap::finalize()`'s real call order) --
     * `ExtensionContext::template()` throws if called from that
     * handler, in the real pipeline, not only when a test dispatches
     * the event directly. `GetPageAssets` (dispatched from
     * `Renderer::render()`, well after `CurrentTemplate` is set) is the
     * one this port's own `Theme::onGetPageAssets()` uses instead --
     * this test builds a real `Template`, registers it as *the* current
     * one (matching what `RequestBootstrap::finalize()` does for a real
     * request), and confirms dispatching doesn't throw.
     */
    public function testGetPageAssetsContributesMenuhScriptWithoutThrowing(): void
    {
        $registry = $this->realRegistry();
        $registry->install('modus');
        $registry->activate('modus');

        $template = TemplateTestFactory::build(
            root: rtrim($this->extractedThemesDir, '/'),
            theme: 'modus',
        );
        CurrentTemplateTestFactory::get()
            ->set($template);

        $registry->bootCurrent(ThemeId::from('modus'));

        $event = $this->eventDispatcher->dispatch(new GetPageAssets());

        $byId = [];
        foreach ($event->assets as $asset) {
            $byId[$asset->id] = $asset;
        }
        self::assertArrayHasKey('modus-menuh', $byId, 'Theme::onGetPageAssets() must contribute the modus-menuh script');
        self::assertSame('themes/modus/dist/menuh.js', $byId['modus-menuh']->path);
        self::assertArrayHasKey('modus-async', $byId, 'Theme::onGetPageAssets() must contribute the modus-async script');
        self::assertSame('themes/modus/dist/modus-async.js', $byId['modus-async']->path);
    }

    /**
     * Real bug this kind of test exists to catch (see
     * testGetPageAssetsContributesMenuhScriptWithoutThrowing()'s own
     * docblock): dispatching RenderElementContent through a real,
     * bootCurrent()-registered handler is the only way to exercise
     * Theme::onRenderElementContent()'s full real path -- service
     * resolution off ExtensionContext, the new ModusPictureContentAsizeView
     * actually compiling/rendering through the real Latte pipeline, and
     * the cookie-to-session picture_deriv promotion this handler
     * duplicates from core's own (unreachable from here)
     * defaultPictureContent().
     */
    public function testRenderElementContentReplacesCorePictureContentWithRvasBootstrap(): void
    {
        $registry = $this->realRegistry();
        $registry->install('modus');
        $registry->activate('modus');

        $this->buildTemplateForRenderElementContent();

        $registry->bootCurrent(ThemeId::from('modus'));

        $picture = $this->pictureElementWithDimensions();
        $event = $this->eventDispatcher->dispatch(new RenderElementContent('', $picture));

        self::assertNotSame('', $event->content, 'Theme::onRenderElementContent() must replace the empty default content');
        self::assertStringContainsString('id="theMainImage"', $event->content);
    }

    /**
     * SessionService::setPictureDeriv()/ExtensionContext::
     * setCorePictureDeriv() only exist because this handler duplicates
     * defaultPictureContent()'s own cookie-to-session promotion (that
     * method is private, unreachable from here) -- proves the real,
     * shared `pwg_picture_deriv` session key core's own
     * PictureController::selectDerivatives() reads is what actually gets
     * written, not a namespaced/private copy.
     */
    public function testRenderElementContentPromotesThePictureDerivCookieIntoTheRealSharedSessionKey(): void
    {
        $registry = $this->realRegistry();
        $registry->install('modus');
        $registry->activate('modus');

        $this->buildTemplateForRenderElementContent();

        $registry->bootCurrent(ThemeId::from('modus'));

        $picture = $this->pictureElementWithDimensions();
        $validType = array_key_first($this->containerGet(ImageStdParams::class)->getDefinedTypeMap());
        self::assertIsString($validType);

        // SessionService::setSessionVar()'s own isset($_SESSION) guard --
        // no real session_start() needed, same as SessionServiceTest.php's
        // own Unit-suite tests.
        $_SESSION = [];
        $_COOKIE['picture_deriv'] = $validType;
        try {
            $this->eventDispatcher->dispatch(new RenderElementContent('', $picture));
        } finally {
            unset($_COOKIE['picture_deriv']);
        }

        self::assertSame($validType, $this->containerGet(SessionService::class)->getPictureDeriv());
    }

    /**
     * PictureElementTestFactory::build()'s default SrcImage has no
     * width/height (SrcImageInfo::fromRow() only sets them when both keys
     * are present in the row) -- fine for tests that never touch a
     * derivative's own getSize(), but ModusPictureContentAsizeView's RVAS
     * bootstrap needs real sizes for every derivative it lists.
     */
    /**
     * Builds and registers a real Template the same way
     * testGetPageAssetsContributesMenuhScriptWithoutThrowing() does, plus
     * the one ambient var picture_content_asize.latte's real `<map>`
     * `<area href>` needs (`$U_UP`, real production's own
     * PictureHeaderPageContext -- assigned by PictureController::
     * __invoke(), which this narrow RenderElementContent-only dispatch
     * never runs).
     */
    private function buildTemplateForRenderElementContent(): void
    {
        $template = TemplateTestFactory::build(
            root: rtrim($this->extractedThemesDir, '/'),
            theme: 'modus',
        );
        CurrentTemplateTestFactory::get()
            ->set($template);

        $template->assignContext(new PictureHeaderPageContext(
            navFirst: null,
            navPrevious: null,
            navNext: null,
            navLast: null,
            uUp: 'index.php',
            commentImg: null,
            infoAuthor: null,
            infoFile: '',
            uPrefetch: null,
            relatedTags: null,
        ));
    }

    private function pictureElementWithDimensions(): PictureElement
    {
        $srcImage = new SrcImage(SrcImageInfo::fromRow([
            'id' => 42,
            'path' => 'upload/2026/08/01/photo.jpg',
            'file' => 'photo.jpg',
            'width' => 200,
            'height' => 150,
        ]));

        return PictureElementTestFactory::build(srcImage: $srcImage);
    }

    private function realRegistry(): ThemeRegistry
    {
        $this->currentConfig->themesDir = rtrim($this->extractedThemesDir, '/');

        return new ThemeRegistry(
            $this->repository,
            $this->eventDispatcher,
            $this->contextFactory,
            $this->currentConfig,
            $this->containerGet(Paths::class),
            $this->containerGet(Lang::class),
        );
    }

    /**
     * @template T of object
     * @param class-string<T> $class
     * @return T
     */
    private function containerGet(string $class): object
    {
        $instance = Kernel::container()->get($class);
        if (! $instance instanceof $class) {
            throw new LogicException('Container returned an unexpected type for ' . $class);
        }

        return $instance;
    }
}
