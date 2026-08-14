# Piwigo StrippedCuiseBloc

Port of `stripped_cuise_bloc_1.0.1` onto `piwigo17-rewrite-sql`'s
`Piwigo\PluginConfig\ExtensionInterface`.

* Internal name: `stripped_cuise_bloc` (directory name in `themes/`)
* Theme page: https://piwigo.org/ext/extension_view.php?eid=652
* Sub-theme of `stripped_black_bloc` -- both `stripped` and
  `stripped_black_bloc` must also be installed, same requirement the
  original extension listing states. Neither is ported to
  piwigo17-rewrite-sql yet, so `theme.json`'s `parent` link currently
  degrades to a no-op rather than a real inheritance chain (confirmed
  against `ThemeRegistry::resolveParentChain()` and
  `Template::setTheme()`, both designed to tolerate a missing ancestor
  without erroring).

## What changed from the legacy source

`themeconf.inc.php` declares no `add_event_handler()` calls, and the
zip ships no `admin/maintain.inc.php`, so `src/Theme.php`'s 5
`ExtensionInterface` lifecycle hooks are genuine no-ops -- there was
nothing to translate.

The one real translation: legacy `local_head.tpl` existed only to
`{php}`-echo a `<link>` to a dynamically generated `theme.css.php` --
itself just static CSS wrapped in PHP (every value it printed was a
hardcoded literal, never a setting/DB/session read). Its computed
output is reproduced here directly as a real, static `theme.css`,
which this fork's own `header.latte` already auto-loads for every
theme in the chain, so `local_head.tpl`'s job is already done and it
is not carried over.

Two pre-existing bugs in the original `theme.css.php` are preserved
as-is in the compiled `theme.css`, not fixed:

* A missing `echo` (`border:1px solid <?php $border_color ; ?>;`)
  printed an empty value, not the color.
* `icon/1x1transp.gif` and `icon/map_s.png` are referenced by the CSS
  but were never actually shipped in this theme's own `icon/`
  directory (only `recent.png` is), in the original zip too.
