# OS_glass (17.0.0 port)

Port of [`OS_glass_2.4.0`](../OS_glass_2.4.0/) (by flop25,
<http://www.planete-flop.fr>) onto `piwigo17-rewrite-sql`'s
`Piwigo\PluginConfig\ExtensionInterface` contract (P27, this fork's
theme-porting effort — see `../CLAUDE.md`).

Clear/blue glass-style child theme of `OS_default`: rounded thumbnails,
tooltips on action icons, a horizontal top menu, and a collapsible
("accordion") dynamic left-hand menu whose open/closed state persists
across page loads via a cookie.

## Status: static-only, parent theme not yet ported

This theme's legacy `themeconf.inc.php` declares `'parent' => 'OS_default'`,
and the legacy PEM catalog description is explicit about the dependency:
*"This theme depends on the 'OS_default' plugin. Please download it
first."* `OS_default` has **not** been ported to `piwigo17-rewrite-sql`
yet (only `OS_glass_2.4.0.zip`/`OS_default_2.6.3.zip` exist in the legacy
`piwigo16-themes` catalog). `theme.json` still declares
`"parent": "OS_default"` faithfully — this is the real, correct value,
not a placeholder — but until `OS_default` itself gets ported, activating
this theme in the admin UI will report *"Impossible to activate this
theme, the parent theme is missing: OS_default"*
(`ExtensionLifecycle::missingParentTheme()`), a real and expected code
path in this fork, not a bug in this port.

## What changed from the legacy source

- **`theme.json`** carries every declarative field from the legacy
  `$themeconf` array that this fork's manifest schema has a slot for:
  `name`/`parent`/`iconDir`/`mimeIconDir`/`localHead`. The legacy
  `'activable'`/`'add_menu_on_public_pages'`/`'Exclude'`/`'tab_system'`/
  `'tab_closed'` keys are the old Piwigo 1.x "activable child theme"
  tab/menu-visibility system; none of them have a modern-schema
  equivalent or any real consumer left anywhere in this fork (see
  `src/Theme.php`'s own docblock for the full accounting).
- **`src/Theme.php`** implements the 5-method `ExtensionInterface`
  lifecycle as no-ops (the legacy theme had no `admin/maintain.inc.php`
  at all — confirmed by directory listing, not assumed) and returns an
  empty `subscribedEvents()`. The legacy theme's one real hook,
  `add_event_handler('init', 'dynamic_tab', 20)`, fed `'tab_system'`/
  `'tab_closed'` template variables to `OS_default`'s own (Smarty-only,
  unported) parent template via `$template->assign()` — genuinely no
  destination for that exists in this fork (`Template::assign()` is
  private, there's no generic `ExtensionContext` template-variable
  accessor, and the variables have no reader anywhere in this fork's
  Latte templates). See `src/Theme.php`'s class docblock for the full
  reasoning.
- **`local_head.latte`** is a hand translation of the legacy
  `local_head.tpl`. Smarty's `{combine_script}`/`{footer_script}`/
  `{html_head}` block tags become `{do combineScript(...)}`/
  `{do footerScript(...)}`/`{do htmlHead(...)}` calls, matching
  `elegant_17.0.0/local_head.latte`'s own precedent.
- **`tooltips-init.js`** is new: the legacy `{html_head}` block's inline
  `<script>` (the jQuery Cookie plugin plus the accordion/tipTip init
  code) is moved out to a real static asset, loaded via
  `{do combineScript(...)}`, instead of staying inline inside
  `local_head.latte`. Reason: that script uses `.tipTip({delay: 0, ...})`
  -style object literals, and `{identifier` immediately after `{` is
  exactly the shape Latte's tag lexer can mistake for an (unknown,
  therefore fatal) custom tag — unlike the plain `{` + whitespace/`}`
  patterns in the rest of this theme's scripts, which pass through
  Latte safely (confirmed against real precedent elsewhere in this fork,
  e.g. `themes/default/template/include/autosize.inc.latte`). The JS
  content itself is byte-identical to the legacy inline script.
- **Not carried over**: the legacy `language/*/about.html` per-locale
  "about this theme" pages (a PEM-submission convention; nothing in this
  fork reads a theme's `language/` directory — confirmed by grep) and
  `obsolete.list` (a legacy parent/child template-inheritance exclusion
  list for `OS_default`'s own Smarty `.tpl` files; not part of
  `theme.schema.json` and not consumed anywhere in this fork).

## Unchanged

`theme.css`, `images/`, `tiptip/jquery.tipTip.js`,
`tiptip/jquery.tipTip.minified.js`, `screenshot.png`, `pem_metadata.txt`
are byte-for-byte copies of the legacy files.

## Not yet verified

Per this catalog's own porting guide, no theme port (this one included)
has been verified end-to-end against a live `piwigo17-rewrite-sql`
instance yet. This port was produced by static reading only — no
install, activation, or test run was performed.
