<?php

declare(strict_types=1);

namespace Piwigo\Theme\BootstrapDarkroom;

/**
 * The single settings blob this theme stores at
 * `$conf['bootstrap_darkroom']` (legacy's own
 * `../bootstrap_darkroom_16.d/include/config.php`'s `Config` class,
 * `json_decode($conf['bootstrap_darkroom'], true)`) --
 * `ExtensionContext::getSetting()`'s own docblock (piwigo17-rewrite)
 * names this exact key as the one real-upgrade-data-compatible choice,
 * so `Theme.php` reads/writes it under the literal key
 * `'bootstrap_darkroom'`, not an auto-namespaced one.
 *
 * Deliberately drops every legacy field with no real referent left in
 * this port's own already-decided architecture (P61's own plan file,
 * `docs/theme-porting/bootstrap-darkroom-port-analysis.md` §1/§4/§6/§7):
 * `bootstrap_theme`/`bootswatch_theme`/`material_color`/`navbar_*`/
 * `fluid_width*` (Bootstrap skin/grid selection -- one fixed palette,
 * framework-free CSS, no per-skin navbar classes to compute);
 * `category_wells` (a Bootstrap
 * "media well" display mode); `comments_type`/
 * `comments_disqus_shortname` (confirmed zero Disqus integration
 * anywhere in this fork, P61 Phase 2); `tag_cloud_type` (the canvas
 * "fancy" cloud mode is dropped, flat/basic is the only mode ported);
 * `picture_info` (collapsed to one shared cards layout, no user choice
 * left); `slick_*` (the slick-carousel library itself is dropped for a
 * native CSS `scroll-snap` filmstrip with no settings of its own).
 *
 * **Correction (found during the live install-and-compare validation
 * pass against a real Piwigo 16.x reference instance, P61 closing
 * work): `page_header`/`page_header_image` are real, kept fields, not
 * dropped.** An earlier version of this docblock claimed core's own
 * generic `pageBanner`/`RenderPageBanner` mechanism made a per-theme
 * variant unnecessary -- that was wrong: core only ever supplies the
 * banner's *content*, never a visual treatment for it, and this
 * theme's own `layout.latte` shipped with zero CSS for `#theHeader`,
 * so the real legacy default (a full-width dark "Jumbotron" hero box)
 * rendered as bare unstyled text. `pageHeaderStyle`/`pageHeaderImage`
 * restore real parity with legacy's exact 3-way choice
 * (`jumbotron`/`hero`/`disabled` -- `fancy` renamed `hero` here, this
 * port's own vocabulary). `page_header_full` ("span the full viewport
 * height") and `page_header_both_navs` ("integrate lower navbar") are
 * still dropped: both exist only to configure legacy's own
 * scroll-driven navbar-opacity JS effect (`header.tpl`'s inline
 * `setNavbarOpacity()`), which this port deliberately does not carry
 * over -- the `hero` style here is a static CSS background image, the
 * same "drop the JS behavior, keep a CSS-only equivalent" choice
 * already made for the navbar/dropdown family (P61 Phase 5-A).
 *
 * `customCss` is deliberately NOT a field here despite being a real,
 * kept feature -- legacy stores it as a *separate file*
 * (`config.php`'s own `TYPE_FILE` handling,
 * `PWG_LOCAL_DIR . 'bootstrap_darkroom/custom.css'`), not inside this
 * JSON blob. `Theme.php` reads/writes that file directly.
 */
