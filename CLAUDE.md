# piwigo16-themes

A PEM-mirror catalog of legacy Piwigo themes: `manifest.json` (one entry
per theme/revision) plus one directory + zip per theme, downloaded from
`piwigo.org/ext`. Sibling to `../piwigo16-plugins`, which already has its
own porting guide for `../piwigo17-rewrite` — read that first if
you haven't; this guide only documents where themes genuinely differ.

## Porting a theme to piwigo17-rewrite (P29)

Themes use the **same shared `Piwigo\PluginConfig\ExtensionInterface`**
plugins do — there is no separate `ThemeInterface`. `ThemeRegistry` has
zero knowledge of `themeconf.inc.php`, so an unported theme simply can't
be activated (`ThemeRegistry::loadManifest()` throws `ThemeValidationException`,
"no validated manifest," for anything without a real `theme.json`).

**Reverted 2026-08-25, then re-ported properly.** The 51 `*_17.0.0/`
mechanical-batch ports that existed at that date (50 from the 2026-08-14
"Verified migration outcome" table below, plus one entry with no
matching directory) were found not to have been ported properly, the
same quality problem as `../piwigo16-plugins`'s ports — see that repo's
`CLAUDE.md` for the concrete AdminTools example. All were deleted;
re-porting started fresh, one theme at a time through a rigorous
individual-analysis process instead. **Two real ports exist as of
2026-09-12: `modus_17.0.0/` (P29.6, substantively complete) and
`bootstrap_darkroom_17.0.0/` (P61, Phases 1-6 done, 7-10 in progress)** —
see `THEME_PORTING_AUDIT.md`'s `Migrated` column for both rows and
`../piwigo17-rewrite/docs/theme-porting/modus-port-analysis.md`/
`bootstrap-darkroom-port-analysis.md` for the design work behind each.
Remaining first-party/bundled theme targets, still unstarted in the
*target repo's own* `themes/` directory (a separate, deliberately
different thing from a sibling-repo port here — P29.6/P61 landed
`modus`/`bootstrap_darkroom` in this repo instead, not bundled into
`piwigo17-rewrite/themes/`): `elegant_16.3.0`, `smartpocket_16.3.0`.
(An earlier `elegant_17.0.0/` WIP port existed only as an uncommitted
working-tree state in a prior session and is gone — not on disk, never
committed, no history of it anywhere in this repo. Don't reference it as
prior art; if `elegant` needs porting again, start fresh.)

**Target-repo churn breaks already-ported extensions silently — see
`../piwigo16-plugins/CLAUDE.md`'s own warning about this.** The 2026-08-16
event-system rework (return value no longer read by `dispatch()`,
every `Piwigo\Event\Lifecycle\*`/`Location\*`/etc. class renamed and
relocated) hit all 26 ported plugins; none of the 50 ported themes
happened to reference an event class, so none were affected this time
— but that's luck, not a guarantee for future theme ports. Cross-check
any event import against `../piwigo17-rewrite/docs/events-legacy-map.md`
before trusting it.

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
`adminIconDir`, `imgDir`, `mimeIconDir`. Schema:
`../piwigo17-rewrite/docs/schemas/theme.schema.json`. Same hard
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
  themes in this repo have one, including `smartpocket_16.3.0` (still a
  bundling target, see above) and `modus_16.3.0.1` (now a real
  `modus_17.0.0/` port).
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
in `delete()` — maps directly onto `ExtensionContext::deleteSetting()`,
which now exists.

