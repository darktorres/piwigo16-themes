<?php

declare(strict_types=1);

namespace Piwigo\Theme\VimagesSweetCandy;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of vimages_SweetCandy/themeconf.inc.php (P27.6, this fork's
 * piwigo17-rewrite-sql). vimages_SweetCandy predates Piwigo's later
 * `$themeconf['parent']` inheritance scheme entirely -- its own
 * $themeconf array declares no `parent` key at all, only the older
 * two-tier `'template' => 'yoga'` / `'theme' => 'vimages_SweetCandy'`
 * split: the theme ships no page templates of its own (no index.tpl,
 * category.tpl, picture.tpl, ...), only a CSS reskin (theme.css) +
 * images/ meant to layer on top of the separately-installed 'yoga'
 * template's own markup and base stylesheet.
 *
 * 'yoga' itself was never ported to this fork (no `themes/yoga/`
 * exists), but this fork's own bundled `themes/default/theme.css`
 * targets the exact same DOM/class names vimages_SweetCandy's own
 * theme.css overrides (#menubar, #content, .thumbnailCategory,
 * #imageHeaderBar, #imageToolBar, ...) -- confirmed by direct
 * comparison, not assumed -- i.e. 'default' is 'yoga''s real successor
 * in this fork. `'template' => 'yoga'` therefore maps onto
 * `"parent": "default", "loadParentCss": true` in theme.json: the
 * parent's own page markup + base theme.css load first, and this
 * theme's own theme.css (copied unchanged) layers its pink/white
 * palette on top, exactly like the legacy two-tier split did.
 *
 * `'local_head' => '<!-- no theme specific head content -->'` carries
 * no real content, so theme.json declares no `localHead` of its own --
 * the parent's local_head.latte still runs (loadParentLocalHead
 * defaults to loadParentCss's own value). `'icon_dir'`/
 * `'admin_icon_dir'`/`'mime_icon_dir'` all pointed at the 'yoga'
 * template's own icon directories (this theme ships none of its own),
 * so theme.json declares no `iconDir`/`mimeIconDir` either -- both
 * inherit from the `parent` theme, landing on the exact same
 * `themes/default/icon` this fork already ships.
 *
 * No `add_event_handler()` call anywhere in the legacy
 * themeconf.inc.php -- subscribedEvents() is genuinely empty, not a
 * placeholder. No `admin/maintain.inc.php` either (confirmed: the
 * theme's own directory has no `admin/` at all) -- every lifecycle
 * method below is a real no-op, per this fork's own
 * `ThemeMaintain`-absent case.
 *
 * The legacy `mail-css.tpl` (a Smarty-template CSS fragment keyed by
 * `{themeconf:template}`/`{themeconf:theme}` placeholders) is
 * deliberately NOT carried over: this fork's own `MailService::
 * getMailTemplate()` hardcodes mail rendering to the 'default' theme's
 * own `template/mail/` directory and a fixed 'clear'/'dark' CSS
 * variant (`Piwigo\Mail\MailService::mail()`) -- there is no per-theme
 * mail-CSS extension point left for a third-party theme to plug into
 * at all, so nothing here could ever read it.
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
