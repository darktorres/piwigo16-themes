# Piwigo White

* Internal name: `white` (directory name in `themes/`)
* Theme page: https://piwigo.org/ext/extension_view.php?eid=43
* Ported from: `white/` (legacy "White" 0.1.1, PEM extension_id 43,
  `piwigo_compat: ["1.5"]`)

## Porting notes

The legacy `white/` theme has no `themeconf.inc.php` and no
`admin/maintain.inc.php` -- a full recursive scan of `white/` found no
`.php` files anywhere in it. It predates even the `themeconf.inc.php`
manifest convention: its customization is entirely a set of legacy
Smarty full-page-template overrides (`header.tpl`, `category.tpl`,
`picture.tpl`, `comments.tpl`, the `admin/*.tpl` pages, ...), wired up
through hardcoded `template/white/...` paths inside those same `.tpl`
files.

Consequently `src/Theme.php` has no event subscriptions and all 5
`ExtensionInterface` lifecycle methods are empty no-ops -- there is no
legacy PHP behavior to preserve. The legacy `.tpl` files themselves are
**not** ported: this fork renders pages through a Latte-based template
system with no compatibility layer for the old Smarty-style `{TAG}`
markup those files use, so porting the page templates is a separate,
unaddressed piece of work.

What *is* carried over unchanged is every real static asset the theme
ships: its top-level CSS files, `js/tools_bar_cat.js`, its `theme/`
icon set (including `theme/tools_bar_cat/`), its `mimetypes/`
per-filetype icons, and the two `admin/images/` icons
(`errors.png`/`infos.png`) that `default-colors.css` itself references
via `url(...)`.
