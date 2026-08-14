<?php

declare(strict_types=1);

namespace Piwigo\Theme\Heritage;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of heritage-1.0.0/themeconf.inc.php (P27, this fork's
 * piwigo17-rewrite-sql). The legacy `$themeconf` array only declares
 * `'name' => 'heritage'` and `'parent' => 'default'` -- no
 * `add_event_handler()` call anywhere in the theme, no
 * `admin/maintain.inc.php` (so no legacy `ThemeMaintain` hooks to map),
 * and no raw DB access, `$_SESSION` use, `pwg_mail()`, or admin
 * settings page (confirmed by reading every file under the legacy
 * `heritage-1.0.0/` directory directly, not just the static
 * THEME_PORTING_AUDIT.md "clean" row). `theme.css` overrides
 * `default`'s palette (wine-colored background, dusty-pink headers,
 * cream text/frames) purely through the standard parent-inheritance
 * mechanism declared in `theme.json` (`"parent": "default"`), which
 * needs no PHP-side behavior at all.
 *
 * All 5 lifecycle hooks and subscribedEvents() are empty no-ops: there
 * is genuinely nothing to boot, install, activate, deactivate,
 * uninstall, update, or subscribe to for this theme.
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
