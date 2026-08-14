# Metal

Port of the legacy Piwigo theme `Metal_1.2` (source:
`../Metal_1.2/`) onto `piwigo17-rewrite-sql`'s shared
`Piwigo\PluginConfig\ExtensionInterface` contract (P27).

"Theme of stainless steel with a few little rusted bolts and a dot of
solder" -- a `default`-parented CSS/image reskin by Sixpo
(`extension_id` 553 on piwigo.org/ext).

## What changed from the legacy theme

- `themeconf.inc.php`'s static `$themeconf` array (`theme`, `parent`,
  `icon_dir`) became `theme.json`'s `name`/`parent`/`iconDir` fields.
  `icon_dir` was updated from the legacy `themes/Metal/icon` to
  `themes/metal/icon` to match this port's own lowercase installed id.
- The legacy file declares **no** `add_event_handler()` call and this
  theme ships **no** `admin/maintain.inc.php` at all -- confirmed by
  direct read, not just the static porting audit. `src/Theme.php`
  therefore has an empty `subscribedEvents()` and 5 empty no-op
  lifecycle methods; there is no legacy hook logic to translate.
- `load_parent_css` was never declared by the legacy file, so
  `theme.json` leaves `loadParentCss` unset (schema default: `false`)
  rather than guessing a value the original never specified.
- Static assets (`theme.css`, `iconset.css`, `icon/`, `Images/`,
  `Metalico/`, `screenshot.png`) were copied unchanged. The legacy
  directory-listing-guard `index.php`/`index.htm` stub files and one
  stray macOS `._rating-stars.png` AppleDouble artifact were not
  carried over -- they are not real theme assets.

## Not covered

No admin settings page existed in the legacy theme to port (it has no
`admin/` directory at all), so `hasSettings` stays `false`.

## Source

- Legacy source: `../Metal_1.2/`
- Manifest facts (name/author/description/eid): `../manifest.json`,
  key `"Metal_1.2"`.
- Porting guide: `../CLAUDE.md`.
