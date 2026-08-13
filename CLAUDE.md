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

**Scope boundary, already deferred once**: `elegant_17.0.0`'s own
WIP explicitly defers porting the theme's admin settings page
(`admin/admin.inc.php` + `admin.tpl`) and keeps `hasSettings: false`
rather than build it. A theme's admin settings UI is a separate,
unsolved piece of work — don't assume it's covered by the pattern
above.
