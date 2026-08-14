<?php

declare(strict_types=1);

namespace Piwigo\Theme\Naive;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of naive-0.6/themeconf.inc.php (P27.6, this fork's
 * piwigo17-rewrite-sql). The legacy manifest has no add_event_handler()
 * calls at all -- naive is a pure CSS/JS/icon overlay theme with zero
 * hook-driven behavior, confirmed by reading themeconf.inc.php directly
 * (grepped for add_event_handler across the whole naive-0.6/ tree: zero
 * hits) and by there being no admin/maintain.inc.php (no admin/
 * directory at all).
 *
 * Two top-level statements ran unconditionally every time
 * themeconf.inc.php was included -- the boot()-time equivalent here,
 * since there is no per-request hook to attach either to:
 *
 * - load_language('theme.lang', PHPWG_THEMES_PATH.'naive/') loaded
 *   $lang['ie_error']/$lang['js_missing'], both only ever read from
 *   naive-0.6's own template/header.tpl. That template (and the rest of
 *   naive-0.6/template/*.tpl) isn't ported here: this fork's page
 *   structure (themes/standard_pages, themes/default/template) is
 *   shared/inherited across the theme's own parent-resolution chain --
 *   a theme overlays CSS/JS/icons/localHead, not its own copy of every
 *   page template -- matching elegant_17.0.0's own precedent (no
 *   template/ directory there either) and ../piwigo16-themes/CLAUDE.md's
 *   "themes are presentation-layer only" framing. With no template
 *   consuming those two keys anymore, there is nothing left to reload
 *   here. language/<code>/about.html *is* still live independently of
 *   this class -- Controller\AboutController reads it straight from
 *   themesPath.'<id>/language/<code>/about.html' for the active theme --
 *   so the full language/ tree is still copied over unchanged as a
 *   static asset, just not re-loaded from this class.
 * - $conf['template_combine_files'] = false; (the legacy file's own
 *   comment: "debug - do not combine files") is a real, unscoped write
 *   to core's own combine-files toggle -- not namespaced to naive at
 *   all. Faithfully mirrored below via
 *   ExtensionContext::config()->templateCombineFiles, which is the same
 *   named property (Config\CurrentConfig::$templateCombineFiles) core's
 *   own config table backs. Safe to write from boot():
 *   Config\ConfigService::loadConfFromDb() already ran by the time
 *   ThemeRegistry::bootCurrent() calls boot(), per
 *   ExtensionContext::config()'s own docblock.
 *
 * No admin/maintain.inc.php exists for this theme, so all 5
 * ExtensionInterface lifecycle hooks are empty no-ops -- there is no
 * legacy activate()/deactivate()/delete() to map onto
 * activate()/deactivate()/uninstall().
 */
final class Theme implements ExtensionInterface
{
    public function boot(ExtensionContext $context): void
    {
        $context->config()->templateCombineFiles = false;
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
