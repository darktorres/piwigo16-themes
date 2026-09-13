<?php

declare(strict_types=1);

namespace Piwigo\Theme\BootstrapDarkroom;

use Override;
use Piwigo\Core\TemplatePageContext;

/**
 * Real legacy `header.tpl`'s own navbar-main brand slot:
 * `{if $theme_config->logo_image_enabled && $theme_config->logo_image_path
 * !== ''}<img src="{$ROOT_URL}{$theme_config->logo_image_path}">{else}
 * {$GALLERY_TITLE}{/if}`, carried into `menubar.latte`'s scope via the
 * same real `assignContext()` channel as
 * `BootstrapDarkroomSocialSharingPageContext` (see its own docblock) --
 * `MenubarView` (core) has no property for a theme's own brand image.
 * Found unwired entirely during the P61 closing audit: this setting was
 * stored/read/exposed in the admin form since Phase 3, but no template
 * anywhere ever rendered it -- `menubar.latte`'s own shell had no brand
 * slot at all, unlike legacy's real navbar-main.
 *
 * `homeUrl`/`galleryTitle` are carried here too, NOT read from core's own
 * already-existing `$GALLERY_TITLE`/`$U_HOME` (`PageHeaderPageContext`) --
 * a real bug caught by live verification: `PageHeaderRenderer::prepareContext()`
 * (the one real assigner of those two) runs AFTER `Menu\BlockManager`'s own
 * `Renderer::render(new MenubarView(...))` call within the same request
 * (menubar HTML is built as page *content*, consumed by the page shell
 * afterward), so `menubar.latte` genuinely never sees them -- both
 * rendered empty/blank in a real browser check. `GetPageAssets` (this
 * context's own dispatch point, via `Renderer::render()`'s unconditional
 * `dispatchPageAssetsOnce()` at the top of every single render, menubar's
 * own included) is the one hook proven to run early enough, so this
 * context computes both values itself directly from
 * `ExtensionContext::config()`/`url()`, independent of that render-order
 * hazard.
 */
final readonly class BootstrapDarkroomLogoPageContext implements TemplatePageContext
{
    public function __construct(
        public bool $enabled,
        public ?string $path,
        public string $galleryTitle,
        public string $homeUrl,
    ) {}

    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function toArray(): array
    {
        return [
            'DARKROOM_LOGO_ENABLED' => $this->enabled,
            'DARKROOM_LOGO_PATH' => $this->path,
            'DARKROOM_GALLERY_TITLE' => $this->galleryTitle,
            'DARKROOM_HOME_URL' => $this->homeUrl,
        ];
    }
}
