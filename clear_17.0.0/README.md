# Piwigo Clear

* Internal name: `clear` (directory name in `themes/`)
* Theme page: https://piwigo.org/ext/extension_view.php?eid=9
* Port of legacy `clear_12.a` onto `piwigo17-rewrite-sql`'s
  `Piwigo\PluginConfig\ExtensionInterface` (P27.6).

`clear` is a minimalistic light color-override skin (white background,
dimgray text, light-gray accents) layered on top of the `default` parent
theme. The legacy `themeconf.inc.php` declares no `add_event_handler()`
hooks and the theme ships no `admin/maintain.inc.php`, so `src/Theme.php`
has an empty `subscribedEvents()` and all 5 `ExtensionInterface`
lifecycle methods are no-ops -- there is genuinely nothing to translate
in code. All of the real translation work lives in `theme.json`:

* `parent: "default"` -- unchanged from the legacy `'parent' =>
  'default'`.
* `loadParentCss: true` -- legacy `clear` never declares
  `'load_parent_css'` at all, which piwigo16's own template engine
  resolves to `true` by default (via `$themeconf['load_parent_css'] ??
  $load_css`). This fork's `theme.json` loader instead defaults an
  absent `loadParentCss` to `false`, so it has to be set explicitly here
  to keep loading `default`'s own `theme.css` -- `clear/theme.css` is
  pure color overrides, not a full layout, and depends on it.
* `colorscheme: "light"` -- legacy `clear` sets `'colorscheme' =>
  'clear'` (its own theme name). This fork's schema restricts
  `colorscheme` to `"dark"`/`"light"` (it now literally picks between
  `*.dark.css`/`*.light.css` asset variants elsewhere in the app), so the
  literal legacy value can't be kept; `clear`'s own white/light palette
  maps unambiguously to `"light"`.

Static assets (`theme.css`, `screenshot.png`, `index.php`,
`pem_metadata.txt`) are copied over unchanged from `clear_12.a/`.
