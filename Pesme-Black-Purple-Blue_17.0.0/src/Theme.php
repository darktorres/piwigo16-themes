<?php

declare(strict_types=1);

namespace Piwigo\Theme\PesmeBlackPurpleBlue;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of Pesme-Black-Purple-Blue/themeconf.inc.php (P27, this fork's
 * piwigo17-rewrite-sql). The legacy $themeconf array declares no
 * add_event_handler() calls at all -- it only sets 'template' (the old
 * pre-parent-theme 'yoga' skin marker, not a modern 'parent' id),
 * 'theme', 'icon_dir'/'admin_icon_dir'/'mime_icon_dir' (all three
 * pointing at the shared template/yoga/icon/ directory, never anything
 * local to this theme), and an inline 'local_head' HTML string. There is
 * no admin/maintain.inc.php either, so all 5 ExtensionInterface
 * lifecycle hooks are genuine no-ops and subscribedEvents() is empty --
 * nothing here needs ExtensionContext at request time.
 *
 * The 'local_head' string itself (a conditional IE6-and-below stylesheet
 * link for fix-ie5-ie6.css) is carried over as local_head.latte and
 * declared via theme.json's own "localHead" field instead of being
 * rendered from PHP -- Template::setTheme() already injects it
 * automatically for every theme that declares one (see
 * Template.php:516-517), the same mechanism default/theme.json and
 * elegant_17.0.0/theme.json both already rely on.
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
