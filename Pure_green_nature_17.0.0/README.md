# Piwigo Pure_green_nature

* Internal name: `Pure_green_nature` (directory name in `themes/`)
* Theme page: https://piwigo.org/ext/extension_view.php?eid=385

Port of `Pure_green_nature_1.4.0` onto `piwigo17-rewrite-sql`'s
`Piwigo\PluginConfig\ExtensionInterface` contract. Rounded corners and
a green color scheme inherited from the `Pure_default` parent theme.
The legacy `themeconf.inc.php` is a pure declarative array with zero
`add_event_handler()` calls and no `admin/maintain.inc.php`, so
`src/Theme.php` has no real hooks to subscribe to and all 5 lifecycle
methods are no-ops -- this is a presentation-only child theme: CSS
(`theme.css`), background images (`images/`), and per-language credits
(`language/<code>/about.html`), all copied over unchanged. See
`src/Theme.php`'s own docblock for why the legacy
`'colorscheme' => 'clear'` value is intentionally not carried over as
a `theme.json` field.
