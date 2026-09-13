<?php

declare(strict_types=1);

namespace Piwigo\Theme\BootstrapDarkroom;

use Closure;
use Override;
use Piwigo\Asset\AssetContribution;
use Piwigo\Asset\Event\GetPageAssets;
use Piwigo\Asset\LoadMode;
use Piwigo\Auth\CookieService;
use Piwigo\Controller\Event\RenderElementContent;
use Piwigo\Controller\Projection\PictureElement;
use Piwigo\Core\View;
use Piwigo\Image\DerivativeImage;
use Piwigo\Image\ImageStdParams;
use Piwigo\Image\Projection\Image;
use Piwigo\Image\Projection\SrcImageInfo;
use Piwigo\Image\SrcImage;
use Piwigo\Metadata\Event\FormatExifData;
use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;
use Piwigo\PluginConfig\SettingsPageInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * `ExtensionInterface` implementation for the `bootstrap_darkroom` theme
 * port (piwigo17-rewrite's P61).
 *
 * Real legacy `include/themecontroller.php` hooks NOT ported here, with
 * the reasons confirmed by reading the real legacy source directly, not
 * the port analysis's own summary of it:
 * - `hideMenus()` (`blockmanager_apply`) is gated on
 *   `comments_type === 'disqus'`/`comments_disqus_shortname` -- neither
 *   exists anywhere in this fork (no Disqus integration at all), so the
 *   condition can never be true. `Menu\MenubarRenderer.php`'s own
 *   `activateComments` check already omits the Comments menu link
 *   entirely when comments are disabled -- a strictly more general,
 *   already-correct mechanism with no per-theme override needed.
 * - `checkIfHomepage()`/`stripBreadcrumbs()` need no event subscription
 *   at all -- see `ExtensionContext::currentSection()`'s own docblock
 *   (P61-A). Both become plain reads from wherever darkroom's own
 *   View/template code needs them.
 * - `assignConfig()` only ever read per-skin config knobs
 *   (`bootstrap_darkroom_navbar_*`) that don't exist in this port's
 *   one-fixed-palette design (§1 of the port analysis).
 * - `setInitValues()` only ever assigned legacy JS-loading/plugin-flag
 *   bookkeeping (`bootstrap_darkroom_core_js_in_header`,
 *   `loaded_plugins`) fully superseded by `Asset\AssetContribution`/
 *   `PageAssets` and the deliberately-out-of-scope third-party-plugin
 *   template family (§5.10) respectively.
 * - `showUpgradeWarning()` is a one-time migration off pre-2018
 *   theme-selector values with no reachable path on a fresh port.
 * - `registerPictureTemplates()`/`returnPageStart()` have no real
 *   referent left: `registerPictureTemplates()` only ever registered the
 *   4 legacy picture-info layout variants Phase 3 already collapsed to
 *   one; `returnPageStart()` only ever exposed `$page['start']`, which
 *   this port's own carousel data assembly (`onGetPageAssets()`, P61
 *   Phase 7) never needed (it reads `SectionContext::$items` directly).
 *   `getAllThumbnailsInCategory()` itself IS ported, in
 *   `onGetPageAssets()` below.
 */
final class Theme implements ExtensionInterface, SettingsPageInterface
{
    private const string SETTINGS_KEY = 'bootstrap_darkroom';

    /**
     * @var list<string>
     */
    private const array VIDEO_EXTENSIONS = ['mp4', 'm4v'];

    private ?ExtensionContext $context = null;

    /**
     * Set by `onRenderElementContent()`, read by `onGetPageAssets()` --
     * both fire once per request, in that order (`RenderElementContent`
     * dispatches from `PictureController` well before `Renderer::render()`
     * ever calls `Template::dispatchPageAssetsOnce()`), and only the
     * picture page ever dispatches `RenderElementContent` at all, so this
     * stays null on every other page.
     */
    private ?PictureElement $currentPicture = null;

    /**
     * Real legacy `themeconf.inc.php` boot-time registration, both real
     * halves of it -- found split apart during the P61 closing audit
     * (only the video-extension half had ever actually been wired):
     * `$conf['file_ext'] = array_merge($conf['file_ext'], $video_ext,
     * array_map('strtoupper', $video_ext));` with `$video_ext = ['mp4',
     * 'm4v']`, and `pwg_set_session_var('show_metadata', true);` (the
     * picture page's EXIF/IPTC metadata panel starts expanded by
     * default, matching `ExtensionContext::setShowMetadataEnabled()`'s
     * own docblock -- P61-C built this method specifically for this
     * theme to call here).
     */
    #[Override]
    public function boot(ExtensionContext $context): void
    {
        $this->context = $context;

        $config = $context->config();
        $config->fileExtensions = [
            ...$config->fileExtensions,
            ...self::VIDEO_EXTENSIONS,
            ...array_map(strtoupper(...), self::VIDEO_EXTENSIONS),
        ];

        $context->setShowMetadataEnabled(true);
    }

