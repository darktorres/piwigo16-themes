<?php

declare(strict_types=1);

namespace Piwigo\Theme\PureGreyPlastic;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of Pure_grey_plastic_1.4.0/themeconf.inc.php (P27, this fork's
 * piwigo17-rewrite-sql). Read in full: the legacy theme has no PHP
 * behavior at all -- themeconf.inc.php is a bare `$themeconf = [...]`
 * array (name/parent/icon_dir/mime_icon_dir/colorscheme), with zero
 * add_event_handler() calls, and there is no admin/maintain.inc.php
 * (confirmed: no `admin/` directory exists in the legacy theme at all).
 * This is a pure CSS/image child theme of Pure_default -- all of its
 * declared config translates directly onto theme.json's own
 * parent/iconDir/mimeIconDir/colorscheme fields, leaving nothing for
 * this class to do at runtime.
 *
 * subscribedEvents() is therefore empty and every lifecycle hook below
 * is a genuine no-op, per CLAUDE.md's own guidance for a legacy theme
 * with no maintain file: still required by ExtensionInterface's uniform
 * contract, but there is nothing to port.
 */
final class Theme implements ExtensionInterface
{
    public function boot(ExtensionContext $context): void
    {
        // No runtime behavior to port -- see class docblock. The legacy
        // theme's entire config (parent/iconDir/mimeIconDir/colorscheme)
        // is declarative and already lives on theme.json.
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
