<?php

declare(strict_types=1);

namespace Piwigo\Theme\BootstrapDarkroom;

/**
 * One thumbnail in the picture page's filmstrip carousel -- the modern
 * equivalent of legacy `getAllThumbnailsInCategory()`'s own per-row
 * `$tpl_thumbnails_var` entry (`include/themecontroller.php:215-241`).
 * `$medium`/`$large`/`$xlarge`/`$video` are null whenever that
 * derivative (or, for `$video`, the raw file's own width/height) isn't
 * available -- `picture_carousel.latte` only emits the matching
 * `data-*` attribute when non-null, and the PhotoSwipe click-to-open
 * wrapper (`js/gallery.ts`) treats a thumbnail with no `$medium` as
 * "plain link only, not a real PhotoSwipe target" (same "don't build
 * on missing data" discipline as `picture_content.latte`'s own
 * `isCached()` branches).
 */
final readonly class BootstrapDarkroomCarouselItem
{
    public function __construct(
        public int $imageId,
        public string $pictureUrl,
        public string $squareUrl,
        public string $name,
        public string $description,
        public bool $isActive,
        public bool $isVideo,
        public ?BootstrapDarkroomImageVariant $video,
        public ?BootstrapDarkroomImageVariant $medium,
        public ?BootstrapDarkroomImageVariant $large,
        public ?BootstrapDarkroomImageVariant $xlarge,
    ) {}
}
