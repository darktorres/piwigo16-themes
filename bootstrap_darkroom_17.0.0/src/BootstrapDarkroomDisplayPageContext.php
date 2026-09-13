<?php

declare(strict_types=1);

namespace Piwigo\Theme\BootstrapDarkroom;

use Override;
use Piwigo\Core\TemplatePageContext;

/**
 * Four real legacy album/thumbnail display settings, bundled together
 * (same one-context-multi-field precedent as
 * `BootstrapDarkroomCarouselPageContext`) because all four were found
 * unwired in the exact same way during the P61 closing audit: stored,
 * read, and exposed in the admin form since Phase 3, but never actually
 * consumed by any template. Carried into `mainpage_categories.latte`'s
 * and `thumbnails.latte`'s own new override files via the same real
 * `assignContext()` channel every other `Bootstrap*PageContext` class
 * uses (see `BootstrapDarkroomSocialSharingPageContext`'s own docblock).
 *
 * `catDescriptions`/`catNbImages` gate the two new `{block catDescription}`/
 * `{block catNbImages}` seams added to `default`'s own real
 * `mainpage_categories.latte`. `thumbnailDesc`/`thumbnailCatDesc` gate the
 * new `{block thumbName}` seam added to `default`'s own real
 * `thumbnails.latte`. `thumbnailCaption` is deliberately NOT here -- its
 * real effect (a grid-view-only refinement on top of core's own separate,
 * global `show_thumbnail_caption` toggle, not a duplicate of it) is
 * CSS-only, driven by `BootstrapDarkroomViewModePageContext`'s own
 * `thumbnailCaption` field instead (`index.latte`'s `#content` class,
 * same channel as the grid/list view mode itself).
 */
final readonly class BootstrapDarkroomDisplayPageContext implements TemplatePageContext
{
    public function __construct(
        public bool $catDescriptions,
        public bool $catNbImages,
        public bool $thumbnailDesc,
        public string $thumbnailCatDesc,
    ) {}

    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function toArray(): array
    {
        return [
            'DARKROOM_CAT_DESCRIPTIONS' => $this->catDescriptions,
            'DARKROOM_CAT_NB_IMAGES' => $this->catNbImages,
            'DARKROOM_THUMBNAIL_DESC' => $this->thumbnailDesc,
            'DARKROOM_THUMBNAIL_CAT_DESC' => $this->thumbnailCatDesc,
        ];
    }
}