final readonly class BootstrapDarkroomThemeSettings
{
    /**
     * @var list<string>
     */
    public const array THUMBNAIL_LINKTO_OPTIONS = ['picture', 'photoswipe', 'photoswipe_mobile_only'];

    /**
     * @var list<string>
     */
    public const array THUMBNAIL_CAT_DESC_OPTIONS = ['simple', 'advanced'];

    /**
     * @var list<string>
     */
    public const array PAGE_HEADER_STYLE_OPTIONS = ['jumbotron', 'hero', 'disabled'];

    private function __construct(
        public string $pageHeaderStyle,
        public ?string $pageHeaderImage,
        public bool $logoImageEnabled,
        public ?string $logoImagePath,
        public bool $photoswipeEnabled,
        public int $photoswipeInterval,
        public bool $quicksearchNavbar,
        public bool $catDescriptions,
        public bool $catNbImages,
        public bool $thumbnailCaption,
        public bool $thumbnailDesc,
        public string $thumbnailLinkTo,
        public string $thumbnailCatDesc,
        public bool $thumbnailNbImages,
        public bool $socialEnabled,
        public bool $socialButtons,
        public bool $socialTwitter,
        public bool $socialFacebook,
        public bool $socialPinterest,
        public bool $socialVk,
    ) {}

    /**
     * Field defaults match legacy `include/config.php`'s own
     * `$defaults` array exactly, for every field kept here.
     */
    public static function defaults(): self
    {
        return new self(
            pageHeaderStyle: 'jumbotron',
            pageHeaderImage: null,
            logoImageEnabled: false,
            logoImagePath: null,
            photoswipeEnabled: true,
            photoswipeInterval: 3500,
            quicksearchNavbar: true,
            catDescriptions: false,
            catNbImages: true,
            thumbnailCaption: true,
            thumbnailDesc: false,
            thumbnailLinkTo: 'picture',
            thumbnailCatDesc: 'simple',
            thumbnailNbImages: false,
            socialEnabled: true,
            socialButtons: false,
            socialTwitter: true,
            socialFacebook: true,
            socialPinterest: true,
            socialVk: true,
        );
    }

    /**
     * Hydrates a *stored* settings blob (this key's own `getSetting()`
     * read) -- a missing/invalid field means "never configured, or
     * predates this field," so falls back to `defaults()`.
     *
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return self::hydrate($data, self::defaults(), presentMeansTrue: false);
    }

    /**
     * Hydrates a real settings-form POST body -- unlike `fromArray()`, a
     * checkbox field absent from `$post` means the user unchecked it,
     * not "keep the default" (legacy's own `Config::fromPost()`: every
     * field is read via `__set()` unconditionally, and `TYPE_BOOL`'s own
     * `__set()` casts a missing/null value to `false`).
     *
     * @param array<array-key, mixed> $post
     */
    public static function fromPost(array $post): self
    {
        return self::hydrate($post, self::defaults(), presentMeansTrue: true);
    }

    /**
     * `$key` is always the snake_case field name shared by `toArray()`'s
     * own persistence shape AND the real HTML form's `name` attribute
     * (legacy's own field names, e.g. `photoswipe`, `logo_image_enabled`)
     * -- both `fromArray()`'s stored blob and `fromPost()`'s `$_POST`
     * body are keyed identically, only the "field absent" semantics
     * differ between them.
     *
     * @param array<array-key, mixed> $data
     */
    private static function hydrate(array $data, self $defaults, bool $presentMeansTrue): self
    {
        $bool = static function (string $key, bool $default) use ($data, $presentMeansTrue): bool {
            if ($presentMeansTrue) {
                return isset($data[$key]);
            }
            $value = $data[$key] ?? null;

            return $value === null ? $default : (bool) $value;
        };

        $pageHeaderStyleRaw = $data['page_header_style'] ?? null;
        $pageHeaderStyle = is_string($pageHeaderStyleRaw) && in_array($pageHeaderStyleRaw, self::PAGE_HEADER_STYLE_OPTIONS, true)
            ? $pageHeaderStyleRaw
            : $defaults->pageHeaderStyle;

        $pageHeaderImageRaw = $data['page_header_image'] ?? null;
        $pageHeaderImage = is_string($pageHeaderImageRaw) && $pageHeaderImageRaw !== '' ? $pageHeaderImageRaw : null;

        $logoImagePathRaw = $data['logo_image_path'] ?? null;
        $logoImagePath = is_string($logoImagePathRaw) && $logoImagePathRaw !== '' ? $logoImagePathRaw : null;

        $photoswipeEnabled = $bool('photoswipe', $defaults->photoswipeEnabled);

        $thumbnailLinkToRaw = $data['thumbnail_linkto'] ?? null;
        $thumbnailLinkTo = is_string($thumbnailLinkToRaw) && in_array($thumbnailLinkToRaw, self::THUMBNAIL_LINKTO_OPTIONS, true)
            ? $thumbnailLinkToRaw
            : $defaults->thumbnailLinkTo;
        // Legacy's own admin.tpl JS forces this back to 'picture' when
        // PhotoSwipe is off, disabling the other two <option>s -- real
        // server-side enforcement of the same rule, not trusting that
        // client-side-only guard (matches this project's own established
        // "no client-side-only validation" convention).
        if (! $photoswipeEnabled && $thumbnailLinkTo !== 'picture') {
            $thumbnailLinkTo = 'picture';
        }

        $thumbnailCatDescRaw = $data['thumbnail_cat_desc'] ?? null;
        $thumbnailCatDesc = is_string($thumbnailCatDescRaw) && in_array($thumbnailCatDescRaw, self::THUMBNAIL_CAT_DESC_OPTIONS, true)
            ? $thumbnailCatDescRaw
            : $defaults->thumbnailCatDesc;

        $photoswipeIntervalRaw = $data['photoswipe_interval'] ?? null;
        $photoswipeInterval = is_numeric($photoswipeIntervalRaw)
            ? max(1000, min(50000, (int) $photoswipeIntervalRaw))
            : $defaults->photoswipeInterval;

        return new self(
            pageHeaderStyle: $pageHeaderStyle,
            pageHeaderImage: $pageHeaderImage,
            logoImageEnabled: $bool('logo_image_enabled', $defaults->logoImageEnabled),
            logoImagePath: $logoImagePath,
            photoswipeEnabled: $photoswipeEnabled,
            photoswipeInterval: $photoswipeInterval,
            quicksearchNavbar: $bool('quicksearch_navbar', $defaults->quicksearchNavbar),
            catDescriptions: $bool('cat_descriptions', $defaults->catDescriptions),
            catNbImages: $bool('cat_nb_images', $defaults->catNbImages),
            thumbnailCaption: $bool('thumbnail_caption', $defaults->thumbnailCaption),
            thumbnailDesc: $bool('thumbnail_desc', $defaults->thumbnailDesc),
            thumbnailLinkTo: $thumbnailLinkTo,
            thumbnailCatDesc: $thumbnailCatDesc,
            thumbnailNbImages: $bool('thumbnail_nb_images', $defaults->thumbnailNbImages),
            socialEnabled: $bool('social_enabled', $defaults->socialEnabled),
            socialButtons: $bool('social_buttons', $defaults->socialButtons),
            socialTwitter: $bool('social_twitter', $defaults->socialTwitter),
            socialFacebook: $bool('social_facebook', $defaults->socialFacebook),
            socialPinterest: $bool('social_pinterest', $defaults->socialPinterest),
            socialVk: $bool('social_vk', $defaults->socialVk),
        );
    }

    /**
     * @return array{page_header_style: string, page_header_image: ?string, logo_image_enabled: bool, logo_image_path: ?string, photoswipe: bool, photoswipe_interval: int, quicksearch_navbar: bool, cat_descriptions: bool, cat_nb_images: bool, thumbnail_caption: bool, thumbnail_desc: bool, thumbnail_linkto: string, thumbnail_cat_desc: string, thumbnail_nb_images: bool, social_enabled: bool, social_buttons: bool, social_twitter: bool, social_facebook: bool, social_pinterest: bool, social_vk: bool}
     */
    public function toArray(): array
    {
        return [
            'page_header_style' => $this->pageHeaderStyle,
            'page_header_image' => $this->pageHeaderImage,
            'logo_image_enabled' => $this->logoImageEnabled,
            'logo_image_path' => $this->logoImagePath,
            'photoswipe' => $this->photoswipeEnabled,
            'photoswipe_interval' => $this->photoswipeInterval,
            'quicksearch_navbar' => $this->quicksearchNavbar,
            'cat_descriptions' => $this->catDescriptions,
            'cat_nb_images' => $this->catNbImages,
            'thumbnail_caption' => $this->thumbnailCaption,
            'thumbnail_desc' => $this->thumbnailDesc,
            'thumbnail_linkto' => $this->thumbnailLinkTo,
            'thumbnail_cat_desc' => $this->thumbnailCatDesc,
            'thumbnail_nb_images' => $this->thumbnailNbImages,
            'social_enabled' => $this->socialEnabled,
            'social_buttons' => $this->socialButtons,
            'social_twitter' => $this->socialTwitter,
            'social_facebook' => $this->socialFacebook,
            'social_pinterest' => $this->socialPinterest,
            'social_vk' => $this->socialVk,
        ];
    }
}
