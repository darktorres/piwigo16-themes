<?php

declare(strict_types=1);

namespace Piwigo\Theme\Clear;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of clear_12.a/themeconf.inc.php (P27.6-style, this fork's
 * piwigo17-rewrite-sql). `clear` is a pure CSS color-override skin of the
 * 'default' parent theme (white background, dimgray text, light-gray
 * accents -- see theme.css) -- its legacy $themeconf array declares only
 * 'name'/'parent'/'colorscheme', with zero add_event_handler() calls and
 * no admin/maintain.inc.php anywhere in the theme directory. There is
 * therefore genuinely nothing to translate into subscribedEvents() or the
 * 5 lifecycle hooks -- all left as empty no-ops, per this fork's own
 * ExtensionInterface contract.
 *
 * Two real, non-obvious translation decisions live in theme.json instead
 * of here:
 *
 * - `loadParentCss: true` -- legacy clear/themeconf.inc.php never
 *   declares 'load_parent_css' at all. In piwigo16's own
 *   include/template.class.php, an absent key resolves via
 *   `$themeconf['load_parent_css'] ?? $load_css`, and $load_css is `true`
 *   at the real top-level setTheme() call site -- so legacy clear loads
 *   its parent's CSS by default, which it structurally depends on since
 *   its own theme.css is pure color overrides (BODY/H1/H2/.content
 *   selectors), not a full layout. This fork's Template::loadThemeJson()
 *   instead *always* sets $themeconf['load_parent_css'] (coercing an
 *   absent theme.json `loadParentCss` to `false`, never falling through
 *   to `?? $load_css`), so the implicit legacy default has to be made
 *   explicit here or 'default' theme's own theme.css stops loading
 *   alongside clear's, breaking the page layout. Confirmed by reading
 *   Template::setTheme()/loadThemeJson() and header.latte's
 *   `{if $theme['load_css']}` gate directly, not assumed.
 * - `colorscheme: "light"` -- legacy clear/themeconf.inc.php sets
 *   'colorscheme' => 'clear' (its own theme name, not a light/dark
 *   marker). This fork's theme.schema.json restricts `colorscheme` to
 *   the enum ["dark", "light"] (it now literally only selects between
 *   *.dark.css/*.light.css template asset variants elsewhere in the
 *   app -- see themes/default's selectize/search-filter templates), so
 *   the literal legacy string can't be preserved. clear's own palette
 *   (#ffffff background, dimgray text) is unambiguously a light scheme,
 *   so "light" is the correct, non-guessed mapping.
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
