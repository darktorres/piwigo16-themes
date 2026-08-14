# Smart Pocket Clear (mobile theme)

Port of `smartpocket_clear_2.4.b` onto `piwigo17-rewrite-sql`'s
`Piwigo\PluginConfig\ExtensionInterface` contract (P27.6).

* Internal id: `smartpocket_clear` (directory name in `themes/`)
* Theme page: https://piwigo.org/ext/extension_view.php?eid=671
* Parent theme: `smartpocket` (this theme supplies no CSS of its own
  beyond `theme.css`'s `@import "jquery.mobile.css";` -- all real page
  styling is inherited from the `smartpocket` parent theme via
  `theme.json`'s `loadParentCss: true`)

## What changed from the legacy source

The legacy `themeconf.inc.php` is a bare `$themeconf` array with no
`add_event_handler()` calls and no functions, and the legacy theme
directory ships no `admin/maintain.inc.php`. There is genuinely nothing
to translate into `subscribedEvents()` or the 5 `ExtensionInterface`
lifecycle methods, so `src/Theme.php` implements all of them as empty
no-ops.

`jquery.mobile.css`, `theme.css`, `screenshot.png`, and
`pem_metadata.txt` are copied over unchanged from the legacy directory.

## Known gap: the legacy `'mobile' => true` flag

The legacy `$themeconf` array declares `'mobile' => true`, which the
legacy core used for two things: auto-switching non-desktop visitors to
this theme, and refusing to activate a second mobile theme at the same
time. `theme.json` in this fork has no equivalent field -- confirmed by
reading `PluginConfig\ThemeManifest`'s own docblock: `'mobile'` is a
legacy-scanner-only concept tied to the `CurrentConfig::mobileTheme`
admin config, and `Admin\Extensions\ExtensionScanner::scanTheme()`
hardcodes `'mobile' => false` for every manifest-based theme
unconditionally. No manifest-driven theme -- bundled or third-party --
can declare itself the site's mobile theme in this fork today. This is
a known, fork-wide gap that predates this port, not something specific
to `smartpocket_clear`.
