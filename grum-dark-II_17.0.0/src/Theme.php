<?php

declare(strict_types=1);

namespace Piwigo\Theme\GrumDarkII;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of grum-dark-II_2.4.a/themeconf.inc.php (P27, this fork's
 * piwigo17-rewrite-sql). Confirmed by direct read: the legacy
 * themeconf.inc.php declares only `$themeconf = ['theme' => ...,
 * 'parent' => 'default', 'icon_dir' => 'themes/grum-dark-II/icon']` --
 * zero add_event_handler() calls, zero functions, zero DB/session/mail
 * access anywhere in the package. There is also no admin/maintain.inc.php
 * (no admin/ directory at all) and no root-level maintain.class.php, so
 * there is no legacy maintain hook to translate either.
 *
 * Every real behavior this theme has -- inheriting from the 'default'
 * parent theme, loading the parent's CSS before its own theme.css, and
 * overriding icon_dir to its own icon/ directory -- is expressed purely
 * declaratively in theme.json (`parent`/`loadParentCss`/`iconDir`), so
 * this class has nothing to do at runtime: subscribedEvents() is empty
 * and all 5 lifecycle methods are no-ops.
 *
 * loadParentCss is explicitly set to true in theme.json (the schema's
 * own default is false) to replicate the legacy default: reading
 * piwigo16/include/template.class.php's set_theme() directly, when a
 * theme's own themeconf.inc.php has no 'load_parent_css' key (true
 * here), the recursive parent call falls back to the CALLER's current
 * $load_css value, and the very first (child-theme) call always starts
 * with $load_css = true -- so legacy grum-dark-II always loaded
 * 'default''s CSS first, even without saying so explicitly. theme.css
 * here is override-only (targets #the_page/#menubar/.tabsheet/etc.
 * selectors already defined by the parent), so it depends on that
 * inherited base CSS to render correctly.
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
