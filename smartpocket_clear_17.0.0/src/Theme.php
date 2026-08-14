<?php

declare(strict_types=1);

namespace Piwigo\Theme\SmartpocketClear;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of smartpocket_clear_2.4.b/themeconf.inc.php (P27.6, this fork's
 * piwigo17-rewrite-sql). The legacy themeconf.inc.php is a bare
 * `$themeconf = [...]` array with no functions and no
 * add_event_handler() calls, and the legacy theme directory ships no
 * admin/maintain.inc.php at all -- so there is genuinely nothing to
 * translate into subscribedEvents() or the 5 lifecycle methods. All
 * stay empty no-ops, matching ExtensionInterface's uniform contract.
 * boot() needs no ExtensionContext state for the same reason, so it
 * doesn't bother storing $context on $this.
 *
 * theme.json carries every real fact the legacy $themeconf array held:
 * 'name' => 'smartpocket-clear' -> theme.json 'name' (seeded from this
 * theme's own manifest.json catalog entry per the porting instructions,
 * not invented), 'parent' => 'smartpocket' -> theme.json 'parent'.
 * loadParentCss is set to true even though legacy themeconf.inc.php
 * never declared a 'load_parent_css' key, because this theme's own
 * theme.css is literally just `@import "jquery.mobile.css";` -- all of
 * its actual page presentation comes from its parent 'smartpocket'
 * theme's own CSS, so the new fork's real default (Template::
 * loadThemeJson() treats an unset loadParentCss as false) would
 * silently drop that inherited styling if left unset here.
 *
 * One legacy $themeconf key has NO equivalent theme.json field:
 * 'mobile' => true. Confirmed deliberate on this fork's side, not an
 * oversight needing a workaround here -- read directly from
 * PluginConfig\ThemeManifest's own docblock: 'mobile' is a
 * legacy-scanner-only concept tied to the CurrentConfig::mobileTheme
 * admin config, and Admin\Extensions\ExtensionScanner::scanTheme()
 * hardcodes 'mobile' => false for every manifest-based theme
 * unconditionally -- no bundled or third-party theme.json-driven theme
 * can declare itself the site's mobile theme in this fork today. That
 * means this port cannot preserve the legacy behavior of
 * auto-switching non-desktop visitors to this theme, or the "only one
 * mobile theme may be active" admin activation check -- a known,
 * fork-wide gap that predates this port, not something specific to
 * smartpocket_clear.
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
