<?php

declare(strict_types=1);

namespace Piwigo\Theme\MockTestTheme;

use Closure;
use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * A mock theme whose only job is to be listed.
 *
 * The catalog this repo mirrors tops out at piwigo_compat 16, so a 17.x
 * install sees an empty "Add a new theme" tab and the row-rendering half of
 * themes_new.latte is unreachable -- no fixture, no test. This declares 17
 * compatibility so that page has something to render.
 *
 * It is not a port: it inherits `default` wholesale, adds no template or
 * stylesheet of its own, and every lifecycle hook is empty.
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
     * @return array<class-string, Closure|list<Closure>>
     */
    public function subscribedEvents(): array
    {
        return [];
    }
}
