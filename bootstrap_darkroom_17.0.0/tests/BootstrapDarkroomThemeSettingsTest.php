<?php

declare(strict_types=1);

use Piwigo\Theme\BootstrapDarkroom\BootstrapDarkroomThemeSettings;

// Pure value-object logic, no DB/Kernel needed -- classes resolve via
// PortedExtensionAutoloader::register() (tests/bootstrap.php), reading
// bootstrap_darkroom_17.0.0's own real theme.json autoload.psr-4 map.

test('defaults() matches legacy include/config.php\'s own $defaults exactly, for every field kept in this port', function (): void {
    $defaults = BootstrapDarkroomThemeSettings::defaults();

    expect($defaults->pageHeaderStyle)
        ->toBe('jumbotron')
        ->and($defaults->pageHeaderImage)
        ->toBeNull()
        ->and($defaults->logoImageEnabled)
        ->toBeFalse()
        ->and($defaults->logoImagePath)
        ->toBeNull()
        ->and($defaults->photoswipeEnabled)
        ->toBeTrue()
        ->and($defaults->photoswipeInterval)
        ->toBe(3500)
        ->and($defaults->quicksearchNavbar)
        ->toBeTrue()
        ->and($defaults->catDescriptions)
        ->toBeFalse()
        ->and($defaults->catNbImages)
        ->toBeTrue()
        ->and($defaults->thumbnailCaption)
        ->toBeTrue()
        ->and($defaults->thumbnailDesc)
        ->toBeFalse()
        ->and($defaults->thumbnailLinkTo)
        ->toBe('picture')
        ->and($defaults->thumbnailCatDesc)
        ->toBe('simple')
        ->and($defaults->thumbnailNbImages)
        ->toBeFalse()
        ->and($defaults->socialEnabled)
        ->toBeTrue()
        ->and($defaults->socialButtons)
        ->toBeFalse()
        ->and($defaults->socialTwitter)
        ->toBeTrue()
        ->and($defaults->socialFacebook)
        ->toBeTrue()
        ->and($defaults->socialPinterest)
        ->toBeTrue()
        ->and($defaults->socialVk)
        ->toBeTrue();
});

test('fromArray() falls back to defaults for every missing/invalid field', function (): void {
    expect(BootstrapDarkroomThemeSettings::fromArray([])->toArray())
        ->toBe(BootstrapDarkroomThemeSettings::defaults()->toArray());
});

test('fromArray() rejects an unknown thumbnail_linkto value', function (): void {
    expect(BootstrapDarkroomThemeSettings::fromArray([
        'photoswipe' => true,
        'thumbnail_linkto' => 'not-a-real-target',
    ])->thumbnailLinkTo)->toBe('picture');
});

test('fromArray() rejects an unknown page_header_style value', function (): void {
    expect(BootstrapDarkroomThemeSettings::fromArray([
        'page_header_style' => 'not-a-real-style',
    ])->pageHeaderStyle)->toBe('jumbotron');
});

test('fromArray() treats an empty page_header_image the same as absent, both null', function (): void {
    expect(BootstrapDarkroomThemeSettings::fromArray([
        'page_header_image' => '',
    ])->pageHeaderImage)->toBeNull()
        ->and(BootstrapDarkroomThemeSettings::fromArray([])->pageHeaderImage)->toBeNull()
        ->and(BootstrapDarkroomThemeSettings::fromArray([
            'page_header_image' => 'img/hero.jpg',
        ])->pageHeaderImage)->toBe('img/hero.jpg');
});

test('fromArray() rejects an unknown thumbnail_cat_desc value', function (): void {
    expect(BootstrapDarkroomThemeSettings::fromArray([
        'thumbnail_cat_desc' => 'not-a-real-style',
    ])->thumbnailCatDesc)->toBe('simple');
});

test('fromArray() clamps photoswipe_interval to the real 1000-50000 input range', function (): void {
    expect(BootstrapDarkroomThemeSettings::fromArray([
        'photoswipe_interval' => 1,
    ])->photoswipeInterval)->toBe(1000)
        ->and(BootstrapDarkroomThemeSettings::fromArray([
            'photoswipe_interval' => 999999,
        ])->photoswipeInterval)->toBe(50000)
        ->and(BootstrapDarkroomThemeSettings::fromArray([
            'photoswipe_interval' => 5000,
        ])->photoswipeInterval)->toBe(5000)
        ->and(BootstrapDarkroomThemeSettings::fromArray([
            'photoswipe_interval' => 'garbage',
        ])->photoswipeInterval)->toBe(3500);
});

