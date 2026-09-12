<?php

declare(strict_types=1);

namespace Piwigo\Theme\BootstrapDarkroom;

use Piwigo\Core\View;
use Piwigo\Template\Latte\Attribute\Template;

/**
 * `darkroom_settings.latte`'s own typed view, constructed by
 * `Theme::handleSettingsRequest()`. `#[Template]`'s own argument is this
 * theme's real project-root-relative path, not a bare filename --
 * `TemplateLocator::resolve()` walks the *current admin theme's* own
 * directory chain first (this file lives in `bootstrap_darkroom`'s own
 * tree, a gallery theme, never the active admin theme), falling back to
 * a project-root-relative path only on a chain miss (matches
 * `ModusSettingsView`'s own identical reasoning). Filename is
 * theme-namespaced (not a bare `settings.latte`) for consistency with
 * `BootstrapDarkroomAboutView`'s own real collision fix -- see that
 * class's own docblock.
 *
 * `thumbnailLinkToOptions`/`thumbnailCatDescOptions` are real properties,
 * not methods -- `Template::renderView()` binds a View's template vars
 * via `get_object_vars($view)`, which only ever sees public properties.
 */
#[Template('themes/bootstrap_darkroom/template/darkroom_settings.latte')]
final readonly class BootstrapDarkroomSettingsView implements View
{
    /**
     * @param list<string> $thumbnailLinkToOptions
     * @param list<string> $thumbnailCatDescOptions
     */
    public function __construct(
        public BootstrapDarkroomThemeSettings $settings,
        public string $customCss,
        public string $csrfToken,
        public bool $saveSuccess,
        public array $thumbnailLinkToOptions = BootstrapDarkroomThemeSettings::THUMBNAIL_LINKTO_OPTIONS,
        public array $thumbnailCatDescOptions = BootstrapDarkroomThemeSettings::THUMBNAIL_CAT_DESC_OPTIONS,
    ) {}
}
