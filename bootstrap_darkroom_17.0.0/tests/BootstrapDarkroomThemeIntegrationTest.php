<?php

declare(strict_types=1);

namespace Piwigo\Tests\PortedExtensions\BootstrapDarkroom;

use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use Latte\Runtime\Html;
use LogicException;
use Nyholm\Psr7\ServerRequest;
use Override;
use Piwigo\Asset\AssetContribution;
use Piwigo\Asset\Event\GetPageAssets;
use Piwigo\Auth\AccessControl;
use Piwigo\Auth\AccessLevelChecker;
use Piwigo\Auth\CookieService;
use Piwigo\Caddie\CaddieRepository;
use Piwigo\Category\CategoryRepository;
use Piwigo\Category\CategoryService;
use Piwigo\Common\ValueObject\ThemeId;
use Piwigo\Config\ConfigEntry;
use Piwigo\Config\ConfigLoader;
use Piwigo\Config\ConfigRepository;
use Piwigo\Config\ConfigService;
use Piwigo\Config\CurrentConfig;
use Piwigo\Config\DeploymentPolicy;
use Piwigo\Controller\Projection\PictureContentView;
use Piwigo\Controller\Projection\PictureElement;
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
use Piwigo\Image\DerivativeImage;
use Piwigo\Image\ImageRepository;
use Piwigo\Image\ImageService;
use Piwigo\Image\ImageStdParams;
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
use Piwigo\PluginConfig\SettingsPageInterface;
use Piwigo\PluginConfig\ThemeRegistry;
use Piwigo\Section\SectionContextRegistry;
use Piwigo\Session\SessionService;
use Piwigo\Tag\TagService;
use Piwigo\Template\CurrentTemplate;
use Piwigo\Template\Renderer;
use Piwigo\Tests\Integration\IntegrationTestCase;
use Piwigo\Tests\Support\CurrentConfigServiceTestFactory;
use Piwigo\Tests\Support\CurrentConfigTestFactory;
use Piwigo\Tests\Support\CurrentTemplateTestFactory;
use Piwigo\Tests\Support\DbTransactionTestOverride;
use Piwigo\Tests\Support\PictureElementTestFactory;
use Piwigo\Tests\Support\TemplateTestFactory;
use Piwigo\Theme\BootstrapDarkroom\BootstrapDarkroomAboutView;
use Piwigo\Theme\BootstrapDarkroom\BootstrapDarkroomSettingsView;
use Piwigo\Theme\BootstrapDarkroom\BootstrapDarkroomThemeSettings;
use Piwigo\Users\CurrentUser;
use Piwigo\Users\User;
use Piwigo\Users\UserRepository;
use Piwigo\Users\UserService;
use ZipArchive;

/**
 * Covers the real `bootstrap_darkroom` port
 * (`../piwigo16-themes/bootstrap_darkroom_17.0.0`, piwigo17-rewrite's
 * P61) end-to-end against a real DB + the real sibling-repo filesystem
 * (not a fixture copy) -- same real harness `modus`'s own
 * `ModusThemeIntegrationTest.php` already established (P29.6 Phase 11):
 * `install()`/`activate()`/`uninstall()` via a real `ThemeRegistry`
 * pointed at that repo, real event dispatch once `bootCurrent()` has
 * registered `Theme::subscribedEvents()` against the live dispatcher.
 *
 * `../piwigo16-themes/bootstrap_darkroom_17.0.0.zip`'s own real internal
 * folder is bare `bootstrap_darkroom/` (the hard `id` ===
 * extracted-directory-basename requirement `ThemeRegistry::
 * loadManifest()` enforces), not the versioned `bootstrap_darkroom_17.0.0/`
 * sibling directory this catalog repo keeps it in -- extracted into a
 * throwaway temp `themes/`-shaped directory first, exactly like a real
 * PEM install's own fetch-extract step (minus the HTTP fetch, using the
 * local zip file directly).
 *
 * Skipped entirely when `../piwigo16-themes/bootstrap_darkroom_17.0.0.zip`
 * doesn't exist on disk (a fresh checkout of this repo alone, without its
 * sibling porting-catalog repos checked out).
 */
