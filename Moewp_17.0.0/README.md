# Piwigo MoeWP Theme

* Internal name: `Moewp` (directory name in `themes/`)
* Theme page: https://piwigo.org/ext/extension_view.php?eid=526
* Parent theme: `default` (pink-toned modification of the bundled Sylvia theme)

Port of the legacy `Moewp` theme (`themeconf.inc.php`) onto
`piwigo17-rewrite-sql`'s shared `ExtensionInterface` contract. The
legacy theme is presentation-only: no `add_event_handler()` hooks and
no `admin/maintain.inc.php`, so `src/Theme.php`'s 5 lifecycle methods
and `subscribedEvents()` are all empty. `name`/`parent`/`icon_dir`/
`mime_icon_dir` from the legacy `$themeconf` array map directly onto
`theme.json`'s `name`/`parent`/`iconDir`/`mimeIconDir`.

Two legacy files were intentionally left out of this port because
neither is actually wired up on this fork (or was even on the legacy
original): `local_head.tpl` (no `local_head` key is declared in the
legacy `$themeconf`, and the file's own content references
`themes/Sylvia/theme-ie.css` -- a leftover from the "Sylvia mod" this
theme started as) and `mail-css.tpl` (this fork's mail theme is
hardcoded to `clear`/`dark`, so a theme-named `mail-css-Moewp.tpl`
lookup can never resolve). `theme-ie.css` and `theme.css.bak` were
left out for the same "never loaded" reason.
