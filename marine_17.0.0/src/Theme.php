<?php

declare(strict_types=1);

namespace Piwigo\Theme\Marine;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of marine-1.0.0/themeconf.inc.php (P27.6, this fork's
 * piwigo17-rewrite-sql). The legacy manifest is as minimal as it gets --
 * `$themeconf = ['name' => 'marine', 'parent' => 'default']` -- no
 * `add_event_handler()` calls at all, so there is no page-rendering
 * behavior to translate; `theme.css` (backgrounds/colors/borders for a
 * marine/kayak-themed palette) plus `img/bckgnd.png` do all the real
 * work, unchanged, loaded the same way any child theme's own CSS is.
 *
 * marine-1.0.0/ also ships no `admin/maintain.inc.php`, so there is no
 * legacy activate()/deactivate()/delete() to map onto this interface's
 * 5 lifecycle hooks -- all 5 are empty no-ops here, same as this fork's
 * own DummyTheme_maintain fallback would produce for a theme with no
 * maintain file at all.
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
