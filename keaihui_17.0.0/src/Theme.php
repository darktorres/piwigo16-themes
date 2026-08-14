<?php

declare(strict_types=1);

namespace Piwigo\Theme\Keaihui;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of Keaihui_1.0/themeconf.inc.php (P27.6, piwigo17-rewrite-sql).
 *
 * Keaihui is a purely presentational theme: its legacy themeconf.inc.php
 * declares only the static `$themeconf` array (name/parent/icon_dir/
 * mime_icon_dir/local_head/load_parent_local_head/load_parent_css) --
 * all of it now expressed declaratively in theme.json instead. It
 * registers zero `add_event_handler()` calls, so there is nothing to
 * translate into subscribedEvents(). There is also no `admin/
 * maintain.inc.php` under Keaihui_1.0/ (confirmed: no `admin/` directory
 * at all), so there is no legacy activate()/deactivate()/delete() logic
 * to map onto the 5 lifecycle hooks below -- they stay empty no-ops,
 * same as the "no legacy equivalent" install()/update() case CLAUDE.md
 * documents for every theme port.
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
