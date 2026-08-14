# Piwigo Pepito

* Internal name: `Pepito` (directory name in `themes/`)
* Theme page: https://piwigo.org/ext/extension_view.php?eid=576
* Parent theme: `default` (inherits its templates and, per `theme.json`'s
  `loadParentCss: true`, loads `default`'s CSS before this theme's own)

Port of the legacy `Pepito` theme (black/gray color scheme, based on
Piwigo's `sakurabw` theme) onto `piwigo17-rewrite-sql`'s
`Piwigo\PluginConfig\ExtensionInterface` contract, per
`../piwigo16-themes/CLAUDE.md`'s theme-porting guide.

The legacy theme is presentation-only: `themeconf.inc.php` declares
static metadata (name, parent, `icon_dir`, `mime_icon_dir`) with no
`add_event_handler()` calls and no `admin/maintain.inc.php` file, so
`src/Theme.php` has no real hooks to translate -- all 5
`ExtensionInterface` lifecycle methods are empty no-ops and
`subscribedEvents()` returns an empty array. All legacy static assets
(`theme.css`, `menu.css`, `fix-ie5-ie6.css`, `icon/`, `img/`,
`screenshot.png`) are carried over unchanged; only the legacy
directory-listing-prevention `index.php` stubs nested inside `icon/`,
`icon/mimetypes/`, and `img/` were dropped (the theme root's own
`index.php` is kept, matching this fork's other theme ports).