final class BootstrapDarkroomThemeIntegrationTest extends IntegrationTestCase
{
    private const string DARKROOM_PORT_ZIP = '../piwigo16-themes/bootstrap_darkroom_17.0.0.zip';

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
        if (! is_file(self::DARKROOM_PORT_ZIP)) {
            self::markTestSkipped(self::DARKROOM_PORT_ZIP . ' not found -- sibling porting-catalog repo not checked out.');
        }

        $this->extractedThemesDir = sys_get_temp_dir() . '/bootstrap_darkroom_theme_integration_test_' . uniqid('', true);
        mkdir($this->extractedThemesDir, 0o777, true);
        $zip = new ZipArchive();
        if ($zip->open(self::DARKROOM_PORT_ZIP) !== true) {
            self::fail('Could not open ' . self::DARKROOM_PORT_ZIP);
        }
        $zip->extractTo($this->extractedThemesDir);
        $zip->close();

        parent::setUp();
        $this->setUpConnectionFromEnv();

        // bootstrap_darkroom's own theme.json declares parent: "default"
        // (inherits its own imgDir, and ThemeChain::resolve()'s real
        // parent-chain walk needs a real sibling default/ theme directory
        // to inherit from) -- symlinked, not copied: removeDirRecursive()
        // below is symlink-aware specifically so tearDown() never recurses
        // into (and deletes) the real source.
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
        if (! is_file(self::DARKROOM_PORT_ZIP)) {
            return;
        }

        $this->conn->executeStatement("DELETE FROM themes WHERE id = 'bootstrap_darkroom'");
        DbTransactionTestOverride::rollback();
        parent::tearDown();
        self::removeDirRecursive($this->extractedThemesDir);
        // Self-healing across runs: the real siteLocal custom-CSS
        // directory the 2 file-based tests above write into lives outside
        // $this->extractedThemesDir (it's meant to be a real site-local
        // path, not part of the throwaway extraction), so it isn't
        // cleaned up by removeDirRecursive() above.
        $siteLocal = $this->contextFactory->build(ThemeId::from('bootstrap_darkroom'))->paths()->siteLocal;
        self::removeDirRecursive(rtrim($siteLocal, '/') . '/bootstrap_darkroom');
        unset($_GET['tab'], $_REQUEST['pwg_token']);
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
            // symlinks in above (setUp()'s own $defaultThemeSource), deleting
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

    public function testActivateSeedsDefaultSettingsAndUninstallDeletesThemAndTheCustomCssFile(): void
    {
        $registry = $this->realRegistry();

        $registry->install('bootstrap_darkroom');
        $registry->activate('bootstrap_darkroom');

        $context = $this->contextFactory->build(ThemeId::from('bootstrap_darkroom'));
        self::assertSame(
            BootstrapDarkroomThemeSettings::defaults()->toArray(),
            $context->getSetting('bootstrap_darkroom'),
        );

        // uninstall() also deletes the separate custom_css file (real
        // legacy Config::TYPE_FILE state, not part of the settings blob
        // above) -- confirmed real, deliberate cleanup this port adds
        // over legacy's own admin/maintain.inc.php, which never existed.
        $customCssPath = rtrim($context->paths()->siteLocal, '/') . '/bootstrap_darkroom/custom.css';
        if (! is_dir(dirname($customCssPath))) {
            mkdir(dirname($customCssPath), 0o777, true);
        }
        file_put_contents($customCssPath, 'body { color: red; }');

        $registry->uninstall('bootstrap_darkroom');

        self::assertNull($this->contextFactory->build(ThemeId::from('bootstrap_darkroom'))->getSetting('bootstrap_darkroom'));
        self::assertFileDoesNotExist($customCssPath);
    }

    public function testActivateNeverResetsAnExistingSavedSettingToDefaults(): void
    {
        $registry = $this->realRegistry();

        $registry->install('bootstrap_darkroom');
        $registry->activate('bootstrap_darkroom');

        $context = $this->contextFactory->build(ThemeId::from('bootstrap_darkroom'));
        $saved = BootstrapDarkroomThemeSettings::defaults();
        $context->setSetting('bootstrap_darkroom', [
            ...$saved->toArray(),
            'page_header_style' => 'hero',
        ]);

        // A real re-activation (deactivate() then activate() again) must
        // not reset a webmaster's own saved choice back to defaults.
        $registry->activate('bootstrap_darkroom');

        $persisted = $context->getSetting('bootstrap_darkroom');
        self::assertSame('hero', is_array($persisted) ? ($persisted['page_header_style'] ?? null) : null);
    }

