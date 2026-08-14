<?php

declare(strict_types=1);

namespace Piwigo\Theme\P0w0;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of p0w0_3.2/themeconf.inc.php (P27.6, piwigo17-rewrite-sql).
 *
 * The legacy `$themeconf` array declares only 'theme' / 'parent' /
 * 'colorscheme' -- no `add_event_handler()` call anywhere in the legacy
 * source, so there are no hooks to translate:
 *
 *   $themeconf = [
 *     'theme'       => 'p0w0',
 *     'parent'      => 'default',
 *     'colorscheme' => 'clear',
 *   ];
 *
 * 'parent'/'colorscheme' map onto this fork's own theme.json fields of
 * the same name; the legacy engine's own `Template::set_theme()` falls
 * back to `$themeconf['load_parent_css'] ?? $load_css` (default `true`)
 * whenever a theme declares a 'parent' without an explicit
 * 'load_parent_css' override -- p0w0 never sets that key, so its real
 * legacy behavior is "load the parent theme's CSS too," mirrored here as
 * theme.json's `"loadParentCss": true` (this fork's own `ThemeManifest`
 * defaults that field to `false`, so it must be set explicitly to keep
 * the same real behavior). Legacy 'colorscheme' values are only ever
 * 'clear' or 'dark' across every theme in this catalog -- confirmed
 * across all 137 themeconf.inc.php files, not assumed -- so 'clear' maps
 * onto this fork's own `"light"` (the schema's binary
 * `enum: ["dark", "light"]`, 'dark' being the other side).
 *
 * p0w0 has no `admin/maintain.inc.php` either (no `admin/` directory at
 * all in the legacy source), so all 5 `ExtensionInterface` lifecycle
 * methods are empty no-ops.
 *
 * The theme is pure presentation: `theme.css` plus one background image
 * (`images/button-bg.png`), both copied unchanged. `boot()` receives the
 * `ExtensionContext` per the interface contract but has nothing to do
 * with it -- not stored on a property, to avoid a dead
 * write-only-property (see this fork's own `ThemeManifest` docblock for
 * why an unread property is treated as a real defect here, not
 * stylistic).
 */
final class Theme implements ExtensionInterface
{
    public function boot(ExtensionContext $context): void {}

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
