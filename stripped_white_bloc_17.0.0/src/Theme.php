<?php

declare(strict_types=1);

namespace Piwigo\Theme\StrippedWhiteBloc;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of stripped_white_bloc_0.40/themeconf.inc.php (P27, this fork's
 * piwigo17-rewrite-sql). This is a pure CSS child theme: its
 * themeconf.inc.php declares only the `$themeconf` array (parent,
 * name/theme_dir, icon_dir/img_dir/mime_icon_dir, local_head, and
 * load_parent_local_head) -- no `add_event_handler()` call anywhere, and
 * no `admin/maintain.inc.php` file exists in the legacy theme, so there
 * is genuinely nothing to translate into `subscribedEvents()` or into
 * the 5 lifecycle hooks; all of them are real no-ops here, not stubs
 * standing in for missing functionality.
 *
 * `loadParentCss` is set to `true` even though the legacy config has no
 * literal `load_parent_css` key: legacy `Template::set_theme()` (this
 * fork's own `piwigo16/include/template.class.php:214`) resolves an
 * unset `load_parent_css` as `$themeconf['load_parent_css'] ?? $load_css`,
 * and the top-level call into `set_theme()` always starts with
 * `$load_css = true` -- so the legacy *default* behavior for an unset
 * key is to load the parent's CSS, not to skip it. This theme's own
 * `theme.css` confirms that reading: it is color/background overrides
 * only (see its own "start of stripped and columns" section), with no
 * layout rules of its own, so it depends entirely on
 * `stripped_black_bloc` (its declared `parent`) for actual page
 * structure. The new schema's own default for an absent `loadParentCss`
 * is `false` (`ThemeManifest`/`Template::loadThemeJson()`), the opposite
 * of the legacy default, so the key must be declared explicitly here to
 * preserve the original rendered behavior -- same precedent already
 * established by `elegant_17.0.0/theme.json`.
 */
final class Theme implements ExtensionInterface
{
    private ExtensionContext $context;

    public function boot(ExtensionContext $context): void
    {
        $this->context = $context;
    }

    public function install(): void {}

    public function activate(): void {}

    public function deactivate(): void {}

    public function uninstall(): void {}

    public function update(string $oldVersion, string $newVersion): void {}

    /**
     * @return array<class-string, \Closure|list<\Closure>>
     */
    public function subscribedEvents(): array
    {
        return [];
    }
}
