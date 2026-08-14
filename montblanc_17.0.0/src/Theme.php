<?php

declare(strict_types=1);

namespace Piwigo\Theme\MontBlanc;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of montblanc_v1.0.4/themeconf.inc.php (P27, this fork's
 * piwigo17-rewrite-sql).
 *
 * The legacy $themeconf array declares no add_event_handler() calls at
 * all -- montblanc is a pure CSS/icon reskin of the old "yoga" template
 * (template_dir => 'template/yoga'), with zero PHP logic beyond the
 * manifest array itself. Its 'local_head' entry (an IE<7 conditional
 * <link> to fix-ie5-ie6.css) is carried over as theme.json's own
 * declarative `localHead` field (local_head.latte) instead of code, the
 * same mechanism elegant_17.0.0 uses. There is no admin/maintain.inc.php
 * under montblanc_v1.0.4/ (confirmed: the only admin/ path present is
 * icon/admin/, this theme's own admin-icon assets, not a maintain hook
 * file), so all 5 ExtensionInterface lifecycle methods are empty
 * no-ops -- there is genuinely nothing to translate.
 *
 * subscribedEvents() is empty for the same reason: no legacy hook to
 * translate into a typed event subscription.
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
