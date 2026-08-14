# Silver

Piwigo 17 (`piwigo17-rewrite-sql`, `ExtensionInterface`) port of the
legacy `silver` theme (PEM extension #98, by lterras: "based on yoga
theme, gray and light blue colors").

## What it is

A pure CSS-override skin, not a full theme: `theme.css` re-colors a
handful of selectors (body/headings/menu/borders/links) to a gray and
light-blue palette, using two small background images
(`images/tableh1_bg.png`, `images/tableh2_bg.png`). It ships no page
templates of its own.

`theme.json` sets `"parent": "default"` with `"loadParentCss": true` so
the base theme supplies all page structure/templates and its own CSS,
with `theme.css` layered on top for the color overrides. The legacy
`themeconf.inc.php` never declared a `parent` (only a `template =>
'yoga'` key that isn't read by this fork's own legacy baseline core
either), so `default` -- the one theme in this fork that actually ships
full page templates -- is the equivalent target. See `src/Theme.php`'s
own docblock for the full reasoning.

## What it does

Nothing programmatically. The legacy `themeconf.inc.php` declares no
`add_event_handler()` hooks, and there is no `admin/maintain.inc.php`
anywhere under the original `silver/` directory, so `src/Theme.php`
implements `ExtensionInterface` with every lifecycle method (`install`/
`activate`/`deactivate`/`uninstall`/`update`) and `subscribedEvents()`
as empty no-ops -- there is genuinely nothing to port beyond the CSS
and images themselves.

## Not yet done

Not verified end-to-end against a live `piwigo17-rewrite-sql` instance.
