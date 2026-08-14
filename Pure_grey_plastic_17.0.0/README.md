# Pure_grey_plastic

Port of the legacy `Pure_grey_plastic_1.4.0` Piwigo theme (by flop25) onto
`piwigo17-rewrite-sql`'s `Piwigo\PluginConfig\ExtensionInterface` contract.

A subtle mix of grey with rounded corners and 3D/glossy effects. This is
a pure CSS/image child theme of `Pure_default`: `theme.css` restyles
colors/backgrounds/borders and `images/` supplies the rounded-corner
menu-box background tiles plus the two button-state JPEGs. Icons and
mimetype icons are inherited from the `Pure_default` parent theme
(`iconDir`/`mimeIconDir` in `theme.json`), not bundled here.

## Port notes

The legacy `themeconf.inc.php` is a bare declarative array
(`name`/`parent`/`icon_dir`/`mime_icon_dir`/`colorscheme`) with **no**
`add_event_handler()` calls, and the legacy theme has no
`admin/maintain.inc.php` at all. There is therefore no PHP behavior to
port: `src/Theme.php` implements `ExtensionInterface` with an empty
`subscribedEvents()` and no-op lifecycle hooks, and every piece of
legacy config that existed is expressed declaratively on `theme.json`
instead (`parent`, `iconDir`, `mimeIconDir`, `colorscheme`).

`language/<locale>/about.html` (en_UK/fr_FR/it_IT) is carried over
unchanged -- it's real, load-bearing content rendered by this fork's
About page (`AboutController` loads `language/<locale>/about.html` from
the active theme's own directory), not dead legacy scaffolding.

## Source

- Legacy theme: `../Pure_grey_plastic_1.4.0/`
- Catalog entry: `../manifest.json` (`Pure_grey_plastic_1.4.0`, extension id 446)