test('fromArray() forces thumbnail_linkto back to picture when photoswipe is off, even if a photoswipe target was stored', function (): void {
    // Real bug this guards against: legacy's own equivalent rule lives
    // only in admin.tpl's client-side JS -- a hand-crafted or
    // pre-PhotoSwipe-toggle stored blob must not leave a dead link
    // target that opens nothing.
    expect(BootstrapDarkroomThemeSettings::fromArray([
        'photoswipe' => false,
        'thumbnail_linkto' => 'photoswipe',
    ])->thumbnailLinkTo)->toBe('picture')
        ->and(BootstrapDarkroomThemeSettings::fromArray([
            'photoswipe' => false,
            'thumbnail_linkto' => 'photoswipe_mobile_only',
        ])->thumbnailLinkTo)->toBe('picture');
});

test('fromArray() keeps a real photoswipe thumbnail_linkto when photoswipe is on', function (): void {
    expect(BootstrapDarkroomThemeSettings::fromArray([
        'photoswipe' => true,
        'thumbnail_linkto' => 'photoswipe_mobile_only',
    ])->thumbnailLinkTo)->toBe('photoswipe_mobile_only');
});

test('fromArray() treats an empty logo_image_path the same as absent, both null', function (): void {
    expect(BootstrapDarkroomThemeSettings::fromArray([
        'logo_image_path' => '',
    ])->logoImagePath)->toBeNull()
        ->and(BootstrapDarkroomThemeSettings::fromArray([])->logoImagePath)->toBeNull()
        ->and(BootstrapDarkroomThemeSettings::fromArray([
            'logo_image_path' => 'img/logo.png',
        ])->logoImagePath)->toBe('img/logo.png');
});

test('fromArray() round-trips real, valid data exactly', function (): void {
    $data = [
        'page_header_style' => 'hero',
        'page_header_image' => 'img/hero.jpg',
        'logo_image_enabled' => true,
        'logo_image_path' => 'img/logo.png',
        'photoswipe' => true,
        'photoswipe_interval' => 4200,
        'quicksearch_navbar' => false,
        'cat_descriptions' => true,
        'cat_nb_images' => false,
        'thumbnail_caption' => false,
        'thumbnail_desc' => true,
        'thumbnail_linkto' => 'photoswipe',
        'thumbnail_cat_desc' => 'advanced',
        'thumbnail_nb_images' => true,
        'social_enabled' => false,
        'social_buttons' => true,
        'social_twitter' => false,
        'social_facebook' => false,
        'social_pinterest' => false,
        'social_vk' => false,
    ];

    expect(BootstrapDarkroomThemeSettings::fromArray($data)->toArray())->toBe($data);
});

test('fromPost() checkbox fields absent from $post mean false, not "keep the default"', function (): void {
    // Legacy: `$my_conf[$k] = isset($_POST[$k]) ? true : false;` for
    // every boolean field, unconditionally -- no default fallback, even
    // for a field (like quicksearch_navbar/photoswipe/social_*) whose
    // own default is true.
    $settings = BootstrapDarkroomThemeSettings::fromPost([]);

    expect($settings->photoswipeEnabled)
        ->toBeFalse()
        ->and($settings->quicksearchNavbar)
        ->toBeFalse()
        ->and($settings->catNbImages)
        ->toBeFalse()
        ->and($settings->thumbnailCaption)
        ->toBeFalse()
        ->and($settings->socialEnabled)
        ->toBeFalse()
        ->and($settings->socialTwitter)
        ->toBeFalse()
        ->and($settings->socialFacebook)
        ->toBeFalse()
        ->and($settings->socialPinterest)
        ->toBeFalse()
        ->and($settings->socialVk)
        ->toBeFalse();
});

test('fromPost() checkbox fields present mean true', function (): void {
    $settings = BootstrapDarkroomThemeSettings::fromPost([
        'photoswipe' => 'on',
        'quicksearch_navbar' => 'on',
        'social_enabled' => 'on',
    ]);

    expect($settings->photoswipeEnabled)
        ->toBeTrue()
        ->and($settings->quicksearchNavbar)
        ->toBeTrue()
        ->and($settings->socialEnabled)
        ->toBeTrue();
});

test('fromPost() unchecking photoswipe forces thumbnail_linkto back to picture', function (): void {
    expect(BootstrapDarkroomThemeSettings::fromPost([
        'thumbnail_linkto' => 'photoswipe',
    ])->thumbnailLinkTo)->toBe('picture');
});

test('fromPost() checked photoswipe keeps a real photoswipe thumbnail_linkto', function (): void {
    expect(BootstrapDarkroomThemeSettings::fromPost([
        'photoswipe' => 'on',
        'thumbnail_linkto' => 'photoswipe',
    ])->thumbnailLinkTo)->toBe('photoswipe');
});

test('fromPost() empty logo_image_path posted as a blank text input means null, not an empty string', function (): void {
    expect(BootstrapDarkroomThemeSettings::fromPost([
        'logo_image_enabled' => 'on',
        'logo_image_path' => '',
    ])->logoImagePath)->toBeNull();
});
