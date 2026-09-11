<?php

declare(strict_types=1);

namespace Piwigo\Theme\Modus;

use Piwigo\Image\ImageStdParams;

/**
 * The single settings blob legacy stores at `$conf['modus_theme']`
 * (`../modus_16.3.0.1/themeconf.inc.php`'s own `unserialize($conf
 * ['modus_theme'])` bootstrap, `admin/admin.inc.php`'s own save path) --
 * `ExtensionContext::getSetting()`'s own docblock (piwigo17-rewrite)
 * names this exact key as the one real-upgrade-data-compatible choice,
 * so `Theme.php` reads/writes it under the literal key `'modus_theme'`,
 * not an auto-namespaced one.
 *
 * `$albumThumbSize` is `null` when the "masonry"-style square-thumbnail
 * album listing is off (legacy's real sentinel: `0`/falsy, checked at
 * `themeconf.inc.php`'s `modus_index_category_thumbnails()` --
 * `!($wh = @$conf['modus_theme']['album_thumb_size'])` gates the whole
 * hook, and `mainpage_categories.tpl:1`'s own `{if !empty($album_thumb_size)}`
 * branches the SAME flag between "modus mode" (masonry) and "standard
 * mode" -- this is genuinely one field doing double duty as an on/off
 * switch AND a pixel size, not merely a size with a special value).
 * Modelled as a real nullable int rather than carrying the `0`-means-off
 * sentinel forward, matching this fork's own `RecentIcon`-style
 * `false|0|populated` -> clean-nullable precedent.
 *
 * Field defaults match `../modus_16.3.0.1/functions.inc.php`'s
 * `modus_get_default_config()` exactly -- including `albumThumbSize:
 * 250`, i.e. masonry mode is ON by default on a fresh install.
 */
