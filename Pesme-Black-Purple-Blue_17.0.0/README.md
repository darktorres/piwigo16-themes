# Theme Pesme-Black-Purple-Blue

Port of the legacy `Pesme-Black-Purple-Blue` yoga skin
(`piwigo16-themes/Pesme-Black-Purple-Blue/`) onto
`piwigo17-rewrite-sql`'s `Piwigo\PluginConfig\ExtensionInterface`
contract.

* Internal id: `Pesme-Black-Purple-Blue` (directory name in `themes/`)
* Theme page: https://piwigo.org/ext/extension_view.php?eid=68

## What changed from the legacy theme

The legacy `themeconf.inc.php` registers no `add_event_handler()`
hooks at all and ships no `admin/maintain.inc.php`, so `src/Theme.php`
implements all 5 `ExtensionInterface` lifecycle methods and
`subscribedEvents()` as genuine no-ops -- there is nothing to
translate at request time.

The only real behavior in the legacy manifest is its inline
`local_head` HTML string, a conditional stylesheet link for old
IE (< 7). That's carried over as `local_head.latte` and declared via
`theme.json`'s `localHead` field, which this fork's `Template::setTheme()`
already injects automatically -- no PHP code needed for it.

`theme.css` and `fix-ie5-ie6.css` are copied over unchanged.
