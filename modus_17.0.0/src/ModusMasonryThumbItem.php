<?php

declare(strict_types=1);

namespace Piwigo\Theme\Modus;

/**
 * One photo tile in the masonry photo grid (P29.6 Phase 8, item 37) --
 * real legacy `modus_thumbs()`'s own per-item computed values
 * (candidate-derivative pick + retina/row-height adjustment), built by
 * {@see Theme::onIndexThumbnailsRendered()}.
 *
 * `$recentTitle` reuses `ImageThumbnail::$iconTs?->title` verbatim rather
 * than reproducing legacy's own separate "posted on %s" phrasing (which
 * needs `date_available`, a field `ImageThumbnail` doesn't carry -- like
 * `CategoryThumbnail::$coi`, dropped because no core renderer needed it) --
 * same underlying fact (this photo is recent), simpler data flow.
 *
 * `path-ext`/`file-ext` `<li>` classes legacy's own masonry markup carries
 * are dropped for the same reason (`ImageThumbnail`'s own docblock:
 * "path_ext and file_ext have no reader in any template... or in the one
 * event this list is dispatched through") -- a real but low-value fidelity
 * detail (a styling hook, not user-visible content), not worth a further
 * core VO change on top of the two this phase already needed.
 */
final readonly class ModusMasonryThumbItem
{
    public function __construct(
        public int|string $id,
        public string $linkUrl,
        public string $imageUrl,
        public int $imgWidth,
        public int $imgHeight,
        public ?int $styleTop,
        public string $name,
        public ?string $recentTitle,
    ) {}
}
