<?php

declare(strict_types=1);

namespace Piwigo\Theme\Silver;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of silver/themeconf.inc.php (P27.6, piwigo17-rewrite-sql). Silver
 * is a pure CSS-override skin: its own themeconf.inc.php declares no
 * add_event_handler() calls at all, no admin/maintain.inc.php exists
 * anywhere under silver/ (only <id>/admin/maintain.inc.php would count
 * per CLAUDE.md -- there is no such file, and no root-level
 * maintain.class.php either), and it ships no page templates of its
 * own -- just theme.css plus two background PNGs
 * (images/tableh1_bg.png, images/tableh2_bg.png) that theme.css itself
 * references. There is genuinely nothing to hook or migrate to
 * ExtensionContext; every lifecycle method below is an empty no-op,
 * matching CLAUDE.md's "leave them empty no-ops if there's genuinely no
 * maintain file" guidance.
 *
 * theme.json's "parent": "default" / "loadParentCss": true deserve a
 * note, since silver's legacy themeconf.inc.php has no 'parent' key at
 * all -- only 'template' => 'yoga' (plus 'template/yoga/...' paths for
 * icon_dir/admin_icon_dir/mime_icon_dir). Checked directly against this
 * fork's own legacy baseline (piwigo16/include/template.class.php,
 * Template::set_theme()): it only ever reads $themeconf['parent'] for
 * inheritance -- 'template' is never read anywhere in that file. Taken
 * completely literally (no 'parent', no template/ directory of its
 * own), silver would have zero page templates to render in any era of
 * core. Its own theme.css is unambiguously a partial override
 * stylesheet (only color/background/border rules, no layout/position/
 * display rules), so the only way to preserve its real, working intent
 * -- a skin layered on a page-template-providing base theme -- is to
 * set "parent" to the one theme in this fork that actually ships full
 * page templates (Core\ThemeCatalog's own docblock: "default" is "a
 * base layer other themes load on top of"), the same shape already
 * established by this repo's own elegant_17.0.0 port for an equally
 * CSS-only skin.
 *
 * icon_dir/admin_icon_dir/mime_icon_dir are deliberately omitted from
 * theme.json: silver ships no icon assets of its own (only theme.css +
 * images/), so it correctly inherits the parent's values -- exactly
 * the "child theme with no icon assets of its own" case ThemeManifest's
 * own docblock describes. localHead is likewise omitted: the legacy
 * local_head value is a literal no-op HTML comment ('<!-- no theme
 * specific head content -->'), not a real template-fragment path, and
 * this fork's Template::loadThemeJson()/setTheme() resolve localHead
 * via realpath() as a file relative to the theme directory -- carrying
 * that comment over as a path would just point at a nonexistent file
 * instead of correctly declaring "no head fragment" by omission.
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
