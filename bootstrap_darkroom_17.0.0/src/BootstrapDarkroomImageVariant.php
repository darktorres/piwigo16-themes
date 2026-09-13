<?php

declare(strict_types=1);

namespace Piwigo\Theme\BootstrapDarkroom;

/**
 * One resolution of a carousel item's image (or its video source) --
 * shared shape for `BootstrapDarkroomCarouselItem`'s `$medium`/`$large`/
 * `$xlarge`/`$video` fields, since all four are the same real triple
 * legacy's own `_photoswipe_js.tpl` reads per size
 * (`data-src-*`/`data-size-*`).
 */
final readonly class BootstrapDarkroomImageVariant
{
    public function __construct(
        public string $url,
        public int $width,
        public int $height,
    ) {}
}
