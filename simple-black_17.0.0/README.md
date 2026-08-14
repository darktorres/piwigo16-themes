# Piwigo Simple Black

* Internal name: `simple-black` (directory name in `themes/`)
* Parent theme: `simple` (loads with `loadParentCss: true` -- this
  theme's own `theme.css` is a small set of color/border overrides on
  top of the parent theme's own stylesheet, not a full stylesheet)
* Theme page: https://piwigo.org/ext/extension_view.php?eid=347

Port of `simple-black_2.4.a` (P27, this fork's `piwigo17-rewrite-sql`)
onto `Piwigo\PluginConfig\ExtensionInterface`. The legacy
`themeconf.inc.php` declares only `name` and `parent` -- no
`add_event_handler()` call, no `admin/maintain.inc.php`, no config
blob. `src/Theme.php` is therefore a genuine no-op implementation
(`subscribedEvents()` returns an empty array, all 5 lifecycle hooks
are empty) wrapping the same CSS-only override this theme has always
been.
