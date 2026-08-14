<?php

declare(strict_types=1);

namespace Piwigo\Theme\Orange;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of Orange/themeconf.inc.php (P27.6, piwigo17-rewrite-sql).
 *
 * The legacy `themeconf.inc.php` is pure static config -- a
 * `'template' => 'yoga', 'theme' => 'Orange', 'icon_dir' => ...,
 * 'mime_icon_dir' => ..., 'local_head' => ...` array, no
 * `add_event_handler()` calls at all, and there is no
 * `admin/maintain.inc.php` in the legacy source (confirmed: no `admin/`
 * directory exists under `Orange/`). There is therefore no hook logic
 * to translate and no lifecycle behavior to implement -- every field
 * that has a live counterpart moved to `theme.json` instead
 * (`parent`/`loadParentCss` for the old `'template' => 'yoga'` pairing,
 * `iconDir`/`mimeIconDir` for `'icon_dir'`/`'mime_icon_dir'`,
 * `localHead` for `'local_head'`). This class exists only because
 * `ExtensionInterface` requires an implementation to boot.
 *
 * `'admin_icon_dir'` (legacy: `'template/yoga/icon/admin'`, the shared
 * template's own admin-icon path, not Orange's own) has no counterpart
 * in `theme.schema.json` at all and none is needed here -- this fork's
 * admin UI icons live under the separate `themes/admin/*` theme
 * packages, unrelated to a front-end theme like this one.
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
