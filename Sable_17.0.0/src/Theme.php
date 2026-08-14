<?php

declare(strict_types=1);

namespace Piwigo\Theme\Sable;

use Closure;
use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of Sable_2.0.0/themeconf.inc.php (P27.6, piwigo17-rewrite-sql).
 *
 * Sable is a pure CSS/icon reskin of the legacy yoga/Sylvia template:
 * its own themeconf.inc.php declares only static config -- 'template'
 * (yoga), 'theme' (Sable), 'icon_dir', 'admin_icon_dir', 'mime_icon_dir',
 * and an inline 'local_head' IE-only stylesheet link -- with zero
 * add_event_handler() calls and zero other PHP logic. There is also no
 * admin/maintain.inc.php anywhere under Sable/ (confirmed by directory
 * listing, not assumed), so none of the 3 legacy ThemeMaintain hooks
 * exist to map either.
 *
 * Net result: no real behavior to translate. All 5 ExtensionInterface
 * lifecycle hooks are empty no-ops and subscribedEvents() is empty,
 * same shape as this fork's own themes/default/src/Theme.php. Every
 * other legacy fact (icon_dir/mime_icon_dir/local_head) moved onto
 * theme.json's declarative fields instead of PHP: 'iconDir'/
 * 'mimeIconDir' (translated from 'template/yoga/theme/Sable/...' to
 * this fork's flat 'themes/Sable/...' layout) and 'localHead'
 * (local_head.latte, since theme.json's localHead expects a file path,
 * not the legacy inline HTML string). 'admin_icon_dir' pointed at the
 * shared yoga template's own admin icons, not anything Sable-specific,
 * and has no field in this fork's theme.schema.json to carry it to --
 * dropped, no Sable-owned data lost. theme.css itself needs no wiring
 * here either: themes/default/template/header.latte auto-combines
 * 'themes/<id>/theme.css' by naming convention alone.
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
