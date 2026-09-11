<?php

declare(strict_types=1);

namespace Piwigo\Theme\Modus;

use Override;
use Piwigo\Core\TemplatePageContext;

/**
 * Real legacy `modus_index_category_thumbnails()` port (P29.6 Phase 8,
 * item 38) -- exposed ambiently since `mainpage_categories.latte`'s own
 * `CategoryCatsView` has no field for this theme-specific crop data.
 * `$albumThumbSize` gates modus's own override between its "albThumbs"
 * masonry-like fixed-square-crop layout (non-null) and falling through
 * to the parent's own standard illustration rendering (null) -- matches
 * legacy's own `{if !empty($album_thumb_size)}` gate exactly.
 */
final readonly class ModusAlbumThumbsPageContext implements TemplatePageContext
{
    /**
     * @param array<int|string, array{url: string, style: string}> $illustrations
     *    keyed by CategoryThumbnail::$id
     */
    public function __construct(
        public ?int $albumThumbSize,
        public array $illustrations = [],
    ) {}

    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function toArray(): array
    {
        return [
            'MODUS_ALBUM_THUMB_SIZE' => $this->albumThumbSize,
            'MODUS_ALBUM_ILLUSTRATIONS' => $this->illustrations,
        ];
    }
}
