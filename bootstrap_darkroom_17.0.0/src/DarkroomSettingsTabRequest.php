<?php

declare(strict_types=1);

namespace Piwigo\Theme\BootstrapDarkroom;

/**
 * Validated `?tab=` for `Theme::handleSettingsRequest()`, read via
 * `ServerRequestInterface::getQueryParams()` (SEC-19: never `$_GET`
 * directly -- `SettingsPageInterface`'s own docblock states this
 * contract). Real legacy shape confirmed directly
 * (`admin/admin.inc.php`): exactly 2 tabs, `settings` (`TAB_SETTINGS`)
 * and `about` (`TAB_ABOUT`), defaulting to `settings` for anything else
 * -- matching `Controller\Admin\ConfigurationSubController`'s own
 * `?section=` server-side-`match()` dispatch pattern
 * (piwigo17-rewrite), not the unrelated `ExtensionTabRequest` (which is
 * bound to the 3 existing top-level extension-catalog list controllers'
 * own `'installed'` default, a different use case entirely). No shared
 * `InputValidator` dependency needed -- a plain 2-value allow-list check
 * is simpler and just as safe as a regex pattern for a fixed, tiny value
 * set.
 */
final readonly class DarkroomSettingsTabRequest
{
    private const array TABS = ['settings', 'about'];

    private function __construct(
        public string $tab,
    ) {}

    /**
     * @param array<int|string, mixed> $queryParams
     */
    public static function fromArray(array $queryParams): self
    {
        $tabRaw = $queryParams['tab'] ?? null;
        $tab = is_string($tabRaw) && in_array($tabRaw, self::TABS, true) ? $tabRaw : 'settings';

        return new self($tab);
    }
}
