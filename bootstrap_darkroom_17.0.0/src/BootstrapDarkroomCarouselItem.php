<?php

declare(strict_types=1);

namespace Piwigo\Theme\BootstrapDarkroom;

/**
 * One thumbnail in the picture page's filmstrip carousel -- the modern
 * equivalent of legacy `getAllThumbnailsInCategory()`'s own per-row
 * `$tpl_thumbnails_var` entry (`include/themecontroller.php:215-241`).
 * Deliberately minimal for the plain-filmstrip phase of this port: no
 * medium/large/xxlarge/video-original fields yet -- those only have a
 * real caller once PhotoSwipe's own click-to-open wiring lands (a later,
 * separate sub-item), matching this port's "no speculative surface"
 * convention (`ImageReadFacade::findByIdsOrdered()`'s own docblock).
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
    ) {}
}