    /**
     * Real legacy `themeconf.inc.php` boot-time registration, both real
     * halves (P61 closing audit: only the video-extension half had ever
     * actually been wired) -- `$conf['file_ext']` gets `mp4`/`m4v`/`MP4`/
     * `M4V` merged in, and the picture page's EXIF/IPTC metadata panel
     * starts expanded by default (`SessionService::isShowMetadataEnabled()`,
     * a pure existence-flag on the shared, un-namespaced `pwg_show_metadata`
     * session key).
     */
    public function testBootRegistersVideoFileExtensionsAndEnablesShowMetadata(): void
    {
        $registry = $this->realRegistry();
        $registry->install('bootstrap_darkroom');
        $registry->activate('bootstrap_darkroom');

        $_SESSION = [];
        $registry->bootCurrent(ThemeId::from('bootstrap_darkroom'));

        self::assertContains('mp4', $this->currentConfig->fileExtensions);
        self::assertContains('m4v', $this->currentConfig->fileExtensions);
        self::assertContains('MP4', $this->currentConfig->fileExtensions);
        self::assertContains('M4V', $this->currentConfig->fileExtensions);
        self::assertTrue($this->containerGet(SessionService::class)->isShowMetadataEnabled());
    }

    /**
     * Real end-to-end proof `bootCurrent()`'s unconditional `$lang->load('theme.lang',
     * $themeDir)` call actually finds and reads this port's own real
     * `language/<locale>/theme.po` files -- asserts a real *translated*
     * string (fr_FR's own "Grid view" -> "Grille", live-verified earlier
     * this same session), not just "the load call didn't throw".
     */
    public function testBootCurrentLoadsTheRealPerLocaleThemePoFile(): void
    {
        $registry = $this->realRegistry();
        $registry->install('bootstrap_darkroom');
        $registry->activate('bootstrap_darkroom');

        $this->containerGet(Lang::class)
            ->setDefaultLanguageProvider($this->containerGet(UserService::class));

        $context = $this->contextFactory->build(ThemeId::from('bootstrap_darkroom'));
        $context->syncLanguageForRequest('fr_FR');

        $registry->bootCurrent(ThemeId::from('bootstrap_darkroom'));

        self::assertSame('Grille', $context->lang()->t('Grid view'));
    }

    /**
     * Real fix for a real gap found during the P61 closing audit: the
     * admin settings page already had a full read/write round-trip onto
     * `local/bootstrap_darkroom/custom.css`, but nothing ever contributed
     * it to a real page. `AssetContribution::inlineCss()` (a new,
     * narrow core capability, added the same audit) is the real fix --
     * confirms the file's real content reaches `GetPageAssets`'s own
     * `$event->assets`, and that nothing is contributed when the file is
     * absent.
     */
    public function testGetPageAssetsAddsCustomCssAssetOnlyWhenTheFileExists(): void
    {
        $registry = $this->realRegistry();
        $registry->install('bootstrap_darkroom');
        $registry->activate('bootstrap_darkroom');

        $template = TemplateTestFactory::build(
            root: rtrim($this->extractedThemesDir, '/'),
            theme: 'bootstrap_darkroom',
        );
        CurrentTemplateTestFactory::get()
            ->set($template);

        $registry->bootCurrent(ThemeId::from('bootstrap_darkroom'));

        $withoutFile = $this->eventDispatcher->dispatch(new GetPageAssets());
        self::assertNull(self::findAssetById($withoutFile->assets, 'darkroom-custom-css'));

        $context = $this->contextFactory->build(ThemeId::from('bootstrap_darkroom'));
        $customCssPath = rtrim($context->paths()->siteLocal, '/') . '/bootstrap_darkroom/custom.css';
        if (! is_dir(dirname($customCssPath))) {
            mkdir(dirname($customCssPath), 0o777, true);
        }
        file_put_contents($customCssPath, 'body { color: red; }');

        try {
            $withFile = $this->eventDispatcher->dispatch(new GetPageAssets());
            $asset = self::findAssetById($withFile->assets, 'darkroom-custom-css');
            self::assertNotNull($asset, 'Theme::onGetPageAssets() must contribute darkroom-custom-css when the file exists');
            self::assertSame('body { color: red; }', $asset->code);
        } finally {
            unlink($customCssPath);
            @rmdir(dirname($customCssPath));
        }
    }

