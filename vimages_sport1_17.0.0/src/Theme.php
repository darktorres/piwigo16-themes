<?php

declare(strict_types=1);

namespace Piwigo\Theme\VimagesSport1;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of vimages_sport1/themeconf.inc.php (P27, piwigo17-rewrite-sql).
 *
 * The legacy themeconf.inc.php is a pure `$themeconf` array literal --
 * no `add_event_handler()` calls, no functions, no PHP logic of any
 * kind -- and the theme ships no `admin/maintain.inc.php` file either.
 * There is nothing to translate into subscribedEvents() or into the 5
 * lifecycle hooks: this theme is a static CSS/image override only
 * (theme.css + images/tableh1_bg.png + images/tableh2_bg.png),
 * originally layered on top of Piwigo core's own long-obsolete bundled
 * "yoga" template (the legacy 'template' => 'yoga' / 'template_dir' =>
 * 'template/yoga' keys) -- a pre-2.x mechanism with no equivalent in
 * this fork's theme.json schema, so no 'parent' relationship is
 * declared here. The legacy 'local_head' value itself is just the
 * placeholder comment '<!-- no theme specific head content -->', i.e.
 * genuinely empty, so theme.json's own 'localHead' field is omitted
 * too.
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
