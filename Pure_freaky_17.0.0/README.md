# Piwigo Pure_freaky

* Internal name: `Pure_freaky` (directory name in `themes/`)
* Theme page: https://piwigo.org/ext/extension_view.php?eid=444
* Port of `Pure_freaky_1.3.0` onto `piwigo17-rewrite-sql`'s
  `Piwigo\PluginConfig\ExtensionInterface` (P27).

## Notes

Pure_freaky is a pure presentation child theme: CSS (`theme.css`) and
images (`images/`) only, inheriting its icon and mime-icon assets from
its parent theme `Pure_default` (`iconDir`/`mimeIconDir` in
`theme.json`). The legacy `themeconf.inc.php` declares no
`add_event_handler()` hook and ships no `admin/maintain.inc.php`, so
`src/Theme.php` implements every `ExtensionInterface` method as a
genuine no-op -- there is no legacy behavior left untranslated.
