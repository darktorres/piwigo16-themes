# Sakura BW

Port of the legacy Piwigo theme `sakurabw` (v1.2.a, by matthias) onto
`piwigo17-rewrite-sql`'s `Piwigo\PluginConfig\ExtensionInterface`
contract.

A dark, mainly grayscale, fixed-width (1000px) theme built as CSS
overrides on top of the bundled `default` theme (`parent: "default"`
in `theme.json`), originally based on the CSS of Piwigo's Sylvia theme
and the icon set of the Kardon theme. Optimized for 128px thumbnails
and 800px photos.

## Porting notes

The legacy `themeconf.inc.php` declares only static configuration --
name, `parent => 'default'`, `icon_dir`, `mime_icon_dir` -- with **no**
`add_event_handler()` calls, and the theme ships **no**
`admin/maintain.inc.php`. There is therefore no real runtime behavior
to translate: `subscribedEvents()` returns an empty array, and all five
`ExtensionInterface` lifecycle methods (`install`, `activate`,
`deactivate`, `uninstall`, `update`) are empty no-ops. This theme is
presentation-only.

`theme.json` deliberately omits `loadParentCss`: the legacy
`$themeconf` array never sets `load_parent_css` itself, and this port
only carries manifest fields the legacy file actually declares. This
is not quite behavior-neutral -- see the caveat in `src/Theme.php`'s
own docblock. A live install should confirm the `default` parent
theme's base CSS still loads underneath sakurabw's own overrides; if
not, add `"loadParentCss": true` to `theme.json`.

## Contents

- `theme.json` -- manifest (`parent`, `iconDir`, `mimeIconDir` carried
  over from the legacy `$themeconf` array).
- `src/Theme.php` -- minimal `ExtensionInterface` implementation.
- `theme.css`, `menu.css`, `fix-ie5-ie6.css` -- unchanged legacy
  stylesheets.
- `icon/`, `img/` -- unchanged legacy static assets (icons, mimetype
  icons, background/header/footer/menu images). The legacy
  `icon/exit.png.1` file is carried over as-is (unreferenced anywhere
  in the theme's own CSS, but present in the legacy source, so kept
  verbatim rather than renamed or dropped); each directory's own
  anti-listing `index.php` stub was not carried over (root `index.php`
  was, matching the `elegant_17.0.0` precedent).
- `screenshot.png`, `index.php` -- unchanged from the legacy source.

No `pem_metadata.txt` was present in the legacy `sakurabw/` source, so
none is included here.
