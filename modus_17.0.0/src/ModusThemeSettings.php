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
 * Field defaults match `../modus_16.3.0.1/functions.inc.php`'s
 * `modus_get_default_config()` exactly.
 */
final readonly class ModusThemeSettings
{
    private function __construct(
        public string $skin,
        public int $albumThumbSize,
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
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $defaults = self::defaults();

        $skin = $data['skin'] ?? null;
        $albumThumbSize = $data['album_thumb_size'] ?? null;
        $indexPhotoDeriv = $data['index_photo_deriv'] ?? null;
        $indexPhotoDerivHdpi = $data['index_photo_deriv_hdpi'] ?? null;

        return new self(
            is_string($skin) && SkinCatalog::get($skin) !== null ? $skin : $defaults->skin,
            is_numeric($albumThumbSize) ? max(200, min(400, (int) $albumThumbSize)) : $defaults->albumThumbSize,
            is_string($indexPhotoDeriv) && in_array($indexPhotoDeriv, ImageStdParams::getAllTypes(), true) ? $indexPhotoDeriv : $defaults->indexPhotoDeriv,
            is_string($indexPhotoDerivHdpi) && in_array($indexPhotoDerivHdpi, ImageStdParams::getAllTypes(), true) ? $indexPhotoDerivHdpi : $defaults->indexPhotoDerivHdpi,
            (bool) ($data['display_page_banner'] ?? $defaults->displayPageBanner),
        );
    }

    /**
     * `Theme.php`'s own `handleSettingsRequest()` (added once the real
     * admin settings page lands) is the real caller.
     *
     * @param array<array-key, mixed> $post
     */
    public static function fromPost(array $post): self
    {
        return self::fromArray($post);
    }

    /**
     * @return array{skin: string, album_thumb_size: int, index_photo_deriv: string, index_photo_deriv_hdpi: string, display_page_banner: bool}
     */
    public function toArray(): array
    {
        return [
            'skin' => $this->skin,
            'album_thumb_size' => $this->albumThumbSize,
            'index_photo_deriv' => $this->indexPhotoDeriv,
            'index_photo_deriv_hdpi' => $this->indexPhotoDerivHdpi,
            'display_page_banner' => $this->displayPageBanner,
        ];
    }
}