    /**
     * Real legacy `themeconf.inc.php`'s own `file_ext` video registration
     * (P61 Phase 2) has a real second half: `picture_content.latte`'s own
     * inline `<video>` playback branch for `pathExt === 'mp4'/'m4v'`
     * (Phase 6-C). Renders the real template end to end -- no fixture
     * video file needed, since the branch is a pure string comparison on
     * `PictureElement::$pathExt`, not a real decode/probe of file
     * contents.
     */
    public function testPictureContentRendersARealVideoElementForAnMp4PathExt(): void
    {
        $registry = $this->realRegistry();
        $registry->install('bootstrap_darkroom');
        $registry->activate('bootstrap_darkroom');

        $template = TemplateTestFactory::build(
            root: rtrim($this->extractedThemesDir, '/'),
            theme: 'bootstrap_darkroom',
        );
        CurrentTemplateTestFactory::get()
            ->set($template);

        $registry->bootCurrent(ThemeId::from('bootstrap_darkroom'));

        $jpgElement = PictureElementTestFactory::build();
        $srcImage = $jpgElement->srcImage;
        $videoElement = new PictureElement(
            image: $jpgElement->image,
            srcImage: $srcImage,
            derivatives: $jpgElement->derivatives,
            pathExt: 'mp4',
            fileExt: 'mp4',
            url: $jpgElement->url,
            title: $jpgElement->title,
            elementUrl: $jpgElement->elementUrl,
            downloadUrl: $jpgElement->downloadUrl,
        );

        $view = new PictureContentView(
            uOriginal: null,
            altImg: 'A video',
            cookiePath: '/',
            pdfViewerFilesizeThreshold: null,
            current: $videoElement,
            selectedDerivative: DerivativeImage::getAll($srcImage)[ImageStdParams::LARGE],
            sizeOptions: [],
            rootUrl: 'http://example.test/',
            iconDir: 'themes/default/icon',
        );

        $html = (string) new Renderer($this->containerGet(CurrentTemplate::class))
            ->render($view);

        self::assertStringContainsString('<video', $html);
        self::assertStringContainsString('class="darkroom-video"', $html);
        self::assertStringContainsString('type="video/mp4"', $html);
    }

    /**
     * @param list<AssetContribution> $assets
     */
    private static function findAssetById(array $assets, string $id): ?AssetContribution
    {
        foreach ($assets as $asset) {
            if ($asset->id === $id) {
                return $asset;
            }
        }

        return null;
    }

