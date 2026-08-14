# piwigo16-themes

A PEM-mirror catalog of legacy Piwigo themes: `manifest.json` (one entry
per theme/revision) plus one directory + zip per theme, downloaded from
`piwigo.org/ext`. Sibling to `../piwigo16-plugins`, which already has its
own porting guide for `../piwigo17-rewrite-sql` — read that first if
you haven't; this guide only documents where themes genuinely differ.

## Porting a theme to piwigo17-rewrite-sql (P27)

Themes use the **same shared `Piwigo\PluginConfig\ExtensionInterface`**
plugins do — there is no separate `ThemeInterface`. `ThemeRegistry` has
zero knowledge of `themeconf.inc.php`, so an unported theme simply can't
be activated (`ThemeRegistry::loadManifest()` throws `ThemeValidationException`,
"no validated manifest," for anything without a real `theme.json`).

No theme port has been committed yet. `elegant_17.0.0/` exists on disk
with a complete-looking `theme.json` + `src/Theme.php`, but it is
**uncommitted work-in-progress** (untracked, `git status` dirty) — read
it for reference, but verify and finish it (including a real live
install) before treating it as done. Untouched targets:
`modus_16.3.0.1`, `smartpocket_16.3.0`.

### What's different from plugins

**Legacy manifest file is `themeconf.inc.php`, not `main.inc.php`** — a
`$themeconf = ['name' => ..., 'parent' => ..., 'local_head' => ...]`
array, still using the same `add_event_handler()` mechanism for hooks
(e.g. `elegant_16.3.0/themeconf.inc.php` calls
`add_event_handler('init', 'set_config_values_elegant')`) — so the same
event-class lookup recipe from the plugins guide applies unchanged.

**`theme.json` carries theme-only fields** beyond what `plugin.json`
has: `parent` (parent theme id for inheritance), `loadParentCss`,
`loadParentLocalHead`, `assets`, `localHead` (a template fragment
injected into `<head>`), `colorscheme`, `useStandardPages`, `iconDir`,
`imgDir`, `mimeIconDir`. Schema:
`../piwigo17-rewrite-sql/docs/schemas/theme.schema.json`. Same hard
requirement as plugins: `id` must equal the installed directory
basename, or `ThemeRegistry::loadManifest()` throws.

```json
{
    "id": "elegant",
    "name": "elegant",
    "version": "17.0.0",
    "main": "Piwigo\\Theme\\Elegant\\Theme",
    "parent": "default",
    "loadParentCss": true,
    "localHead": "local_head.latte",
    "autoload": { "psr-4": { "Piwigo\\Theme\\Elegant\\": "src/" } }
}
```

**The legacy maintain-hook lookup path and shape are both different**:

- Piwigo core (`piwigo16/admin/include/themes.class.php`,
  `build_maintain_class()`) only ever checks **`<id>/admin/maintain.inc.php`**
  — under `admin/`, unlike a plugin's maintain file, which sits at the
  plugin root. A stray `maintain.class.php` at a theme's root (this repo
  has exactly one, `greydragon_1.4.3/maintain.class.php`) is **not**
  recognized at all — there's no 2.7-style `.class.php` check for
  themes the way plugins have one. Don't assume such a file is
  load-bearing; only the `admin/maintain.inc.php` path counts. 29 real
  themes in this repo have one, including `smartpocket_16.3.0` and
  `modus_16.3.0.1` (2 of the 3 remaining targets).
- The base `ThemeMaintain` class
  (`piwigo16/include/functions_plugins.inc.php:73-95`) only declares
  **3 hooks**, not 5: `activate($theme_version): array`,
  `deactivate(): void`, `delete(): void` — no `install`/`uninstall`/
  `update`. `DummyTheme_maintain` wraps a procedural fallback the same
  way `DummyPlugin_maintain` does, for loose `theme_activate()`/
  `theme_deactivate()`/`theme_delete()` functions.

**Mapping those 3 legacy hooks onto `ExtensionInterface`'s uniform 5 —
confirmed by reading `ExtensionLifecycle::performThemeAction()`
directly, not assumed**:

- `activate($theme_version)` → `activate(): void` — the `'activate'`
  case calls `$this->themeRegistry->activate($id)`.
- `deactivate()` → `deactivate(): void` — the `'deactivate'` case calls
  `$this->themeRegistry->deactivate($id)`.
