# vimages SweetCandy theme (P27.6 port)

Port of `vimages_SweetCandy` (legacy source:
`../vimages_SweetCandy/`) onto `piwigo17-rewrite-sql`'s
`Piwigo\PluginConfig\ExtensionInterface` contract. Original author:
vimages ("The internet often seems like a macho place to me...... so I
designed this pink theme... my daughter at least will appreciate it!
:o))"). PEM catalog page: `https://piwigo.org/ext/extension_view.php?eid=104`.

## What this theme is

A pure CSS/image reskin, not a full theme. The legacy
`themeconf.inc.php` predates Piwigo's later `$themeconf['parent']`
inheritance scheme entirely -- it declares the older two-tier
`'template' => 'yoga'` / `'theme' => 'vimages_SweetCandy'` split: the
directory ships no page templates of its own at all (no `index.tpl`,
`category.tpl`, `picture.tpl`, ...), only `theme.css` + `images/`,
meant to load on top of the separately-installed `yoga` template's own
markup and base stylesheet.

`yoga` itself was never ported to this fork (no `themes/yoga/`
exists), but this fork's own bundled `themes/default/theme.css`
targets the exact same DOM/class names this theme's own `theme.css`
overrides (`#menubar`, `#content`, `.thumbnailCategory`,
`#imageHeaderBar`, `#imageToolBar`, ...) -- confirmed by direct
comparison, not assumed -- i.e. `default` is `yoga`'s real successor in
this fork. `theme.json` therefore declares `"parent": "default",
"loadParentCss": true`: the parent's own page markup and base
`theme.css` load first, and this theme's own `theme.css` (copied
byte-for-byte unchanged, including its one pre-existing invalid `: ;`
declaration in `.Edito`) layers its pink/white palette on top.

`icon_dir`/`admin_icon_dir`/`mime_icon_dir` in the legacy manifest all
pointed at the `yoga` template's own icon directories (this theme
ships no icons of its own) -- `theme.json` declares no `iconDir`/
`mimeIconDir`, so both inherit from `parent`, landing on the same
`themes/default/icon` this fork already ships. `local_head` in the
legacy manifest was a no-op comment
(`'<!-- no theme specific head content -->'`), so `theme.json`
declares no `localHead` either -- the parent's own `local_head.latte`
still runs (`loadParentLocalHead` defaults to `loadParentCss`'s own
value, `true`).

## Lifecycle / events

- `src/Theme.php`'s `subscribedEvents()` returns `[]`. The legacy
  `themeconf.inc.php` contains zero `add_event_handler()` calls --
  confirmed by reading the file, not assumed from the porting audit
  alone.
- No `admin/maintain.inc.php` exists anywhere under the legacy theme
  directory (confirmed: it has no `admin/` directory at all, matching
  `THEME_PORTING_AUDIT.md`'s "Maintain: none" row for this theme), so
  `install()`/`activate()`/`deactivate()`/`uninstall()`/`update()` are
  all real no-ops, not placeholders standing in for missed logic.

## Deliberately not carried over

- `mail-css.tpl` (the legacy per-theme mail-CSS fragment, keyed by
  `{themeconf:template}`/`{themeconf:theme}` Smarty-style
  placeholders) has no live wiring path in this fork: `Piwigo\Mail\
  MailService::getMailTemplate()` hardcodes mail rendering to the
  `default` theme's own `template/mail/` directory and a fixed
  `clear`/`dark` CSS variant, with no per-theme extension point a
  third-party theme could plug into. Nothing in this port could ever
  read a copy of it, so it was left out rather than copied in as dead
  weight.
- No admin settings page: the legacy theme never had one
  (`hasSettings: false`, matching the audit's own "Admin: -" row).

## Assets copied unchanged

- `theme.css` -- byte-identical to the legacy source.
- `images/*.png` -- the 6 background/border images `theme.css`
  references via relative `url(images/...)` paths.
- `index.php` (root and `images/`) -- directory-listing guard stubs,
  regenerated to match this fork's own modernized boilerplate (see
  `themes/default/index.php`), not the legacy file's old-style
  `?>`-terminated version.

No `pem_metadata.txt` exists under the legacy theme directory, so none
is copied here.
