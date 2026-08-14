<?php

declare(strict_types=1);

namespace Piwigo\Theme\VimagesWhite2;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of vimages_white_2/themeconf.inc.php (P27.6, this fork's
 * piwigo17-rewrite-sql). Read in full: no `add_event_handler()` call
 * anywhere in the legacy theme (confirmed by grep, not assumed), and no
 * `admin/maintain.inc.php` file at all -- so, unlike `elegant_17.0.0`'s
 * WIP or `language_switch_17.0.0`, there is genuinely zero PHP behavior
 * to translate here. All 5 `ExtensionInterface` lifecycle hooks are
 * empty no-ops and `subscribedEvents()` returns an empty array.
 *
 * The legacy `themeconf.inc.php` itself isn't the modern "child theme"
 * shape either -- it's a PhpWebGallery/Piwigo-1.x "multi-template"
 * theme (`'template' => 'yoga'`, `'template_dir' => 'template/yoga'`):
 * `yoga` supplied the actual page-rendering templates, and this theme
 * only ever shipped CSS (theme.css/menu.css) + a custom icon set + one
 * IE-only stylesheet on top of it. `yoga` has no equivalent in this
 * fork (only `default`/`standard_pages`/`admin` ship real templates),
 * so `theme.json` sets `"parent": "default"` + `"loadParentCss": true`
 * -- the modern equivalent of "skin a base template's own markup with
 * my own CSS/icons," matching this legacy theme's real intent, and the
 * same choice `elegant_17.0.0`'s own WIP already made for an actual
 * modern child theme. `iconDir` points at this theme's own custom icon
 * set (a real override, same as legacy `icon_dir`); `mimeIconDir` is
 * deliberately left unset so it inherits `default`'s own value -- the
 * legacy `mime_icon_dir` pointed at plain `yoga`-wide mimetype icons,
 * never a vimages_white_2-specific set, so there is nothing theme-owned
 * to declare here.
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
