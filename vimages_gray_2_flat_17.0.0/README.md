# vimages_gray_2_flat (17.0.0 port)

Port of the legacy `vimages_gray_2_flat` theme (PEM extension 185,
"[yoga] vimages_gray_1" by vimages, legacy revision 2.0.0, `piwigo_compat:
["1.7"]`) onto `piwigo17-rewrite-sql`'s `Piwigo\PluginConfig\ExtensionInterface`
contract (P27.6).

## What this theme is

A gray, horizontal-menu re-skin of the classic "yoga" master template --
CSS + icons + two background images only, no page-template overrides of
its own. The legacy `themeconf.inc.php` declares zero
`add_event_handler()` calls and the theme ships no
`admin/maintain.inc.php`, so this port's `src/Theme.php` is a genuine
no-op `ExtensionInterface` implementation: empty `subscribedEvents()`,
empty lifecycle hooks. Confirmed by reading the legacy source directly
(`THEME_PORTING_AUDIT.md`'s "fully clean" row verified, not just
trusted).

## Files carried over unchanged

`theme.css`, `menu.css`, `theme_miniatures_150~170.css`,
`fix-ie5-ie6.css`, `icon/` (including `icon/admin/`), `img/`.

Not carried over: the two `icon/index.php` / `icon/admin/index.php`
directory-listing-blocker stubs (legacy hosting-era artifacts, not
theme content) and `mail-css.tpl` (see "Known gaps" below -- dead in
both the legacy original and this fork).

## Known gaps versus the legacy original

- **No `parent` in `theme.json`.** The legacy `'template' => 'yoga'` /
  `'template_dir' => 'template/yoga'` keys are the pre-2.5-era
  functional equivalent of a modern `'parent'` field, but this fork's
  `themes/` tree has no ported "yoga" theme to point at, and neither
  key is literally `'parent'` -- per the porting guide's own rule
  (declare theme.json fields only if the legacy file actually declares
  them), `parent`/`loadParentCss` are omitted. This theme therefore
  ships as a root theme with no CSS/asset inheritance chain, unlike
  `elegant_17.0.0` (which uses `parent: "default"` +
  `loadParentCss: true` for its base page layout).
- **No per-mimetype icons.** Legacy `mime_icon_dir` pointed at yoga's
  own shared `template/yoga/icon/mimetypes/` folder; this theme never
  shipped its own copy, and with no parent chain there's nothing to
  fall back to here.
- **`admin_icon_dir` dropped.** No equivalent field exists in this
  fork's `theme.schema.json` (only `iconDir`/`imgDir`/`mimeIconDir`
  are defined); it only ever fed small admin-UI theme-picker previews.
- **`local_head` repackaged, not translated.** The legacy value was a
  raw inline IE-conditional HTML string (not a file path); this fork's
  `localHead` field requires a template fragment file, so the exact
  same markup was moved into `local_head.latte` unchanged in substance
  (`{$ROOT_URL}` replacing the legacy `PHPWG_ROOT_PATH` string
  concatenation).
- **`mail-css.tpl` not ported.** `Mail\MailService::resolveMailTemplateFilename()`
  resolves per-theme mail CSS as a fixed `mail-css-{colorscheme}`
  lookup under `themes/default/template/mail/` (only `clear` and
  `dark` variants exist there) -- a file in this theme's own directory
  is never consulted by anything in this fork. It was also already
  dead in the legacy original: its content is unadapted boilerplate
  captioned "for MontBlanc/MontBlancXL" (a different theme), referencing
  `headerpic.jpg`/`background.jpg`/`header.jpg`/`footer.jpg` files that
  don't exist anywhere in this theme's own `img/` folder.

None of the hard-stop categories from the porting guide apply here:
zero raw DB access, zero admin settings page, zero `pwg_mail()`, zero
`$_SESSION` use anywhere in the legacy theme.

This port has **not** been verified against a live `piwigo17-rewrite-sql`
install -- do that before treating it as done, same caveat the porting
guide attaches to every other theme port so far.
