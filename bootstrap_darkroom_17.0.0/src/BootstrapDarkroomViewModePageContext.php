<?php

declare(strict_types=1);

namespace Piwigo\Theme\BootstrapDarkroom;

use Override;
use Piwigo\Core\TemplatePageContext;

/**
 * Real legacy `index.tpl`'s own `#btn-grid`/`#btn-list` toggle
 * (`$smarty.cookies.view`), carried into `index.latte`'s scope via the
 * same real `assignContext()` channel as `BootstrapDarkroomSocialSharingPageContext`
 * (see its own docblock) -- `IndexView` (core) has no property for a
 * theme's own per-viewer display preference. Read server-side (via
 * `ExtensionContext::cookies()`) so the correct class renders on the
 * very first response, not just after `js/view-toggle.ts` flips it
 * client-side -- avoiding a flash of the wrong layout.
 */
final readonly class BootstrapDarkroomViewModePageContext implements TemplatePageContext
{
    public function __construct(
        public string $viewMode,
    ) {}

    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function toArray(): array
    {
        return [
            'DARKROOM_VIEW_MODE' => $this->viewMode,
        ];
    }
}
