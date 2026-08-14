<?php

declare(strict_types=1);

namespace Piwigo\Theme\PureFreaky;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of Pure_freaky_1.3.0/themeconf.inc.php (P27, this fork's
 * piwigo17-rewrite-sql).
 *
 * Pure_freaky is a pure presentation child theme of 'Pure_default'
 * (CSS + images only, inheriting its icon/mime-icon assets from that
 * parent, colorscheme 'clear' -> 'light'; see theme.json). Confirmed by
 * directly reading every file under the legacy theme's own directory --
 * not just trusting THEME_PORTING_AUDIT.md's "fully clean" row:
 *
 * - themeconf.inc.php declares no `add_event_handler()` call at all, so
 *   there is nothing to translate into subscribedEvents().
 * - There is no admin/maintain.inc.php (no admin/ directory at all), so
 *   there is no legacy ThemeMaintain::activate()/deactivate()/delete()
 *   to map onto the 5-hook ExtensionInterface lifecycle.
 * - No pwg_query()/conf_update_param()/conf_delete_param(), no
 *   $_SESSION, no pwg_mail(), no global $template/$user/$conf access
 *   anywhere in the theme.
 *
 * Every lifecycle/event method below is therefore a genuine, correct
 * no-op -- not a placeholder standing in for unfinished work.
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
