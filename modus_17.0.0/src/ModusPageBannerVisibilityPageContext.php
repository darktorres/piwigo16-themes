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
 * `loc_begin_page_header` hook. `Theme::onGetPageAssets()` is the v17
 * hook point used here -- not `onGetColorscheme()`, even though that
 * event also fires once per request: `GetColorscheme` is dispatched
 * from inside `Template`'s own constructor, before `CurrentTemplate`
 * is set, so `ExtensionContext::template()` throws from there (a real
 * bug this port's own `composer test:ported-extensions` caught).
 * `GetPageAssets` fires from `Renderer::render()`, safely after.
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
