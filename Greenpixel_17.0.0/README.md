# Greenpixel

Piwigo 17+ (`piwigo17-rewrite-sql`, `ExtensionInterface`) port of the legacy
`Greenpixel_1.0.1` theme (piwigo.org/ext eid=546): a green/red recolor of
the `Sylvia` theme, with an icon set borrowed from `Sakura BW`.

## Source

Ported from `../Greenpixel_1.0.1/`:

- `themeconf.inc.php` -> `theme.json`. The legacy file declares only a
  static `$themeconf` array (`name`, `parent` => `Sylvia`, `icon_dir`,
  `mime_icon_dir`) -- no `add_event_handler()` calls, no other PHP logic,
  and no `admin/maintain.inc.php`. There is nothing to translate into an
  event handler or a lifecycle hook, so `src/Theme.php` implements
  `Piwigo\PluginConfig\ExtensionInterface` with every method as a
  structural no-op.
- `theme.css`, `icon/`, `icon/mimetypes/`, `images/` copied over
  unchanged, minus a handful of unreferenced/junk files present in the
  legacy directory that nothing loads: `icon/index.php` and
  `icon/mimetypes/index.php` (legacy directory-listing guards, dead under
  this fork's asset serving), `icon/exit.png.1` and
  `icon/remove_s.png.orig` (stray backup copies), `images/bottom-left-bg.pdn`
  (a Paint.NET source file, not a runtime asset) and
  `images/cat_top-right_.gif` (an unreferenced duplicate of
  `cat_top-right.gif`).
- `screenshot.png` and `pem_metadata.txt` copied over unchanged.

`theme.json`'s `"loadParentCss": true` is a faithful translation of real
legacy behavior, not an invented field: `piwigo16/include/template.class.php`'s
`set_theme()` defaults an unset `load_parent_css` to whatever `$load_css`
already was at that point in the recursion, which starts `true` -- so a
theme with a declared `parent` and no explicit override (Greenpixel's
case) gets its parent's CSS loaded by default under the legacy engine.
This fork's `theme.schema.json` defaults `loadParentCss` to `false`
instead, so leaving the field unset here would silently drop CSS that
Greenpixel's own override-only stylesheet depends on.

## Known gaps

- `parent: "Sylvia"` names a real dependency that has not itself been
  ported to this fork yet (`Sylvia_2.9.6` remains untouched in this
  repo). `ThemeRegistry::resolveParentChain()` treats a missing/
  unmanifested ancestor as a stop-there, not a crash, so activating this
  theme today boots standalone (no inherited chain) until `Sylvia` gets
  its own `ExtensionInterface` port.
- No admin settings page existed in the legacy theme, so none is ported
  here either (`hasSettings: false`).
