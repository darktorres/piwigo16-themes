<?php

declare(strict_types=1);

namespace Piwigo\Theme\BootstrapDarkroom;

use Override;
use Piwigo\Core\TemplatePageContext;

/**
 * Three real `index.latte`-only display preferences bundled together
 * (same one-context-per-template precedent already used by
 * `BootstrapDarkroomCarouselPageContext`'s own multi-field shape):
 *
 * - Real legacy `index.tpl`'s own `#btn-grid`/`#btn-list` toggle
 *   (`$smarty.cookies.view`), carried into `index.latte`'s scope via the
 *   same real `assignContext()` channel as `BootstrapDarkroomSocialSharingPageContext`
 *   (see its own docblock) -- `IndexView` (core) has no property for a
 *   theme's own per-viewer display preference. Read server-side (via
 *   `ExtensionContext::cookies()`) so the correct class renders on the
 *   very first response, not just after `js/view-toggle.ts` flips it
 *   client-side -- avoiding a flash of the wrong layout.
 * - `BootstrapDarkroomThemeSettings::$thumbnailNbImages` (legacy's own
 *   `index.tpl`: `{if isset($theme_config->thumbnail_nb_images) and true
 *   == $theme_config->thumbnail_nb_images and $NB_ITEMS > 0}` -- a real
 *   admin toggle for the item-count badge next to the page title,
 *   defaulting OFF) -- found unwired during the P61 closing audit:
 *   `index.latte` rendered the badge unconditionally whenever
 *   `$nbItems > 0`, with no gate on this setting at all.
 * - `BootstrapDarkroomThemeSettings::$thumbnailCaption` -- also found
 *   unwired during the P61 closing audit. Real legacy `thumbnails.tpl`:
 *   when off, the whole per-photo caption area gets `d-none` in grid
 *   view but stays visible in list view (`list-view-only`) -- a
 *   grid-view-only refinement on top of core's own separate, global
 *   `show_thumbnail_caption` toggle (already correctly respected by
 *   `default`'s own unmodified `thumbnails.latte`'s `$showThumbnailCaption`
 *   gate), not a duplicate of it. Purely CSS (`.darkroom-hide-grid-captions`,
 *   `theme.css`) -- no template seam needed, since it only ever toggles
 *   visibility, never which content renders.
 */
final readonly class BootstrapDarkroomViewModePageContext implements TemplatePageContext
{
    public function __construct(
        public string $viewMode,
        public bool $thumbnailNbImages,
        public bool $thumbnailCaption,
    ) {}

    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function toArray(): array
    {
        return [
            'DARKROOM_VIEW_MODE' => $this->viewMode,
            'DARKROOM_THUMBNAIL_NB_IMAGES' => $this->thumbnailNbImages,
            'DARKROOM_THUMBNAIL_CAPTION' => $this->thumbnailCaption,
        ];
    }
}
