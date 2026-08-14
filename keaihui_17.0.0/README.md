# Keaihui (17.0.0 port)

Port of the legacy `Keaihui_1.0` theme (piwigo.org/ext, eid=492, by
"Keaihui") onto `piwigo17-rewrite-sql`'s shared
`Piwigo\PluginConfig\ExtensionInterface` contract (P27.6). Bright
background with flora and pink decorations, based on the `default`
parent theme.

## What changed from the legacy theme

- `themeconf.inc.php` (a `$themeconf` array plus a `Theme Name:` /
  `Description:` / etc. comment header) is replaced by the declarative
  `theme.json` manifest. Every field it declared (`name`, `parent`,
  `icon_dir`, `mime_icon_dir`, `local_head`, `load_parent_local_head`,
  `load_parent_css`) has a direct `theme.json` equivalent; the legacy
  `activable` flag has no schema equivalent and was dropped (themes are
  activable by default in this fork).
- `local_head.tpl` (Smarty) was renamed to `local_head.latte`. Its one
  line of markup -- an IE-only `<link>` to `theme-ie.css` -- uses
  `{$ROOT_URL}` template syntax that Latte accepts unchanged; only the
  hardcoded path was updated from `themes/Keaihui/` to `themes/keaihui/`
  to match this port's lowercase `id`.
- `src/Theme.php` implements `ExtensionInterface` with every lifecycle
  hook (`install`/`activate`/`deactivate`/`uninstall`/`update`) as an
  empty no-op and `subscribedEvents()` returning an empty array. This is
  a faithful port, not a shortcut: the legacy `themeconf.inc.php` never
  calls `add_event_handler()`, and `Keaihui_1.0/` has no `admin/`
  directory at all, so there is no `admin/maintain.inc.php` and no
  legacy `activate()`/`deactivate()`/`delete()` behavior to translate.
  Keaihui is a purely presentational (CSS/image) theme with zero PHP
  logic beyond its static `themeconf.inc.php` array.

## Assets carried over unchanged

`theme.css`, `theme-ie.css`, `icon/` (including `favicon.ico` and
`icon/mimetypes/`), `images/keaihui_logo.gif`, `screenshot.png`, the
root `index.php` directory-listing stub, and `pem_metadata.txt`. The
directory-listing `index.php` stubs that lived inside `icon/` and
`icon/mimetypes/` in the legacy theme were not carried over (same as
the `elegant_17.0.0` reference port) -- they block directory listing
only and carry no theme behavior.

`mail-css.tpl` was also carried over unchanged for completeness, but is
inert under this fork's mail pipeline: `Mail\MailService::
getMailTemplate()` always resolves theme-specific mail CSS from
`themes/default/template/mail/text-html/mail-css-<theme>.latte`, not
from a per-theme `mail-css.tpl` file the way legacy Piwigo did. Nothing
in this port wires that file up, matching the legacy theme itself (it
was never referenced through `add_event_handler()` either -- legacy
core discovered it purely by filename convention).

## Not ported

Keaihui ships no `admin/admin.inc.php` settings page, so there is
nothing deferred here the way `elegant_17.0.0` defers its own settings
UI -- `hasSettings: false` reflects the legacy theme's actual shape,
not a scope cut.
