# vimages_sport1

Port of the legacy `vimages_sport1` theme (PEM extension id 102,
revision 177) onto `piwigo17-rewrite-sql`'s
`Piwigo\PluginConfig\ExtensionInterface` contract.

> Hello, here's a sporty theme in gray and blue.
> First theme submitted - quite simple and based on Yoga.

## What this theme is

A gray/blue color-scheme CSS override (`theme.css`) plus two small
background images (`images/tableh1_bg.png`, `images/tableh2_bg.png`)
and an HTML-mail CSS override (`mail-css.tpl`). The legacy theme
carries no PHP logic beyond its `$themeconf` array declaration: no
`add_event_handler()` calls, no `admin/maintain.inc.php` lifecycle
hooks, no admin settings page, no raw database access.

The legacy `themeconf.inc.php` also declares `'template' => 'yoga'` /
`'template_dir' => 'template/yoga'` (plus matching `icon_dir` /
`admin_icon_dir` / `mime_icon_dir` paths under that same tree) — this
is Piwigo's pre-2.x bundled "yoga" template indirection, a mechanism
this fork's `theme.json` schema has no equivalent for and that
`vimages_sport1` itself never shipped the referenced files for. No
`parent` relationship is declared in `theme.json` as a result. The
legacy `local_head` value is the placeholder comment `<!-- no theme
specific head content -->` (i.e. genuinely empty), so `theme.json`
omits `localHead` too.

## Port contents

- `theme.json` — manifest (id/name/version/description/license/
  minPiwigo/main/autoload), seeded from this repo's own
  `manifest.json` entry for `vimages_sport1`.
- `src/Theme.php` — `Piwigo\Theme\VimagesSport1\Theme`, implementing
  `ExtensionInterface`. `subscribedEvents()` returns an empty array
  (no legacy hooks to translate) and all 5 lifecycle methods
  (`install`/`activate`/`deactivate`/`uninstall`/`update`) are empty
  no-ops (no legacy `admin/maintain.inc.php` file exists to translate).
- `theme.css` — copied unchanged from the legacy theme.
- `mail-css.tpl` — copied unchanged from the legacy theme (still uses
  legacy `{pwg_root}` / `{themeconf:template}` / `{themeconf:theme}`
  placeholder syntax; not rewired to any new template mechanism, since
  the legacy theme itself never wired it to any hook either).
- `images/tableh1_bg.png`, `images/tableh2_bg.png` — copied unchanged
  from the legacy theme.

No `pem_metadata.txt` is included: the legacy `vimages_sport1/`
directory in this repo does not have one.
