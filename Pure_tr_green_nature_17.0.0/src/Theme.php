<?php

declare(strict_types=1);

namespace Piwigo\Theme\PureTrGreenNature;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of Pure_tr_green_nature_1.4/themeconf.inc.php (P27.6,
 * piwigo17-rewrite-sql). The legacy $themeconf array is pure static
 * configuration -- 'name', 'parent', 'icon_dir', 'mime_icon_dir' -- and
 * declares zero add_event_handler() calls, confirmed by reading the
 * whole file, not assumed from the "fully clean" audit row alone. There
 * is also no admin/maintain.inc.php anywhere under the legacy theme
 * (confirmed by directory listing), so none of ExtensionInterface's 5
 * lifecycle hooks stand in for missing legacy behavior -- they are
 * genuine no-ops, and subscribedEvents() is genuinely empty.
 *
 * The 4 legacy config keys all map onto theme.json fields instead of
 * PHP: 'name' -> name, 'parent' -> parent ('Pure_default', itself not
 * yet ported to piwigo17-rewrite-sql -- ThemeRegistry::resolveParentChain()
 * stops the walk at a missing/unmanifested ancestor without crashing,
 * so this is a safe dangling reference, not a bug), 'icon_dir' ->
 * iconDir, 'mime_icon_dir' -> mimeIconDir. See theme.json.
 *
 * theme.css + images/ are static assets resolved by the same
 * root-relative path convention the legacy theme already used, and
 * language/<lang>/about.html is discovered directly by
 * AboutController's own lang()->load('about.html', themesPath.$id.'/')
 * call -- nothing in this class needs to serve any of it.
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
