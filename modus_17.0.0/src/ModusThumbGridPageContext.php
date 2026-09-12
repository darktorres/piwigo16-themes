<?php

declare(strict_types=1);

namespace Piwigo\Theme\Modus;

use Override;
use Piwigo\Core\TemplatePageContext;

/**
 * Real legacy `modus_thumbs()` port (P29.6 Phase 8, item 37) -- exposed
 * ambiently since `thumbnails.latte`'s own `ThumbnailsView` has no field
 * for this theme-specific masonry data. `$masonry` gates modus's own
 * `thumbnails.latte` override between the justified-row masonry layout
 * (real legacy `{if $derivative_params->max_width()/max_height() > 1.5 ||
 * ...}` heuristic against the *effective* index derivative type -- true)
 * and falling through to the parent's own standard grid (`{include
 * parent}` -- false).
 */
final readonly class ModusThumbGridPageContext implements TemplatePageContext
{
    /**
     * @param list<ModusMasonryThumbItem> $items
     */
    public function __construct(
        public bool $masonry,
        public array $items = [],
        public int $rowHeight = 0,
        public int $horizontalMargin = 0,
        public int $verticalMargin = 0,
        public int $containerMargin = 0,
        public bool $doOver = false,
    ) {}

    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function toArray(): array
    {
        return [
            'MODUS_THUMB_GRID_MASONRY' => $this->masonry,
            'MODUS_THUMB_GRID_ITEMS' => $this->items,
            'MODUS_THUMB_GRID_ROW_HEIGHT' => $this->rowHeight,
            'MODUS_THUMB_GRID_H_MARGIN' => $this->horizontalMargin,
            'MODUS_THUMB_GRID_V_MARGIN' => $this->verticalMargin,
            'MODUS_THUMB_GRID_CONTAINER_MARGIN' => $this->containerMargin,
            'MODUS_THUMB_GRID_DO_OVER' => $this->doOver,
        ];
    }
}
