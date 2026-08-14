# heritage (17.0.0)

Port of the legacy `heritage-1.0.0` Piwigo theme
(https://piwigo.org/ext/extension_view.php?eid=406, by tosca) onto
`piwigo17-rewrite-sql`'s `Piwigo\PluginConfig\ExtensionInterface`
contract.

A wine-colored background, lighted with dusty-pink headers,
cream-colored texts and frameworks — designed for a collection of old
postcards.

## What changed from the legacy source

Nothing behavioral. The legacy `themeconf.inc.php` declares only
`'name' => 'heritage'` and `'parent' => 'default'` — no
`add_event_handler()` call, no `admin/maintain.inc.php`, no raw DB
access, `$_SESSION` use, `pwg_mail()`, or admin settings page anywhere
in the theme. `src/Theme.php` implements `ExtensionInterface` with all
5 lifecycle hooks and `subscribedEvents()` as empty no-ops, since there
is genuinely nothing to boot or react to. `theme.css` is copied over
byte-for-byte unchanged; it overrides `default`'s palette purely
through the standard parent-inheritance mechanism declared in
`theme.json` (`"parent": "default"`).

## Files

- `theme.json` — manifest (id `heritage`, `main` →
  `Piwigo\Theme\Heritage\Theme`, `parent`: `default`).
- `src/Theme.php` — the `ExtensionInterface` implementation (no-ops
  only).
- `theme.css` — unchanged from the legacy theme.
- `screenshot.png` — unchanged from the legacy theme; read directly by
  `Admin\Extensions\ExtensionScanner::scanTheme()`.

Not ported (legacy files with no piwigo17-rewrite-sql equivalent):
`index.php` (a legacy directory-listing-prevention stub, not consulted
anywhere in this fork), and the two `~` editor-backup files
(`theme.css~`, `themeconf.inc.php~`), which duplicate their
non-`~` counterparts.