- `delete()` → **`uninstall(): void`** — the `'delete'` case calls
  `$this->themeRegistry->uninstall($id)`.
- *(no legacy equivalent)* → `install()` / `update()` — genuinely
  unreachable today: `performThemeAction()`'s switch has no `'install'`/
  `'update'` case for themes at all. Still required by
  `ExtensionInterface`'s uniform contract; implement as empty no-ops.

The `delete()` → `uninstall()` mapping is the one non-obvious piece —
different name, same real destination, not "no equivalent."

Same signature/behavior gap as plugins: the legacy `activate($theme_version):
array` drops its version param and its `$errors` return value when it
becomes `activate(): void` — nowhere for either to go.

**Two more real, concrete examples of the plugin guide's gaps, this
time from theme maintain hooks** (read directly, not assumed):
`modus_16.3.0.1/admin/maintain.inc.php`'s `theme_activate()` reads/writes
`$conf['modus_theme']` via `conf_update_param()` — this is literally
the real call `ExtensionContext::getSetting()`/`setSetting()`'s own
docblock cites as its design grounding — and its `theme_delete()` runs
raw SQL (`DELETE FROM config WHERE param="modus_theme"`), hitting the
same "no raw DB access at all" gap the plugins guide documents.
`smartpocket_16.3.0/admin/maintain.inc.php`'s `smartpocket_maintain
extends ThemeMaintain` class calls `conf_delete_param('smartpocket')`
in `delete()` — the same settings-delete gap (`ExtensionContext` has no
`deleteSetting()` yet).

**Everything else is unchanged from the plugins guide**: `boot()` timing
caveats, the `ExtensionContext` accessor list (including that it's
extensible on demand), the `$template->assign()` → `template()->concat()`
rebuild, the zip-repackaging requirement (bare `<id>` internal folder,
verified on `elegant_16.3.0.zip` → `elegant_16.3.0/` vs. the WIP
`elegant_17.0.0.zip` → `elegant/`), and the `manifest.json`
`<id>_17.0.0` bookkeeping (`revision_id: "local-<id>-<version>"` — now
used twice, language_switch committed + elegant's WIP entry, still not
formal policy but a real precedent both times). Verify end-to-end
against a live `piwigo17-rewrite-sql` instance before calling a theme
port done — the WIP `elegant_17.0.0` has not been verified this way yet.

### Known gaps beyond one theme's lifecycle hooks

Same methodology as `../piwigo16-plugins/CLAUDE.md`'s own "Known gaps"
section: surveyed all 137 themes in this repo via a byte-level scan
(not `grep` — same ISO-8859-1-encoding caveat as the plugins repo can
apply here too), and adversarially checked against real dispatch code.
Full per-theme breakdown: `THEME_PORTING_AUDIT.md`.

- **Admin settings pages — the routing genuinely works, same as
  plugins, and fatals the same way.** 35/137 themes (26%) ship their
  own `admin/admin.inc.php` settings page. Read
  `Controller\Admin\ThemeSubController::handle()` directly: it
  validates the theme id against `ExtensionScanner`'s scan, then does
  `include_once $this->currentConfig->themesPath . $theme .
  '/admin/admin.inc.php'` — a real, live raw-include, not dead code
  (its own docblock: "Replaces `admin/theme.php`'s own body... dynamically
  includes that theme's own `admin/admin.inc.php`"). Same fatal as
  plugins' `admin.php`: nothing in this fork ever sets
  `$GLOBALS['template']`, so any `global $template; $template->assign(...)`
  pattern fatals on a null method call. Only 3/35 admin pages use that
  exact pattern here (themes are far lighter on `$template->assign()`
  than plugin settings pages tend to be) — 32/35 (91%) are "risky" by
  the broader check (any of `global $template`/`$conf`/`$user`/`$page`,
  `pwg_query()`, `load_language()`), only 3/35 (9%) are "clean" by that
  check, and even those aren't confirmed working, just not hitting the
  most obvious breakage. This is the same gap category as `elegant_17.0.0`'s
  own WIP already deferred (see below) — now quantified across the
  whole catalog, not just elegant's own case.
- **Raw DB access in maintain hooks**: 22/137 themes (16%) call
  `pwg_query()` in `admin/maintain.inc.php` — `modus_16.3.0.1` (cited
  above) is one concrete example, not the only one.
- **Settings-delete gap is much rarer here than in plugins**: only
  1/137 themes (`smartpocket_16.3.0`, cited above) calls
  `conf_delete_param()` in its maintain hook — vs. 95/406 (23%) in
  `../piwigo16-plugins`. Same gap, same fix needed, just far less
  common in this catalog.
- **Raw DB access live in `themeconf.inc.php`**: 7/137 themes (5%) —
  smaller than plugins' 97/406, but real; check before assuming a
  theme's own `themeconf.inc.php` is DB-free.
- **`pwg_mail()`, `ws_add_methods` — genuinely zero across every theme
  in this repo**, confirmed independently (not a script artifact —
  cross-checked with a separate plain `grep`, also zero). Unlike
  plugins, neither is a real concern for theme porting.
- **`$_SESSION` is *not* actually zero — the literal-string scan missed
  wrapper-function session access.** The static audit found zero
  literal `$_SESSION` occurrences, but that only catches the raw
  superglobal, not core's own `pwg_set_session_var()`/
  `pwg_get_session_var()` wrapper functions, which never spell out
  `$_SESSION` in the calling file. Found live during the 2026-08-14
  migration run: `Versa_0.7` and `simpleng_15.b` both call
  `pwg_set_session_var('show_metadata', true)` unconditionally at
  `themeconf.inc.php` load time — a write to the same shared,
  un-namespaced core session key `PictureController.php`/
  `SessionService.php` still read/write in `piwigo17-rewrite-sql`
  today. Same "check for the wrapper functions too" correction applies
  to `../piwigo16-plugins/CLAUDE.md`'s own `$_SESSION` count.

### New gap categories, found only by attempting a real migration (2026-08-14)

Static grep/byte-scan pattern matching cannot detect these — they only
surfaced when 101 "fully clean" themes were actually attempted (one
real porting agent per theme, instructed to re-verify "clean" against
the real source first, stop rather than guess on any real gap). Only
50/101 (50%) turned out genuinely clean. Full breakdown, including
every affected theme by name: `THEME_PORTING_AUDIT.md`'s own "Verified
migration outcome" section.

- **Legacy pre-2.5 "template family" shape — a structural mismatch,
  not a missing accessor (13/101 themes).** `themeconf.inc.php`
  declares `'template' => 'yoga'` (or another shared template package)
  plus a `'template_dir'`, instead of the modern `'name'`/`'parent'`
  self-contained shape this guide documents translating. These themes
  ship zero page templates of their own and depend entirely on a
  shared template package this fork doesn't have at all. There's no
  documented translation for this shape — it isn't a gap in
  `ExtensionContext`, it's a mismatch with the one-directory porting
  model itself. Don't assume a theme with `none` in the Maintain column
  is even the right shape to try porting before checking this first.
- **Theme packs bundling multiple sub-themes in one directory (5/101
  themes).** A single legacy directory containing several independent
  `themeconf.inc.php`-bearing sub-theme folders (e.g. one pack held 6
  color variants, each its own real theme). Each real sub-theme inside
  needs its own separate port; the wrapping directory itself was never
  a portable unit and the audit had no way to detect this from a
  root-level scan.
- **PhpWebGallery-era "themes" that aren't real Piwigo 2.x+ themes at
  all (10/101 themes).** 2005-2006-era template packages (some with
  `piwigo_compat` as low as `["1.4"]`) with zero PHP files anywhere,
  predating `themeconf.inc.php` entirely — there's nothing to port
  *from* in the shape this guide assumes.
- **Smarty compile-time hooks (`set_prefilter()`/`set_extents()`) have
  no equivalent at all — same gap as plugins.** `$template->
  set_prefilter()` (a regex/callback rewrite of a template's own
  source before it compiles) and `set_extents()` (remaps which
  physical `.tpl` backs a template name) intervene in template
  *compilation*, not rendered output — nothing in `ExtensionContext`/
  `Template` hooks into that at all on this fork (which compiles Latte,
  not Smarty). Affected 8 themes in the migration run.

**Scope boundary, already deferred once**: `elegant_17.0.0`'s own
WIP explicitly defers porting the theme's admin settings page
(`admin/admin.inc.php` + `admin.tpl`) and keeps `hasSettings: false`
rather than build it. A theme's admin settings UI is a separate,
unsolved piece of work — don't assume it's covered by the pattern
above.
