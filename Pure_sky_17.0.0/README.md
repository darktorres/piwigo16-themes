# Pure_sky

Port of the legacy [Pure_sky](https://piwigo.org/ext/extension_view.php?eid=447)
theme (`Pure_sky_1.4.0`, by flop25) onto `piwigo17-rewrite-sql`'s
`Piwigo\PluginConfig\ExtensionInterface` contract.

"Welcome your guests in the sky! Light blue theme with clouds at the
top." A pure CSS skin: a light-blue sky background, cloud imagery, and
a handful of selector overrides, layered on top of its parent theme,
`Pure_default`.

## Port notes

The legacy `themeconf.inc.php` is a static config array only -- no
`add_event_handler()` calls, no raw DB/session/mail access, and no
`admin/maintain.inc.php` or `admin/admin.inc.php` anywhere in the
theme. There is no runtime behavior to translate: `src/Theme.php`
implements all 5 `ExtensionInterface` lifecycle hooks as empty no-ops
and declares no subscribed events.

`theme.json` carries over the legacy array's fields directly (`parent`,
`colorscheme`), with two translations documented inline in
`src/Theme.php`'s own docblock:

- `colorscheme`: legacy `'clear'` -> `'light'` (this fork's schema enum
  is `['dark', 'light']`, not Piwigo 16's own `'clear'`/`'dark'` pair).
- `loadParentCss: true` is set explicitly even though the legacy file
  never declares a `'load_parent_css'` key, because this fork's
  `Template::loadThemeJson()` defaults an *unset* `loadParentCss` to
  `false`, whereas legacy `Template::set_theme()` defaults an unset
  `'load_parent_css'` to `true` for the active theme -- omitting the
  field here would silently stop this theme's own `theme.css` (which
  only ever adds to a base stylesheet it never redefines) from loading
  on top of anything.

`iconDir`/`mimeIconDir` are both omitted: the legacy values pointed at
the *parent* theme's own icon directory, which is exactly what omitting
these fields already does by default on this fork (inherit the parent's
value).

**Known gap**: the declared parent, `Pure_default`, has not been ported
to `piwigo17-rewrite-sql` yet. This theme installs and activates fine
regardless (a missing parent's `theme.json`/`themeconf.inc.php` degrades
to an empty read rather than failing), it just won't inherit
`Pure_default`'s own CSS/local_head until that theme is ported too.

Not yet verified end-to-end against a live `piwigo17-rewrite-sql`
instance.
