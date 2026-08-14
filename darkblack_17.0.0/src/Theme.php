<?php

declare(strict_types=1);

namespace Piwigo\Theme\Darkblack;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of darkblack/themeconf.inc.php (P27.6, this fork's
 * piwigo17-rewrite-sql). Read in full before writing this class:
 * darkblack's legacy $themeconf array has zero `add_event_handler()`
 * calls -- it is a pure CSS-override theme with no PHP behavior at all
 * -- and the theme ships no `admin/maintain.inc.php`, so there is no
 * legacy maintain hook to translate either. Every method below is
 * consequently a real, deliberate no-op, not a placeholder left
 * unfinished.
 *
 * Two legacy $themeconf fields were deliberately NOT carried into
 * theme.json, both confirmed dead even in the legacy runtime by
 * reading piwigo16/include/template.class.php directly (not assumed):
 *
 * - `local_head` was set to the literal string
 *   '<!-- no theme specific head content -->', not a real file path.
 *   `Template::set_theme()` (piwigo16/include/template.class.php:224)
 *   always does `realpath($root.'/'.$theme.'/'.$themeconf['local_head'])`
 *   -- since no such file exists, `realpath()` returns false, the
 *   `{if !empty($theme.local_head)}` guard in every header.tpl short-
 *   circuits, and nothing was ever actually injected into <head>.
 *   Declaring a `localHead` fragment here would introduce head content
 *   the original theme never rendered, so the field is omitted.
 * - `template`/`template_dir`/`icon_dir`/`admin_icon_dir`/`mime_icon_dir`
 *   all point at a `template/yoga/...` path -- a pre-2.0 PhpWebGallery
 *   "yoga template" layout this theme was built for, physically absent
 *   from this package (darkblack ships no `template/` directory of its
 *   own) and, per the same `template.class.php`, never read by
 *   `set_theme()` at all (only `parent`, `load_parent_css`,
 *   `load_parent_local_head`, `local_head`, `colorscheme`, and
 *   `use_standard_pages` are). These keys are inert legacy cruft in
 *   both the old and new runtimes; there is nothing real to translate
 *   into theme.json's `iconDir`/`imgDir`/`mimeIconDir`.
 *
 * `parent` was never declared in the legacy file either (this theme
 * predates that inheritance mechanism), so theme.json also leaves it
 * unset -- matching the instruction to only add such fields when the
 * legacy source actually declares them.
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
