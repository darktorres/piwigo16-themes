<?php

declare(strict_types=1);

namespace Piwigo\Theme\MontblancxlFun;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of montblancxl-fun/themeconf.inc.php (P27.6, piwigo17-rewrite-sql).
 *
 * This is a pure CSS/icon reskin of the legacy "Yoga" base template --
 * confirmed by the shared `fix-ie5-ie6.css` filename this fork's own
 * `themes/default/` still ships, plus this theme's `piwigo_compat: ["2.0"]`
 * manifest entry (2.0 being the last "template/yoga"-named release before
 * the "yoga" -> "default" rename). It has no page templates of its own,
 * so it depends entirely on `"parent": "default"` + `"loadParentCss": true`
 * in theme.json for actual page markup, the same way elegant_17.0.0 does.
 *
 * The legacy `themeconf.inc.php` here is the minimal case: a static
 * `$themeconf` array (template/template_dir/theme/icon_dir/mime_icon_dir/
 * local_head) plus one `$lang[...]` override string -- zero
 * `add_event_handler()` calls, zero settings, and no `admin/maintain.inc.php`
 * (confirmed: no `admin/` directory exists under the legacy theme at all).
 * So there is nothing to translate into subscribedEvents(), and every
 * lifecycle method below is a genuine no-op, not a stub standing in for
 * unported behavior.
 *
 * `local_head`'s legacy IE5/IE6 conditional-comment CSS include is ported
 * as-is into local_head.latte (declared via theme.json's own `localHead`
 * field), just with `{$ROOT_URL}themes/montblancxl-fun/` replacing the
 * legacy `PHPWG_ROOT_PATH.'template/yoga/theme/montblancxl-fun/'` prefix.
 *
 * `mime_icon_dir` pointed at the shared `template/yoga/icon/mimetypes/`
 * path, not a montblancxl-fun-specific one, so theme.json's `mimeIconDir`
 * is deliberately omitted here to inherit the parent "default" theme's
 * own value, matching that original shared-icons intent. `icon_dir`, by
 * contrast, pointed at this theme's own icon subfolder, so it is ported
 * to theme.json's `iconDir`.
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
