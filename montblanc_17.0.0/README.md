# MontBlanc Theme (17.0.0)

Port of `montblanc_v1.0.4` (legacy `piwigo16-themes/`) onto
`piwigo17-rewrite-sql`'s `Piwigo\PluginConfig\ExtensionInterface`
contract.

Original theme by saimon (saimon.org), based on the hk-3 theme by
chrisaga, built for the old "yoga" template system. Tango icons under
CC-BY-SA 2.5 (http://tango-project.org/).

## What this port is

MontBlanc is a pure CSS/icon reskin: its legacy `themeconf.inc.php`
declares no `add_event_handler()` calls and has no PHP logic beyond
the manifest array itself, and there is no `admin/maintain.inc.php`
under the legacy theme (the only `admin/` path present is
`icon/admin/`, this theme's own admin-icon assets, not a maintain
hook). So `src/Theme.php` is deliberately a no-op shell:

- `subscribedEvents()` returns an empty array -- there is no legacy
  hook to translate.
- All 5 `ExtensionInterface` lifecycle methods (`install`/`activate`/
  `deactivate`/`uninstall`/`update`) are empty no-ops -- there is
  genuinely nothing to run on any of them.

Everything the theme actually does is declarative, carried in
`theme.json`:

- `parent: "default"` + `loadParentCss: true` -- MontBlanc is a skin
  layered on the base theme's CSS, the same relationship its legacy
  `template_dir => 'template/yoga'` had to the shared yoga template.
- `localHead: "local_head.latte"` -- carries over the legacy
  `$themeconf['local_head']` IE<7 conditional `<link>` to
  `fix-ie5-ie6.css`.
- `iconDir: "themes/montblanc/icon"` -- the theme ships its own Tango
  icon set (including `icon/admin/`), unlike the legacy
  `mime_icon_dir`, which pointed at yoga's *shared* mimetype icons and
  is therefore left unset here so it inherits from the parent theme.

## Assets carried over unchanged

- `theme.css`, `menu.css` (imported by `theme.css`), `fix-ie5-ie6.css`
- `mail-css.tpl` (legacy graphical-mail CSS template; copied as-is,
  its wiring is core's business, not this theme's)
- `icon/` (Tango icons, including `icon/admin/`) -- the legacy
  `index.php` directory-listing-blocker stubs were dropped, they carry
  no theme behavior
- `img/` (background, header/header2, footer, menu images)

## Known gap

No admin settings page existed in the legacy theme to defer -- unlike
`elegant_17.0.0`, there is nothing scoped out here.