final readonly class ModusThemeSettings
{
    private function __construct(
        public string $skin,
        public ?int $albumThumbSize,
        public string $indexPhotoDeriv,
        public string $indexPhotoDerivHdpi,
        public bool $displayPageBanner,
    ) {}

    public static function defaults(): self
    {
        return new self(
            SkinCatalog::DEFAULT_SKIN_ID,
            250,
            ImageStdParams::XXSMALL,
            ImageStdParams::XSMALL,
            false,
        );
    }

    /**
     * Hydrates a *stored* settings blob (this key's own `getSetting()`
     * read) -- a missing/invalid field here means "never configured",
     * so falls back to `defaults()`. Not the same contract as
     * `fromPost()`: a stored blob predates any field a later version
     * might add, but a real HTML form always submits (or, for a
     * checkbox, omits) every field it renders.
     *
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $defaults = self::defaults();

        $skin = $data['skin'] ?? null;
        $indexPhotoDeriv = $data['index_photo_deriv'] ?? null;
        $indexPhotoDerivHdpi = $data['index_photo_deriv_hdpi'] ?? null;

        // array_key_exists(), not `?? null` -- a *present* 0 (masonry
        // explicitly off, a real, valid stored state) and a genuinely
        // *absent* key (never configured, use the default) both route
        // through normalizeAlbumThumbSize() to the same `null`
        // otherwise, making them indistinguishable (caught live: a
        // manual round-trip test of a stored `0` came back as 250).
        $albumThumbSize = array_key_exists('album_thumb_size', $data)
            ? self::normalizeAlbumThumbSize($data['album_thumb_size'], $defaults->albumThumbSize)
            : $defaults->albumThumbSize;

        return new self(
            is_string($skin) && SkinCatalog::get($skin) !== null ? $skin : $defaults->skin,
            $albumThumbSize,
            is_string($indexPhotoDeriv) && in_array($indexPhotoDeriv, ImageStdParams::getAllTypes(), true) ? $indexPhotoDeriv : $defaults->indexPhotoDeriv,
            is_string($indexPhotoDerivHdpi) && in_array($indexPhotoDerivHdpi, ImageStdParams::getAllTypes(), true) ? $indexPhotoDerivHdpi : $defaults->indexPhotoDerivHdpi,
            (bool) ($data['display_page_banner'] ?? $defaults->displayPageBanner),
        );
    }

    /**
     * Hydrates a real settings-form POST body -- `Theme.php`'s own
     * `handleSettingsRequest()` (added once the real admin settings page
     * lands) is the real caller. Unlike `fromArray()`, a checkbox field
     * absent from `$post` means the user unchecked it, not "keep the
     * current/default value" (legacy's own `admin.inc.php`: `$my_conf[$k]
     * = isset($_POST[$k]) ? true : false;` for every boolean field,
     * unconditionally -- no default fallback). `use_album_square_thumbs`
     * unchecked forces masonry off (`null`) regardless of whatever
     * `album_thumb_size` value the hidden/slider input still carries,
     * matching legacy's own `if (!isset($_POST['use_album_square_thumbs']))
     * { $my_conf['album_thumb_size'] = 0; }`.
     *
     * @param array<array-key, mixed> $post
     */
    public static function fromPost(array $post): self
    {
        $defaults = self::defaults();

        $skin = $post['skin'] ?? null;
        $indexPhotoDeriv = $post['index_photo_deriv'] ?? null;
        $indexPhotoDerivHdpi = $post['index_photo_deriv_hdpi'] ?? null;

        $albumThumbSize = null;
        if (isset($post['use_album_square_thumbs'])) {
            // The checkbox is checked -- the outer `?? $defaults-
            // >albumThumbSize` guards against normalizeAlbumThumbSize()
            // itself returning null here, which real user intent (the
            // box IS checked) rules out: either a bogus/missing slider
            // value (invalid branch) or, in principle, an impossible
            // literal 0 (the slider's own real range is 200-400, so this
            // can only happen from a hand-crafted request).
            $albumThumbSize = self::normalizeAlbumThumbSize($post['album_thumb_size'] ?? null, $defaults->albumThumbSize) ?? $defaults->albumThumbSize;
        }

        return new self(
            is_string($skin) && SkinCatalog::get($skin) !== null ? $skin : $defaults->skin,
            $albumThumbSize,
            is_string($indexPhotoDeriv) && in_array($indexPhotoDeriv, ImageStdParams::getAllTypes(), true) ? $indexPhotoDeriv : $defaults->indexPhotoDeriv,
            is_string($indexPhotoDerivHdpi) && in_array($indexPhotoDerivHdpi, ImageStdParams::getAllTypes(), true) ? $indexPhotoDerivHdpi : $defaults->indexPhotoDerivHdpi,
            isset($post['display_page_banner']),
        );
    }

    /**
     * The slider's own real 200-400 UI range (`modus_admin.tpl`'s jQuery
     * UI slider config) -- a validation/UI-widget constraint, not a
     * stored-value constraint: legacy's own save path only ever clamps
     * the *lower* bound (`max(0, $my_conf['album_thumb_size'])`), but
     * every real path that produces a non-zero value already goes
     * through this same slider, so clamping both bounds here can never
     * diverge from a real legacy-saved value in practice, and closes a
     * gap legacy itself left open (a hand-crafted request could send an
     * arbitrarily large `album_thumb_size` past the slider's own max).
     */
    private static function normalizeAlbumThumbSize(mixed $value, ?int $whenInvalid): ?int
    {
        if (! is_numeric($value)) {
            return $whenInvalid;
        }

        $intValue = (int) $value;

        return $intValue === 0 ? null : max(200, min(400, $intValue));
    }

    /**
     * @return array{skin: string, album_thumb_size: int, index_photo_deriv: string, index_photo_deriv_hdpi: string, display_page_banner: bool}
     */
    public function toArray(): array
    {
        return [
            'skin' => $this->skin,
            'album_thumb_size' => $this->albumThumbSize ?? 0,
            'index_photo_deriv' => $this->indexPhotoDeriv,
            'index_photo_deriv_hdpi' => $this->indexPhotoDerivHdpi,
            'display_page_banner' => $this->displayPageBanner,
        ];
    }
}
