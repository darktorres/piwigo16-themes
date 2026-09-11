<?php

declare(strict_types=1);

namespace Piwigo\Theme\Modus;

use Closure;
use Override;
use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;
use Piwigo\Template\Event\GetColorscheme;

/**
 * `ExtensionInterface` implementation for the `modus` theme port
 * (piwigo17-rewrite's P29.6). `theme.json` currently declares
 * `hasSettings: false` -- a later revision adds the real admin settings
 * page (`ModusSettingsView`/`modus_admin.latte`) and flips it to `true`
 * together with this class implementing `SettingsPageInterface`, so
 * this class is never in a state where the manifest promises a settings
 * page it doesn't yet have.
 *
 * `activate()`/`uninstall()` both read `$context` populated by `boot()`
 * -- safe because every real caller (`ThemeRegistry::install()`/
 * `activate()`/`uninstall()`, `bootForSettingsPage()`) unconditionally
 * calls `boot()` on this exact instance immediately before invoking the
 * lifecycle hook (see that class's own docblocks, piwigo17-rewrite).
 */
final class Theme implements ExtensionInterface
{
    private ?ExtensionContext $context = null;

    #[Override]
    public function boot(ExtensionContext $context): void
    {
        $this->context = $context;
    }

    #[Override]
    public function install(): void {}

    /**
     * Real `'modus_theme'` config blob (legacy's own `$conf
     * ['modus_theme']` key, `ExtensionContext::getSetting()`'s own
     * docblock) is always re-normalized and re-persisted -- matches
     * `admin/maintain.inc.php`'s own real `theme_activate()`
     * (`array_merge($default_conf, $my_conf)` then
     * `array_intersect_key($my_conf, $default_conf)`, unconditionally
     * written back on every activation, not just when unset), which
     * backfills any field a newer version might add and drops any
     * stale/unknown key, while still keeping every already-valid field's
     * own current value (`ModusThemeSettings::fromArray()` already does
     * exactly this same fallback-per-field normalization).
     */
    #[Override]
    public function activate(): void
    {
        $this->requireContext()
            ->setSetting('modus_theme', $this->currentSettings()->toArray());
    }

    #[Override]
    public function deactivate(): void {}

    #[Override]
    public function uninstall(): void
    {
        $this->requireContext()
            ->deleteSetting('modus_theme');
    }

    #[Override]
    public function update(string $oldVersion, string $newVersion): void {}

    /**
     * @return array<class-string, Closure|list<Closure>>
     */
    #[Override]
    public function subscribedEvents(): array
    {
        return [
            GetColorscheme::class => $this->onGetColorscheme(...),
        ];
    }

    /**
     * Overrides the static `theme.json` fallback with the currently-
     * selected skin's own real `colorscheme` bucket, so
     * `standard_pages`/admin-batch-manager pick the CSS variant that
     * actually matches the active skin.
     */
    public function onGetColorscheme(GetColorscheme $event): GetColorscheme
    {
        $event->colorscheme = $this->currentSkin()
            ->colorscheme;

        return $event;
    }

    private function currentSkin(): Skin
    {
        $settings = $this->currentSettings();

        return SkinCatalog::get($settings->skin) ?? SkinCatalog::defaultSkin();
    }

    private function currentSettings(): ModusThemeSettings
    {
        $value = $this->requireContext()
            ->getSetting('modus_theme');

        return ModusThemeSettings::fromArray(is_array($value) ? $value : []);
    }

    private function requireContext(): ExtensionContext
    {
        $context = $this->context;
        assert($context !== null, 'Theme::boot() must run before this method -- every real caller (ThemeRegistry) guarantees this.');

        return $context;
    }
}
