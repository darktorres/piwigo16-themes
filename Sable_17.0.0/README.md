# Sable (piwigo17-rewrite-sql port)

Port of the legacy `Sable` theme (`../Sable/`, PEM extension id 366,
revision 2.0.0, author `pbra`) onto `piwigo17-rewrite-sql`'s
`Piwigo\PluginConfig\ExtensionInterface` contract (P27.6).

Sable is a sand/blue color variant of the yoga/Sylvia template: a pure
CSS + icon reskin with its own `icon/`, `icon/mimetypes/`, and
`images/` directories, plus one IE-only stylesheet link. It ships no
PHP logic of its own beyond a static `themeconf.inc.php` config array.

## What changed from the legacy source

- **`themeconf.inc.php` -> `theme.json`.** `icon_dir` / `mime_icon_dir`
  became `iconDir` / `mimeIconDir`, re-pointed from the legacy
  `template/yoga/theme/Sable/...` path onto this fork's flat
  `themes/Sable/...` layout. `admin_icon_dir` (`template/yoga/icon/admin`)
  pointed at the shared yoga template's own admin icons, not anything
  Sable-specific, and has no equivalent field in this fork's
  `theme.schema.json` -- dropped, no Sable-owned data lost. `template`
  (`yoga`) has no installable equivalent in this fork (no `yoga` theme
  id exists here), so `parent` is set to `default` with
  `loadParentCss: true` instead -- the same substitution this repo's
  own `elegant_17.0.0` WIP already uses for the same reason.
- **Inline `local_head` string -> `local_head.latte`.** The legacy
  `local_head` value was raw HTML embedded directly in the PHP array
  (one IE-conditional-comment `<link>` to `theme-ie.css`). This fork's
  `theme.json` `localHead` field expects a path to a template fragment
  file, not inline HTML, so the same markup moved into
  `local_head.latte` unchanged in effect, using `{$ROOT_URL}` the same
  way `elegant_17.0.0/local_head.latte` does.
- **`src/Theme.php` is a no-op shell.** `themeconf.inc.php` has zero
  `add_event_handler()` calls and there is no `admin/maintain.inc.php`
  anywhere under `Sable/` (checked directly, not assumed) -- so there
  are no lifecycle hooks and no event subscriptions to translate. All
  5 `ExtensionInterface` methods are empty and `subscribedEvents()`
  returns `[]`, the same shape as this fork's own
  `themes/default/src/Theme.php`.
- **`theme.css` needs no explicit wiring.** This fork's
  `themes/default/template/header.latte` auto-combines
  `themes/<id>/theme.css` by naming convention alone, so simply
  shipping the file at the theme root is enough.

## Intentionally not carried over

- **`mail-css.tpl`** (legacy Smarty HTML-mail styling) -- this fork's
  `MailService` only ever selects a mail CSS file for `mail_theme`
  `'clear'` or `'dark'` (hardcoded, unrelated to the active site
  theme), so a per-theme `mail-css.tpl` has no live consumer here.
  Copying it over would suggest it does something it doesn't.
- **`version.txt`, `couleurs.txt`, `piwigo.gpl`** -- archival/PEM-zip
  boilerplate (revision number, the original author's color notes,
  the GPL license text), not CSS/JS/image/icon assets and not read by
  any code at runtime.
- **`pem_metadata.txt`** -- `Sable/` doesn't have one.

## Known gap

Not yet verified end-to-end against a live `piwigo17-rewrite-sql`
instance -- do that before treating this port as done, per this
repo's own `CLAUDE.md` porting guide.
