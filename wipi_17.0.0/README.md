# wipi

Port of the legacy `wipi_14.a` Piwigo theme onto `piwigo17-rewrite-sql`'s
`Piwigo\PluginConfig\ExtensionInterface` contract (the same interface
plugins implement; themes have no separate `ThemeInterface`).

'wipi' is a dark and blue theme. It was distributed in Piwigo core until
removed from Piwigo 2.1, and inherits from the `default` parent theme
(`"parent": "default"` in `theme.json`).

## What changed from the legacy source

The legacy `themeconf.inc.php` declares only a `theme` id and a `parent`
theme -- no `add_event_handler()` call, no config blob, no
`admin/upgrade.inc.php` include, and (confirmed by directory listing)
no `admin/maintain.inc.php` lifecycle-hook file at all. So this port has
nothing behavioral to translate:

- `theme.json` carries the manifest data (`id`, `name`, `version`,
  `description`, `license`, `minPiwigo`, `main`, `homepage`, `author`,
  `authorUri`, `parent`, `autoload.psr-4`) that `themeconf.inc.php`'s
  header comment and `$themeconf` array used to provide.
- `src/Theme.php` implements `ExtensionInterface` with all five
  lifecycle hooks (`install`/`activate`/`deactivate`/`uninstall`/
  `update`) and `subscribedEvents()` as genuine, intentional no-ops --
  there is no legacy hook or maintain file to map them from.
- `theme.css` and `images/tableh1_bg.png` + `images/tableh2_bg.png` are
  copied over byte-for-byte unchanged; `theme.css` still references them
  via relative `url(images/...)` paths, and its two `url(../default/s26/...)`
  references resolve against the sibling `default` parent theme exactly
  as they did in the legacy layout.
- `screenshot.png` is copied over unchanged too -- confirmed live-used
  by this fork's own admin theme-browser
  (`Admin\Extensions\ExtensionScanner::scanTheme()` looks for
  `<theme_dir>/screenshot.png` directly).

## Known gap

No `admin/admin.inc.php` settings page exists in the legacy theme
either, so `hasSettings` stays `false` -- there is nothing deferred
here, unlike the WIP `elegant` port.
