<?php

declare(strict_types=1);

namespace Piwigo\Theme\BootstrapDarkroom;

use Override;
use Piwigo\Core\TemplatePageContext;

/**
 * Real legacy `header.tpl`'s own `$theme_config->page_header`/
 * `page_header_image` (Jumbotron/Hero image/Disabled banner styles),
 * carried into `layout.latte`'s `{block pageBanner}` override via the
 * same real `assignContext()` channel as
 * `BootstrapDarkroomViewModePageContext` (see its own docblock) --
 * core's `PageHeaderPageContext` only ever supplies the banner's
 * *content* (`$PAGE_BANNER`), never how it should be presented; a
 * theme's own visual treatment of that content is still this theme's
 * job, not core's (a real gap this class closes -- see P61 Phase 6-C's
 * corrected plan notes).
 */
final readonly class BootstrapDarkroomPageHeaderPageContext implements TemplatePageContext
{
    public function __construct(
        public string $style,
        public ?string $image,
    ) {}

    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function toArray(): array
    {
        return [
            'DARKROOM_PAGE_HEADER_STYLE' => $this->style,
            'DARKROOM_PAGE_HEADER_IMAGE' => $this->image,
        ];
    }
}
