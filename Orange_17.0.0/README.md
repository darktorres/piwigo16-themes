# Orange (17.0.0 port)

Port of the legacy `Orange` theme (piwigo.org/ext, eid=365, by "pbra")
onto `piwigo17-rewrite-sql`'s shared `Piwigo\PluginConfig\ExtensionInterface`
contract (P27.6). A yellow/orange color modification of the yoga
template's `Sylvia` theme, based on the `default` parent theme.

## What changed from the legacy theme

- `themeconf.inc.php` (a bare `$themeconf` array, no comment header) is
  replaced by the declarative `theme.json` manifest. The legacy
  `'template' => 'yoga'` pairing -- Orange ships no page markup of its
  own and depends entirely on the `yoga` template's page structure,
  only overriding CSS/icon colors on top -- is the same relationship
  `theme.json`'s `parent`/`loadParentCss` fields model today. `yoga`
  itself was never ported to this fork (it predates the later
  `parent`-theme convention `elegant`'s own legacy `themeconf.inc.php`
  already used), so `parent` points at this fork's actual bundled base
  theme, `default`, which is what supplies Orange's real page-level
  Latte templates via `Template::setTheme()`'s parent-chain template-dir
  fallback -- confirmed by reading that method directly, not assumed.
  `'icon_dir'`/`'mime_icon_dir'` map onto `iconDir`/`mimeIconDir`;
  `'local_head'` maps onto `localHead`. `'admin_icon_dir'` (legacy:
  `'template/yoga/icon/admin'`, the shared template's own admin-icon
  path, not Orange's own) has no `theme.schema.json` equivalent and
  needs none -- this fork's admin UI icons live under the separate
  `themes/admin/*` theme packages.
- `local_head`'s raw HTML string (an IE-only `<link>` to
  `theme-ie.css`) becomes `local_head.latte`, unchanged markup, using
  the same `{$ROOT_URL}themes/<id>/...` path convention `default`'s own
  `local_head.latte` uses.
- `src/Theme.php` implements `ExtensionInterface` with every lifecycle
  hook (`install`/`activate`/`deactivate`/`uninstall`/`update`) as an
  empty no-op and `subscribedEvents()` returning an empty array. This is
  a faithful port, not a shortcut: the legacy `themeconf.inc.php` never
  calls `add_event_handler()`, and `Orange/` has no `admin/` directory
  at all, so there is no `admin/maintain.inc.php` and no legacy
  `activate()`/`deactivate()`/`delete()` behavior to translate. Orange
  is a purely presentational (CSS/image/icon) theme with zero PHP logic
  beyond its static `themeconf.inc.php` array.

## Assets carried over unchanged

`theme.css`, `theme-ie.css`, `images/` (18 files), `icon/` (including
`icon/mimetypes/`), and the root `index.php` directory-listing stub.
Byte-for-byte checked against the legacy source. The directory-listing
`index.php` stubs that already lived inside `icon/` and
`icon/mimetypes/` in the legacy theme were carried over too (the legacy
theme has them; `images/` never had one, so none was added there).

## Not ported (dead or inapplicable under this fork)

- `mail-css.tpl` -- inert under this fork's mail pipeline:
  `Mail\MailService` resolves theme-specific mail CSS from a single
  admin-config `mail_theme` setting (`'clear'`/`'dark'`, defaulting to
  `'clear'`) against `themes/default/template/mail/text/html/mail-css-
  <mail_theme>.latte`, never from a per-theme `mail-css.tpl` file the
  way legacy Piwigo did. Nothing in this port wires that file up,
  matching the legacy theme itself (never referenced through
  `add_event_handler()` either -- legacy core discovered it purely by
  filename convention). Not copied over, since nothing would ever read
  it.
- `piwigo.gpl` -- despite the name, this is a GIMP color-palette file
  (`GIMP Palette` / `Name: piwigo` / RGB swatches), a design-tool
  reference for editing the theme's colors in GIMP, not a license file
  and not read by the application at runtime. Not copied over.
- `version.txt` -- superseded by `theme.json`'s own `version` field.
  Not copied over.

No `admin/admin.inc.php` settings page exists in the legacy theme, so
`hasSettings: false` reflects its actual shape, not a scope cut. No
`pem_metadata.txt` exists in the legacy `Orange/` source either.
