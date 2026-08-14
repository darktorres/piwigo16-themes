<?php

declare(strict_types=1);

namespace Piwigo\Theme\VerticalWhite;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of VerticalWhite_2.7.a/themeconf.inc.php (P27.6, this fork's
 * piwigo17-rewrite-sql). The legacy file declares only a static
 * $themeconf array ('theme' => 'VerticalWhite', 'parent' => 'default',
 * 'colorscheme' => 'clear') -- zero add_event_handler() calls, zero
 * other PHP logic, and there is no VerticalWhite_2.7.a/admin/
 * maintain.inc.php at all (no admin/ directory in the legacy theme).
 * So there is nothing real to translate into an event handler or a
 * lifecycle hook: every method below is a structural no-op required by
 * ExtensionInterface's uniform contract, not a stand-in for legacy
 * behavior that got lost.
 *
 * The static config itself moved to theme.json:
 * - 'parent' => 'default' became "parent": "default" -- a real
 *   dependency, but one already bundled and ported in this fork
 *   (themes/default/theme.json), so no missing-parent gap here.
 * - "loadParentCss": true is a faithful (not invented) translation of
 *   real legacy behavior, independently verified directly in
 *   piwigo16/include/template.class.php's set_theme(): a theme that
 *   declares 'parent' without its own 'load_parent_css' override gets
 *   the caller's own $load_css value passed down the recursive call,
 *   which defaults true at the top of the chain -- so VerticalWhite's
 *   parent CSS (default theme's) loads by default in the legacy engine
 *   even though the key is never literally written in this theme's own
 *   themeconf.inc.php. This fork's own theme.schema.json defaults
 *   loadParentCss to false instead, so leaving it unset here would
 *   silently drop the base layout CSS that this theme's own
 *   override-only theme.css (color/border tweaks only, no layout rules)
 *   depends on.
 * - 'colorscheme' => 'clear' became "colorscheme": "light". Legacy
 *   Piwigo 2.x themes use a binary 'clear'/'dark' vocabulary (confirmed
 *   across this catalog's other themeconf.inc.php files); this fork's
 *   theme.schema.json narrows the same binary choice to "light"/"dark".
 *   theme.css's own palette (white #ffffff backgrounds, dimgray #696969
 *   text) independently confirms 'clear' here means "light", not a
 *   guess.
 *
 * Assets: theme.css and icons_sprite_hover.png (theme.css's own
 * `A:hover .pwg-icon { background-image: url(icons_sprite_hover.png); }`
 * rule) copied over unchanged. screenshot.png and pem_metadata.txt
 * copied over unchanged too -- screenshot.png is a real, convention-based
 * asset (Admin\Extensions\ExtensionScanner looks for
 * <themeDir>/screenshot.png directly to populate the admin themes list
 * thumbnail). The legacy top-level index.php (a plain "redirect to
 * parent" directory-listing guard stub) and obsolete.list (PEM-catalog
 * bookkeeping listing which parent-theme files this child intentionally
 * does not override -- nothing under this fork reads it) were both
 * dropped as dead weight, not load-bearing at runtime.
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
