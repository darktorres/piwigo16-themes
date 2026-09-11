<?php

declare(strict_types=1);

namespace Piwigo\Theme\Modus;

use Override;
use Piwigo\Core\TemplatePageContext;

/**
 * Carries `ModusThemeSettings::$displayPageBanner` into
 * `layout.latte`'s scope as `$MODUS_DISPLAY_PAGE_BANNER` -- legacy's
 * own `header.tpl` gates its `#theHeader` div on
 * `!empty($PAGE_BANNER) && $MODUS_DISPLAY_PAGE_BANNER` (the second half
 * a real, webmaster-configurable admin-settings checkbox, not a core
 * value), assigned once per request from `themeconf.inc.php`'s
 * `loc_begin_page_header` hook. `Theme::onGetColorscheme()` is the
 * nearest v17 equivalent hook point (dispatched from
 * `Template::setTheme()`, same per-request timing, and already the
 * point at which `ExtensionContext::template()` is safe to call).
 */
final readonly class ModusPageBannerVisibilityPageContext implements TemplatePageContext
{
    public function __construct(
        private bool $displayPageBanner
    ) {}

    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function toArray(): array
    {
        return [
            'MODUS_DISPLAY_PAGE_BANNER' => $this->displayPageBanner,
        ];
    }
}
