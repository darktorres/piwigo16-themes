<?php

declare(strict_types=1);

namespace Piwigo\Theme\SylviaSigisGreen;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of SylviaSigisGreen_v0.1/themeconf.inc.php (P27.6, this fork's
 * piwigo17-rewrite-sql). The legacy manifest is metadata-only: a
 * `$themeconf` array declaring `name`, `parent` ('Sylvia'), `icon_dir`
 * and `mime_icon_dir` -- no `add_event_handler()` call anywhere in it,
 * and no `admin/maintain.inc.php` file exists in the legacy theme
 * directory at all. So there is genuinely nothing to subscribe to and
 * nothing to translate into the 5 lifecycle hooks below; they stay
 * empty no-ops, same as `ExtensionInterface`'s uniform contract
 * requires. All real behavior lives in the copied-unchanged
 * `theme.css` (plus its `icon/`/`images/` assets), styling on top of
 * the `Sylvia` parent theme, and in `theme.json`'s own `parent`/
 * `iconDir`/`mimeIconDir` fields, which mirror those same legacy
 * `$themeconf` keys 1:1.
 *
 * `Sylvia` itself has not been ported to this fork yet -- `theme.json`
 * still declares `"parent": "Sylvia"` as a faithful translation of the
 * legacy manifest either way, since `ThemeRegistry::resolveParentChain()`
 * already tolerates a missing/unmanifested ancestor by stopping the
 * walk there rather than crashing the request (this theme still boots
 * fine on its own, just without any inherited chain today).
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