    /**
     * Real bug this test locks in permanently (P61 closing audit, found
     * live): core's own `GALLERY_TITLE`/`U_HOME`
     * (`Page\Projection\PageHeaderPageContext`) look like the obvious,
     * already-global `assignContext()` source for the site-brand link's
     * text/href, but `PageHeaderRenderer::prepareContext()` runs AFTER
     * `Menu\BlockManager`'s own menubar render call within the same
     * request -- both render genuinely blank if read that way.
     * `BootstrapDarkroomLogoPageContext` computes them itself from
     * `ExtensionContext::config()`/`url()` instead. This test renders
     * the real `menubar.latte` end to end (same real harness `modus`'s
     * own `testMenubarRendererProducesTheRealHorizontalMenuMarkupEndToEnd`
     * uses) and asserts the real gallery title text actually appears --
     * the one live-browser check this session already did once, made
     * permanent.
     */
    public function testMenubarRendererProducesTheRealNavbarMarkupWithASiteBrandLinkEndToEnd(): void
    {
        $_SESSION = [];

        $registry = $this->realRegistry();
        $registry->install('bootstrap_darkroom');
        $registry->activate('bootstrap_darkroom');

        $template = TemplateTestFactory::build(
            root: rtrim($this->extractedThemesDir, '/'),
            theme: 'bootstrap_darkroom',
        );
        CurrentTemplateTestFactory::get()
            ->set($template);

        $registry->bootCurrent(ThemeId::from('bootstrap_darkroom'));

        // The 7 standard menu blocks are registered by HtmlRenderingListener
        // subscribing to BlockManager's own BlockManagerRegisterBlocks event
        // -- real production wiring RequestBootstrap::finalize() does,
        // which this test never runs (no full HTTP-level bootstrap).
        $this->eventDispatcher->registerSubscriber(new HtmlRenderingListener(
            $this->containerGet(HtmlService::class),
            $this->currentConfig,
        ));

        $currentUser = $this->containerGet(CurrentUser::class);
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

        // menubar.latte's own real horizontal-navbar shell (not default's
        // plain <div>/<aside>) and the quicksearch/quickconnect forms
        // every real page shares (menubar_menu.latte/menubar_identification.latte).
        self::assertStringContainsString('<nav class="darkroom-navbar"', $html);
        self::assertStringContainsString('id="quicksearch"', $html);
        self::assertStringContainsString('id="quickconnect"', $html);
        // The real fix: a site-brand link with the real gallery title,
        // computed independently of core's own too-late PageHeaderPageContext.
        self::assertStringContainsString('class="darkroom-site-brand"', $html);
        self::assertStringContainsString('Fixture Gallery', $html, "the fixture DB's real gallery_title");
    }

    public function testHandleSettingsRequestPersistsAValidPostWithAValidCsrfToken(): void
    {
        $registry = $this->realRegistry();
        $registry->install('bootstrap_darkroom');
        $registry->activate('bootstrap_darkroom');

        $instance = $registry->bootForSettingsPage('bootstrap_darkroom');
        self::assertInstanceOf(SettingsPageInterface::class, $instance);

        session_id('darkroom-settings-dispatch-csrf-' . uniqid('', true));
        $_REQUEST['pwg_token'] = $this->containerGet(CsrfService::class)->getToken();

        $request = new ServerRequest('POST', '/admin.php', [], null, '1.1', [])
            ->withQueryParams(['tab' => 'settings'])
            ->withParsedBody([
                'page_header_style' => 'hero',
                'page_header_image' => 'img/hero.jpg',
                'cat_descriptions' => 'on',
            ]);

        $view = $instance->handleSettingsRequest($request);

        self::assertInstanceOf(BootstrapDarkroomSettingsView::class, $view);
        self::assertTrue($view->saveSuccess);

        $persisted = $this->contextFactory->build(ThemeId::from('bootstrap_darkroom'))->getSetting('bootstrap_darkroom');
        self::assertIsArray($persisted);
        self::assertSame('hero', $persisted['page_header_style']);
        self::assertSame('img/hero.jpg', $persisted['page_header_image']);
        self::assertTrue($persisted['cat_descriptions']);
        // Real legacy `Config::fromPost()` semantics (BootstrapDarkroomThemeSettings::
        // fromPost()'s own docblock): every checkbox absent from $post means
        // false, not "keep the default" -- photoswipe defaults true but is
        // absent from this POST body.
        self::assertFalse($persisted['photoswipe']);
    }

    public function testHandleSettingsRequestAboutTabReturnsTheAboutViewWithoutSaving(): void
    {
        $registry = $this->realRegistry();
        $registry->install('bootstrap_darkroom');
        $registry->activate('bootstrap_darkroom');

        $instance = $registry->bootForSettingsPage('bootstrap_darkroom');
        self::assertInstanceOf(SettingsPageInterface::class, $instance);

        $before = $this->contextFactory->build(ThemeId::from('bootstrap_darkroom'))->getSetting('bootstrap_darkroom');

        $request = new ServerRequest('GET', '/admin.php')
            ->withQueryParams(['tab' => 'about']);

        $view = $instance->handleSettingsRequest($request);

        self::assertInstanceOf(BootstrapDarkroomAboutView::class, $view);
        self::assertSame(
            $before,
            $this->contextFactory->build(ThemeId::from('bootstrap_darkroom'))->getSetting('bootstrap_darkroom'),
            'the about tab must never touch persisted settings',
        );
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
