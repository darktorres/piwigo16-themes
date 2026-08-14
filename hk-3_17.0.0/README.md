# hk-3

Port of the legacy `hk-3_1.2` theme (PWG 1.6-era, by chrisaga) onto
piwigo17-rewrite-sql's `ExtensionInterface` contract.

Dark, grayscale/midnight-blue/blue-gray color scheme. Sober home and
thumbnail pages presented as a slide reel; grayscale picture page; more
colorful forms and admin section. Horizontal drop-down menu, standard
icon set.

## What changed from the legacy theme

The legacy `themeconf.inc.php` was a static config array only -- no
`add_event_handler()` calls, no `$template->assign()`, and no
`admin/maintain.inc.php` (the legacy directory contains only
`theme.css`, `fix-ie5-ie6.css`, `README.fr`, and `themeconf.inc.php`).
So `src/Theme.php` has nothing to translate: every lifecycle hook and
`subscribedEvents()` is an empty no-op.

The legacy config's real content moved into `theme.json`:

- `'template' => 'yoga'` (hk-3 was a pure CSS/icon overlay on the old
  built-in "yoga" template) -> `"parent": "default"` +
  `"loadParentCss": true`. This fork's `default` theme is the direct
  successor of that same built-in base template.
- `'icon_dir'` / `'admin_icon_dir'` / `'mime_icon_dir'` all pointed at
  the base template's own icon directories -- hk-3 never shipped its
  own icons. `iconDir`/`imgDir`/`mimeIconDir` are all omitted here so
  they inherit from `default`, matching the schema's documented
  behavior for themes with a parent.
- `'local_head'` (a raw `<!--[if lt IE 7]>...` string pointing at
  `fix-ie5-ie6.css`) -> `local_head.latte`, pointing at this theme's own
  copied-over `fix-ie5-ie6.css`.

## Files

- `theme.json` -- manifest.
- `src/Theme.php` -- `ExtensionInterface` implementation (all no-ops).
- `theme.css` -- unchanged from the legacy theme.
- `fix-ie5-ie6.css` -- unchanged from the legacy theme.
- `local_head.latte` -- new, adapted from the legacy `local_head` string.

Not yet verified end-to-end against a live `piwigo17-rewrite-sql`
instance.
