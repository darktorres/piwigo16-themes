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
 * same case.
 */
final readonly class BootstrapDarkroomCarouselPageContext implements TemplatePageContext
{
    public const int MAX_ITEMS = 1000;

    /**
     * @param list<BootstrapDarkroomCarouselItem> $items
     */
    public function __construct(
        public array $items,
    ) {}

    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function toArray(): array
    {
        return [
            'DARKROOM_CAROUSEL_ITEMS' => $this->items,
        ];
    }
}
