# Pure_clear_blue

Piwigo 17+ (`piwigo17-rewrite-sql`, `ExtensionInterface`) port of the legacy
`Pure_clear_blue_1.3.0` theme (piwigo.org/ext eid=383, author flop25): a
light, rounded-corner blue recolor/child theme of `Pure_default`.

## Source

Ported from `../Pure_clear_blue_1.3.0/`:

- `themeconf.inc.php` -> `theme.json`. The legacy file declares only a
  static `$themeconf` array (`name`, `parent` => `Pure_default`,
  `icon_dir`, `mime_icon_dir`, `colorscheme` => `clear`) -- no
  `add_event_handler()` calls, no other PHP logic, and no
  `admin/maintain.inc.php`. There is nothing to translate into an event
  handler or a lifecycle hook, so `src/Theme.php` implements
  `Piwigo\PluginConfig\ExtensionInterface` with every method as a
  structural no-op.
- `theme.css`, `icon/sprite.png`, `images/*.jpg` copied over unchanged,
  minus one unreferenced file present in the legacy directory that
  nothing loads: `images/section_bot_left6.jpg` (not referenced by any
  `url(...)` in `theme.css` -- only `images/section_bot_left.jpg`,
  without the `6`, is).
- `language/en_UK/about.html`, `language/fr_FR/about.html`,
  `language/it_IT/about.html` copied over unchanged -- real, load-bearing
  content: `AboutController` reads `<themesPath><theme>/language/<user
  language>/about.html` directly (`Piwigo\Core\Lang::load()`) to render
  the theme-credit blurb on the About page. Each legacy `language/<lang>/
  index.php` was a directory-listing guard stub (a plain "redirect to
  parent" no-op under Apache); dropped as dead code under this fork's own
  asset serving, same as the legacy top-level `index.php`.
- `screenshot.png` and `pem_metadata.txt` copied over unchanged.
  `screenshot.png` is a real, convention-based asset:
  `Admin\Extensions\ExtensionScanner` looks for `<themeDir>/screenshot.png`
  directly (no manifest reference needed) to populate the admin themes
  list thumbnail.
- `obsolete.list` (a PEM-catalog bookkeeping file listing which
  `Pure_default` files this child theme intentionally does *not*
  override) was not carried over -- it is catalog metadata, not a
  runtime asset, and nothing under this fork reads it.

`theme.json`'s two non-literal field translations:

- `"loadParentCss": true` is a faithful translation of real legacy
  behavior, not an invented field: `piwigo16/include/template.class.php`'s
  `set_theme()` defaults an unset `load_parent_css` to whatever
  `$load_css` already was at that point in the recursion, which starts
  `true` -- so a theme with a declared `parent` and no explicit override
  (this theme's case) gets its parent's CSS loaded by default under the
  legacy engine. This fork's `theme.schema.json` defaults `loadParentCss`
  to `false` instead, so leaving the field unset here would silently drop
  CSS that this theme's own override-only `theme.css` depends on.
- `"colorscheme": "light"` translates the legacy `'colorscheme' =>
  'clear'`. Legacy Piwigo 2.x themes use a binary `clear`/`dark`
  vocabulary (confirmed across this catalog's other `themeconf.inc.php`
  files); this fork's `theme.schema.json` narrows the same binary choice
  to an enum of `"light"`/`"dark"`. `theme.css`'s own palette (light
  `#EDF0F3`/`#CAD8E1` backgrounds, dark `#696969` text) independently
  confirms `'clear'` here means "light".
- `iconDir`/`mimeIconDir` are deliberately **not** set, even though the
  legacy `themeconf.inc.php` declares both (`icon_dir` /
  `mime_icon_dir`): both legacy values point at the *parent* theme's own
  assets (`themes/Pure_default/icon`, `themes/Pure_default/icon/
  mimetypes/`), not at this theme's own directory. This fork's own
  `Template::loadThemeJson()` already resolves an unset `iconDir`/
  `mimeIconDir` to the parent theme's value, which is exactly the path
  the legacy config pointed at -- so leaving both unset reproduces the
  same real behavior, not a gap. (This theme's own `icon/sprite.png` is
  an unrelated CSS sprite `theme.css`'s `.pwg-icon` rule loads via a
  plain relative `url(...)`, nothing to do with the `icon_dir` /
  `mime_icon_dir` manifest concept.)

## Known gaps

- `parent: "Pure_default"` names a real dependency that has not itself
  been ported to this fork yet (`Pure_default_1.5.1` remains untouched in
  this repo). `ExtensionLifecycle::missingParentTheme()` treats a
  missing/unmanifested ancestor as "not activable" rather than a crash,
  so this theme cannot actually be activated in the admin UI until
  `Pure_default` gets its own `ExtensionInterface` port.
- No admin settings page existed in the legacy theme, so none is ported
  here either (`hasSettings: false`).