**Everything else is unchanged from the plugins guide**: `boot()` timing
caveats, the `ExtensionContext` accessor list (including that it's
extensible on demand), the mutate-in-place `dispatch()` contract for any
filter event a theme does subscribe to, the event-class lookup via
`docs/events-legacy-map.md`, the `$template->assign()` →
`template()->concat()` rebuild, the zip-repackaging requirement (bare
`<id>` internal folder, e.g. `modus_17.0.0.zip` → `modus/`, confirmed
directly against the real zip's own contents), and the `manifest.json`
`<id>_17.0.0` bookkeeping (`revision_id: "local-<id>-<version>"`, a real
precedent from `modus_17.0.0`/`bootstrap_darkroom_17.0.0` — the 50
mechanical-batch ports that previously grounded this claim were the ones
deleted in the 2026-08-25 revert, still not formal policy). Verify
end-to-end against a live `piwigo17-rewrite` instance before calling a
theme port done.

### Known gaps beyond one theme's lifecycle hooks

Same methodology as `../piwigo16-plugins/CLAUDE.md`'s own "Known gaps"
section: surveyed all 137 themes in this repo via a byte-level scan
(not `grep` — same ISO-8859-1-encoding caveat as the plugins repo can
apply here too), and adversarially checked against real dispatch code.
Full per-theme breakdown: `THEME_PORTING_AUDIT.md`. Revalidated
2026-09-12 directly against `../piwigo17-rewrite`'s current
`ExtensionContext` source now that its own refactoring campaigns are
substantively complete — the 137-theme inventory is unchanged; the
bullets below are updated in place, not appended, and cross-reference
the two port-analysis docs' own Tier-numbered items
(`../piwigo17-rewrite/docs/theme-porting/modus-port-analysis.md`/
`bootstrap-darkroom-port-analysis.md`) wherever a capability those docs
flagged missing has since landed.

- **Admin settings pages — same as plugins: no raw-include path exists
  at all anymore, every one needs a real rewrite.** 35/137 themes (25%)
  ship their own `admin/admin.inc.php` settings page. `Controller\
  Admin\ThemeSubController` used to `include_once` a theme's raw
  `admin/admin.inc.php`, which fataled for the 3/35 using `global
  $template; $template->assign(...)` and wasn't confirmed working for
  the other 32/35 either. That raw-include mechanism is gone outright
  (P29.15) — see `../piwigo16-plugins/CLAUDE.md`'s own "Admin settings
  pages" entry for the replacement `SettingsPageInterface` mechanism,
  which applies identically to themes via `ThemeRegistry::
  bootForSettingsPage()`.
- **Raw DB access in maintain hooks — closed, and it turned out to be a
  non-issue, not just a solved one.** `ExtensionContext::db()` now
  exists (`PluginId|ThemeId`-generic from the start, confirmed live:
  `ThemeRegistry` really does call
  `ExtensionContextFactory::build(ThemeId::from(...))` at every one of
  its own lifecycle-hook call sites). But re-reading all 22/137 themes
  (16%) that call `pwg_query()` in `admin/maintain.inc.php` — not a
  sample, every one — found every single call is a `CONFIG_TABLE`
  read/write, already `getSetting()`/`setSetting()`/`deleteSetting()`
  territory. `modus_16.3.0.1` (cited in the old version of this note as
  "one concrete example" of a real raw-DB need) is itself just `DELETE
  FROM CONFIG_TABLE WHERE param="modus_theme"` — no theme in this
  corpus ever actually needed row-addressable custom-table access the
  way plugins' `BanIP_13.0.a`/`AdditionalPages_14.a` did.
- **Settings-delete — closed, same as plugins.** Only 1/137 themes
  (`smartpocket_16.3.0`, cited above) calls `conf_delete_param()` in its
  maintain hook — vs. 95/406 (23%) in `../piwigo16-plugins` — but
  `ExtensionContext::deleteSetting()` now covers it either way.
- **Raw DB access live in `themeconf.inc.php`**: 7/137 themes (5%) —
  smaller than plugins' 97/406, but real; check before assuming a
  theme's own `themeconf.inc.php` is DB-free. 3 of the 7
  (`hr_os_2.5.3`/`hr_os_xl_2.5.3`/`hr_glass_xl_2.4.3`) are the same
  `CONFIG_TABLE`-only shape as the maintain-hook bullet above, just
  located here instead. Of the other 4, `elegant_slick_1.0`/
  `stripped_15.h`/`stripped_responsive_15.b` all run the same real
  query shape (`SELECT ... FROM images WHERE id IN (...) ORDER BY
  FIELD(id, ...)`) — an exact match for `ExtensionContext::images()`'s
  `ImageReadFacade::findByIdsOrdered()`, already built. Only
  `gally-default_1.5.1` (a comment-id → image-id lookup) has no
  covering accessor today; no current port targets this theme, so
  descoped as speculative rather than built ahead of a real caller.
- **`pwg_mail()`, `ws_add_methods` — genuinely zero across every theme
  in this repo**, confirmed independently (not a script artifact —
  cross-checked with a separate plain `grep`, also zero). Unlike
  plugins, neither is a real concern for theme porting (and
  `ExtensionContext::mail()` now covers `pwg_mail()` regardless, should
  a future theme need it).
- **`$_SESSION` is *not* actually zero — the literal-string scan missed
  wrapper-function session access.** The static audit found zero
  literal `$_SESSION` occurrences, but that only catches the raw
  superglobal, not core's own `pwg_set_session_var()`/
  `pwg_get_session_var()` wrapper functions, which never spell out
  `$_SESSION` in the calling file. Found live during the 2026-08-14
  migration run: `Versa_0.7` and `simpleng_15.b` both call
  `pwg_set_session_var('show_metadata', true)` unconditionally at
  `themeconf.inc.php` load time — a write to the same shared,
  un-namespaced core session key. Now closed:
  `ExtensionContext::isShowMetadataEnabled()`/`setShowMetadataEnabled()`
  read/write it directly (added for `bootstrap_darkroom` itself, P61),
  alongside `coreIndexDeriv()`/`corePictureDeriv()`/
  `setCorePictureDeriv()` for the other two shared core session keys
  (`pwg_index_deriv`/`pwg_picture_deriv`) a theme might need — added for
  `modus`'s own HDPI-aware derivative-size logic. Same "check for the
  wrapper functions too" correction applies to
  `../piwigo16-plugins/CLAUDE.md`'s own `$_SESSION` count.
- **Cookies — closed.** `ExtensionContext::cookies(): ExtensionCookie`
  (namespaced `pwg_*` cookie read/write) exists now, added for `modus`'s
  own `?skin=`-adjacent capability probes.
- **`ImageStdParams`, `Paths`, current-section state — all closed.**
  `imageStdParams(): ImageStdParams` (a settings page listing real
  derivative-size choices, `modus`), `paths(): Paths` (a theme-owned
  settings file under the site's local directory, `bootstrap_darkroom`'s
  own `custom.css`), and `currentSection(): ?SectionContext` (real
  `isHomepage`/section/category/items state, `bootstrap_darkroom`'s own
  `checkIfHomepage()`/`stripBreadcrumbs()`) are all real
  `ExtensionContext` accessors now — none existed when this section was
  first written.
- **`CurrentConfig::$tagLettersColumnNumber`/`$fileExtensions` — closed.**
  Both are confirmed plain mutable public properties, not `private(set)`
  — `$context->config()->tagLettersColumnNumber = ...` and appending to
  `$fileExtensions` both work directly from `boot()`, no extra capability
  needed for either (`modus`'s per-device column count,
  `bootstrap_darkroom`'s own video-extension registration).
- **Theme/plugin translation auto-loading — closed, as designed.**
  `LangService::loadLanguageForPlugin()`/`isInstalledLocale()` are
  deleted; `ThemeRegistry::bootCurrent()` now calls
  `$this->lang->load('theme.lang', ...)` directly, and `PluginRegistry`
  implements `Core\SubscriberInterface`, subscribing to
  `Lang\Event\LoadingLang` to load each booted plugin's own
  `plugin.lang` — confirmed directly in both classes' current source,
  the asymmetric design both `modus`'s and `bootstrap_darkroom`'s own
  port-analysis docs converged on independently.
- **`GetPageAssets` theme-JS delivery — no longer a bare mechanism.**
  `Template.php`/`Renderer.php` are real, non-test production consumers
  now; a theme's own `subscribedEvents() => [GetPageAssets::class =>
  ...]` handler reaches a real page, not just a unit test.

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

**Scope boundary**: a theme with an `admin/admin.inc.php` settings page
needs `SettingsPageInterface::handleSettingsRequest()` actually
implemented, or `hasSettings: false` and the settings UI dropped
entirely — don't assume a theme port is done just because
`theme.json`/`Theme.php` exist if the legacy theme shipped its own
settings page.
