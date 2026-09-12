<?php

declare(strict_types=1);

namespace Piwigo\Theme\Modus;

use Closure;
use Override;
use Piwigo\Asset\AssetContribution;
use Piwigo\Asset\Event\GetPageAssets;
use Piwigo\Asset\LoadMode;
use Piwigo\Auth\CookieService;
use Piwigo\Category\Event\IndexCategoryThumbnailsRendered;
use Piwigo\Category\Event\IndexThumbnailsRendered;
use Piwigo\Controller\Event\RenderElementContent;
use Piwigo\Core\StringHelper;
use Piwigo\Core\View;
use Piwigo\Image\DerivativeImage;
use Piwigo\Image\DerivativeParams;
use Piwigo\Image\Event\GetIndexDerivativeParams;
use Piwigo\Image\ImageRect;
use Piwigo\Image\ImageStdParams;
use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;
use Piwigo\PluginConfig\SettingsPageInterface;
use Piwigo\Template\Event\GetColorscheme;
use Psr\Http\Message\ServerRequestInterface;

/**
 * `ExtensionInterface`/`SettingsPageInterface` implementation for the
 * `modus` theme port (piwigo17-rewrite's P29.6).
 *
 * `activate()`/`uninstall()`/`handleSettingsRequest()` all read
 * `$context` populated by `boot()` -- safe because every real caller
 * (`ThemeRegistry::install()`/`activate()`/`uninstall()`,
 * `bootForSettingsPage()`) unconditionally calls `boot()` on this exact
 * instance immediately before invoking the lifecycle hook or dispatching
 * the settings request (see that class's own docblocks,
 * piwigo17-rewrite).
 */
final class Theme implements ExtensionInterface, SettingsPageInterface
{
    private ?ExtensionContext $context = null;

    /**
     * Real legacy `themeconf.inc.php` boot-time cookie-to-session
     * promotion (P29.6 Phase 8 groundwork): a device-capability probe
     * (`[dpr, viewport width, viewport height]`, written client-side --
     * see `js/caps.ts`) that `onGetIndexDerivativeParams()`/the category-
     * listing crop math (item 38) both read via `$context->session()`.
     * `boot()` runs on every request the theme is active for (matching
     * legacy's own `themeconf.inc.php` inclusion timing), and neither
     * `cookies()` nor `session()` has `template()`'s "not safe before
     * `CurrentTemplate::set()`" restriction -- both are plain superglobal
     * facades.
     */
    #[Override]
    public function boot(ExtensionContext $context): void
    {
        $this->context = $context;

        $caps = $context->cookies()
            ->get('caps');
        if ($caps !== null) {
            $context->cookies()
                ->remove('caps');
            $parts = explode('x', $caps);
            if (count($parts) === 3 && is_numeric($parts[0]) && is_numeric($parts[1]) && is_numeric($parts[2])) {
                $context->session()
                    ->set('caps', [(float) $parts[0], (int) $parts[1], (int) $parts[2]]);
            }
        }
    }

    #[Override]
    public function install(): void {}

    /**
     * Real `'modus_theme'` config blob (legacy's own `$conf
     * ['modus_theme']` key, `ExtensionContext::getSetting()`'s own
     * docblock) is always re-normalized and re-persisted -- matches
     * `admin/maintain.inc.php`'s own real `theme_activate()`
     * (`array_merge($default_conf, $my_conf)` then
     * `array_intersect_key($my_conf, $default_conf)`, unconditionally
     * written back on every activation, not just when unset), which
     * backfills any field a newer version might add and drops any
     * stale/unknown key, while still keeping every already-valid field's
     * own current value (`ModusThemeSettings::fromArray()` already does
     * exactly this same fallback-per-field normalization).
     */
    #[Override]
    public function activate(): void
    {
        $this->requireContext()
            ->setSetting('modus_theme', $this->currentSettings()->toArray());
    }

    #[Override]
    public function deactivate(): void {}