    #[Override]
    public function install(): void {}

    /**
     * Real, always-normalized persist on activate -- same reasoning as
     * `modus`'s own `activate()` (P29.6): backfills any field a newer
     * version of this port might add, drops any stale/unknown key, while
     * keeping every already-valid field's own current value
     * (`BootstrapDarkroomThemeSettings::fromArray()` already does this
     * per-field normalization).
     */
    #[Override]
    public function activate(): void
    {
        $context = $this->requireContext();
        $context->setSetting(self::SETTINGS_KEY, $this->currentSettings()->toArray());
    }

    #[Override]
    public function deactivate(): void {}

    /**
     * Deletes both real persisted pieces of this theme's own state: the
     * settings blob (`ExtensionContext::deleteSetting()`) and the
     * separate `custom_css` file legacy's own `Config::TYPE_FILE`
     * handling wrote under the site's local directory -- legacy itself
     * never cleaned this up (no `admin/maintain.inc.php` existed for
     * this theme at all), but leaving an orphaned file behind on a real
     * uninstall is worth fixing here, not carrying the gap forward.
     */
    #[Override]
    public function uninstall(): void
    {
        $context = $this->requireContext();
        $context->deleteSetting(self::SETTINGS_KEY);
        $this->deleteCustomCssFile();
    }

    #[Override]
    public function update(string $oldVersion, string $newVersion): void {}

    /**
     * @return array<class-string, Closure|list<Closure>>
     */
    #[Override]
    public function subscribedEvents(): array
    {
        return [
            FormatExifData::class => $this->onFormatExifData(...),
            RenderElementContent::class => $this->onRenderElementContent(...),
            GetPageAssets::class => $this->onGetPageAssets(...),
        ];
    }

    /**
     * Read-only observer: captures the picture page's own current image
     * for `onGetPageAssets()` to build absolute share URLs from --
     * `$event->content` (the mutable field other, real handlers populate)
     * is never touched here.
     */
    public function onRenderElementContent(RenderElementContent $event): RenderElementContent
    {
        $this->currentPicture = $event->currentPicture;

        return $event;
    }

