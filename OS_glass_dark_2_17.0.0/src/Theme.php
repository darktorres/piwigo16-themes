<?php

declare(strict_types=1);

namespace Piwigo\Theme\OSGlassDark2;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of OS_glass_dark_2_2.4.0/themeconf.inc.php (P27.6, this fork's
 * piwigo17-rewrite-sql). No admin/maintain.inc.php exists for this theme
 * (confirmed by directory listing and THEME_PORTING_AUDIT.md's own
 * "Maintain: none" row for OS_glass_dark_2_2.4.0), so all 5
 * ExtensionInterface lifecycle hooks are empty no-ops, per the porting
 * guide's own instruction for that case.
 *
 * The legacy themeconf.inc.php registers exactly one real hook:
 * `add_event_handler('init', 'dynamic_tab', 20)`. Its body does
 * `$template->assign(['tab_system' => get_themeconf('tab_system'),
 * 'tab_closed' => get_themeconf('tab_closed')])` -- publishing this
 * theme's own two static config values (tab_system: true, tab_closed:
 * ['mbLinks','mbTags','mbSpecials','mbIdentification']) as Smarty
 * template variables.
 *
 * Deliberately NOT translated into a subscribedEvents() entry, after
 * confirming there is no faithful translation available in this fork:
 *
 * - Template::assign() is private on this fork's Template (the same gap
 *   documented in language_switch's own Plugin.php), so there is no way
 *   to publish an arbitrary named template variable at all.
 * - Template::concat() -- the usual workaround for a private assign() --
 *   only appends an HTML string to a named page marker (e.g.
 *   PLUGIN_INDEX_ACTIONS). tab_system/tab_closed are a bool and a
 *   string list read via `{if isset($tab_system) && ...}` conditionals,
 *   not HTML markup for a marker, so concat() does not apply.
 * - The ONLY real consumers of $tab_system/$tab_closed are the PARENT
 *   theme's (OS_default) own template/menubar_*.tpl files (confirmed by
 *   grepping OS_default_2.6.3/template/*.tpl directly) -- legacy Smarty
 *   templates that have no Latte port anywhere in this fork. A
 *   whole-repo grep for tab_system/tab_closed/titre_acordeon under
 *   piwigo17-rewrite-sql/ (outside node_modules) turns up zero hits, so
 *   there is no live sink to feed even if assign() were public.
 * - Unlike elegant_17.0.0's own onInit() (which exposes its settings as
 *   a `var p_main_menu = ...;` JS global via footerScript() because that
 *   exact JS variable is read by elegant's OWN local_head.tpl), nothing
 *   in OS_glass_dark_2's own local_head.tpl references tab_system or
 *   tab_closed -- inventing a footerScript() JS global here would be new
 *   wiring, not a translation of existing wiring.
 *
 * Everything else about this theme -- theme.css, images/, tiptip/ (used
 * by local_head.latte's own combineScript() call), and local_head.latte
 * itself (translated 1:1 from local_head.tpl: the {combine_script}
 * call becomes {do combineScript(...)}, and the {html_head}/{literal}
 * wrappers are dropped since Latte needs neither -- raw <script>/<style>
 * blocks with literal braces already appear unescaped elsewhere in this
 * fork's own bundled Latte templates, e.g.
 * themes/admin/default/template/comments.latte's own inline <style>)
 * -- ports across unchanged.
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
