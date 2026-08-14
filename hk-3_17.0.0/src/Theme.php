<?php

declare(strict_types=1);

namespace Piwigo\Theme\Hk3;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of hk-3_1.2/themeconf.inc.php (P27, piwigo17-rewrite-sql).
 *
 * The legacy themeconf.inc.php is a static config array only -- no
 * add_event_handler() calls, no global $template->assign(), and there
 * is no admin/maintain.inc.php anywhere under hk-3_1.2/ (confirmed by
 * reading the whole legacy directory: theme.css, fix-ie5-ie6.css,
 * README.fr, themeconf.inc.php -- nothing else). So there is nothing to
 * translate into subscribedEvents() or into the 5 lifecycle hooks; all
 * of it stays an empty no-op below, per the porting guide.
 *
 * The legacy config's real content is expressed entirely through
 * theme.json instead:
 *  - 'template' => 'yoga' (the legacy base template hk-3 is a pure
 *    CSS/icon overlay on top of) -> "parent": "default" + "loadParentCss":
 *    true. This fork's "default" theme (themes/default/theme.json,
 *    version "16.3.0") is the direct successor of the old built-in
 *    "yoga" template hk-3 was written against -- same role, same single
 *    built-in base theme this fork ships.
 *  - 'icon_dir'/'admin_icon_dir'/'mime_icon_dir' all pointed at
 *    template/yoga's OWN icon directories, never at anything hk-3 shipped
 *    itself (hk-3_1.2/ has no icon/ directory at all) -> iconDir/imgDir/
 *    mimeIconDir are all omitted here so they inherit "default"'s own
 *    values, exactly matching theme.schema.json's documented behavior
 *    for "most themes with a parent" ("admin_icon_dir" has no schema
 *    field at all in this fork -- grepped, zero references anywhere,
 *    not a gap, just not modeled per-theme here).
 *  - 'local_head' (a raw lt-IE7 stylesheet <link> string) -> local_head.latte,
 *    pointing at this theme's own copied-over fix-ie5-ie6.css.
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
