<?php

declare(strict_types=1);

namespace Piwigo\Theme\Bakary;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of bakary/themeconf.inc.php (P27.6, this fork's piwigo17-rewrite-sql).
 *
 * The legacy `$themeconf` array declares zero `add_event_handler()` calls
 * and zero PHP logic of any kind beyond the static config array itself --
 * confirmed by reading the whole file, not assumed from the audit alone.
 * There is also no `admin/maintain.inc.php` (confirmed: bakary/ has no
 * `admin/` directory at all), so all 5 lifecycle hooks below are genuine
 * no-ops per CLAUDE.md's "leave them empty no-ops if there's genuinely no
 * maintain file" rule -- not a placeholder for something unported.
 *
 * Two legacy `$themeconf` keys have no real translation here, both left
 * out deliberately rather than guessed:
 *
 * - `'local_head' => '<!-- no theme specific head content -->'` is PWG's
 *   own stock "nothing to add to <head>" placeholder (a literal no-op
 *   comment, not real markup) -- schema's own `localHead` doc says
 *   "Omit if the theme has none," so it's omitted rather than wrapped in
 *   a pointless `local_head.latte` fragment.
 * - `'template' => 'yoga'` / `'template_dir' => 'template/yoga'` /
 *   `'icon_dir' => 'template/yoga/icon'` / `'admin_icon_dir'` /
 *   `'mime_icon_dir'` all point at a separate, third-party-distributed
 *   "yoga" base template family (see e.g. this repo's own "aqua"
 *   manifest entry: "transfer the aqua directory onto your gallery, in
 *   the template/yoga/theme directory") that bakary/ itself never
 *   bundled and that has no counterpart anywhere in this catalog or in
 *   piwigo17-rewrite-sql (only `themes/default/` exists there). Unlike
 *   `elegant_16.3.0/themeconf.inc.php`, which explicitly declares
 *   `'parent' => 'default'` in the legacy file itself, bakary's legacy
 *   file declares no `parent` at all -- so per the porting instructions
 *   ("parent/loadParentCss/... only if the legacy themeconf.inc.php
 *   actually declares them"), no `parent` is set here either, rather
 *   than inventing an architectural mapping on bakary's behalf. This
 *   theme was always just a CSS/image color skin (two colors, "ground
 *   and sand") layered on that external "yoga" template, never a
 *   self-contained one -- `theme.css` + `images/` + `mail-css.tpl` is
 *   the entire real, ownable content, and that's exactly what this port
 *   carries over unchanged.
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
