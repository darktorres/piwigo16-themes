<?php

declare(strict_types=1);

namespace Piwigo\Theme\Metal;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of Metal_1.2/themeconf.inc.php (P27, piwigo17-rewrite-sql).
 *
 * Metal is a pure presentation theme: its legacy themeconf.inc.php
 * declares only a static $themeconf array ('theme', 'parent',
 * 'icon_dir') -- no add_event_handler() call anywhere, so there is no
 * hook to translate into subscribedEvents(). It also ships no
 * admin/maintain.inc.php at all (confirmed by direct read, not just
 * the static audit), so all 5 ExtensionInterface lifecycle methods are
 * genuine empty no-ops, not stand-ins for an unported legacy hook.
 *
 * 'parent' => 'default' and 'icon_dir' => 'themes/Metal/icon' moved to
 * theme.json's own 'parent'/'iconDir' fields (the latter updated to
 * this theme's new lowercase installed id, 'themes/metal/icon').
 * 'load_parent_css' was never declared in the legacy file, so
 * theme.json leaves loadParentCss unset (schema default: false) rather
 * than guessing a value the original never specified.
 *
 * boot() intentionally does not store $context on a property: with no
 * event handlers and no lifecycle logic to run, nothing here would
 * ever read it back (a confirmed shipmonk.deadProperty.neverRead
 * violation otherwise -- see ThemeManifest's own docblock for the same
 * rule caught live elsewhere in this fork).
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
