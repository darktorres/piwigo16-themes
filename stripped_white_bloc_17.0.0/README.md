# White Stripped & Columns

Port of the legacy `stripped_white_bloc_0.40` Piwigo theme
(piwigo.org extension id 646, author JJF) onto
`piwigo17-rewrite-sql`'s `Piwigo\PluginConfig\ExtensionInterface`
contract (P27).

## What this theme is

A white-background, color-inverted child skin of flop25's "Stripped &
Columns" theme. `theme.css` here is color/background overrides only
(page background, text/link colors, block backgrounds, thumbnail
hover states) -- it has no layout rules of its own. The `img/`
directory holds the color-negative counterparts of the parent
theme's own background sprites (`back_*.png`, `l_back_*.png`,
`m_back_*.png`, `xl_back_*.png`, `btn.png`, `loading.gif`).

Per the legacy `readme.txt`, this theme expects the "Stripped" and
"Stripped & Columns" themes to also be installed, with "Stripped"
configured to its white variant.

## Port notes

- `themeconf.inc.php` declared only a `$themeconf` array (`parent`,
  `name`/`theme_dir`, `icon_dir`/`img_dir`/`mime_icon_dir`,
  `local_head` (empty), `load_parent_local_head`) -- no
  `add_event_handler()` call anywhere, and no `admin/maintain.inc.php`
  file exists in the legacy theme. `src/Theme.php` therefore has an
  empty `subscribedEvents()` and all 5 lifecycle hooks are genuine
  no-ops, not stand-ins for unported functionality.
- `parent` carries over unchanged as `stripped_black_bloc`.
- `loadParentCss` is explicitly set to `true` in `theme.json` even
  though the legacy config never declared a `load_parent_css` key --
  legacy `Template::set_theme()` resolves a missing key as
  `$themeconf['load_parent_css'] ?? $load_css`, and the top-level call
  always starts with `$load_css = true`, so "unset" meant "load the
  parent's CSS" under the legacy engine. This fork's own
  `Template::loadThemeJson()` defaults an absent `loadParentCss` to
  `false` instead, so the key has to be spelled out here to keep the
  same rendered result (this theme has no layout CSS of its own to
  fall back on). Same precedent as `elegant_17.0.0/theme.json`.
- `iconDir`/`imgDir`/`mimeIconDir` carry over from `icon_dir`/
  `img_dir`/`mime_icon_dir` unchanged. The legacy `admin_icon_dir` key
  has no equivalent field in this fork's `theme.schema.json` --
  confirmed it is read only by the fork's own fixed admin UI theme
  templates (`themes/admin/default/template/*.latte`), never per
  public-theme, so there is nowhere for it to go and nothing lost by
  dropping it.
- `localHead` is omitted: the legacy `local_head` value was `''`
  (empty), i.e. this theme declares no head fragment of its own.

## Known limitation

This theme has no admin settings page in the legacy source (no
`admin/admin.inc.php`), so there is nothing deferred here the way
`elegant_17.0.0` deferred its own settings UI -- `hasSettings` is
`false` because the theme genuinely has no settings.
