# Piwigo p0w0

* Internal name: `p0w0` (directory name in `themes/`)
* Theme page: https://piwigo.org/ext/extension_view.php?eid=362
* Port of `p0w0_3.2` onto `piwigo17-rewrite-sql`'s `ExtensionInterface`
  (P27.6). Pure presentation theme: a blue color scheme (`theme.css` +
  `images/button-bg.png`) layered on top of the `default` parent theme,
  no PHP behavior of its own -- the legacy `themeconf.inc.php` registers
  no event handlers, and there is no `admin/maintain.inc.php`, so
  `src/Theme.php` is a structural, no-op `ExtensionInterface`
  implementation.
