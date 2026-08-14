<?php

declare(strict_types=1);

namespace Piwigo\Theme\PureClearBlue;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of Pure_clear_blue_1.3.0/themeconf.inc.php (P27.6, this fork's
 * piwigo17-rewrite-sql). The legacy file declares only a static
 * $themeconf array (name/parent/icon_dir/mime_icon_dir/colorscheme) --
 * zero add_event_handler() calls, zero other PHP logic, and there is no
 * Pure_clear_blue_1.3.0/admin/maintain.inc.php at all. So there is
 * nothing real to translate into an event handler or a lifecycle hook:
 * every method below is a structural no-op required by
 * ExtensionInterface's uniform contract, not a stand-in for legacy
 * behavior that got lost.
 *
 * The static config itself moved to theme.json:
 * - 'parent' => 'Pure_default' became "parent": "Pure_default" (a real
 *   dependency that has not itself been ported to this fork yet -- see
 *   README.md's "Known gaps").
 * - 'icon_dir'/'mime_icon_dir' both pointed at the PARENT theme's own
 *   assets ('themes/Pure_default/icon' / '.../icon/mimetypes/'), not at
 *   this theme's own directory, so they are deliberately left unset in
 *   theme.json rather than carried over literally: this fork's own
 *   theme.schema.json already resolves an unset iconDir/mimeIconDir to
 *   the parent theme's value (Template::loadThemeJson()'s own docblock),
 *   which is exactly the path the legacy value pointed at. (This
 *   theme's own icon/sprite.png is a separate, unrelated CSS sprite
 *   consumed directly by theme.css's `.pwg-icon` rule via a plain
 *   relative url(), nothing to do with the icon_dir/mime_icon_dir
 *   manifest concept.)
 * - "loadParentCss": true is a faithful (not invented) translation of
 *   real legacy behavior, verified directly in
 *   piwigo16/include/template.class.php's set_theme(): when a theme
 *   declares 'parent' without its own 'load_parent_css' override, the
 *   recursive call passes down the caller's own $load_css, which
 *   defaults true at the top of the chain -- so Pure_clear_blue's parent
 *   CSS (Pure_default's) loads by default in the legacy engine even
 *   though the key is never literally written in this theme's own
 *   themeconf.inc.php. This fork's own theme.schema.json defaults
 *   loadParentCss to false instead, so leaving it unset here would
 *   silently drop CSS that this theme's own override-only stylesheet
 *   (theme.css) depends on.
 * - 'colorscheme' => 'clear' became "colorscheme": "light". Legacy
 *   Piwigo 2.x themes use a binary 'clear'/'dark' vocabulary (confirmed
 *   across this whole catalog's other themeconf.inc.php files); this
 *   fork's theme.schema.json narrows the same binary choice to
 *   "light"/"dark". theme.css's own palette (light #EDF0F3/#CAD8E1
 *   backgrounds, dark #696969 text) independently confirms 'clear' here
 *   means "light", not a guess.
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
