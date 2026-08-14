<?php

declare(strict_types=1);

namespace Piwigo\Theme\SimpleWhite;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of white_2.7.a/themeconf.inc.php (P27.6, piwigo17-rewrite-sql).
 *
 * The legacy themeconf.inc.php declares nothing beyond 'name', 'parent'
 * and 'colorscheme' -- no add_event_handler() call, no
 * admin/maintain.inc.php (confirmed absent on disk), no config blob, no
 * PHP logic at all. This is a pure CSS override sitting on top of the
 * 'simple' parent theme (theme.css only replaces a handful of
 * colors/borders), so there is nothing to translate into
 * subscribedEvents() or the 5 lifecycle hooks -- they are genuine
 * no-ops, not stubs standing in for something unported.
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
