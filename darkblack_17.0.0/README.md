# darkblack

Port of the legacy `darkblack` Piwigo theme (extension id 198,
"yoga-darkblack" by Tael\_, revision 07.11) onto
`piwigo17-rewrite-sql`'s `Piwigo\PluginConfig\ExtensionInterface`
contract (P27.6).

## What this theme is

A black/grey/red CSS re-skin of the old "yoga" template family,
"inspired by yoga/dark". It is a pure CSS-override theme: the legacy
`themeconf.inc.php` declares zero `add_event_handler()` calls, and the
theme ships no `admin/maintain.inc.php`, so there is no PHP behavior
to port -- `src/Theme.php` implements the required 5 lifecycle methods
and `subscribedEvents()` as real, deliberate no-ops.

## Fields intentionally left out of theme.json

Two legacy `$themeconf` fields were checked against
`piwigo16/include/template.class.php` directly and confirmed dead even
in the original runtime, so they were not carried forward:

- `local_head` held the literal string
  `'<!-- no theme specific head content -->'`, not a real file path.
  `Template::set_theme()` always resolves it with `realpath()`; since
  no such file exists, the header's `{if !empty($theme.local_head)}`
  guard never fired and nothing was ever injected into `<head>`.
- `template` / `template_dir` / `icon_dir` / `admin_icon_dir` /
  `mime_icon_dir` all point at a `template/yoga/...` path from the
  pre-2.0 PhpWebGallery "yoga template" layout. That directory does
  not exist in this package, and `Template::set_theme()` never reads
  any of those five keys anyway (only `parent`, `load_parent_css`,
  `load_parent_local_head`, `local_head`, `colorscheme`, and
  `use_standard_pages` are read) -- inert legacy cruft in both the old
  and new runtimes.

`parent` was never declared in the legacy file either (this theme
predates that inheritance mechanism), so `theme.json` leaves it unset
too, per the porting guide's own rule to only add such fields when the
legacy source actually declares them.

## Static assets

- `theme.css`, `images/tableh1_bg.png`, `images/tableh2_bg.png` --
  copied unchanged; `theme.css` references the two PNGs by their
  existing relative `images/...` paths.
- `mail-css.tpl` -- copied unchanged. It was already inert in the
  legacy runtime: Piwigo's real per-theme HTML-mail CSS lookup (both
  in legacy `functions_mail.inc.php` and this fork's own
  `MailService::resolveMailTemplateFilename()`) only ever reads
  `themes/default/template/mail/text/html/mail-css-<theme id>.tpl`,
  never a `mail-css.tpl` sitting at the theme's own root, so this file
  was never wired up by any automatic install path in either codebase.
  Kept as a historical artifact, not adapted.
- `index.php` / `images/index.php` -- generic directory-listing guard
  stubs, matching the same pattern already used by this repo's
  `elegant_17.0.0` port.

No `pem_metadata.txt` exists in the legacy `darkblack/` source, so
none is included here.
