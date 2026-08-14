<?php

declare(strict_types=1);

namespace Piwigo\Theme\PureGreenNature;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of Pure_green_nature_1.4.0/themeconf.inc.php (P27.6,
 * piwigo17-rewrite-sql). The legacy file is a pure declarative array
 * (name/parent/icon_dir/mime_icon_dir/colorscheme) -- zero
 * add_event_handler() calls, so zero real hooks to translate. There is
 * also no admin/maintain.inc.php (no admin/ directory at all), so all 5
 * ExtensionInterface lifecycle methods are empty no-ops, same as a
 * theme with genuinely no maintain file.
 *
 * Every legacy $themeconf key this theme actually declared is expressed
 * as a theme.json field instead: 'parent' -> "parent", 'icon_dir' ->
 * "iconDir", 'mime_icon_dir' -> "mimeIconDir". The legacy
 * 'colorscheme' => 'clear' is deliberately NOT carried over as a
 * theme.json "colorscheme" value -- this fork's theme.schema.json only
 * accepts "dark"/"light" for that field (opis/json-schema-enforced via
 * ThemeRegistry::loadManifest(), confirmed by reading both the schema
 * and the validator call directly), and legacy "clear" is neither.
 * Pure_default_1.5.1/themeconf.inc.php (this theme's own parent)
 * declares the exact same 'colorscheme' => 'clear', so the legacy
 * value was redundant with the parent's anyway; omitting the field
 * here is the fork's own documented mechanism for "inherit the
 * parent's colorscheme" (Template::loadThemeJson()'s docblock: a child
 * theme that doesn't declare a field "correctly inherits its parent's
 * value via setTheme()'s parent-then-child merge"), so this is a
 * faithful translation, not a dropped feature.
 */
final class Theme implements ExtensionInterface
{
    private ExtensionContext $context;

    public function boot(ExtensionContext $context): void
    {
        $this->context = $context;
    }

    public function install(): void {}

    public function activate(): void {}

    public function deactivate(): void {}

    public function uninstall(): void {}

    public function update(string $oldVersion, string $newVersion): void {}

    /**
     * @return array<class-string, \Closure|list<\Closure>>
     */
    public function subscribedEvents(): array
    {
        return [];
    }
}
