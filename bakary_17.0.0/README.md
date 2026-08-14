# Piwigo Yoga-Bakary Theme

* Internal name: `bakary` (directory name in `themes/`)
* Theme page: https://piwigo.org/ext/extension_view.php?eid=212
* Author: makno

Two-color ("ground and sand") CSS/image skin, originally built for the
third-party "Yoga" base template. Ported to this fork's
`Piwigo\PluginConfig\ExtensionInterface` (P27.6) as a static asset-only
theme: the legacy `themeconf.inc.php` declares no `add_event_handler()`
calls and no PHP logic at all beyond its config array, and there is no
`admin/maintain.inc.php`, so `src/Theme.php` implements all 5 lifecycle
hooks and `subscribedEvents()` as genuine no-ops.

No `parent` is set in `theme.json`: the legacy "yoga" base template this
skin was designed to sit on top of was always a separate, third-party
download (see this repo's own "aqua" theme manifest entry for
confirmation of that convention) and has no bundled counterpart in this
catalog or in `piwigo17-rewrite-sql` (only `themes/default/` exists
there). The legacy file itself never declared a `parent` key either
(unlike `elegant_16.3.0/themeconf.inc.php`'s explicit `'parent' =>
'default'`), so none is invented here.

`theme.css`, `mail-css.tpl`, `images/`, and `index.php` are carried over
unchanged from the legacy `bakary/` directory.
