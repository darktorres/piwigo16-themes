<?php

declare(strict_types=1);

namespace Piwigo\Theme\Modus;

/**
 * One of modus's 18 color skins (`skins/<id>.inc.php` in the real
 * `modus_16.3.0.1` legacy source, `../piwigo16-themes/modus_16.3.0.1`).
 * `colorscheme` is `'light'`/`'dark'` (legacy's own `'clear'` normalized
 * to `'light'` here, never leaked downstream) -- it drives
 * `Theme::onGetColorscheme()`'s `Piwigo\Template\Event\GetColorscheme`
 * override (piwigo17-rewrite's P29.6), which picks the
 * `standard_pages`/admin-batch-manager CSS variant to match this skin,
 * independently of this skin's own page-background palette.
 *
 * Deliberately excludes the legacy skin's own CSS custom-property values
 * (`BODY`/`A`/`controls`/`buttons`/`menubar`/... token overrides) --
 * this port's own CSS/skins pass re-derives that ~35-45-token set from
 * first principles across all 18 skins, so adding a guessed shape here
 * now would just be redone there.
 */
final readonly class Skin
{
    public function __construct(
        public string $id,
        public string $colorscheme,
    ) {}

    public function label(): string
    {
        return ucwords(str_replace('_', ' ', $this->id));
    }
}
