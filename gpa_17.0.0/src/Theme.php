<?php

declare(strict_types=1);

namespace Piwigo\Theme\Gpa;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of gpa/themeconf.inc.php (P27.6, this fork's piwigo17-rewrite-sql).
 *
 * The legacy $themeconf array declares no add_event_handler() call at
 * all -- unlike language_switch or elegant, gpa has zero PHP behavior.
 * It is a pure CSS/icon skin (Piwigo 2.0-era 'template' => 'yoga' /
 * 'theme' => 'gpa' two-level scheme: yoga supplied the HTML page
 * structure + base CSS, gpa only overrode colors/icons/backgrounds on
 * top of it). Every other themeconf key is purely declarative and maps
 * onto static theme.json fields instead of code:
 *
 * - 'template' => 'yoga': the old base-template pointer. 'yoga' has no
 *   counterpart in this fork (not bundled, not ported) and would be a
 *   dangling parent id, so it's translated to the fork's own actual
 *   base theme, "default" -- the same "child skin on top of the one
 *   real base theme" pattern already established by elegant_17.0.0
 *   (parent: "default", loadParentCss: true). Confirmed safe by reading
 *   Template::setTheme()/loadThemeconf() directly: a missing parent
 *   theme.json degrades to [] rather than fataling, but only "default"
 *   actually supplies the base page-structure CSS gpa's own theme.css
 *   assumes is already loaded (gpa's stylesheet only overrides
 *   specific selectors/colors, it has no layout/reset rules of its
 *   own).
 * - 'icon_dir' => '.../theme/gpa/icon': gpa's own icon overrides ->
 *   theme.json's "iconDir": "themes/gpa/icon".
 * - 'admin_icon_dir' => '.../yoga/icon/admin', 'mime_icon_dir' =>
 *   '.../yoga/icon/mimetypes/': both point at *yoga's* shared icon
 *   sets, not gpa's own (gpa/icon/ ships no "admin" or "mimetypes"
 *   subfolder) -- there's nothing gpa itself owns to copy or declare
 *   here. No modern "adminIconDir" field exists at all; "mimeIconDir"
 *   is deliberately left unset so it inherits "default"'s own real
 *   value via theme.schema.json's documented parent-inheritance
 *   behavior.
 * - 'local_head' => a raw conditional-comment IE7 stylesheet link ->
 *   theme.json's "localHead": "local_head.latte" (this class's sibling
 *   local_head.latte file), same translation elegant's own local_head
 *   used for the identical IE7-fix purpose.
 *
 * No admin/maintain.inc.php exists under gpa/ at all (confirmed by
 * directory listing, matches THEME_PORTING_AUDIT.md's "none" row for
 * gpa) -- so, per CLAUDE.md's activate/deactivate/delete->uninstall
 * mapping, all 5 ExtensionInterface lifecycle methods are genuinely
 * empty no-ops, not a placeholder.
 */
final class Theme implements ExtensionInterface
{
    /**
     * Nothing to store: every real fact this theme needs is already
     * static theme.json data (parent/loadParentCss/localHead/iconDir)
     * or a plain CSS/asset file, not something ExtensionContext resolves
     * at request time. $context is accepted (interface requirement),
     * never kept -- an ExtensionContext-typed property assigned here and
     * read nowhere would be dead code.
     */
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
