<?php

declare(strict_types=1);

namespace Piwigo\Theme\Sakurabw;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of sakurabw/themeconf.inc.php (P27, piwigo17-rewrite-sql).
 *
 * The legacy $themeconf array declares only static configuration --
 * 'name', 'parent' => 'default', 'icon_dir', 'mime_icon_dir' -- all of
 * which now live in theme.json (parent/iconDir/mimeIconDir). There is
 * no add_event_handler() call anywhere in themeconf.inc.php, and no
 * admin/maintain.inc.php file at all, so this theme has zero real
 * behavior to translate: no event subscriptions, no lifecycle logic.
 * The theme is presentation-only -- its CSS (theme.css, menu.css,
 * fix-ie5-ie6.css) overrides the 'default' parent theme's own styles.
 *
 * theme.json deliberately omits loadParentCss: the legacy $themeconf
 * array never sets 'load_parent_css' itself, and the porting guide
 * (../piwigo16-themes/CLAUDE.md) only carries fields the legacy file
 * actually declares. Note this is not quite behavior-neutral: this
 * fork's own Template::setTheme() (src/Piwigo/Template/Template.php)
 * defaults an *omitted* load_parent_css to the caller's $load_css
 * (true), same as the legacy engine's own default -- but the
 * theme.json -> internal-array bridge (Template.php's own
 * loadParentCss-reading code) defaults an absent theme.json key to
 * false instead, per ThemeManifest's own schema default. A live
 * install should confirm the 'default' parent theme's base CSS still
 * loads underneath sakurabw's own overrides; if not, add
 * "loadParentCss": true to theme.json.
 *
 * boot() stores the context for interface-contract consistency, even
 * though nothing here currently reads from it.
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
