# OS_glass_dark_2

Port of the legacy `OS_glass_dark_2_2.4.0` theme (by flop25,
<http://www.planete-flop.fr>) onto `piwigo17-rewrite-sql`'s
`Piwigo\PluginConfig\ExtensionInterface` contract (P27.6).

Black/dark-blue glass-effect child theme of `OS_default`: faded
backgrounds for the bars, rounded thumbnails, icon tooltips (via the
bundled `tiptip` jQuery plugin), a horizontal top menu, and a
collapsible left-hand menu shown on every page except photo pages.

## What ported

- `theme.json` -- `id`/`name`/`version`/`description`/`license`/
  `minPiwigo`/`main`/`homepage`/`author`/`authorUri`/`hasSettings`
  seeded from `manifest.json`'s own `OS_glass_dark_2_2.4.0` entry and
  the legacy `themeconf.inc.php` header comment. `parent` (`OS_default`),
  `iconDir`, and `mimeIconDir` carry over unchanged from the legacy
  `$themeconf` array, which declares all three explicitly.
- `src/Theme.php` -- implements `ExtensionInterface`. No
  `admin/maintain.inc.php` exists for this theme (confirmed against
  `THEME_PORTING_AUDIT.md`'s "Maintain: none" row), so all 5 lifecycle
  methods are empty no-ops.
- `local_head.latte` -- translated 1:1 from the legacy
  `local_head.tpl`: the `{combine_script}` call becomes
  `{do combineScript(...)}`, loading the tooltip plugin
  (`tiptip/jquery.tipTip.minified.js`); the inline cookie-based
  accordion-toggle JS and the two IE6/IE7 conditional-comment style
  overrides carry over unchanged (Latte needs no `{literal}`-equivalent
  wrapper for raw braces -- confirmed against this fork's own bundled
  templates, e.g. `themes/admin/default/template/comments.latte`).
- Static assets copied unchanged: `theme.css`, `images/`, `tiptip/`,
  `screenshot.png`, `language/{en_UK,fr_FR,it_IT}/about.html` (+ their
  legacy `index.php` directory-listing stubs), the root `index.php`
  stub, and `pem_metadata.txt`.

## What did NOT port

The legacy `themeconf.inc.php` registers exactly one real hook,
`add_event_handler('init', 'dynamic_tab', 20)`, which publishes this
theme's own static `tab_system`/`tab_closed` config as Smarty template
variables. This is deliberately **not** translated into a
`subscribedEvents()` entry -- see the docblock on `src/Theme.php` for
the full reasoning. Short version: `Template::assign()` is private on
this fork, `Template::concat()` only accepts HTML for a named page
marker (not applicable to a bool/array pair), and the only real
consumers of these two variables are the *parent* `OS_default` theme's
own `template/menubar_*.tpl` files, which have no Latte port anywhere
in this fork. There is no live wiring to translate this hook into.

`add_menu_on_public_pages`, `Exclude`, `activable`, and `colorscheme`
are also declared in the legacy `$themeconf` array but are not carried
into `theme.json`: `add_menu_on_public_pages`/`Exclude`/`activable`
have no corresponding field in `theme.schema.json`, and are read only
by `OS_default`'s own (unported) code, not by anything in this theme's
own source; `colorscheme` is declared as `'clear'` in the legacy
source, but `theme.schema.json`'s own `colorscheme` field only accepts
`"dark"`/`"light"` -- rather than guess a mapping, it is omitted, which
the schema documents as "inherits its colorscheme from its parent."

Not verified end-to-end against a live `piwigo17-rewrite-sql` instance
(out of scope for this pass -- file-only port).
