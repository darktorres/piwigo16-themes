<?php

declare(strict_types=1);

namespace Piwigo\Theme\StrippedCuiseBloc;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of stripped_cuise_bloc_1.0.1/themeconf.inc.php (P27.6, this
 * fork's piwigo17-rewrite-sql). themeconf.inc.php declares no
 * add_event_handler() calls at all -- it is a purely declarative
 * $themeconf array (name/parent/icon_dir/img_dir/local_head/
 * load_parent_local_head), and the legacy zip ships no
 * admin/maintain.inc.php, so there is no maintain hook to translate
 * either. Every field the legacy array declared maps onto a theme.json
 * field instead (parent, loadParentLocalHead, iconDir, imgDir,
 * mimeIconDir) -- see theme.json. loadParentCss is also set explicitly
 * to true even though the legacy array never declares a 'load_css' key:
 * confirmed by reading Template::setTheme() in both forks, an absent
 * key there falls through to the caller's own $load_css (true for the
 * active theme), so the legacy default really was "load the parent's
 * CSS." This fork's own loadThemeJson() instead defaults an absent
 * loadParentCss to a hardcoded false, so leaving it unset here would be
 * a real behavior change, not a faithful port.
 *
 * The one real content translation: legacy local_head.tpl existed only
 * to {php}-echo a <link> to a dynamically generated theme.css.php --
 * itself just static CSS wrapped in PHP, every value it printed was a
 * hardcoded literal, never a setting/DB/session read. Its computed
 * output is reproduced directly as this theme's own static theme.css,
 * which themes/default/template/header.latte (and standard_pages)
 * already auto-loads for every theme in the chain via
 * combineCss("themes/<id>/theme.css") -- confirmed by reading that
 * template directly. local_head.tpl's own job is therefore already
 * done, so it is not carried over and theme.json declares no localHead.
 * See this theme's own README.md for the two pre-existing theme.css.php
 * bugs preserved as-is in the compiled theme.css.
 *
 * All 5 ExtensionInterface hooks are genuine no-ops: nothing here reads
 * or writes settings, and there is no maintain file to translate
 * activate()/deactivate()/delete() from.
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
