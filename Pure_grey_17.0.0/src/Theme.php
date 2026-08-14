<?php

declare(strict_types=1);

namespace Piwigo\Theme\PureGrey;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of Pure_grey_1.4.0/themeconf.inc.php (P27.6, this fork's
 * piwigo17-rewrite-sql). The legacy `$themeconf` array declares no
 * `add_event_handler()` calls at all -- this is a pure CSS child theme
 * of 'Pure_default' (own `theme.css` is override rules only: text/
 * background colors, borders, menu-block background images -- no base
 * layout of its own), and the theme ships no `admin/maintain.inc.php`
 * either, so there is no legacy lifecycle hook to translate.
 *
 * `theme.json` carries every real piece of the legacy manifest instead:
 * `parent`/`colorscheme` map directly, `loadParentCss: true` is set
 * explicitly because this fork's own `theme.json` reader defaults
 * `loadParentCss` to false when absent, whereas the legacy loader's own
 * default (`$themeconf['load_parent_css'] ?? $load_css`, with the
 * top-level `set_theme()` call's own `$load_css` defaulting to `true`)
 * loads the parent's CSS by default when the key is unset -- required
 * here since this theme has no layout CSS of its own. `icon_dir`/
 * `mime_icon_dir` are deliberately omitted rather than hardcoded to
 * their legacy `themes/Pure_default/...` values: this fork's own
 * `Template::loadThemeJson()` leaves `iconDir`/`mimeIconDir` unset by
 * design so a child theme with no icons of its own inherits the
 * parent's value through the normal parent-then-child merge -- the same
 * real mechanism the legacy hardcoded path was standing in for.
 *
 * All 5 lifecycle methods are empty no-ops and `subscribedEvents()`
 * returns an empty array -- there is genuinely nothing to boot, react
 * to, install, or clean up.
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
