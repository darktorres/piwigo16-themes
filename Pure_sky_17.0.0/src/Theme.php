<?php

declare(strict_types=1);

namespace Piwigo\Theme\PureSky;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of Pure_sky_1.4.0/themeconf.inc.php (P27, this fork's
 * piwigo17-rewrite-sql). Pure_sky is a pure CSS skin layered on top of
 * its parent theme (Pure_default): the legacy themeconf.inc.php
 * declares only a static
 * `['name', 'parent', 'icon_dir', 'mime_icon_dir', 'colorscheme']`
 * array -- zero `add_event_handler()` calls, zero raw DB/session/mail
 * access, and no `admin/maintain.inc.php` or `admin/admin.inc.php`
 * anywhere in the theme (confirmed by reading the whole
 * Pure_sky_1.4.0/ tree directly, not just the static-scan audit). So
 * there is no runtime behavior to translate: all 5 lifecycle hooks are
 * empty no-ops and subscribedEvents() is empty.
 *
 * theme.json field notes (everything else is a direct 1:1 copy of the
 * legacy themeconf.inc.php array):
 *  - parent: 'Pure_default', unchanged. Pure_default itself has not
 *    been ported to this fork yet (still legacy-only, and a much
 *    heavier theme with its own event handlers -- out of scope here).
 *    `Template::setTheme()`/`loadThemeJson()` degrade gracefully when a
 *    parent's own theme.json/themeconf.inc.php is missing (an empty []
 *    read, not a thrown exception -- confirmed by reading
 *    Template::loadThemeJson()'s own docblock and body directly), so
 *    this theme installs and activates fine today; it just won't
 *    inherit Pure_default's own CSS/local_head until that theme is
 *    ported too.
 *  - loadParentCss: true. Not a literal 'load_parent_css' key in
 *    themeconf.inc.php, but required to preserve its real effective
 *    behavior: legacy Template::set_theme() defaults an *unset*
 *    'load_parent_css' to the caller's own $load_css (true for the
 *    active theme), so a theme that declares a parent loads that
 *    parent's CSS by default unless it explicitly opts out -- which
 *    Pure_sky never does. This fork's own Template::loadThemeJson()
 *    instead defaults an unset loadParentCss to `false` outright
 *    (confirmed by direct read of Template.php, and matches
 *    theme.schema.json's own documented default), so leaving this
 *    field out here would silently stop Pure_sky's own theme.css --
 *    which only ever adds/overrides selectors on top of a base
 *    stylesheet it never redefines (no reset, no page-structure rules)
 *    -- from having anything to build on.
 *  - colorscheme: 'light', translated from the legacy 'clear' value.
 *    Piwigo 16's own themeconf convention is a two-value
 *    'clear'/'dark' pair (confirmed across the whole piwigo16-themes
 *    catalog); this fork's theme.schema.json enum is strictly
 *    ['dark', 'light'], so a literal 'clear' string would fail schema
 *    validation outright -- this is a same-meaning value translation,
 *    not an invented field.
 *  - iconDir/mimeIconDir: omitted. Legacy 'icon_dir'/'mime_icon_dir'
 *    both pointed at the *parent* theme's own icon directory
 *    ('themes/Pure_default/icon' / '.../icon/mimetypes/'), i.e. "use
 *    the parent's icon assets" -- exactly what omitting these fields
 *    already does by default on this fork
 *    (Template::loadThemeJson()'s own docblock: "a child theme with no
 *    icon assets of its own correctly inherits its parent's value via
 *    setTheme()'s parent-then-child merge"). Pure_sky ships only
 *    icon/sprite.png (a handful of .pwg-icon background positions used
 *    from theme.css), not a full icon/mimetype set of its own.
 *  - localHead: omitted, legacy themeconf.inc.php has no 'local_head'
 *    key.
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
