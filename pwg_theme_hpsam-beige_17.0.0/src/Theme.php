<?php

declare(strict_types=1);

namespace Piwigo\Theme\PwgThemeHpsamBeige;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of pwg_theme_hpsam-beige-3/beige/themeconf.inc.php (P27.6,
 * piwigo17-rewrite-sql). This is a pre-2.x, single-file legacy theme
 * from Piwigo's original "yoga template + theme skin" era: its own
 * $themeconf array declares 'template' => 'yoga' (the base rendering
 * template it skins) and 'theme' => 'beige' (its own name within that
 * template), not the later 'name'/'parent'/'local_head' shape
 * elegant_16.3.0/themeconf.inc.php uses. It calls add_event_handler()
 * nowhere and ships no admin/maintain.inc.php -- every lifecycle hook
 * below is a genuine no-op, not a stub standing in for unported logic.
 *
 * 'template' => 'yoga' is translated to theme.json's 'parent': 'default'
 * (with 'loadParentCss': true), not omitted: 'yoga' was Piwigo's
 * original built-in base template (the direct historical ancestor of
 * what later releases renamed 'default') -- and, confirmed by reading
 * Template::setTheme()/resolveLatteTemplatePath() directly, a theme
 * with no 'parent' and no template/*.latte files of its own (this one
 * ships zero) resolves every single template lookup to a fatal
 * "Couldn't load Latte template file" error, since $templateDirs would
 * only ever contain this theme's own (template-less) directory. Since
 * this legacy theme was always meant to render on top of Piwigo's base
 * template rather than supply page markup itself, 'default' is that
 * base template's real successor in this fork, and 'loadParentCss'
 * is required for the same reason: theme.css here is pure color/
 * background overrides, not a full stylesheet, and depends on the
 * parent theme's CSS loading first for box-model/layout/typography.
 * The 'icon_dir'/'admin_icon_dir'/'mime_icon_dir' keys all point at a
 * 'template/yoga/icon...' path that has no equivalent in this fork (no
 * 'yoga' theme is registered under themes/), so iconDir/imgDir/
 * mimeIconDir are all omitted here and inherited from 'default' per
 * theme.schema.json's own documented default for an unset value.
 * 'local_head' in the legacy file is a literal placeholder comment
 * ('<!-- no theme specific head content -->'), not a path to real
 * content, so theme.json's 'localHead' is omitted too.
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
