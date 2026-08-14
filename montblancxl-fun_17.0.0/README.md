# montblancxl-fun (17.0.0 port)

Port of the legacy `montblancxl-fun` theme (PEM extension id 318, author
botchchikii, legacy version 1.0, `piwigo_compat: ["2.0"]`) onto
`piwigo17-rewrite-sql`'s `Piwigo\PluginConfig\ExtensionInterface` contract
(P27.6). White/green/orange CSS reskin of the legacy "Yoga" base template,
based on P@t's theme with colors inspired by the WordPress theme "Ahinsa".

## What this is

A pure CSS/icon reskin, not a standalone template: the legacy theme ships
no page templates of its own, only `theme.css` + `menu.css` + an `icon/`
override set + a handful of banner images. `theme.json` declares
`"parent": "default"` and `"loadParentCss": true` so it inherits all
actual page markup and base CSS from this fork's bundled `default` theme,
the same way `elegant_17.0.0` does.

The legacy `template: 'yoga'` / `template_dir: 'template/yoga'` keys in
`themeconf.inc.php` are the pre-2.1 name for what this fork calls
`default` -- confirmed directly, not assumed: `themes/default/` in
`piwigo17-rewrite-sql` still ships a file named `fix-ie5-ie6.css`,
matching the exact file this legacy theme's own `local_head` config
points at inside `template/yoga/theme/montblancxl-fun/`.

## Source translation

`themeconf.inc.php` has **zero** `add_event_handler()` calls and **zero**
settings -- just the static `$themeconf` array and one `$lang[...]`
override string. There is also no `admin/maintain.inc.php` (no `admin/`
directory exists at all under the legacy theme). So `src/Theme.php`'s
`subscribedEvents()` is empty and all five `ExtensionInterface` lifecycle
methods are genuine no-ops, not unfinished stubs.

- `local_head` (legacy inline IE5/IE6 conditional-comment CSS include) ->
  `local_head.latte`, declared via theme.json's `localHead` field, with
  `{$ROOT_URL}themes/montblancxl-fun/` replacing the legacy
  `PHPWG_ROOT_PATH.'template/yoga/theme/montblancxl-fun/'` prefix.
- `icon_dir` (pointed at this theme's own `icon/` subfolder) -> theme.json
  `iconDir: "themes/montblancxl-fun/icon"`.
- `mime_icon_dir` (pointed at the *shared* `template/yoga/icon/mimetypes/`
  path, not a theme-specific one) -> deliberately **omitted** from
  theme.json so it inherits the parent `default` theme's own
  `mimeIconDir`, preserving the original shared-icons intent.

## Assets copied unchanged

- `theme.css`, `menu.css` (imported by `theme.css`), `fix-ie5-ie6.css`.
- `icon/` -- the full legacy icon override set (65 files), excluding only
  the legacy directory-listing-guard `index.php`.
- `img/` -- only the 5 files actually referenced via `url(...)` in
  `theme.css`/`menu.css`: `background.jpg`, `header.jpg`, `headerpic.jpg`,
  `footer.jpg`, `menu.jpg`. The legacy `img/` folder also had
  `header-old.jpg`, `header-old3.jpg`, `heade-old2r.jpg` (unreferenced
  alternate banners) and `header-piwigo.xcf` (the GIMP source for
  `header.jpg`, mentioned in the PEM listing text but not loaded by any
  stylesheet) -- none of those are "actually used" by the running theme,
  so they were left out of this port. `theme.css.bak` (an untracked,
  undocumented backup differing from `theme.css` by a single background
  color) was left out for the same reason.

## Known gap: `mail-css.tpl`

`mail-css.tpl` is copied unchanged for reference, but it is **not**
wired up to this fork's real per-theme mail CSS mechanism. That
mechanism (`MailService::resolveMailTemplateFilename()`) looks for a
file named `mail-css-<theme id>.tpl` (or `.latte`) -- i.e.
`mail-css-montblancxl-fun.tpl` -- not the legacy bare `mail-css.tpl`
filename. Even under the right name, the legacy file's content is plain
Smarty (`{literal}...{/literal}` blocks, `{pwg_root}`,
`{themeconf:template}`, `{themeconf:theme}` variables), which this
fork's Latte-based `Template` does not understand, so it would need a
real syntax rewrite, not a rename, to actually render. Translating it
was out of scope for this port (asset copying only); this is a
presentation-layer gap in the same spirit as the deferred admin
settings pages CLAUDE.md documents for other themes, not a functional
blocker for the theme itself.

## Not carried over

No `pem_metadata.txt` exists in the legacy `montblancxl-fun/` source, so
none is included here.
