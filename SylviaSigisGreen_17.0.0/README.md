# SylviaSigisGreen

Port of the legacy `SylviaSigisGreen_v0.1` Piwigo theme (PEM extension
636, revision 3765, author "sigis") onto `piwigo17-rewrite-sql`'s
`Piwigo\PluginConfig\ExtensionInterface` contract (P27.6).

A green/black CSS restyle of the `Sylvia` theme ("This is modification
of Sylvia style."). The legacy `themeconf.inc.php` is metadata-only --
`name`, `parent` (`Sylvia`), `icon_dir`, `mime_icon_dir` -- with no
`add_event_handler()` call anywhere, and the legacy theme directory has
no `admin/maintain.inc.php` file at all. So `src/Theme.php` has nothing
to subscribe to and nothing to translate into its 5 lifecycle hooks;
they are empty no-ops. All real behavior is the copied-unchanged
`theme.css` plus its `icon/`/`images/` assets, layered on top of the
`Sylvia` parent theme via `theme.json`'s `parent`/`iconDir`/
`mimeIconDir` fields (direct 1:1 translations of the legacy
`$themeconf` keys of the same names).

`Sylvia` itself has not been ported to this fork yet. `theme.json`
still declares `"parent": "Sylvia"` as a faithful translation of the
legacy manifest -- `ThemeRegistry::resolveParentChain()` tolerates a
missing/unmanifested ancestor by stopping the walk there rather than
crashing the request, so this theme still boots and renders its own
styling fine today, just without any inherited `Sylvia` chain until
that theme is ported too.

## Contents

- `theme.json` -- manifest (id `SylviaSigisGreen`, version `17.0.0`).
- `src/Theme.php` -- `ExtensionInterface` implementation (all hooks
  empty; no legacy events or maintain hooks to port).
- `theme.css` -- unchanged from the legacy theme.
- `icon/`, `images/` -- unchanged static assets from the legacy theme.
- `screenshot.png`, `pem_metadata.txt` -- unchanged from the legacy
  theme.

## Not yet done

- Live install/activation verification against a running
  `piwigo17-rewrite-sql` instance.
- Porting the `Sylvia` parent theme itself (currently unresolved; see
  above).
