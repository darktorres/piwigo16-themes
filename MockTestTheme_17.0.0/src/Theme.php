<?php

declare(strict_types=1);

namespace Piwigo\Theme\MockTestTheme;

use Closure;
use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * A mock theme whose main job is to be listed.
 *
 * The catalog this repo mirrors tops out at piwigo_compat 16, so a 17.x
 * install sees an empty "Add a new theme" tab and the row-rendering half of
 * themes_new.latte is unreachable -- no fixture, no test. This declares 17
 * compatibility so that page has something to render.
 *
 * It is not a port: it inherits `default`'s own pages almost entirely,
 * and every lifecycle hook here is empty. `template/layout.latte` +
 * `template/index.latte` are the one deliberate exception (P29.6-U,
 * docs/PLAN.md, piwigo17-rewrite): a minimal, real, packaged override
 * pair mirroring modus's exact override shape (an absolute-path jump
 * into `default`'s own page template, which itself reaches its own
 * `layout.latte` via a *bare* reference), giving
 * `MockTestThemeTemplateOverrideTest.php` a regression test for the
 * theme-chain-aware Latte loader (`Piwigo\Template\Latte\
 * ThemeChainLoader`) independent of any real theme port.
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
