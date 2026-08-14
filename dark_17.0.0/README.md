# dark

Port of the legacy Piwigo theme `dark_2.9.5` onto
`piwigo17-rewrite-sql`'s `Piwigo\PluginConfig\ExtensionInterface`
contract (P27).

Greyscale design on a dark background, added in Piwigo 2.1. It's a
child of the `default` theme (`"parent": "default"` in `theme.json`):
`theme.css` contains only a small set of overrides (text/link colors,
backgrounds, borders) and a relative reference into the parent's own
asset tree (`url(../default/s26/outline_ffffff.png)`), not a full
standalone stylesheet.

## What changed from the legacy theme

The legacy `themeconf.inc.php` is a bare
`$themeconf = ['name' => 'dark', 'parent' => 'default']` -- no
`add_event_handler()` calls, no `local_head`, no admin settings page,
and no `admin/maintain.inc.php` (no `admin/` directory at all in
`dark_2.9.5/`). So `src/Theme.php`'s `subscribedEvents()` returns an
empty array and all 5 `ExtensionInterface` lifecycle methods
(`install`/`activate`/`deactivate`/`uninstall`/`update`) are genuine
no-ops -- there was nothing in the legacy source to translate.

`theme.json` sets `"loadParentCss": true` even though the legacy file
never declares an equivalent flag: it reproduces this fork's default
legacy behavior (parent CSS loads unless a theme opts out), which this
theme's own override-only `theme.css` depends on to render correctly.
See `src/Theme.php`'s class docblock for the full trace through both
engines' `Template::setTheme()`.

## Files

- `theme.json` -- manifest (id `dark`, version `17.0.0`).
- `src/Theme.php` -- `ExtensionInterface` implementation.
- `theme.css` -- unchanged from `dark_2.9.5/theme.css`.
- `images/tableh1_bg.png` -- unchanged, referenced by `theme.css`.
- `screenshot.png`, `index.php`, `images/index.php`,
  `pem_metadata.txt` -- carried over unchanged from `dark_2.9.5/`.

Not carried over: `obsolete.list` (a PEM/SVN upgrade-cleanup artifact
listing files removed from a prior revision -- `images/tableh2_bg.png`
and `mail-css.tpl` -- neither of which exists in `dark_2.9.5/` itself).