    #[Override]
    public function uninstall(): void
    {
        $this->requireContext()
            ->deleteSetting('modus_theme');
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
            GetColorscheme::class => $this->onGetColorscheme(...),
            GetPageAssets::class => $this->onGetPageAssets(...),
            RenderElementContent::class => $this->onRenderElementContent(...),
            GetIndexDerivativeParams::class => $this->onGetIndexDerivativeParams(...),
            IndexCategoryThumbnailsRendered::class => $this->onIndexCategoryThumbnailsRendered(...),
            IndexThumbnailsRendered::class => $this->onIndexThumbnailsRendered(...),
        ];
    }

    /**
     * `menuh.js` (Phase 7) wires up the horizontal-menu's mobile
     * switcher/dropdown toggles on every page modus renders -- unlike
     * `ModusSettingsView::pageAssets()`, this isn't scoped to one View,
     * so it's contributed via the theme-wide `GetPageAssets` event
     * instead (dispatched once per page by `Template::
     * dispatchPageAssetsOnce()`, only for whichever theme is currently
     * active).
     *
     * Also the safe place to assign `$MODUS_DISPLAY_PAGE_BANNER` (see
     * `ModusPageBannerVisibilityPageContext`'s own docblock) -- real bug
     * caught by `composer test:ported-extensions`, not just reasoned
     * about: `GetColorscheme` (this class's *other* subscribed event)
     * fires from inside `Template`'s own constructor
     * (`RequestBootstrap::finalize()` calls `new Template(...)` *before*
     * `CurrentTemplate::set($template)`), so `ExtensionContext::
     * template()` throws from an `onGetColorscheme()` handler in the
     * real pipeline, not only in a test that dispatches the event
     * directly. `GetPageAssets` is dispatched from `Renderer::render()`,
     * well after `CurrentTemplate` is set, so `template()` is genuinely
     * safe to call from here.
     */
    public function onGetPageAssets(GetPageAssets $event): GetPageAssets
    {
        // Real bug found by P29.6 item 44's own live verification: every
        // skins/<id>.css file (Phase 5) sets this skin's --modus-* custom
        // properties inside its own `@layer theme-skin` block, but nothing
        // ever contributed it as a page asset -- unlike theme.css itself
        // (ThemeBaseAssets.php's own core-side, per-theme-convention
        // AssetContribution::css() call), a *skin's* stylesheet is
        // per-setting, not per-theme, so only this theme's own event
        // handler can know which one to load.
        $event->assets[] = AssetContribution::css(
            'themes/modus/skins/' . $this->currentSkin()->id . '.css',
            version: '17.0.0',
        );
        $event->assets[] = AssetContribution::script(
            'modus-menuh',
            'themes/modus/dist/menuh.js',
            loadMode: LoadMode::Footer,
            version: '17.0.0',
        );
        // Legacy only ever loads modus.async.js on the 2 pages whose
        // markup it patches in (index.tpl's categoryActions, picture.tpl's
        // actionButtons) -- there's no per-View asset hook this theme can
        // reach for core's own IndexView/PictureView, so this loads on
        // every page instead; modus-async.ts itself no-ops when neither
        // switcher element exists, so this is a deliberate, harmless
        // simplification, not a behavior change.
        $event->assets[] = AssetContribution::script(
            'modus-async',
            'themes/modus/dist/modus-async.js',
            loadMode: LoadMode::Footer,
            version: '17.0.0',
        );
        $context = $this->requireContext();
        $context->template()
            ->assignContext(new ModusPageBannerVisibilityPageContext($this->currentSettings()->displayPageBanner));

        // Real legacy modus_on_end_index()'s own inline cookie-writer
        // script, unconditional here for the same reason modus-menuh/
        // modus-async are (no per-View, index-only asset hook this theme
        // can reach) -- caps.ts itself only ever writes the cookie when
        // the session doesn't already have a value, via the page-data flag
        // set below.
        $event->assets[] = AssetContribution::script(
            'modus-caps',
            'themes/modus/dist/caps.js',
            loadMode: LoadMode::Footer,
            version: '17.0.0',
        );
        $context->template()
            ->exposeData('modus_caps_needed', $context->session()->get('caps') === null);
        $context->template()
            ->exposeData('modus_caps_cookie_path', new CookieService()->cookiePath());

        // Real legacy modus_thumbs()'s own scriptLoader->add() call --
        // conditional here (unlike menuh/modus-async above) since it's
        // real per-page state, not a static per-theme decision.
        // isMasonryModeActive() recomputes that state independently
        // rather than reading a flag set by onIndexThumbnailsRendered()
        // -- see that helper's own docblock for the real event-ordering
        // bug this replaced.
        if ($this->isMasonryModeActive($context)) {
            $event->assets[] = AssetContribution::script(
                'modus-thumb-arrange',
                'themes/modus/dist/thumb-arrange.js',
                loadMode: LoadMode::Footer,
                version: '17.0.0',
            );
        }

        return $event;
    }

    /**
     * Overrides the static `theme.json` fallback with the currently-
     * selected skin's own real `colorscheme` bucket, so
     * `standard_pages`/admin-batch-manager pick the CSS variant that
     * actually matches the active skin.
     */
    public function onGetColorscheme(GetColorscheme $event): GetColorscheme
    {
        $event->colorscheme = $this->currentSkin()
            ->colorscheme;

        return $event;
    }

    /**
     * Real legacy `modus_get_index_photo_derivative_params()` port
     * (P29.6 Phase 8 groundwork) -- wires the settings page's own
     * `indexPhotoDeriv`/`indexPhotoDerivHdpi` fields (already saved,
     * never previously read by anything) to the index thumbnail grid's
     * real derivative size, switching to the HDPI variant once `boot()`'s
     * own `caps` promotion reports a large and/or high-DPR viewport.
     * Never overrides a visitor's own explicit "Photo sizes" session
     * choice (`coreIndexDeriv()`), matching legacy's own
     * `pwg_get_session_var('index_deriv')===null` guard.
     */
    public function onGetIndexDerivativeParams(GetIndexDerivativeParams $event): GetIndexDerivativeParams
    {
        $event->params = $this->resolveIndexDerivativeParams($this->requireContext(), $event->params);

        return $event;
    }

    /**
     * Shared by `onGetIndexDerivativeParams()` and
     * `onIndexThumbnailsRendered()` -- both need the *real* effective
     * index derivative type, but `Category\CategoryDefaultRenderer::
     * render()` dispatches `IndexThumbnailsRendered` *before*
     * `GetIndexDerivativeParams` (confirmed by reading that method
     * directly), so `onIndexThumbnailsRendered()` cannot simply read the
     * other handler's own result off the event -- it has to independently
     * recompute the same real value from the same settings/session state,
     * which is exactly as correct within one request (neither changes
     * mid-request).
     */
    private function resolveIndexDerivativeParams(ExtensionContext $context, DerivativeParams $default): DerivativeParams
    {
        if ($context->coreIndexDeriv() !== null) {
            return $default;
        }

        $settings = $this->currentSettings();
        $type = $settings->indexPhotoDeriv;

        $caps = $context->session()
            ->get('caps');
        if (is_array($caps) && isset($caps[0], $caps[1]) && is_numeric($caps[0]) && is_numeric($caps[1])
            // iPad 3 always reports clientWidth 768 regardless of orientation.
            && (((float) $caps[0] >= 2 && (int) $caps[1] >= 768) || (float) $caps[0] >= 3)) {
            $type = $settings->indexPhotoDerivHdpi;
        }

        return $context->imageStdParams()
            ->getByType($type);
    }

    /**
     * Shared by `onGetPageAssets()` and `onIndexThumbnailsRendered()` --
     * real bug found by P29.6 item 44's own live verification: a stateful
     * `$masonryThumbGridActive` flag set by `onIndexThumbnailsRendered()`
     * and read by `onGetPageAssets()` assumed `GetPageAssets` always
     * dispatches *after* `IndexThumbnailsRendered` within one request.
     * False in practice -- `GetPageAssets` is one-shot per `Template`
     * instance (`Template::dispatchPageAssetsOnce()`) and fires from the
     * *first* `Renderer::render()` call of the whole request, which is
     * the menubar's own block rendering, well before
     * `GalleryController`'s body-content phase ever reaches
     * `CategoryDefaultRenderer::render()`'s `IndexThumbnailsRendered`
     * dispatch -- so the flag was still `false` every time
     * `onGetPageAssets()` actually read it, and `thumb-arrange.js` never
     * loaded on any real page. Recomputing this independently here (same
     * "correct within one request" reasoning as
     * `resolveIndexDerivativeParams()`'s own docblock above) removes the
     * dependency on event-dispatch order entirely.
     */
    private function isMasonryModeActive(ExtensionContext $context): bool
    {
        $derivativeParams = $this->resolveIndexDerivativeParams($context, $context->imageStdParams()->getByType(ImageStdParams::THUMB));

        return $derivativeParams->maxWidth() / $derivativeParams->maxHeight() > 1.5
            || ($derivativeParams->maxHeight() < 400 && (float) $derivativeParams->sizing->max_crop === 0.0);
    }

    /**
     * Real legacy `modus_index_category_thumbnails()` port (P29.6 Phase
     * 8, item 38): when the settings page's own `albumThumbSize` is set,
     * every category's representative crops to a fixed `wh x wh` square
     * around its own center of interest (landscape/square sources reuse
     * an existing standard derivative type at exactly that height when
     * one is defined and large enough, matching legacy's own
     * `$alt_params` search -- otherwise falls back to a custom square
     * derivative, centered rather than COI-cropped, exactly as legacy
     * does for the fallback case too). `mainpage_categories.latte`'s own
     * override reads the computed per-category URL/style off the ambient
     * `ModusAlbumThumbsPageContext` this assigns -- `CategoryThumbnail`
     * has no field for theme-specific crop data (P29.6's own new `$coi`
     * field is the one piece that *did* need adding, see its own
     * docblock).
     */
    public function onIndexCategoryThumbnailsRendered(IndexCategoryThumbnailsRendered $event): IndexCategoryThumbnailsRendered
    {
        $context = $this->requireContext();
        $wh = $this->currentSettings()->albumThumbSize;

        if ($wh === null) {
            $context->template()
                ->assignContext(new ModusAlbumThumbsPageContext(null));

            return $event;
        }

        $imageStdParams = $context->imageStdParams();
        $config = $context->config();
        $defParams = $imageStdParams->getCustom($wh, $wh, 1, $wh, $wh);

        $altParams = null;
        foreach ($imageStdParams->getDefinedTypeMap() as $params) {
            if ($params->maxHeight() === $wh) {
                $altParams = $params;
            }
        }

        $illustrations = [];
        foreach ($event->tplThumbnailsVar as $thumbnail) {
            if ($thumbnail->representative === null) {
                continue;
            }
            $srcImage = $thumbnail->representative;
            $srcSize = $srcImage->getSize();
            if ($srcSize === null) {
                continue;
            }

            $left = 0.0;
            $top = 0.0;
            $derivative = null;

            if ($altParams !== null && $srcSize->width >= $srcSize->height) {
                $dsize = $altParams->computeFinalSize($srcSize);
                if ($dsize->width >= $wh && $dsize->height >= $wh) {
                    $derivative = new DerivativeImage($altParams, $srcImage, $config);
                    $rect = new ImageRect($dsize);
                    $rect->cropH((int) ($dsize->width - $wh), $thumbnail->coi);
                    $rect->cropV((int) ($dsize->height - $wh), $thumbnail->coi);
                    $left = -$rect->l;
                    $top = -$rect->t;
                }
            }

            if ($derivative === null) {
                $derivative = new DerivativeImage($defParams, $srcImage, $config);
                $dsize = $derivative->getSize();
                if ($dsize !== null) {
                    $left = ($wh - $dsize->width) / 2;
                    $top = ($wh - $dsize->height) / 2;
                }
            }

            $styles = [];
            if ($left < -1 || $left > 1) {
                $styles[] = 'left:' . (100 * $left / $wh) . '%';
            }
            if ($top < -1 || $top > 1) {
                $styles[] = 'top:' . $top . 'px';
            }

            $illustrations[$thumbnail->id] = [
                'url' => $derivative->getUrl(),
                'style' => implode(';', $styles),
            ];
        }

        $context->template()
            ->assignContext(new ModusAlbumThumbsPageContext($wh, $illustrations));

        return $event;
    }

    /**
     * Real legacy `modus_thumbs()` port (P29.6 Phase 8, item 37): the
     * masonry photo grid activates on the exact same heuristic legacy's
     * own `thumbnails.tpl` gates `{modus_thumbs}` on -- a wide (>1.5:1) or
     * small-and-uncropped effective index derivative type -- computed via
     * `resolveIndexDerivativeParams()` since this event fires *before*
     * `GetIndexDerivativeParams` (see that method's own docblock).
     *
     * Each thumbnail picks the smallest of up to 3 candidate derivative
     * types (the effective one plus up to 2 larger same-crop-mode standard
     * types) that reaches the target row height, then either centers it
     * vertically (undersized) or rescales it down to exactly the row
     * height (oversized) -- real legacy per-item sizing, unchanged.
     * `thumbnails.latte`'s own override renders the `<li>`/`<img>` markup
     * and loads `thumb-arrange.ts` (item 36), which reflows these
     * server-computed sizes into real justified rows client-side.
     */
    public function onIndexThumbnailsRendered(IndexThumbnailsRendered $event): IndexThumbnailsRendered
    {
        $context = $this->requireContext();
        $config = $context->config();
        $imageStdParams = $context->imageStdParams();

        $derivativeParams = $this->resolveIndexDerivativeParams($context, $imageStdParams->getByType(ImageStdParams::THUMB));

        if (! $this->isMasonryModeActive($context)) {
            $context->template()
                ->assignContext(new ModusThumbGridPageContext(masonry: false));

            return $event;
        }

        $rowHeight = $derivativeParams->maxHeight();
        $containerMargin = 5;
        switch ($context->device()) {
            case 'mobile':
                $horizontalMargin = (int) floor(0.01 * $rowHeight);
                $containerMargin = 0;
                break;
            case 'tablet':
                $horizontalMargin = (int) floor(0.015 * $rowHeight);
                break;
            default:
                $horizontalMargin = (int) floor(0.02 * $rowHeight);
        }
        $verticalMargin = $horizontalMargin + 1;

        $candidates = [$derivativeParams];
        foreach ($imageStdParams->getDefinedTypeMap() as $params) {
            if ($params->maxHeight() > $rowHeight && (float) $params->sizing->max_crop === (float) $derivativeParams->sizing->max_crop) {
                $candidates[] = $params;
                if (count($candidates) === 3) {
                    break;
                }
            }
        }

        $items = [];
        foreach ($event->tplThumbnailsVar as $thumbnail) {
            $idx = 0;
            $size = null;
            $derivative = null;
            do {
                $derivative = new DerivativeImage($candidates[$idx], $thumbnail->srcImage, $config);
                $size = $derivative->getSize();
                $idx++;
            } while ($size !== null && $size->height < $rowHeight - 2 && $idx < count($candidates));

            if ($size === null) {
                continue;
            }

            $styleTop = null;
            if ($size->height < $rowHeight) {
                $styleTop = (int) floor(($rowHeight - $size->height) / 2);
            } elseif ($size->height > $rowHeight) {
                $scaled = $derivative->getScaledSize(9999, $rowHeight);
                if ($scaled !== null) {
                    $size = $scaled;
                }
            }

            $items[] = new ModusMasonryThumbItem(
                id: $thumbnail->id,
                linkUrl: $thumbnail->url,
                imageUrl: $derivative->getUrl(),
                imgWidth: (int) $size->width,
                imgHeight: (int) $size->height,
                styleTop: $styleTop,
                name: $thumbnail->name,
                recentTitle: $thumbnail->iconTs?->title,
            );
        }

        $context->template()
            ->assignContext(new ModusThumbGridPageContext(
                masonry: true,
                items: $items,
                rowHeight: $rowHeight,
                horizontalMargin: $horizontalMargin,
                verticalMargin: $verticalMargin,
                containerMargin: $containerMargin,
                doOver: $context->device() === 'desktop',
            ));

        // Real legacy `rvgtProcessor=new RVGThumbs({hMargin:...,
        // rowHeight:...})` options -- thumb-arrange.ts (item 36) reads
        // these via page data, the same mechanism photo-autosize.ts (item
        // 35) already uses. Whether the script actually runs is decided
        // independently by onGetPageAssets()'s own isMasonryModeActive()
        // call, not by anything set here (see that helper's docblock).
        $context->template()
            ->exposeData('modus_thumb_grid_h_margin', $horizontalMargin);
        $context->template()
            ->exposeData('modus_thumb_grid_row_height', $rowHeight);

        return $event;
    }

    /**
     * Real legacy `modus_picture_content()` port (P29.6 Phase 6, item 31):
     * replaces core's own picture-page `<img>` rendering with the RVAS
     * (responsive viewport auto-size) bootstrap `photo-autosize.ts`
     * (Phase 7, item 35) reads off `ModusPictureContentAsizeView::
     * exposedPageData()`. Registered via `subscribedEvents()` -- wired
     * onto the dispatcher during `ThemeRegistry::bootCurrent()`, well
     * before `PictureController::__invoke()` registers its own
     * `defaultPictureContent()` handler inline mid-request -- so this
     * always runs first (both at the same default priority 50; Symfony's
     * dispatcher preserves insertion order for ties) and
     * `defaultPictureContent()`'s own "someone hooked us, skip" guard
     * (`$event->content` already non-empty) means it never actually runs.
     *
     * The `caps` cookie/session fallback legacy's own `$available_size`
     * computation falls back to when the `phavsz` cookie isn't set yet
     * (`themeconf.inc.php`'s own boot-time cookie-to-session promotion) is
     * deliberately not ported here -- its only real writer is legacy's
     * masonry `thumb.arrange.js` (Phase 8, not yet built in this port).
     * RVAS is fully correct without it: `phavsz` alone drives every
     * subsequent view once `photo-autosize.ts` sets it on its first
     * resize/load, so dropping the fallback only affects the very first
     * picture-page view of a session, before that cookie exists.
     *
     * Also deliberately not ported: legacy's own `rvas_display_size`/
     * `rvas_natural_size` template assigns and its `U_PREFETCH` rewrite for
     * the *next* picture -- neither is ever read by
     * `picture_content_asize.tpl` itself (dead relative to this template),
     * and `U_PREFETCH` is already computed independently by core's own
     * `PictureController::__invoke()` regardless of which
     * `RenderElementContent` handler ran.
     */
    public function onRenderElementContent(RenderElementContent $event): RenderElementContent
    {
        if ($event->content !== '') {// someone hooked us - so we skip
            return $event;
        }

        $context = $this->requireContext();
        $current = $event->currentPicture;

        if (isset($_COOKIE['picture_deriv'])) {
            $cookieDeriv = $_COOKIE['picture_deriv'];
            if (is_string($cookieDeriv) && array_key_exists($cookieDeriv, $context->imageStdParams()->getDefinedTypeMap())) {
                $context->setCorePictureDeriv($cookieDeriv);
            }
            setcookie('picture_deriv', '', [
                'expires' => 0,
                'path' => new CookieService()->cookiePath(),
            ]);
        }

        $definedTypeMap = $context->imageStdParams()->getDefinedTypeMap();
        $derivType = $context->corePictureDeriv() ?? $context->config()->derivativeDefaultSize;

        $uniqueDerivatives = [];
        $added = [];
        foreach ($current->derivatives as $type => $derivative) {
            if ($type === ImageStdParams::SQUARE || $type === ImageStdParams::THUMB) {
                continue;
            }
            if (! array_key_exists($type, $definedTypeMap)) {
                continue;
            }
            $url = $derivative->getUrl();
            if (isset($added[$url])) {
                continue;
            }
            $added[$url] = 1;
            $uniqueDerivatives[$type] = $derivative;
        }

        // phavsz is namespaced ('pwg_ext_modus_phavsz') via
        // ExtensionCookie -- unlike 'picture_deriv' above, this cookie has
        // no core contract to interop with: photo-autosize.ts is both its
        // only writer and only reader.
        $availableSize = null;
        $phavsz = $context->cookies()->get('phavsz');
        if ($phavsz !== null) {
            $parts = explode('x', $phavsz);
            if (count($parts) === 3 && is_numeric($parts[0]) && is_numeric($parts[1]) && is_numeric($parts[2])) {
                $availableSize = [(int) $parts[0], (int) $parts[1], (float) $parts[2]];
            }
        }

        $selectedDerivative = null;
        if ($availableSize !== null) {
            foreach ($uniqueDerivatives as $derivative) {
                $size = $derivative->getSize();
                if ($size === null) {
                    break;
                }
                if ($size->width <= $availableSize[0] and $size->height <= $availableSize[1]) {
                    $selectedDerivative = $derivative;
                } else {
                    if ($availableSize[2] > 1 || $selectedDerivative === null) {
                        $selectedDerivative = $derivative;
                    }
                    break;
                }
            }
        }

        $rvasPending = false;
        if ($selectedDerivative === null) {
            $rvasPending = true;
            $selectedDerivative = $current->derivatives[$derivType];
        }

        $pdfViewerFilesizeThreshold = null;
        if (strtolower(StringHelper::getExtension($current->image->file)) === 'pdf') {
            $pdfViewerFilesizeThreshold = $context->config()->pdfViewerFilesizeThreshold * 1024;
        }

        $view = new ModusPictureContentAsizeView(
            altImg: $current->image->file,
            cookiePath: new CookieService()->cookiePath(),
            pdfViewerFilesizeThreshold: $pdfViewerFilesizeThreshold,
            current: $current,
            selectedDerivative: $selectedDerivative,
            uniqueDerivatives: $uniqueDerivatives,
            rvasPending: $rvasPending,
            rootUrl: $context->url()
                ->getRootUrl(),
            iconDir: $context->template()
                ->themeConf('icon_dir'),
        );

        $event->content = (string) $context->render($view);

        return $event;
    }

    /**
     * `admin/admin.inc.php`'s own real POST-then-render shape: on a
     * real POST, `checkCsrfOrFail()` runs first (legacy had no CSRF
     * check at all -- a real fix, not a faithful port), then the new
     * settings are validated (`ModusThemeSettings::fromPost()`) and
     * persisted before the page re-renders with the now-current values
     * and a save-success message -- matching legacy's own
     * `$template->assign('save_success', ...)` on the same request that
     * saved, not a redirect-then-reload round trip.
     */
    #[Override]
    public function handleSettingsRequest(ServerRequestInterface $request): View
    {
        $context = $this->requireContext();
        $saveSuccess = false;

        if ($request->getMethod() === 'POST') {
            $context->checkCsrfOrFail();
            $body = $request->getParsedBody();
            $settings = ModusThemeSettings::fromPost(is_array($body) ? $body : []);
            $context->setSetting('modus_theme', $settings->toArray());
            $saveSuccess = true;
        } else {
            $settings = $this->currentSettings();
        }

        return new ModusSettingsView(
            skins: SkinCatalog::all(),
            currentSkinId: $settings->skin,
            useSquareThumbs: $settings->albumThumbSize !== null,
            albumThumbSize: $settings->albumThumbSize ?? 250,
            indexPhotoDeriv: $settings->indexPhotoDeriv,
            indexPhotoDerivHdpi: $settings->indexPhotoDerivHdpi,
            availableDerivatives: $this->availableDerivatives(),
            displayPageBanner: $settings->displayPageBanner,
            csrfToken: $context->csrfToken(),
            saveSuccess: $saveSuccess,
        );
    }

    /**
     * @return array<string, string>
     */
    private function availableDerivatives(): array
    {
        $context = $this->requireContext();
        $lang = $context->lang();

        $derivatives = [];
        foreach (array_keys($context->imageStdParams()->getDefinedTypeMap()) as $type) {
            $derivatives[$type] = $lang->t($type);
        }

        return $derivatives;
    }

    private function currentSkin(): Skin
    {
        $settings = $this->currentSettings();

        return SkinCatalog::get($settings->skin) ?? SkinCatalog::defaultSkin();
    }

    private function currentSettings(): ModusThemeSettings
    {
        $value = $this->requireContext()
            ->getSetting('modus_theme');

        return ModusThemeSettings::fromArray(is_array($value) ? $value : []);
    }

    private function requireContext(): ExtensionContext
    {
        $context = $this->context;
        assert($context !== null, 'Theme::boot() must run before this method -- every real caller (ThemeRegistry) guarantees this.');

        return $context;
    }
}