    /**
     * Carries this theme's own social-share settings into `picture.latte`
     * via the real, established `assignContext()` pattern (see
     * `BootstrapDarkroomSocialSharingPageContext`'s own docblock) --
     * `PictureView` is a core class this theme can't add properties to,
     * and `GetPageAssets` is the safe, already-proven hook for this
     * (fires once per page, after `CurrentTemplate` is set, same timing
     * `modus`'s own `onGetPageAssets()` uses for its page-banner
     * visibility flag).
     */
    public function onGetPageAssets(GetPageAssets $event): GetPageAssets
    {
        $settings = $this->currentSettings();
        [$pictureUrl, $largeImageUrl] = $this->buildAbsoluteShareUrls();

        $context = $this->requireContext();
        $context->template()->assignContext(new BootstrapDarkroomSocialSharingPageContext(
            enabled: $settings->socialEnabled,
            buttons: $settings->socialButtons,
            twitter: $settings->socialTwitter,
            facebook: $settings->socialFacebook,
            pinterest: $settings->socialPinterest,
            vk: $settings->socialVk,
            pictureUrl: $pictureUrl,
            largeImageUrl: $largeImageUrl,
        ));
        $carouselItems = $this->buildCarouselItems();
        $context->template()->assignContext(new BootstrapDarkroomCarouselPageContext(
            items: $carouselItems,
            photoswipeEnabled: $settings->photoswipeEnabled,
            thumbnailLinkTo: $settings->thumbnailLinkTo,
            photoswipeIntervalMs: $settings->photoswipeInterval,
        ));

        if ($carouselItems !== [] && $settings->photoswipeEnabled) {
            $event->assets[] = AssetContribution::css(
                'themes/default/css/components/photoswipe.css',
                id: 'darkroom-photoswipe-css',
                version: '17.0.0',
            );
            $event->assets[] = AssetContribution::script(
                'darkroom-gallery',
                'themes/bootstrap_darkroom/dist/gallery.js',
                loadMode: LoadMode::Footer,
                version: '17.0.0',
            );
        }

        $context->template()->assignContext(new BootstrapDarkroomViewModePageContext(
            viewMode: $context->cookies()->get('view') === 'list' ? 'list' : 'grid',
            thumbnailNbImages: $settings->thumbnailNbImages,
            thumbnailCaption: $settings->thumbnailCaption,
        ));
        $context->template()->assignContext(new BootstrapDarkroomDisplayPageContext(
            catDescriptions: $settings->catDescriptions,
            catNbImages: $settings->catNbImages,
            thumbnailDesc: $settings->thumbnailDesc,
            thumbnailCatDesc: $settings->thumbnailCatDesc,
        ));
        $context->template()->assignContext(new BootstrapDarkroomPageHeaderPageContext(
            style: $settings->pageHeaderStyle,
            image: $settings->pageHeaderImage,
        ));
        $context->template()->assignContext(new BootstrapDarkroomLogoPageContext(
            enabled: $settings->logoImageEnabled,
            path: $settings->logoImagePath,
            galleryTitle: $context->config()->galleryTitle,
            homeUrl: $context->url()->getGalleryHomeUrl(),
        ));
        $this->addCustomCssAsset($event);
        // Real legacy `caps.ts`-style cookie-path passthrough (see
        // `modus`'s own `Theme.php`, `new CookieService()->cookiePath()`)
        // -- `js/view-toggle.ts` needs this to write the SAME cookie path
        // the server reads back on the next page load. Contributed
        // unconditionally, same real "no per-View asset hook reachable"
        // compromise `modus` already accepts for its own caps/banner
        // scripts -- the toggle buttons themselves only ever render on
        // index.latte, and this script no-ops when they aren't present.
        $context->template()->exposeData('darkroom_view_cookie_path', (new CookieService())->cookiePath());
        $event->assets[] = AssetContribution::script(
            'darkroom-view-toggle',
            'themes/bootstrap_darkroom/dist/view-toggle.js',
            loadMode: LoadMode::Footer,
            version: '17.0.0',
        );

        return $event;
    }

    /**
     * Real port of legacy `getAllThumbnailsInCategory()`
     * (`include/themecontroller.php:169-254`, hooked on `loc_end_picture`/
     * `loc_end_index`) -- this phase only wires the picture page (the
     * carousel's own real caller today; `index.latte`'s thumbnails grid
     * has no filmstrip). `SectionContext::$items` is the modern
     * equivalent of legacy's `$page['items']` (both: the ordered id list
     * of every image in the current browsing context) --
     * `ImageReadFacade::findByIdsOrdered()` (P61-B) fetches them back in
     * that exact order.
     *
     * @return list<BootstrapDarkroomCarouselItem>
     */
    private function buildCarouselItems(): array
    {
        if ($this->currentPicture === null) {
            return [];
        }

        $context = $this->requireContext();
        $section = $context->currentSection();
        if ($section === null) {
            return [];
        }
        $items = $section->items;
        if ($items === [] || count($items) > BootstrapDarkroomCarouselPageContext::MAX_ITEMS) {
            return [];
        }

        $images = $context->images()->findByIdsOrdered($items);
        $currentImageId = $this->currentPicture->image->id->value;
        $urlService = $context->url();

        $carouselItems = [];
        foreach ($images as $image) {
            $srcImage = $this->srcImageFor($image);
            $squareUrl = DerivativeImage::getOne(ImageStdParams::SQUARE, $srcImage)?->getUrl();
            if ($squareUrl === null) {
                continue;
            }
            $pathExt = strtolower(pathinfo($image->path, PATHINFO_EXTENSION));
            $isVideo = in_array($pathExt, self::VIDEO_EXTENSIONS, true);

            $carouselItems[] = new BootstrapDarkroomCarouselItem(
                imageId: $image->id->value,
                pictureUrl: $urlService->duplicatePictureUrl([
                    'image_id' => $image->id->value,
                    'image_file' => $image->file,
                ], ['start']),
                squareUrl: $squareUrl,
                name: $image->name ?? $image->file,
                description: $image->comment ?? '',
                isActive: $image->id->value === $currentImageId,
                isVideo: $isVideo,
                video: $isVideo && $image->width !== null && $image->height !== null
                    ? new BootstrapDarkroomImageVariant(
                        url: $urlService->getRootUrl() . $image->path,
                        width: $image->width,
                        height: $image->height,
                    )
                    : null,
                medium: $this->variantFor($srcImage, ImageStdParams::MEDIUM),
                large: $this->variantFor($srcImage, ImageStdParams::LARGE),
                xlarge: $this->variantFor($srcImage, ImageStdParams::XLARGE),
            );
        }

        return $carouselItems;
    }

