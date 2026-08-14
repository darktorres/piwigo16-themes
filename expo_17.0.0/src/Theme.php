<?php

declare(strict_types=1);

namespace Piwigo\Theme\Expo;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of expo-1.0.1/themeconf.inc.php (P27, piwigo17-rewrite-sql).
 *
 * The legacy themeconf.inc.php declares only `$themeconf = ['name' =>
 * 'expo', 'parent' => 'default']` -- no `add_event_handler()` call, no
 * `local_head` fragment, nothing else. `expo` is a pure CSS override
 * on top of the `default` parent theme (dark background, groove
 * picture frames, a Papyrus/Comic-Sans font stack), carried here as
 * theme.css. There's also no `admin/maintain.inc.php` in the legacy
 * directory, so all 5 lifecycle hooks below are empty no-ops -- there
 * is genuinely nothing for them to do.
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
