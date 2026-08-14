<?php

declare(strict_types=1);

namespace Piwigo\Theme\White;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of white/ (P27, piwigo17-rewrite-sql). Legacy "White" 0.1.1 by
 * flipflip (PEM extension_id 43, piwigo_compat "1.5") has no
 * `themeconf.inc.php` at all -- confirmed by a full recursive scan of
 * `white/`, not assumed: zero `.php` files exist anywhere under it, so
 * there is no `add_event_handler()` call to translate into a
 * `subscribedEvents()` entry and no `admin/maintain.inc.php` to
 * translate into the 5 lifecycle methods. This predates even the
 * themeconf.inc.php manifest convention -- it's a pure legacy Smarty
 * full-page-template override (header.tpl/category.tpl/picture.tpl/...)
 * plus CSS, wired up entirely through hardcoded `template/white/...`
 * paths in its own .tpl files (see header.tpl's own "BIG FIX ME BELOW
 * (paths)" comment).
 *
 * Those legacy .tpl files are NOT ported here: this fork renders pages
 * through a Latte-based template system with no compatibility layer for
 * the old Smarty-style `{TAG}` markup those files use, so porting them
 * is a separate, unaddressed body of work (the same kind of deferral
 * `elegant_17.0.0` already made for its own admin settings page -- see
 * that port's own doc comment). What *is* ported is every real static
 * asset the theme ships: its CSS, its `js/tools_bar_cat.js` toolbar
 * script, its `theme/` icon set (including the `tools_bar_cat/`
 * sub-icons), its `mimetypes/` per-filetype icons, and the two
 * `admin/images/` icons `default-colors.css` itself references via
 * `url(admin/images/errors.png)` / `url(admin/images/infos.png)`.
 *
 * Because there is no legacy PHP anywhere in this theme, every hook
 * below is a genuine no-op -- there is no legacy behavior to preserve.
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