    private function srcImageFor(Image $image): SrcImage
    {
        return new SrcImage(new SrcImageInfo(
            id: $image->id->value,
            path: $image->path,
            representativeExt: $image->representativeExt,
            width: $image->width,
            height: $image->height,
            rotation: $image->rotation,
        ));
    }

    private function variantFor(SrcImage $srcImage, string $type): ?BootstrapDarkroomImageVariant
    {
        $derivative = DerivativeImage::getOne($type, $srcImage);
        $size = $derivative?->getSize();
        if ($derivative === null || $size === null) {
            return null;
        }

        return new BootstrapDarkroomImageVariant(
            url: $derivative->getUrl(),
            width: (int) $size->width,
            height: (int) $size->height,
        );
    }

    /**
     * `UrlServiceInterface::makePictureUrl()`/derivative `getUrl()` both
     * build page-relative URLs by default (`getRootUrl()`, a `../`-chain
     * prefix) -- wrong for a link opened on an external site. Toggling
     * `setMakeFullUrl()` first is the same real, established pattern
     * `FeedController` already uses for this exact problem (an absolute
     * picture URL needed outside this install).
     *
     * @return array{0: ?string, 1: ?string}
     */
    private function buildAbsoluteShareUrls(): array
    {
        if ($this->currentPicture === null) {
            return [null, null];
        }

        $urlService = $this->requireContext()->url();
        $urlService->setMakeFullUrl();
        try {
            $pictureUrl = $urlService->makePictureUrl([
                'image_id' => $this->currentPicture->image->id->value,
                'image_file' => $this->currentPicture->image->file,
            ]);
            $largeImageDerivative = $this->currentPicture->derivatives[ImageStdParams::LARGE] ?? null;
            $largeImageUrl = $largeImageDerivative?->getUrl();
        } finally {
            $urlService->unsetMakeFullUrl();
        }

        return [$pictureUrl, $largeImageUrl];
    }

    /**
     * Real legacy `exifReplacements()` port: a configurable table of
     * per-EXIF-tag string replacements. Safe to register from this
     * skeleton phase onward, ahead of Phase 3's real settings page --
     * `ExtensionContext::getSetting()`'s own `$default` param makes an
     * unset setting a true no-op (`$replacements` empty, loop never
     * runs), not a placeholder needing a later rewrite.
     */
    public function onFormatExifData(FormatExifData $event): FormatExifData
    {
        if ($event->exif === null) {
            return $event;
        }

        $replacements = $this->requireContext()
            ->getSetting('bootstrap_darkroom_ps_exif_replacements', []);
        if (! is_array($replacements)) {
            return $event;
        }

        $exif = $event->exif;
        foreach ($replacements as $tag => $replacement) {
            if (! is_string($tag) || ! is_array($replacement) || ! array_key_exists($tag, $exif) || ! is_string($exif[$tag])) {
                continue;
            }
            if (! isset($replacement[0], $replacement[1]) || ! is_string($replacement[0]) || ! is_string($replacement[1])) {
                continue;
            }
            $exif[$tag] = str_replace($replacement[0], $replacement[1], $exif[$tag]);
        }
        $event->exif = $exif;

        return $event;
    }

    /**
     * Real legacy `admin/admin.inc.php` port: exactly 2 tabs
     * (`settings`/`about`), a real CSRF check on POST (legacy had
     * none), and `custom_css`'s own separate-file persistence alongside
     * the main settings blob.
     */
    #[Override]
    public function handleSettingsRequest(ServerRequestInterface $request): View
    {
        $context = $this->requireContext();
        $tabRequest = DarkroomSettingsTabRequest::fromArray($request->getQueryParams());
        $saveSuccess = false;

        if ($tabRequest->tab === 'settings' && $request->getMethod() === 'POST') {
            $context->checkCsrfOrFail();
            $body = $request->getParsedBody();
            $post = is_array($body) ? $body : [];
            $settings = BootstrapDarkroomThemeSettings::fromPost($post);
            $context->setSetting(self::SETTINGS_KEY, $settings->toArray());
            $this->saveCustomCssFile($post);
            $saveSuccess = true;
        }

        return match ($tabRequest->tab) {
            'about' => new BootstrapDarkroomAboutView(),
            default => new BootstrapDarkroomSettingsView(
                settings: $this->currentSettings(),
                customCss: $this->readCustomCssFile(),
                csrfToken: $context->csrfToken(),
                saveSuccess: $saveSuccess,
            ),
        };
    }

