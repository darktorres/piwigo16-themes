<?php

declare(strict_types=1);

namespace Piwigo\Theme\Greenpixel;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of Greenpixel_1.0.1/themeconf.inc.php (P27.6, this fork's
 * piwigo17-rewrite-sql). The legacy file declares only a static
 * $themeconf array (name/parent/icon_dir/mime_icon_dir) -- zero
 * add_event_handler() calls, zero other PHP logic, and there is no
 * Greenpixel_1.0.1/admin/maintain.inc.php at all. So there is nothing
 * real to translate into an event handler or a lifecycle hook: every
 * method below is a structural no-op required by ExtensionInterface's
 * uniform contract, not a stand-in for legacy behavior that got lost.
 *
 * The static config itself moved to theme.json: 'parent' => 'Sylvia'
 * became "parent": "Sylvia", and 'icon_dir'/'mime_icon_dir' became
 * "iconDir"/"mimeIconDir" with the same values. "loadParentCss": true
 * is a faithful (not invented) translation of legacy behavior verified
 * directly in piwigo16/include/template.class.php's set_theme(): when
 * a theme declares 'parent' without its own 'load_parent_css' override,
 * the recursive call passes down the caller's own $load_css, which
 * defaults true at the top of the chain -- so Greenpixel's parent CSS
 * (Sylvia's) loads by default in the legacy engine even though the key
 * is never literally written in Greenpixel's own themeconf.inc.php.
 * This fork's own theme.schema.json defaults loadParentCss to false,
 * so leaving it unset here would silently change real behavior for a
 * theme whose own stylesheet (theme.css) is override-only and depends
 * on the parent's base rules.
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
