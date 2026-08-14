# Piwigo Simple White

* Internal name: `simple-white` (directory name in `themes/`) -- the
  legacy `themeconf.inc.php`'s own `'name' => 'simple-white'` field,
  used instead of the version-stripped zip id `white` because a
  *different*, unrelated legacy theme in this catalog (the old
  `white`/`white_0.2` CellFuse-PunBB-style theme, extension eid=43) has
  already claimed the `white` id with its own (uncommitted, WIP)
  `white_17.0.0` port -- `simple-white` avoids that collision and
  matches the theme's own internal name and manifest.json
  `extension_name` ("Simple White").
* Parent theme: `simple` (loads with `loadParentCss: true` -- this
  theme's own `theme.css` is a small set of color/border overrides on
  top of the parent theme's own stylesheet, not a full layout). `simple`
  itself has no `_17.0.0` port yet in this catalog (its own legacy
  source lives at `simple_15.a/`, internal name `simple-grey`) -- same
  "parent not yet ported" situation as `simple-black_17.0.0`'s own port.
* Theme page: https://piwigo.org/ext/extension_view.php?eid=346

Port of `white_2.7.a` (P27.6, this fork's `piwigo17-rewrite-sql`) onto
`Piwigo\PluginConfig\ExtensionInterface`. The legacy `themeconf.inc.php`
declares only `name`, `parent` and `colorscheme` -- no
`add_event_handler()` hook, no `admin/maintain.inc.php` (confirmed
absent on disk), no config blob. `src/Theme.php` is therefore a genuine
no-op implementation (`subscribedEvents()` returns an empty array, all
5 lifecycle hooks are empty) wrapping the same CSS-only override this
theme has always been.

All of the real translation work lives in `theme.json`:

* `parent: "simple"` -- unchanged from the legacy `'parent' => 'simple'`.
* `loadParentCss: true` -- legacy `white_2.7.a` never declares
  `'load_parent_css'` at all, which piwigo16's own template engine
  resolves to `true` by default for a theme with a `parent`. This
  fork's `theme.json` loader instead defaults an absent `loadParentCss`
  to `false`, so it has to be set explicitly here to keep loading
  `simple`'s own `theme.css` -- `theme.css` here is pure color/border
  overrides, not a full stylesheet, and depends on it.
* `colorscheme: "light"` -- legacy `white_2.7.a` sets `'colorscheme' =>
  'clear'`. This fork's `theme.schema.json` restricts `colorscheme` to
  `"dark"`/`"light"` only, so the literal legacy value can't be kept;
  `white`'s own light/white palette maps unambiguously to `"light"` --
  the same mapping already used consistently across every other
  `'colorscheme' => 'clear'` theme ported so far in this catalog
  (`clear_17.0.0`, `p0w0_17.0.0`, `Pure_clear_blue_17.0.0`, etc.).
* `description` is a light paraphrase of manifest.json's own
  `extension_description` ("Another theme, mainly white, for the
  \"Simple\" template made by boulde.") -- the same paraphrase style
  used for `simple-black_17.0.0`'s sibling port, dropping the awkward
  "Another theme... made by boulde" framing while keeping the same
  factual content.
* `author: "plg"` comes from manifest.json's own `author_name` (the
  PEM catalog's author of record), not from the `themeconf.inc.php`
  header comment -- same precedent as `simple-black_17.0.0`, whose
  header comment actually credits a different name ("Fresdy") than its
  own manifest.json entry.

Static assets (`theme.css`, `icons_sprite.png`, `icons_sprite_hover.png`,
`screenshot.png`, `pem_metadata.txt`) are copied over unchanged from
`white_2.7.a/`. `obsolete.list` (a PEM housekeeping file listing files
that used to exist in older revisions) is not carried over, same as
`simple-black_17.0.0`.
