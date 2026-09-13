<?php

declare(strict_types=1);

namespace Piwigo\Theme\BootstrapDarkroom;

use Override;
use Piwigo\Core\TemplatePageContext;

/**
 * Carries the picture page's own filmstrip carousel items into
 * `picture_carousel.latte` -- same real `assignContext()`/
 * `GetPageAssets` channel as `BootstrapDarkroomSocialSharingPageContext`
 * (see its own docblock). `$items` is empty on every page but the
 * picture page, and also empty there when the current section has more
 * than `MAX_ITEMS` images (legacy's own real perf guard,
 * `getAllThumbnailsInCategory()`'s `count($page['items']) > 1000` check)
 * -- `picture_carousel.latte` renders nothing at all when `$items` is
 * empty, matching legacy's own `slick_enabled=false` outcome for the
 * same case. `$photoswipeEnabled`/`$thumbnailLinkTo`/`$photoswipeIntervalMs`
 * are `BootstrapDarkroomThemeSettings`'s own real fields, carried here
 * (not a separate page context) since `picture_carousel.latte` is their
 * one and only real consumer -- `js/gallery.ts` reads them off the
 * `.darkroom-carousel` container's own `data-*` attributes to decide
 * whether/how to register the real PhotoSwipe click-to-open behavior.
 */
final readonly class BootstrapDarkroomCarouselPageContext implements TemplatePageContext
{
    public const int MAX_ITEMS = 1000;

    /**
     * @param list<BootstrapDarkroomCarouselItem> $items
     */
    public function __construct(
        public array $items,
        public bool $photoswipeEnabled,
        public string $thumbnailLinkTo,
        public int $photoswipeIntervalMs,
    ) {}

    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function toArray(): array
    {
        return [
            'DARKROOM_CAROUSEL_ITEMS' => $this->items,
            'DARKROOM_PHOTOSWIPE_ENABLED' => $this->photoswipeEnabled,
            'DARKROOM_THUMBNAIL_LINK_TO' => $this->thumbnailLinkTo,
            'DARKROOM_PHOTOSWIPE_INTERVAL_MS' => $this->photoswipeIntervalMs,
        ];
    }
}
