<?php

declare(strict_types=1);

namespace Piwigo\Theme\Wipi;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of wipi_14.a/themeconf.inc.php (P27, this fork's piwigo17-rewrite-sql).
 *
 * The legacy `themeconf.inc.php` declares only `'theme' => 'wipi'` and
 * `'parent' => 'default'` -- no `add_event_handler()` call, no config
 * blob, no `admin/upgrade.inc.php` include. wipi has no
 * `admin/maintain.inc.php` either (confirmed by directory listing, and by
 * `THEME_PORTING_AUDIT.md`'s own `wipi_14.a` row: `Maintain: none`). So
 * unlike `language_switch` or the WIP `elegant` port, there is genuinely
 * nothing to translate here beyond the static `theme.css` + `images/`
 * assets and the `parent: "default"` inheritance link, which now lives in
 * `theme.json` instead of this class. All five lifecycle hooks and
 * `subscribedEvents()` are real, intentional no-ops.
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
