# marine (17.0.0)

Port of the legacy `marine-1.0.0` Piwigo theme
(`/home/torres/piwigo16-themes/marine-1.0.0/`) onto
`piwigo17-rewrite-sql`'s `Piwigo\PluginConfig\ExtensionInterface`
contract.

A marine atmosphere, chosen to illustrate a gallery of sea-kayak trips.
White text on a tiled sea-blue background image
(`img/bckgnd.png`), with matching borders/hover colors in `theme.css`.
It is a child of the `default` theme (`"parent": "default"` in
`theme.json`) and supplies no icon/image overrides of its own.

## Porting notes

The legacy `themeconf.inc.php` declares only `name` and
`parent => 'default'` -- no `add_event_handler()` calls, no
`admin/maintain.inc.php`, no admin settings page, no raw DB access.
There is therefore no page-rendering or lifecycle behavior to
translate: `src/Theme.php` implements `ExtensionInterface` with all 5
lifecycle methods as empty no-ops and an empty `subscribedEvents()`
list. All of the theme's real visual behavior lives unchanged in
`theme.css` and `img/bckgnd.png`.

Confirmed clean by direct reading (not just the static audit): no
`pwg_query()`, no `global $conf`/`$user`/`$template`, no `pwg_mail()`,
no `$_SESSION`, no `conf_update_param()`/`conf_delete_param()`
anywhere in the legacy source.
