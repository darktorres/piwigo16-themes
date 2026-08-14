# pwg_theme_hpsam-wood

Port of the legacy `pwg_theme_hpsam-wood-5` theme (piwigo.org/ext,
extension #61, revision 5, by hpsam / Sylvain LECONTE) onto
`piwigo17-rewrite-sql`'s `Piwigo\PluginConfig\ExtensionInterface`
contract (P27.6).

## What this theme is

A wood-background color skin (`theme.css` + 5 background images under
`images/`) originally built for Piwigo's original built-in **yoga**
template -- the pre-2.x era where "themes" were thin CSS/image overlays
sitting on top of a shared base template, rather than self-contained
packages with their own page markup. The legacy `themeconf.inc.php`
declares this directly: `'template' => 'yoga'`, `'theme' => 'wood'`. It
has no admin settings page, no `admin/maintain.inc.php`, and calls
`add_event_handler()` nowhere, so `src/Theme.php` is a pure no-op
`ExtensionInterface` implementation -- `boot()`/`install()`/
`activate()`/`deactivate()`/`uninstall()`/`update()` all do nothing, and
`subscribedEvents()` returns an empty array.

## The `template` -> `parent` translation

`theme.json` sets `"parent": "default"` and `"loadParentCss": true`
even though the legacy config never uses the modern `'parent'` key.
`'yoga'` was Piwigo's original base template -- the direct historical
ancestor of what later Piwigo releases renamed `default` -- and this
theme ships zero template files of its own, so it was always meant to
render on top of the base template rather than supply page markup
itself. Confirmed against `Template::setTheme()` /
`resolveLatteTemplatePath()` directly: without a `parent`, a theme with
no `template/*.latte` files of its own resolves every template lookup
to a fatal "Couldn't load Latte template file" error, since
`$templateDirs` would only ever contain this theme's own (template-less)
directory. `loadParentCss` is required for the same underlying reason:
`theme.css` here is pure color/background overrides on top of the base
template's own markup and box-model/typography, not a full stylesheet.

`iconDir`/`imgDir`/`mimeIconDir` are all omitted (inherited from
`default`) since the legacy `icon_dir`/`admin_icon_dir`/`mime_icon_dir`
values all point at a `template/yoga/icon...` path with no equivalent in
this fork (no `yoga` theme is registered under `themes/`). `localHead`
is omitted too: the legacy `local_head` value is a literal placeholder
comment (`<!-- no theme specific head content -->`), not a path to real
content.

## Files

- `theme.json` -- manifest.
- `src/Theme.php` -- no-op `ExtensionInterface` implementation.
- `theme.css` -- the theme's color/background overrides, copied
  unchanged from `pwg_theme_hpsam-wood-5/wood/theme.css`.
- `images/button_bg.gif`, `images/fond.jpg`, `images/tableh1_bg.gif`,
  `images/tableh2_bg.gif`, `images/tableh3_bg.gif` -- the background
  images `theme.css` references, copied unchanged.
- `images/index.php`, `index.php` -- legacy directory-listing-prevention
  stubs, copied unchanged (same as this fork's own bundled `default`
  theme keeps its own equivalents).
- `screenshot.png` -- the extension catalog thumbnail, copied unchanged
  from the legacy package's `wood.png` (renamed to match this fork's
  `themes/<id>/screenshot.png` convention, confirmed against
  `Admin\Extensions\ExtensionScanner`).

No `pem_metadata.txt` -- the legacy `pwg_theme_hpsam-wood-5/` directory
doesn't have one.

## Known limitation

`theme.css`'s ID/class selectors (`#menubar`, `#the_page`,
`#imageToolBar`, `.throw`, etc.) target the original `yoga` template's
own HTML structure, which predates this fork's fully-rewritten Latte
templates. Bare-tag selectors (`BODY`, `H1`, `H2`, `H3`, `A`, `INPUT`,
`SELECT`, `TEXTAREA`) still apply; ID/class rules tied to `yoga`-specific
markup are silently inert rather than broken. This is a visual-fidelity
gap inherent to porting a theme this old forward across several major
Piwigo template rewrites, not a functional defect -- confirmed identical
in the sibling `pwg_theme_hpsam-beige_17.0.0` port (same legacy author,
same `'template' => 'yoga'` shape).
