<?php

declare(strict_types=1);

namespace Piwigo\Theme\BootstrapDarkroom;

use Override;
use Piwigo\Core\TemplatePageContext;

/**
 * Carries `BootstrapDarkroomThemeSettings`'s own `social*` fields into
 * `picture.latte`'s scope as `DARKROOM_SOCIAL_*` -- assigned once per
 * request from `Theme::onGetPageAssets()`, the same real, established
 * `assignContext()`/`GetPageAssets` pattern `modus`'s own
 * `ModusPageBannerVisibilityPageContext` already uses to carry a
 * theme's own settings into a page it doesn't itself control the View
 * class for (`Template::renderView()` merges `$this->vars` --
 * populated by `assignContext()` -- with the View's own
 * `get_object_vars()` for every render, confirmed at
 * `Template.php:821`). `GetPageAssets` fires unconditionally on every
 * page (`Template::dispatchPageAssetsOnce()`), same as modus's own
 * banner-visibility/caps contexts -- harmless on pages other than
 * `picture.latte`, which is the only real consumer.
 */
final readonly class BootstrapDarkroomSocialSharingPageContext implements TemplatePageContext
{
    /**
     * `$pictureUrl`/`$largeImageUrl` are null on every page but the
     * picture page (`Theme::$currentPicture` only populates from
     * `RenderElementContent`, dispatched solely by `PictureController`)
     * -- `picture.latte` guards the whole share block on
     * `isset($DARKROOM_SOCIAL_PICTURE_URL)` for exactly this reason, on
     * top of `$enabled`. Both are already fully-qualified (built with
     * `UrlServiceInterface::setMakeFullUrl()` toggled on, matching
     * `FeedController`'s own real precedent for "needs an absolute URL,
     * not the usual page-relative one") -- legacy's own equivalent
     * (`$http_scheme://{$smarty.server.HTTP_HOST}{$smarty.server.REQUEST_URI}`)
     * needed a real absolute URL for the exact same reason (an external
     * site, not this install, has to resolve it).
     */
    public function __construct(
        public bool $enabled,
        public bool $buttons,
        public bool $twitter,
        public bool $facebook,
        public bool $pinterest,
        public bool $vk,
        public ?string $pictureUrl,
        public ?string $largeImageUrl,
    ) {}

    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function toArray(): array
    {
        return [
            'DARKROOM_SOCIAL_ENABLED' => $this->enabled,
            'DARKROOM_SOCIAL_BUTTONS' => $this->buttons,
            'DARKROOM_SOCIAL_TWITTER' => $this->twitter,
            'DARKROOM_SOCIAL_FACEBOOK' => $this->facebook,
            'DARKROOM_SOCIAL_PINTEREST' => $this->pinterest,
            'DARKROOM_SOCIAL_VK' => $this->vk,
            'DARKROOM_SOCIAL_PICTURE_URL' => $this->pictureUrl,
            'DARKROOM_SOCIAL_LARGE_IMAGE_URL' => $this->largeImageUrl,
        ];
    }
}
