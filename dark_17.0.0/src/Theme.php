<?php

declare(strict_types=1);

namespace Piwigo\Theme\Dark;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of dark_2.9.5/themeconf.inc.php (P27, piwigo17-rewrite-sql). The
 * legacy manifest is a bare
 * `$themeconf = ['name' => 'dark', 'parent' => 'default']` -- no
 * `add_event_handler()` calls, no `local_head`, no admin settings page,
 * and (confirmed directly: no `dark_2.9.5/admin/` directory exists at
 * all) no `admin/maintain.inc.php` lifecycle hooks. `theme.css` is pure
 * CSS -- a small set of overrides (colors, backgrounds, borders) laid on
 * top of the parent `default` theme's own full stylesheet, plus a
 * relative reference into the parent's own asset tree
 * (`url(../default/s26/outline_ffffff.png)`) -- so there is genuinely
 * nothing here to translate into `subscribedEvents()` or the 5 lifecycle
 * methods: they're all real, intentional no-ops, not stubs standing in
 * for something unported.
 *
 * `loadParentCss: true` in this port's own `theme.json` is not read off
 * any literal legacy field (the legacy array never sets a
 * `load_parent_css` key) -- it reproduces the *default* legacy behavior
 * for a theme that doesn't override it. Confirmed by reading both
 * engines' own `setTheme()` side by side: legacy
 * `piwigo16/include/template.class.php:214`
 * (`$themeconf['load_parent_css'] ?? $load_css`, and `$load_css` starts
 * `true`) vs. this fork's `Template::setTheme()`
 * (`piwigo17-rewrite-sql/src/Piwigo/Template/Template.php:500`, same
 * expression) -- but this fork's own `Template::loadThemeJson()`
 * (`Template.php:1277`) always bakes an explicit `false` into
 * `$themeconf['load_parent_css']` when `theme.json` doesn't set
 * `loadParentCss`, unlike legacy's "falls through to `$load_css`"
 * default. Leaving `loadParentCss` unset here would silently stop the
 * parent `default` theme's own `theme.css` (and its `s26` icon set) from
 * loading at all -- a real behavior regression this theme's own
 * override-only CSS depends on, not a cosmetic nicety.
 */
final class Theme implements ExtensionInterface
{
    // No property to hold ExtensionContext: nothing below ever reads it
    // (no event handlers, no settings, no maintain hooks -- see class
    // docblock), so boot() takes it only to satisfy the interface.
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
        // Legacy themeconf.inc.php has no add_event_handler() calls at all.
        return [];
    }
}
