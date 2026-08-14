<?php

declare(strict_types=1);

namespace Piwigo\Theme\Moewp;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of Moewp/themeconf.inc.php (P27, piwigo17-rewrite-sql). Legacy
 * source has no PHP-side behavior to translate: `$themeconf` only
 * declares `name`/`parent`/`icon_dir`/`mime_icon_dir` (all moved
 * straight onto this theme's own theme.json as `name`/`parent`/
 * `iconDir`/`mimeIconDir`), calls zero `add_event_handler()` hooks, and
 * ships no `admin/maintain.inc.php` at all (checked directly -- no
 * `admin/` directory exists under the legacy theme root), so all 5
 * ExtensionInterface lifecycle methods below are genuine no-ops, not
 * stand-ins for something unported.
 *
 * `local_head.tpl` and `mail-css.tpl` also exist in the legacy source
 * but were deliberately left out of this port: neither is wired up.
 * `local_head.tpl` only loads when `$themeconf` declares a `local_head`
 * key (see `Template::setTheme()`), which Moewp's own themeconf.inc.php
 * never does -- and the file's own contents reference
 * `themes/Sylvia/theme-ie.css`, not this theme's own assets, a
 * copy-paste leftover from the "Sylvia mod" this theme is based on.
 * `mail-css.tpl` would only ever be found by `MailService`'s own
 * `mail-css-{theme}.tpl` lookup, and that `{theme}` is hardcoded to
 * `clear`/`dark` only (`MailService::mail()`), so a theme-named file
 * can never be resolved regardless. `theme-ie.css` (only ever
 * `@import`ed from that same dead `local_head.tpl`) and `theme.css.bak`
 * (an editor backup, not a real asset) were left out for the same
 * "genuinely never loaded" reason.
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
