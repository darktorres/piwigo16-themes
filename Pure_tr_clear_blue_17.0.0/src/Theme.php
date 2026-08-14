<?php

declare(strict_types=1);

namespace Piwigo\Theme\PureTrClearBlue;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of Pure_tr_clear_blue_1.3.0/themeconf.inc.php (P27, this fork's
 * piwigo17-rewrite-sql). The legacy themeconf.inc.php declares nothing
 * but a plain $themeconf array (name/parent/icon_dir/mime_icon_dir/
 * colorscheme) -- no add_event_handler() call anywhere in it, and no
 * admin/maintain.inc.php exists in the legacy source tree (confirmed by
 * a full file listing of Pure_tr_clear_blue_1.3.0/, not assumed from the
 * "fully clean" static-audit row alone). So there are zero legacy hooks
 * to translate and zero maintain-lifecycle behavior to carry over: every
 * ExtensionInterface method here is a genuine no-op, not a stub standing
 * in for something unported.
 *
 * name/parent/icon_dir/mime_icon_dir/colorscheme all moved to theme.json
 * (id/parent/colorscheme -- iconDir/mimeIconDir deliberately omitted so
 * they keep inheriting from the "Pure_default" parent theme the same way
 * the legacy value already pointed at that parent's own icon assets
 * rather than this theme's own).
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
