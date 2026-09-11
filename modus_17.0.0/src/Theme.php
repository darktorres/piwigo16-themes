<?php

declare(strict_types=1);

namespace Piwigo\Theme\Modus;

use Closure;
use Override;
use Piwigo\Core\View;
use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;
use Piwigo\PluginConfig\SettingsPageInterface;
use Piwigo\Template\Event\GetColorscheme;
use Psr\Http\Message\ServerRequestInterface;

/**
 * `ExtensionInterface`/`SettingsPageInterface` implementation for the
 * `modus` theme port (piwigo17-rewrite's P29.6).
 *
 * `activate()`/`uninstall()`/`handleSettingsRequest()` all read
 * `$context` populated by `boot()` -- safe because every real caller
 * (`ThemeRegistry::install()`/`activate()`/`uninstall()`,
 * `bootForSettingsPage()`) unconditionally calls `boot()` on this exact
 * instance immediately before invoking the lifecycle hook or dispatching
 * the settings request (see that class's own docblocks,
 * piwigo17-rewrite).
 */
final class Theme implements ExtensionInterface, SettingsPageInterface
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
        $this->assignPageBannerVisibility();

        return $event;
    }

    /**
     * `GetColorscheme` (dispatched once per request from
     * `Template::setTheme()`) is unrelated to this assignment in
     * substance, but it's the one event modus already subscribes to
     * that fires at a point where `ExtensionContext::template()` is
     * safe to call (unlike `boot()`) -- see
     * `ModusPageBannerVisibilityPageContext`'s own docblock.
     */
    private function assignPageBannerVisibility(): void
    {
        $this->requireContext()
            ->template()
            ->assignContext(new ModusPageBannerVisibilityPageContext($this->currentSettings()->displayPageBanner));
    }

    /**
     * `admin/admin.inc.php`'s own real POST-then-render shape: on a
     * real POST, `checkCsrfOrFail()` runs first (legacy had no CSRF
     * check at all -- a real fix, not a faithful port), then the new
     * settings are validated (`ModusThemeSettings::fromPost()`) and
     * persisted before the page re-renders with the now-current values
     * and a save-success message -- matching legacy's own
     * `$template->assign('save_success', ...)` on the same request that
     * saved, not a redirect-then-reload round trip.
     */
    #[Override]
    public function handleSettingsRequest(ServerRequestInterface $request): View
    {
        $context = $this->requireContext();
        $saveSuccess = false;

        if ($request->getMethod() === 'POST') {
            $context->checkCsrfOrFail();
            $body = $request->getParsedBody();
            $settings = ModusThemeSettings::fromPost(is_array($body) ? $body : []);
            $context->setSetting('modus_theme', $settings->toArray());
            $saveSuccess = true;
        } else {
            $settings = $this->currentSettings();
        }

        return new ModusSettingsView(
            skins: SkinCatalog::all(),
            currentSkinId: $settings->skin,
            useSquareThumbs: $settings->albumThumbSize !== null,
            albumThumbSize: $settings->albumThumbSize ?? 250,
            indexPhotoDeriv: $settings->indexPhotoDeriv,
            indexPhotoDerivHdpi: $settings->indexPhotoDerivHdpi,
            availableDerivatives: $this->availableDerivatives(),
            displayPageBanner: $settings->displayPageBanner,
            csrfToken: $context->csrfToken(),
            saveSuccess: $saveSuccess,
        );
    }

    /**
     * @return array<string, string>
     */
    private function availableDerivatives(): array
    {
        $context = $this->requireContext();
        $lang = $context->lang();

        $derivatives = [];
        foreach (array_keys($context->imageStdParams()->getDefinedTypeMap()) as $type) {
            $derivatives[$type] = $lang->t($type);
        }

        return $derivatives;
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
