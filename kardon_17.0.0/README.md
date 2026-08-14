# Kardon (17.0.0 port)

Port of [`kardon_2.7.a`](../kardon_2.7.a/) onto `piwigo17-rewrite-sql`'s
`Piwigo\PluginConfig\ExtensionInterface` contract (see
`../piwigo16-themes/CLAUDE.md` for the general theme-porting recipe this
follows). Sand-toned gallery skin with a photo-centered slideshow,
inheriting from the `default` theme.

## What changed

- `themeconf.inc.php` -> `theme.json` + `src/Theme.php`.
- `parent`, `icon_dir`, `load_parent_local_head` carry over directly onto
  `theme.json`'s `parent`/`iconDir`/`loadParentLocalHead`.
  `loadParentCss` is explicitly set to `true` in `theme.json` to preserve
  the legacy file's *implicit* default (it never declared
  `load_parent_css`, and the legacy Smarty-array loader treats that as
  "on"; the new `theme.json` loader defaults it to `false` instead, so
  the port makes the previously-implicit value explicit).
- The legacy file declared **zero** `add_event_handler()` calls, and the
  theme ships no `admin/maintain.inc.php`. `src/Theme.php` correctly
  reflects that: `subscribedEvents()` returns an empty array and all 5
  `ExtensionInterface` lifecycle methods are empty no-ops -- see
  `src/Theme.php`'s own docblock.

## Deliberately not ported

- **`'colorscheme' => 'clear'`** -- `theme.schema.json`'s `colorscheme`
  field is a real, schema-enforced `enum: ["dark", "light"]`; `'clear'`
  is neither, and setting it verbatim would make
  `ThemeRegistry::loadManifest()` throw at load time. Omitted from
  `theme.json` entirely (the theme now inherits its colorscheme from its
  `default` parent) rather than guessed at a `dark`/`light` stand-in.
- **`$conf['language_switch_display_as'] = 'listbox';`** -- a bare
  global write in the legacy file, outside the `$themeconf` array,
  meant to steer the `language_switch` plugin's own flag-picker UI.
  Not ported: that config key has zero readers in either
  `language_switch_16.3.0` or its own `language_switch_17.0.0` port in
  this fork (grepped both), and `ExtensionContext` has no way to
  replicate an in-memory-only, per-request `$conf` override in the first
  place -- `setSetting()` always persists to the DB `config` table,
  which would be a real, unwanted divergence (a write into a *different*
  extension's own settings key on every page load, that would outlive
  kardon being the active theme). See `src/Theme.php`'s own docblock for
  the full reasoning.
- **`template/menubar.tpl`, `template/slideshow.tpl`** -- legacy Smarty
  template overrides for the sidebar menu block and the picture-page
  slideshow chrome. Neither the plugin- nor theme-porting guide
  describes a Latte equivalent for a raw per-theme Smarty template
  override, so these are left out of this port rather than guessed at.
  `slideshow.css` (the stylesheet `slideshow.tpl` used to load via
  `{combine_css}`) is still copied over unchanged, since core still
  auto-loads plain `theme.css` by convention regardless -- but nothing
  in this port currently triggers loading `slideshow.css` itself.
- Theme's own admin settings page: none exists in the legacy source
  (`kardon_2.7.a/` has no `admin/` directory at all), so there is
  nothing to defer here, unlike `elegant_17.0.0`.

## Assets carried over unchanged

`theme.css`, `slideshow.css`, `screenshot.png`, `icon/` (56 real icon
files plus `favicon.ico` and the `icons_sprite*.png` pair `theme.css`
references directly), `images/` (all 10 files), `pem_metadata.txt`.

Three stray files from the legacy directory were **not** copied: `icon/
index.php` (a legacy directory-listing blocker with no role in this
fork's routing), `icon/exit.png.1`, and `icon/remove_s.png.orig` (backup/
duplicate artifacts with non-standard extensions that no icon-lookup
path -- legacy or new -- ever resolved).

## Not yet done

Live install/activate/render verification against a running
`piwigo17-rewrite-sql` instance, per the porting guide's own "verify
end-to-end before calling a port done" rule. This port was produced
file-only (no git/test/build/install tooling was run to produce it).
