# gpa

Port of the legacy `gpa` theme (Piwigo 2.0-era, by Grand-Pa) onto
`piwigo17-rewrite-sql`'s `Piwigo\PluginConfig\ExtensionInterface`
contract (P27.6).

Blue-colored skin for the old "yoga" base template: a pure CSS/icon
overlay (colors, table-header backgrounds, star-rating icons, error/info
icons) plus one IE7-only stylesheet fix. It has **zero** PHP behavior --
the legacy `themeconf.inc.php` declares no `add_event_handler()` call at
all, and there is no `admin/maintain.inc.php` (confirmed by directory
listing; matches `THEME_PORTING_AUDIT.md`'s "none" row for `gpa`). So
`src/Theme.php` is a minimal `ExtensionInterface` implementation: an
empty `subscribedEvents()` and 5 empty no-op lifecycle methods.

## Where the legacy config went

The legacy `$themeconf` array (`template/theme/icon_dir/admin_icon_dir/
mime_icon_dir/local_head`) is entirely declarative, so every field maps
onto static `theme.json` data instead of code:

- `'template' => 'yoga'` -- the old base-template pointer. `yoga` has no
  counterpart in this fork (not bundled, not ported), so this is
  translated to the fork's own real base theme instead: `"parent":
  "default"`, `"loadParentCss": true` -- the same "child skin on top of
  the one real base theme" pattern `elegant_17.0.0` already established.
  Verified safe by reading `Template::setTheme()` /
  `Template::loadThemeconf()` directly: a missing parent `theme.json`
  degrades to `[]` rather than fataling the request, but only `default`
  actually supplies the base page-structure CSS `gpa`'s own `theme.css`
  assumes is already loaded (it only overrides specific selectors/colors,
  it ships no layout/reset rules of its own).
- `'icon_dir' => '.../theme/gpa/icon'` -- `gpa`'s own icon overrides,
  copied unchanged to `icon/` and declared as `"iconDir": "themes/gpa/
  icon"`.
- `'admin_icon_dir' => '.../yoga/icon/admin'` and `'mime_icon_dir' =>
  '.../yoga/icon/mimetypes/'` -- both point at **yoga's** shared icon
  sets, not anything `gpa` itself ships (`gpa/icon/` has no `admin` or
  `mimetypes` subfolder). There is no modern `adminIconDir` field at
  all, and `mimeIconDir` is deliberately left unset so it inherits
  `default`'s own real value via `theme.schema.json`'s documented
  parent-inheritance behavior.
- `'local_head' => '<!--[if IE 7]>...'` -- a raw conditional-comment IE7
  stylesheet include, translated to `"localHead": "local_head.latte"`
  (this directory's `local_head.latte`), the same translation
  `elegant_17.0.0` used for its own IE7 fix.

## Assets copied unchanged

`theme.css`, `fix-ie7.css`, `icon/*.png` (55 files), `images/*.png` (5
files), `index.php` (the legacy directory-listing-guard stub, same as
`elegant_17.0.0` kept). `pem_metadata.txt` does not exist under `gpa/`,
so nothing was copied for it.

`mail-css.tpl` (the legacy per-theme HTML-notification-email stylesheet,
a Smarty `.tpl`, not Latte) is also copied unchanged for reference, but
it is **inert** in this fork: `piwigo17-rewrite-sql`'s mail pipeline
(`themes/default/template/mail/text/html/mail-css-*.latte`) is fully
self-contained and never looks up a per-theme `mail-css.tpl` the way
legacy Piwigo's NBM mailer did. Confirmed via a repo-wide grep: no
caller of `mail-css.tpl` exists anywhere under
`piwigo17-rewrite-sql/src/`.

## Not ported (out of scope)

No admin settings page ever existed for this theme (`gpa/` has no
`admin/` directory at all), so there is nothing deferred here the way
`elegant_17.0.0` deferred its own `admin/admin.inc.php`.
