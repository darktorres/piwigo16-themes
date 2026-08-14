# VerticalWhite

Piwigo 17+ (`piwigo17-rewrite-sql`, `ExtensionInterface`) port of the legacy
`VerticalWhite_2.7.a` theme (piwigo.org/ext eid=203, author flipflip): a
white-background, light-colorscheme child theme of `default`, based on the
"Clear Yoga" theme (light gray titles, light green hover highlights, dotted
borders).

## Source

Ported from `../VerticalWhite_2.7.a/`:

- `themeconf.inc.php` -> `theme.json`. The legacy file declares only a
  static `$themeconf` array (`theme` => `VerticalWhite`, `parent` =>
  `default`, `colorscheme` => `clear`) -- no `add_event_handler()` calls,
  no other PHP logic, and no `admin/maintain.inc.php` (no `admin/`
  directory at all in the legacy theme). There is nothing to translate
  into an event handler or a lifecycle hook, so `src/Theme.php` implements
  `Piwigo\PluginConfig\ExtensionInterface` with every method as a
  structural no-op.
- `theme.css` and `icons_sprite_hover.png` copied over unchanged
  (`theme.css`'s own `A:hover .pwg-icon { background-image:
  url(icons_sprite_hover.png); }` rule is the one real asset reference).
- `screenshot.png` and `pem_metadata.txt` copied over unchanged.
  `screenshot.png` is a real, convention-based asset:
  `Admin\Extensions\ExtensionScanner` looks for `<themeDir>/screenshot.png`
  directly (no manifest reference needed) to populate the admin themes
  list thumbnail.
- `index.php` (a plain "redirect to parent" directory-listing guard stub)
  and `obsolete.list` (a PEM-catalog bookkeeping file listing which
  `default`-theme files this child theme intentionally does *not*
  override -- `mail-css.tpl`) were **not** carried over: dead weight under
  this fork's own asset serving, not runtime assets.

`theme.json`'s two non-literal field translations:

- `"loadParentCss": true` is a faithful translation of real legacy
  behavior, not an invented field: `piwigo16/include/template.class.php`'s
  `set_theme()` defaults an unset `load_parent_css` to whatever
  `$load_css` already was at that point in the recursion, which starts
  `true` -- so a theme with a declared `parent` and no explicit override
  (this theme's case) gets its parent's CSS loaded by default under the
  legacy engine. This fork's `theme.schema.json` defaults `loadParentCss`
  to `false` instead, so leaving the field unset here would silently drop
  the base layout CSS that this theme's own override-only `theme.css`
  (color/border tweaks only, no layout rules) depends on.
- `"colorscheme": "light"` translates the legacy `'colorscheme' =>
  'clear'`. Legacy Piwigo 2.x themes use a binary `clear`/`dark`
  vocabulary (confirmed across this catalog's other `themeconf.inc.php`
  files); this fork's `theme.schema.json` narrows the same binary choice
  to an enum of `"light"`/`"dark"`. `theme.css`'s own palette (white
  `#ffffff` backgrounds, dimgray `#696969` text) independently confirms
  `'clear'` here means "light".

## Known gaps

- No admin settings page existed in the legacy theme, so none is ported
  here either (`hasSettings: false`).
- `parent: "default"` names Piwigo's own bundled default theme, already
  present and manifested in this fork (`themes/default/theme.json`), so
  -- unlike some other ports in this catalog -- there is no missing-parent
  activation gap here.
- Not verified end-to-end against a live `piwigo17-rewrite-sql` instance
  (out of scope for this pass; see `../CLAUDE.md`).
