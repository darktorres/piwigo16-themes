<?php

declare(strict_types=1);

namespace Piwigo\Theme\OSGlass;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of OS_glass_2.4.0/themeconf.inc.php (P27, this fork's
 * piwigo17-rewrite-sql).
 *
 * Most of the legacy `$themeconf` array is declarative-only and has a
 * direct `theme.json` field, translated there instead of here:
 * 'name'/'parent'/'icon_dir'/'mime_icon_dir'/'local_head' map onto
 * name/parent/iconDir/mimeIconDir/localHead.
 *
 * The remaining legacy keys -- 'activable', 'add_menu_on_public_pages',
 * 'Exclude', 'tab_system', 'tab_closed' -- are the old Piwigo 1.x
 * "activable child theme" tab/menu-visibility system (OS_default's own
 * per-page tab/menu switcher). None of them have any consumer left
 * anywhere in this fork: 'activable' is read once, by
 * ExtensionScanner/ThemesInstalledPageRenderer, but only as a
 * legacy-format-only concept -- ThemeManifest has no field for it at
 * all, and every theme.json-scanned entry is always treated as
 * activable=true. The other four ('add_menu_on_public_pages', 'Exclude',
 * 'tab_system', 'tab_closed') have zero references anywhere in this
 * fork's src/ tree (confirmed by grep) -- their only real consumer was
 * OS_default's own Smarty menubar/section .tpl files, and OS_default has
 * not been ported to this fork.
 *
 * The theme's one real runtime hook, `add_event_handler('init',
 * 'dynamic_tab', 20)`, called `$template->assign(['tab_system' => ...,
 * 'tab_closed' => ...])` to feed those same two flags to that (Smarty
 * -only) parent template. There is genuinely no destination for this
 * here: `Template::assign()` is private on this fork's own `Template`
 * (same reasoning `elegant_17.0.0`'s own port documents), there is no
 * `ExtensionContext` accessor for generic template-variable injection,
 * and the two variables it fed have no reader anywhere in this fork's
 * Latte templates (confirmed by grep -- unsurprising, since the
 * Smarty template that would have read them doesn't exist here).
 * `subscribedEvents()` is correctly empty: there is nothing left to
 * subscribe to, not an oversight.
 *
 * Everything else the legacy theme does is pure static CSS/JS: `theme.css`
 * (unchanged) and `local_head.tpl`, hand-translated into `local_head.latte`
 * (Smarty `{combine_script}`/`{footer_script}`/`{html_head}` block tags
 * have no equivalent tag names in Latte -- they map onto
 * `Template::combineScript()`/`footerScript()`/`htmlHead()`, called via
 * `{do ...}`). The `{html_head}` block's inline `<script>` (jQuery cookie
 * plugin + accordion/tooltip init) uses `.tipTip({delay: 0, ...})`-style
 * object literals -- `{identifier` immediately after `{` is exactly the
 * shape Latte's own tag lexer can mistake for an (unknown, therefore
 * fatal) custom tag, unlike the plain `{` + whitespace/`}` patterns
 * elsewhere in this theme's scripts. Rather than risk that, the same
 * unchanged JS was moved out to a real static asset, `tooltips-init.js`,
 * loaded the same way scripts.js/scripts_pp.js are loaded in
 * `elegant_17.0.0/local_head.latte`: a plain `{do combineScript(...)}`
 * declaration, no inline capture involved.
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
