<?php

declare(strict_types=1);

namespace Piwigo\Theme\Modus;

/**
 * The 18 real skins from `../modus_16.3.0.1/skins/*.inc.php`, statically
 * transcribed here -- this fully retires legacy's own
 * `admin/admin.inc.php:104-116` `glob('skins/*.inc.php')` runtime
 * discovery (no partial fallback).
 *
 * `colorscheme` is NOT a byte-literal copy of each `.inc.php`'s own
 * `$themeconf['colorscheme']` declaration (real bug risk): of the 18,
 * only 12 explicitly declare it (10 `'clear'`->`'light'`, 2 `'dark'`),
 * and the theme's own default for the other 6 (undeclared) is a static
 * `'dark'` fallback (`themeconf.inc.php`'s own top-level `$themeconf =
 * ['colorscheme' => 'dark', ...]`). For those 12, this trusts the skin
 * author's own explicit choice -- `colorscheme` governs the *separate*
 * `standard_pages`/batch-manager chrome, not this skin's own `BODY`
 * palette, so it is a real aesthetic decision, not a derivable fact. For
 * the 6 undeclared, there is no author intent to trust, so each was
 * hand-verified against its own real `BODY.backgroundColor`/`color`
 * instead: `dark`/`dark_lagoon`/`dark_radish`/`dark_sky`/`grey` all have
 * a genuinely dark body (`#141414`/`#3f3f3f`, matching the inherited
 * `'dark'` default -- no bug), but `debug`'s real body is light
 * (`#fff`/`#000`, matching `splash`'s real light values) despite
 * inheriting `'dark'` -- the one confirmed fix, flipped to `'light'`
 * here.
 */
final class SkinCatalog
{
    public const string DEFAULT_SKIN_ID = 'newspaper';

    /**
     * Raw id => colorscheme data -- kept as plain scalars, not a
     * `list<Skin>` of constructed objects, because PHP's "new in
     * initializers" support does not extend to class-constant/static-
     * property array literals (verified live: "New expressions are not
     * supported in this context").
     *
     * @var array<string, string>
     */
    private const array COLORSCHEME_BY_ID = [
        'avocado' => 'light',
        'blueberry' => 'dark',
        'cafe_latte' => 'light',
        'clear' => 'light',
        'dark' => 'dark',
        'dark_lagoon' => 'dark',
        'dark_radish' => 'dark',
        'dark_sky' => 'dark',
        'debug' => 'light',
        'glacier' => 'light',
        'grey' => 'dark',
        'neon_orange' => 'light',
        'neon_pink' => 'light',
        'newspaper' => 'light',
        'quartz' => 'dark',
        'splash' => 'light',
        'strawberry_jam' => 'light',
        'swimming_pool' => 'light',
    ];

    /**
     * @return list<Skin>
     */
    public static function all(): array
    {
        return array_map(
            static fn (string $id, string $colorscheme): Skin => new Skin($id, $colorscheme),
            array_keys(self::COLORSCHEME_BY_ID),
            self::COLORSCHEME_BY_ID,
        );
    }

    public static function get(string $id): ?Skin
    {
        $colorscheme = self::COLORSCHEME_BY_ID[$id] ?? null;

        return $colorscheme === null ? null : new Skin($id, $colorscheme);
    }

    public static function defaultSkin(): Skin
    {
        $default = self::get(self::DEFAULT_SKIN_ID);
        assert($default !== null);

        return $default;
    }
}
