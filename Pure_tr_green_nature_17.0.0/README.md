# Pure_tr_green_nature

Port of the legacy `Pure_tr_green_nature_1.4` theme
(`../../piwigo16-themes/Pure_tr_green_nature_1.4/`, by flop25) onto
`piwigo17-rewrite-sql`'s `Piwigo\PluginConfig\ExtensionInterface`
contract (P27.6).

Rounded corners and a green color scheme inspired by nature, child of
the `Pure_default` base theme. The background picture can be swapped
out, which is what differentiates this theme from the sibling
`Pure_green_nature` theme.

## What changed from the legacy source

The legacy `themeconf.inc.php` is pure static configuration -- a
`$themeconf` array with `name`, `parent`, `icon_dir`, `mime_icon_dir`
and **zero** `add_event_handler()` calls. There is also no
`admin/maintain.inc.php` anywhere in the legacy theme. So this port is
mostly a metadata move:

- `name` / `parent` / `icon_dir` / `mime_icon_dir` -> `theme.json`'s
  `name` / `parent` / `iconDir` / `mimeIconDir` fields.
- `src/Theme.php` implements `ExtensionInterface` with all 5 lifecycle
  hooks as genuine no-ops and an empty `subscribedEvents()` -- there is
  no legacy behavior for either to stand in for.

`theme.css`, `images/`, `screenshot.png`, `index.php`, and
`language/{en_UK,fr_FR,it_IT}/{about.html,index.php}` are copied over
byte-for-byte unchanged. The `about.html` files need no code on this
side: `AboutController` discovers a theme's own about-credits file
directly via `lang()->load('about.html', themesPath . $id . '/')`, the
same path convention the legacy theme already relied on.

## Known dangling reference

`parent` is set to `Pure_default`, matching the legacy declaration, but
`Pure_default` (`../Pure_default_1.5.1/` in this catalog) has not been
ported to `piwigo17-rewrite-sql` yet. This is safe, not broken:
`ThemeRegistry::resolveParentChain()` stops the parent walk at a
missing/unmanifested ancestor without crashing the request -- this
theme's own chain still boots, it simply doesn't get `Pure_default`'s
CSS/icons/inheritance until that theme is ported too. Same applies to
`iconDir`/`mimeIconDir`, both of which point at
`themes/Pure_default/icon`.

## Not yet verified

Per this task's constraints, this port was built by reading source only
-- no PHPStan, no test run, no live install/activation against a real
`piwigo17-rewrite-sql` instance. Verify end-to-end before treating it as
done, same caveat `piwigo16-themes/CLAUDE.md` already documents for
`elegant_17.0.0`.
