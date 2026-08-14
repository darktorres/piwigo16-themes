# Grum dark II (17.0.0 port)

Port of the legacy `grum-dark-II_2.4.a` Piwigo theme (PEM eid=227,
revision 3625, author "grum") onto `piwigo17-rewrite-sql`'s
`Piwigo\PluginConfig\ExtensionInterface` contract. The legacy source
lives at `../grum-dark-II_2.4.a/` (untouched by this port).

## What this theme is

A dark-background, green-link visual override on top of Piwigo's
`default` theme, plus its own icon set (rollover sprite icons). It is
purely a CSS + image reskin -- there is no PHP behavior at all.

## Porting notes

- **Zero hooks.** The legacy `themeconf.inc.php` declares only
  `theme`/`parent`/`icon_dir` -- no `add_event_handler()` calls, no
  functions. `src/Theme.php` therefore has an empty
  `subscribedEvents()` and five no-op lifecycle methods.
- **No maintain hook.** The legacy package has no `admin/` directory
  at all, so there is no `admin/maintain.inc.php` to translate (and no
  root-level `maintain.class.php` either, which wouldn't be recognized
  for a theme regardless).
- **No admin settings page, no DB access, no `$_SESSION`, no
  `pwg_mail()`.** Confirmed by reading every file in the legacy
  package directly (not just the static-scan audit that flagged it
  "fully clean").
- **`parent: "default"` + `loadParentCss: true`.** The legacy
  `themeconf.inc.php` doesn't declare `load_parent_css` at all, but
  legacy `template.class.php`'s `set_theme()` defaults an unset
  `load_parent_css` to the *caller's* current `$load_css` value, and
  the top-level call always starts with `$load_css = true` -- so this
  theme always loaded `default`'s CSS first in the legacy fork too.
  `theme.css` here only overrides specific selectors
  (`#the_page`, `#menubar`, `.tabsheet`, ...) and depends on that base
  CSS being present. `theme.json`'s own schema default for
  `loadParentCss` is `false`, so this had to be set explicitly to
  preserve the real legacy behavior.
- **`iconDir: "themes/grum-dark-II/icon"`.** Copied verbatim from the
  legacy `icon_dir` value -- it already used the theme's own bare
  installed-directory name (no version suffix), which matches this
  fork's own convention for a live-installed theme's runtime path.

## Not carried over

- **`obsolete.list`** (the legacy PEM-upgrade cleanup list). It names
  `images/tableh1_bg.png`, `images/tableh2_bg.png`, `images/index.php`
  -- files that don't exist anywhere in this `2.4.a` revision (they
  were dropped in an earlier revision this list still references for
  in-place-upgrade cleanup). This port is a fresh sibling directory,
  not an in-place PEM zip upgrade over an older install, so the file
  has no cleanup work left to do here.
- **`icon/._rating-stars.png`.** A macOS AppleDouble resource-fork
  artifact next to the real `icon/rating-stars.png`, not a real asset.

## Carried over as-is, unverified wiring

- **`mail-css.tpl`.** Legacy HTML-mail styling fragment, copied
  unchanged for parity. This fork's `Mail\MailService::mail()`
  resolves theme-specific HTML-mail CSS by looking for
  `mail-css-<theme-id>.{latte,tpl}` inside the **`default`** theme's
  own `template/mail/<format>/` directory (`getMailTemplate()` pins
  the template root to `ThemeId::from('default')`), not a file living
  inside the theme's own directory the way the legacy Smarty lookup
  did. This file is kept here as documentation/parity only; making it
  live would mean placing a renamed copy under the `default` theme's
  own template tree, which is out of scope for this port.

## Not verified

This port was built by reading source only -- no PHPStan, no test
suite, and no live `piwigo17-rewrite-sql` install/activation was run
against it (per this porting task's explicit constraints). Verify
end-to-end against a live instance before treating it as done, same
as the `elegant_17.0.0` WIP port.
