# Pure_grey (17.0.0 port)

Port of the legacy `Pure_grey_1.4.0` theme
(https://piwigo.org/ext/extension_view.php?eid=445, by flop25) onto
`piwigo17-rewrite-sql`'s `Piwigo\PluginConfig\ExtensionInterface`
contract, as part of this repo's P27.6 theme-porting effort.

## What this theme is

A subtle grey color/border override skin, built as a **child theme of
`Pure_default`**: `theme.css` only contains override rules (text and
background colors, borders, menu-block corner/edge background images)
on top of `Pure_default`'s own base layout CSS -- it ships no layout of
its own.

## What changed from the legacy source

The legacy `themeconf.inc.php` declares zero `add_event_handler()`
calls, and the theme ships no `admin/maintain.inc.php` -- there is no
PHP behavior to translate. `src/Theme.php` is a fully no-op
`ExtensionInterface` implementation (empty lifecycle methods, empty
`subscribedEvents()`); every real piece of the legacy manifest lives in
`theme.json` instead:

- `parent: "Pure_default"` and `colorscheme: "dark"` map directly from
  the legacy `$themeconf` array.
- `loadParentCss: true` is set **explicitly**, even though the legacy
  `$themeconf` array never set `load_parent_css` either: the legacy
  loader's own default (`$themeconf['load_parent_css'] ?? $load_css`,
  with the top-level `set_theme()` call's `$load_css` defaulting to
  `true`) loads the parent's CSS by default when the key is absent, but
  this fork's own `theme.json` reader defaults `loadParentCss` to
  `false` when absent. Since this theme has no base layout CSS of its
  own, the parent's CSS must load, so the flag is set explicitly to
  preserve the original behavior.
- `iconDir` / `mimeIconDir` are deliberately **omitted**, not hardcoded
  to the legacy `themes/Pure_default/icon` / `.../icon/mimetypes/`
  values: this fork's own `Template::loadThemeJson()` leaves those
  fields unset by design specifically so a child theme with no icons of
  its own inherits the parent theme's value through the normal
  parent-then-child merge -- the real mechanism the legacy hardcoded
  path was standing in for. `Pure_default` itself is not yet ported to
  this fork; once it is, this theme will inherit its icons
  automatically without any change here.

## Known limitation

`parent: "Pure_default"` references a legacy theme
(`Pure_default_1.5.1` in this catalog) that has not been ported to
`piwigo17-rewrite-sql` yet. `ThemeRegistry`'s own parent-chain
resolution degrades gracefully when an ancestor has no manifest (the
already-collected chain below it still boots, per
`ThemeRegistry::resolveParentChain()`'s own docblock), so this theme
still boots on its own -- but it will only look and render fully as
intended once `Pure_default` itself is ported.

## Assets copied unchanged

`theme.css`, `screenshot.png`, `images/*.jpg` (menu-block corner/edge
backgrounds), `index.php`, `language/{en_UK,fr_FR,it_IT}/about.html`
(read live by `AboutController`) + their `index.php` stubs, and
`pem_metadata.txt`.
