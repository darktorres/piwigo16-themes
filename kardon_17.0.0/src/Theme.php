<?php

declare(strict_types=1);

namespace Piwigo\Theme\Kardon;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of kardon_2.7.a/themeconf.inc.php (P27, piwigo17-rewrite-sql).
 *
 * kardon_2.7.a's own themeconf.inc.php declares zero `add_event_handler()`
 * calls and the theme ships no `admin/maintain.inc.php` at all -- so
 * `subscribedEvents()` returning an empty array and all 5 lifecycle
 * methods staying empty no-ops are both the *correct* outcome here, not a
 * shortcut (same "genuinely all no-ops" case
 * `../piwigo16-plugins/CLAUDE.md` documents for `language_switch`, and
 * `../piwigo16-themes/CLAUDE.md`'s own `DummyTheme_maintain` fallback for
 * a theme with no `admin/maintain.inc.php`).
 *
 * Every field of the legacy `$themeconf` array translates directly onto
 * `theme.json`: `parent` -> `parent`, `icon_dir` -> `iconDir`,
 * `load_parent_local_head` -> `loadParentLocalHead`. `load_parent_css`
 * itself was never declared by the legacy file, which under the legacy
 * Smarty-array loader (`Template::setTheme()`'s own `$load_css` parameter,
 * default `true`) means CSS inheritance was implicitly *on* -- so
 * `theme.json` explicitly sets `"loadParentCss": true` to preserve that,
 * matching `elegant_17.0.0`'s own identical precedent (its legacy
 * `themeconf.inc.php` never declared `load_parent_css` either).
 *
 * Two real, deliberate omissions, not oversights:
 *
 * - `'colorscheme' => 'clear'` is dropped. `theme.schema.json`'s own
 *   `colorscheme` field is a real, enforced `enum: ["dark", "light"]` --
 *   confirmed by reading `ThemeRegistry`'s own opis/json-schema
 *   validation call, not assumed -- and `'clear'` is neither, so setting
 *   it verbatim would make `ThemeRegistry::loadManifest()` throw
 *   `ThemeValidationException` outright, not silently degrade. Omitting
 *   the field (schema's own documented behavior: "omit when the theme
 *   inherits its colorscheme from its parent") is the only
 *   schema-compliant option that doesn't invent a value neither the
 *   legacy source nor the new enum actually gives.
 * - `$conf['language_switch_display_as'] = 'listbox';` (a bare global
 *   write, outside the `$themeconf` array) is not ported. Two independent
 *   reasons: (1) grepping this key across both `language_switch_16.3.0`
 *   (the legacy plugin as it exists in this fork today) and its own
 *   `language_switch_17.0.0` port turns up zero readers -- the key has no
 *   live effect regardless of whether it's set; (2) even if it did,
 *   `ExtensionContext` has no non-persisting way to replicate an
 *   in-memory-only `$conf` override -- `setSetting()` wraps
 *   `ConfigService::confUpdateParam()`, which always `UPSERT`s into the
 *   `config` DB table (confirmed by reading its source), a real,
 *   persisted write into a *different* extension's own settings key on
 *   every single page load, with no legacy-equivalent lifecycle to undo
 *   it once kardon stops being the active theme. Faithfully replicating a
 *   dead, request-scoped-only override isn't worth that real divergence.
 *
 * The two legacy Smarty template overrides (`template/menubar.tpl`,
 * `template/slideshow.tpl`) are deliberately not carried into this port --
 * see README.md. Neither the plugin- nor theme-porting guide describes a
 * Latte equivalent for a raw per-theme Smarty template override, and
 * guessing one isn't a translation.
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