    private function currentSettings(): BootstrapDarkroomThemeSettings
    {
        $value = $this->requireContext()
            ->getSetting(self::SETTINGS_KEY);

        return BootstrapDarkroomThemeSettings::fromArray(is_array($value) ? $value : []);
    }

    /**
     * Real modern equivalent of legacy `Config::TYPE_FILE`'s
     * `loadFile()` -- a missing file (never saved, or already emptied)
     * reads back as an empty string, matching `Config::__get()`'s own
     * `null` treated as "no custom CSS" by every real caller.
     */
    private function readCustomCssFile(): string
    {
        $path = $this->customCssFilePath();

        return is_file($path) ? (string) file_get_contents($path) : '';
    }

    /**
     * Real modern equivalent of legacy `Config::saveFile()`: an empty
     * submission deletes the file entirely rather than writing an empty
     * one, matching that method's own `if (empty($content) &&
     * file_exists($file)) { unlink($file); }` branch exactly.
     *
     * @param array<array-key, mixed> $post
     */
    private function saveCustomCssFile(array $post): void
    {
        $customCssRaw = $post['custom_css'] ?? null;
        $customCss = is_string($customCssRaw) ? trim($customCssRaw) : '';
        $path = $this->customCssFilePath();

        if ($customCss === '') {
            if (is_file($path)) {
                unlink($path);
            }

            return;
        }

        $dir = dirname($path);
        if (! is_dir($dir)) {
            mkdir($dir, 0o755, true);
        }
        file_put_contents($path, $customCssRaw);
    }

    private function deleteCustomCssFile(): void
    {
        $path = $this->customCssFilePath();
        if (is_file($path)) {
            unlink($path);
        }
    }

    /**
     * Real legacy `header.tpl`: `{if file_exists("local/bootstrap_darkroom/custom.css")}
     * {combine_css path="local/bootstrap_darkroom/custom.css" order=10000}{/if}`
     * -- found unwired entirely during the P61 closing audit:
     * `readCustomCssFile()`/`saveCustomCssFile()` already gave the admin
     * settings page a real read/write round-trip onto this file, but
     * nothing ever contributed it to an actual page, so saved custom CSS
     * never took visible effect.
     *
     * **Not** a real static-file `AssetContribution::css()` target
     * (a `local/`-relative path, matching legacy's own) -- found live,
     * a genuine 404: `local/` is deliberately never web-reachable in
     * this fork's own architecture (`docker/Caddyfile`'s own real
     * `@deniedRelocated` block, mirrored by `public/.htaccess`'s
     * equivalent rule; `Template::localCssRules()`'s own, differently-
     * located per-theme override file, `local/css/{theme}-rules.css`,
     * has the exact same real gap -- confirmed by its own tests only
     * ever asserting the registered path string, never a real HTTP
     * fetch -- out of scope to fix here, this theme's own feature only).
     * `AssetContribution::inlineCss()` (added this same audit, a real,
     * narrow, additive core capability -- the file's own *content* is
     * always readable server-side regardless of whether `local/` itself
     * is ever web-reachable) is the real fix: read once per page,
     * emitted as a literal `<style>` block. `order: 10000` matches
     * legacy's own value exactly (loads after every other stylesheet,
     * including this theme's own `theme.css`).
     */
    private function addCustomCssAsset(GetPageAssets $event): void
    {
        $path = $this->customCssFilePath();
        if (! is_file($path)) {
            return;
        }

        $css = file_get_contents($path);
        if ($css === false || $css === '') {
            return;
        }

        $event->assets[] = AssetContribution::inlineCss(
            $css,
            id: 'darkroom-custom-css',
            order: 10000,
        );
    }

    /**
     * `$context->paths()->siteLocal` is the real modern equivalent of
     * legacy's `PWG_LOCAL_DIR` constant (see `ExtensionContext::
     * paths()`'s own docblock, P61-D) -- same relative path legacy's own
     * `Config::initFiles()` used (`PWG_LOCAL_DIR .
     * 'bootstrap_darkroom/custom.css'`).
     */
    private function customCssFilePath(): string
    {
        return $this->requireContext()
            ->paths()
            ->siteLocal . 'bootstrap_darkroom/custom.css';
    }

    private function requireContext(): ExtensionContext
    {
        $context = $this->context;
        assert($context !== null, 'Theme::boot() must run before this method -- every real caller (ThemeRegistry) guarantees this.');

        return $context;
    }
}
