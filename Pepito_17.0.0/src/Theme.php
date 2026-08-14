<?php

declare(strict_types=1);

namespace Piwigo\Theme\Pepito;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of Pepito/themeconf.inc.php (P27.6, this fork's
 * piwigo17-rewrite-sql). The legacy $themeconf array declares only
 * static presentation metadata -- name, parent ('default'), icon_dir,
 * mime_icon_dir -- with zero add_event_handler() calls anywhere in the
 * theme and no admin/maintain.inc.php file at all. Those fields map
 * directly onto theme.json (parent/loadParentCss/iconDir/mimeIconDir)
 * instead of PHP, so this theme has zero real hooks to translate: all 5
 * ExtensionInterface lifecycle methods are empty no-ops and
 * subscribedEvents() returns an empty array.
 *
 * loadParentCss is explicitly set to true in theme.json even though the
 * legacy themeconf.inc.php never declares 'load_parent_css': legacy
 * Template::set_theme() defaults that key to whatever $load_css already
 * is for the current recursion (true at the top-level call), so the
 * parent ('default') theme's CSS loads before this theme's own by
 * default -- and theme.css here relies on that cascade, overriding
 * selectors (BODY, #theHeader H1, #imageHeaderBar, etc.) that only
 * exist because 'default''s own screen.css loaded first. This fork's
 * own schema instead defaults loadParentCss to false, so it must be
 * stated explicitly here to preserve the legacy behavior.
 *
 * Confirmed by reading the legacy theme's full source (themeconf.inc.php,
 * index.php, theme.css, menu.css, fix-ie5-ie6.css) directly: no raw DB
 * access, no $_SESSION, no pwg_mail(), no admin settings page, no
 * settings of any kind.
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
