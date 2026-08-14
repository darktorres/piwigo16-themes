# Pure_tr_clear_blue

Port of the legacy `Pure_tr_clear_blue_1.3.0` theme
(https://piwigo.org/ext/extension_view.php?eid=386, by flop25) onto
`piwigo17-rewrite-sql`'s `Piwigo\PluginConfig\ExtensionInterface`
contract (P27 theme-porting effort).

Similar to the `Pure_clear_blue` theme: rounded corners, a changeable
background image, and a blue color style. A child theme of `Pure_default`
(`colorscheme: light`, legacy value `'clear'`).

## What changed from the legacy source

The legacy `themeconf.inc.php` declares nothing but a plain `$themeconf`
array (`name`/`parent`/`icon_dir`/`mime_icon_dir`/`colorscheme`) — no
`add_event_handler()` call, and no `admin/maintain.inc.php` exists in the
legacy theme at all. So this port has:

- **`theme.json`** carrying `name`/`parent`/`colorscheme` (translated
  `'clear'` -> `'light'`, the two values this whole legacy theme catalog
  ever used for `colorscheme`, confirmed by grepping every
  `themeconf.inc.php` in the source catalog). `iconDir`/`mimeIconDir` are
  deliberately omitted rather than hardcoded to
  `themes/Pure_default/icon` — the schema's own documented convention is
  to omit them and let the value inherit from the `parent` theme
  (`Pure_default`) at render time, the same real effect the legacy
  hardcoded path was going for.
- **`src/Theme.php`** implementing `ExtensionInterface` with every
  lifecycle method as a genuine no-op and an empty `subscribedEvents()`
  — there is no legacy behavior left to carry over once the manifest
  fields move to `theme.json`.
- Static assets (`theme.css`, `icon/sprite.png`, `images/*`,
  `language/{en_UK,fr_FR,it_IT}/about.html`, `screenshot.png`,
  `index.php` directory-listing guards) copied over byte-for-byte
  unchanged.

## Known limitation

`parent` in `theme.json` is `"Pure_default"`, matching the legacy
`themeconf.inc.php`'s own `parent` value — but no `Pure_default` port
exists yet in this repo. Until one does, this theme's parent-inheritance
CSS/icon fallback (`loadParentCss`, `iconDir`/`mimeIconDir` inheritance)
resolves to nothing at runtime (`ThemeId::tryFrom('Pure_default')`
returns `null`, so the parent-theme step is silently skipped): this
theme's own `theme.css` still loads and renders correctly on its own,
it just won't inherit anything from its legacy parent theme until
`Pure_default` itself is ported.
