<?php

declare(strict_types=1);

use Piwigo\Theme\BootstrapDarkroom\DarkroomSettingsTabRequest;

test('fromArray() defaults to settings when tab is absent', function (): void {
    expect(DarkroomSettingsTabRequest::fromArray([])->tab)->toBe('settings');
});

test('fromArray() accepts the 2 real tabs', function (): void {
    expect(DarkroomSettingsTabRequest::fromArray([
        'tab' => 'settings',
    ])->tab)->toBe('settings')
        ->and(DarkroomSettingsTabRequest::fromArray([
            'tab' => 'about',
        ])->tab)->toBe('about');
});

test('fromArray() falls back to settings for an unknown or non-string tab', function (): void {
    expect(DarkroomSettingsTabRequest::fromArray([
        'tab' => 'not-a-real-tab',
    ])->tab)->toBe('settings')
        ->and(DarkroomSettingsTabRequest::fromArray([
            'tab' => ['about'],
        ])->tab)->toBe('settings');
});
