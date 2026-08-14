<?php

declare(strict_types=1);

namespace Piwigo\Theme\VimagesGray2Flat;

use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * Port of vimages_gray_2_flat/themeconf.inc.php (P27.6, this fork's
 * piwigo17-rewrite-sql). The legacy manifest is the older, pre-2.5-era
 * "yoga skin" shape -- no add_event_handler() calls at all, just a
 * $themeconf config array declaring 'template' => 'yoga' / 'template_dir'
 * => 'template/yoga' (the theme is a bare CSS/icon re-skin riding on
 * the classic "yoga" master template, contributing no .tpl page
 * overrides of its own) plus icon_dir/admin_icon_dir/mime_icon_dir and
 * an inline 'local_head' HTML string. There is also no
 * admin/maintain.inc.php anywhere in the legacy theme, so all 5
 * ExtensionInterface lifecycle hooks below are genuine no-ops, and
 * subscribedEvents() is genuinely empty -- confirmed by reading the
 * legacy theme's own files directly (byte-scanned "fully clean" by
 * THEME_PORTING_AUDIT.md, then verified here), not assumed.
 *
 * Known, documented gaps versus the legacy original (none of them
 * raw-DB/admin-settings/pwg_mail/$_SESSION -- see
 * piwigo16-themes/CLAUDE.md's stop-conditions, none apply here):
 *
 * - No `parent` in theme.json. The legacy 'template'/'template_dir'
 *   keys are the old-style functional equivalent of what a modern
 *   themeconf.inc.php expresses via 'parent' (see elegant's own
 *   'parent' => 'default'), but this fork's themes/ tree has no ported
 *   "yoga" theme to point at, and the porting guide's own rule is to
 *   declare theme.json fields "only if the legacy themeconf.inc.php
 *   actually declares them" -- 'parent' literally isn't one of them
 *   here. Consequence: this theme ships as a root theme with no CSS/
 *   asset inheritance chain, so unlike elegant (which leans on
 *   'default' + loadParentCss for its base page layout) this theme
 *   depends entirely on its own theme.css/menu.css/
 *   theme_miniatures_150~170.css for full-page styling.
 * - Legacy 'mime_icon_dir' pointed at yoga's own shared
 *   template/yoga/icon/mimetypes/ folder, not at anything under this
 *   theme's own directory (this theme never shipped per-mimetype icons
 *   of its own). With no parent chain to fall back through, per-
 *   mimetype file icons have no source here.
 * - Legacy 'admin_icon_dir' has no equivalent field in this fork's
 *   theme.schema.json at all (only iconDir/imgDir/mimeIconDir exist);
 *   dropped -- it only ever fed small admin-UI theme-picker previews.
 * - Legacy 'local_head' was a raw inline IE-conditional HTML string,
 *   not a file path -- this fork's `localHead` is required to be a
 *   template fragment file, so the same markup was mechanically
 *   repackaged into local_head.latte (same content, {$ROOT_URL}
 *   instead of PHPWG_ROOT_PATH string concatenation).
 * - The legacy theme's own mail-css.tpl was NOT ported: reading this
 *   fork's Mail\MailService::resolveMailTemplateFilename() shows
 *   per-theme mail CSS is resolved as a fixed 'mail-css-{colorscheme}'
 *   lookup under themes/default/template/mail/ (only 'clear' and
 *   'dark' variants exist there) -- a per-theme mail-css.tpl file in
 *   this theme's own directory is never consulted by anything in this
 *   fork. It was also already dead in the legacy original: its content
 *   is unadapted boilerplate captioned "for MontBlanc/MontBlancXL"
 *   (a different theme) referencing headerpic.jpg/background.jpg/
 *   header.jpg/footer.jpg files that don't exist anywhere in this
 *   theme's own img/ folder.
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
