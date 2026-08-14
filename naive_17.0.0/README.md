# Piwigo Naive theme

* Internal name: `naive` (directory name in `themes/`)
* Theme page: https://piwigo.org/ext/extension_view.php?eid=593
* Legacy source: `../naive-0.6/`
* Port target: `../../piwigo17-rewrite-sql`'s `Piwigo\PluginConfig\ExtensionInterface` (P27.6)

## What this port is

`naive-0.6/themeconf.inc.php` declares no `add_event_handler()` calls at
all and has no `admin/maintain.inc.php` (no `admin/` directory), so
`src/Theme.php` has no hooks and every lifecycle method is an empty
no-op. The only real legacy behavior was two top-level statements that
ran on every request themeconf.inc.php was included:

* `load_language('theme.lang', PHPWG_THEMES_PATH.'naive/')` — fed
  `$lang['ie_error']`/`$lang['js_missing']`, both only ever read from
  the legacy `template/header.tpl`. Page templates aren't part of this
  port (see below), so nothing left reads those two keys; the
  `language/` tree is still carried over unchanged since
  `Controller\AboutController` reads `language/<code>/about.html`
  directly off the installed theme directory, independently of
  `Theme.php`.
* `$conf['template_combine_files'] = false;` (legacy comment: "debug -
  do not combine files") — a real, unscoped write to core's own
  combine-files toggle. Mirrored in `boot()` via
  `ExtensionContext::config()->templateCombineFiles = false`.

See `src/Theme.php`'s own docblock for the full reasoning.

## Scope boundary: no page templates

`naive-0.6/template/*.tpl` (header, index, picture, menubar, ...) is
**not** ported here. This fork's page structure lives in
`themes/standard_pages` / `themes/default/template` and is
shared/inherited across a theme's parent-resolution chain — a theme
overlays CSS/JS/icons/`localHead`, it doesn't ship its own copy of
every page template. This matches `elegant_17.0.0`'s own precedent
(no `template/` directory there either). Only `theme.css`,
`css/`, `js/`, `icon/`, `font/`, `language/`, and an empty
`local_head.latte` (translated from the legacy empty `local_head.tpl`)
are carried over.

## Not yet verified live

This port has not been installed or activated against a live
`piwigo17-rewrite-sql` instance. Verify end-to-end before treating it
as done, per `../CLAUDE.md`.
