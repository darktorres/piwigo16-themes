<?php

declare(strict_types=1);

namespace Piwigo\Theme\PwgThemeHpsamWood;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of pwg_theme_hpsam-wood-5/wood/themeconf.inc.php (P27.6, this
 * fork's piwigo17-rewrite-sql). This is a pre-2.x, single-file legacy
 * theme from Piwigo's original "yoga template + theme skin" era: its own
 * $themeconf array declares 'template' => 'yoga' (the base rendering
 * template it skins) and 'theme' => 'wood' (its own name within that
 * template), not the later 'name'/'parent'/'local_head' shape
 * elegant_16.3.0/themeconf.inc.php uses. It calls add_event_handler()
 * nowhere and ships no admin/maintain.inc.php -- every lifecycle hook
 * below is a genuine no-op, not a stub standing in for unported logic.
 *
 * 'template' => 'yoga' is translated to theme.json's 'parent': 'default'
 * (with 'loadParentCss': true), not omitted: this theme ships zero
 * template files of its own (no template/ directory at all, just
 * theme.css + images/), so it was always meant to render on top of a
 * base template rather than supply page markup itself. Confirmed by
 * reading Template::setTheme() and Template::resolveLatteTemplatePath()
 * directly (piwigo17-rewrite-sql/src/Piwigo/Template/Template.php): a
 * theme's own $templateDirs is populated purely by walking its 'parent'
 * chain (furthest ancestor first), and resolveLatteTemplatePath() calls
 * $this->htmlRenderer()->fatalError("Couldn't load Latte template file")
 * the moment it can't find a requested .latte file (e.g. header.latte)
 * in any of those dirs. With no 'parent' declared, $templateDirs would
 * contain only this theme's own (template-less) directory, so every page
 * render would hard-fatal immediately -- not a visual-fidelity gap but
 * a guaranteed crash. 'default' is this fork's only installed theme that
 * actually ships full page markup (the real successor of the old 'yoga'
 * base template this legacy theme names), so 'parent': 'default' is the
 * one substitution that keeps this theme loadable at all, not an
 * invented value standing in for something the legacy file already had
 * a real equivalent for. 'loadParentCss': true is required for the same
 * underlying reason: theme.css here is pure color/background overrides
 * on top of a base theme's own markup and box-model/typography, not a
 * full stylesheet on its own.
 *
 * 'icon_dir' => 'template/yoga/icon', 'admin_icon_dir' =>
 * 'template/yoga/icon/admin', and 'mime_icon_dir' =>
 * 'template/yoga/icon/mimetypes/' are all omitted from theme.json
 * (inherited from 'default' per theme.schema.json's own documented
 * default for an unset value): confirmed by grepping every
 * $themeconf[...]/get_themeconf(...) read site in this fork's legacy
 * piwigo16 core that 'admin_icon_dir' is never read anywhere, and that
 * 'icon_dir'/'mime_icon_dir' point at a 'template/yoga/icon...' path
 * this theme's own package never bundled and this fork never installs
 * (no 'yoga' theme exists under piwigo17-rewrite-sql/themes/).
 *
 * 'local_head' => '<!-- no theme specific head content -->' is also
 * omitted: the legacy engine treats this value as a file path, not
 * literal HTML (piwigo16/include/template.class.php resolves it via
 * realpath($root.'/'.$theme.'/'.$themeconf['local_head'])), so this
 * literal placeholder comment was already a dead, resolves-to-nothing
 * value under the original legacy engine too. Its own text says there
 * is no theme-specific head content -- omitting theme.json's 'localHead'
 * key produces the identical real effect (nothing injected into <head>)
 * without inventing a template fragment to hold a single HTML comment.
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
