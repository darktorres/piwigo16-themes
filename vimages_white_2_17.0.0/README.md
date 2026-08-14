# vimages_white_2 (17.0.0)

Port of the legacy `vimages_white_2` Piwigo theme
(`../../piwigo16-themes/vimages_white_2/`) onto `piwigo17-rewrite-sql`'s
`Piwigo\PluginConfig\ExtensionInterface` contract (P27.6).

White and gray theme with a horizontal menu, inspired by the GBO and
hr_glass themes. Originally released for PWG 1.7.0 by author "vimages".

## What was ported

The legacy theme has **no PHP behavior at all**: no `add_event_handler()`
call anywhere in `themeconf.inc.php`, and no `admin/maintain.inc.php`
file. `src/Theme.php` is therefore a pure structural shell -- all 5
`ExtensionInterface` lifecycle hooks are empty no-ops and
`subscribedEvents()` returns `[]`.

The legacy `themeconf.inc.php` used the old PhpWebGallery/Piwigo-1.x
"multi-template" scheme (`'template' => 'yoga'`), where a separate
`yoga` template supplied the actual page markup and this theme only
ever contributed CSS + a custom icon set + one IE-only stylesheet on
top of it. `yoga` has no equivalent in this fork, so `theme.json` maps
that intent onto the modern child-theme mechanism instead:
`"parent": "default"` + `"loadParentCss": true` (the same choice
`elegant_17.0.0` makes for an actual modern child theme), so the theme
renders with `default`'s own real page templates and layers this
theme's own CSS/icons on top, matching what the original theme
author's own CSS/icon overrides were designed to do.

`iconDir` points at this theme's own custom `icon/` set (a real
override, same as the legacy `icon_dir`). `mimeIconDir` is left unset
on purpose so it inherits `default`'s own value -- the legacy
`mime_icon_dir` pointed at plain `yoga`-wide mimetype icons, never a
`vimages_white_2`-specific set, so there's nothing theme-owned to
declare.

`local_head` (the legacy inline IE-conditional `<link>` for
`fix-ie5-ie6.css`) becomes `local_head.latte`, translated into the
same `{if $load_css}` / `{$ROOT_URL}` idiom the bundled `default`
theme's own `local_head.latte` already uses for its own
`fix-ie5-ie6.css` (`themes/default/local_head.latte`).

## Static assets

Copied byte-for-byte unchanged from the legacy theme: `theme.css`,
`menu.css` (`@import`-ed by `theme.css`), `fix-ie5-ie6.css`,
`icon/` (55 files) and `img/` (3 files).

Two files are carried over unchanged for parity with the original PEM
download but are **not wired into this port** and appear to be inert
leftovers rather than real `vimages_white_2` content:

- `theme_save.css` -- an apparent backup duplicate of `theme.css`,
  never `@import`-ed or referenced anywhere in `themeconf.inc.php` or
  `theme.css`.
- `theme_miniatures_150~170.css` -- its own header comment identifies
  it as a leftover *MontBlanc* theme file ("Thème MontBlanc pour
  PhpWebGallery 1.7... Auteur: Saïmon"), not `vimages_white_2`'s own
  work, and it is likewise never referenced.
- `mail-css.tpl` -- its own header comment reads "for MontBlanc/
  MontBlancXL" and its `url(...)` rules reference
  `img/background.jpg`, `img/header.jpg`, `img/footer.jpg`, none of
  which exist anywhere in the legacy theme's own `img/` folder (which
  only has `header_b.jpg`, `tableh1_bg.png`, `tableh2_bg.png`) --
  another mismatched leftover, not real theme content.

`icon/admin/index.php` and `icon/index.php` (legacy directory-listing
redirect stubs, not real theme assets) were intentionally not carried
over.

## Known gaps

Per `../../piwigo16-themes/CLAUDE.md`'s own "Scope boundary" note, no
admin settings page is built here (the legacy theme never shipped one
in the first place -- no `admin/admin.inc.php` exists in
`vimages_white_2/`), so `hasSettings` stays `false`. Not verified
end-to-end against a live `piwigo17-rewrite-sql` instance yet.
