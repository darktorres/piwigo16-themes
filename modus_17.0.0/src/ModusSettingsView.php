<?php

declare(strict_types=1);

namespace Piwigo\Theme\Modus;

use Override;
use Piwigo\Asset\AssetContribution;
use Piwigo\Asset\HasPageAssets;
use Piwigo\Asset\LoadMode;
use Piwigo\Core\View;
use Piwigo\Template\Latte\Attribute\Template;

/**
 * `modus_admin.latte`'s own typed view, constructed by
 * `Theme::handleSettingsRequest()`.
 *
 * `albumThumbSize` is always a real, displayable pixel value even when
 * `ModusThemeSettings::$albumThumbSize` is `null` (masonry off) --
 * matches legacy's own `admin.inc.php`: `if (0 == $my_conf
 * ['album_thumb_size']) { $template->assign('ALBUM_THUMB_SIZE', 250); }`
 * -- the slider still needs a concrete starting position for if/when the
 * webmaster re-enables it, independent of `useSquareThumbs`'s own
 * checked state (which is what actually decides whether that value gets
 * saved as-is or forced back to "off" on submit).
 *
 * `availableDerivatives` is sourced from `ImageStdParams::
 * getDefinedTypeMap()`'s own keys (currently-enabled types only,
 * matching legacy's real `<select>` options) -- deliberately not
 * `getAllTypes()`, which `ModusThemeSettings::fromArray()`/`fromPost()`
 * use for their own, more permissive validation (a previously-enabled,
 * now-disabled type already saved to a webmaster's settings should not
 * be force-reset just because the dropdown itself only ever offers
 * currently-enabled choices).
 *
 * `#[Template]`'s own argument is `modus`'s real project-root-relative
 * path, not a bare filename -- `TemplateLocator::resolve()` walks the
 * *current admin theme's* own directory chain first (this file lives in
 * `modus`'s own tree, a gallery theme, never the active admin theme),
 * falling back to a project-root-relative path only on a chain miss
 * (confirmed directly against that class's own real resolution order).
 */
#[Template('themes/modus/template/modus_admin.latte')]
final readonly class ModusSettingsView implements View, HasPageAssets
{
    /**
     * @param list<Skin> $skins
     * @param array<string, string> $availableDerivatives type => translated label
     */
    public function __construct(
        public array $skins,
        public string $currentSkinId,
        public bool $useSquareThumbs,
        public int $albumThumbSize,
        public string $indexPhotoDeriv,
        public string $indexPhotoDerivHdpi,
        public array $availableDerivatives,
        public bool $displayPageBanner,
        public string $csrfToken,
        public bool $saveSuccess,
    ) {}

    /**
     * @return list<AssetContribution>
     */
    #[Override]
    public function pageAssets(): array
    {
        return [
            AssetContribution::css('themes/admin/default/css/components/jquery-ui.css', id: 'jquery.ui'),
            AssetContribution::css('themes/admin/default/css/components/colorbox.css', id: 'jquery.colorbox'),
            // Ships pre-built (bun run build:ported-extensions in
            // ../piwigo17-rewrite, committed here) -- this repo's own
            // .ts source can never be part of that repo's own Vite
            // build. version: this theme's own real revision, not the
            // default (which ties to core's own AppInfo::VERSION) -- a
            // future in-place port update with no core version bump
            // still busts the browser cache.
            AssetContribution::script('modus-settings', 'themes/modus/dist/settings.js', loadMode: LoadMode::Footer, version: '17.0.0'),
        ];
    }
}
