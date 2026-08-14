# expo (17.0.0)

Port of the legacy `expo-1.0.1` Piwigo theme
(`../piwigo16-themes/expo-1.0.1/`) onto `piwigo17-rewrite-sql`'s
`Piwigo\PluginConfig\ExtensionInterface` contract.

"Exposition" by tosca — a dark background, groove picture frames, and
a stylish font (Papyrus / Comic Sans MS fallback) to enhance your
pictures. Homepage: https://piwigo.org/ext/extension_view.php?eid=404

## What this theme does

`expo` is a pure CSS override on top of the bundled `default` parent
theme (`"parent": "default"` in `theme.json`) — it changes colors,
borders, fonts and a couple of paddings, nothing structural.

The legacy `themeconf.inc.php` declares only:

```php
$themeconf = array(
  'name' => 'expo',
  'parent' => 'default',
);
```

No `add_event_handler()` call, no `local_head` fragment, and no
`admin/maintain.inc.php` exists in the legacy directory — so there are
no hooks to translate and no lifecycle behavior to port. `src/Theme.php`
implements `ExtensionInterface` with an empty `subscribedEvents()` and
five no-op lifecycle methods, which is a faithful port of "does
nothing beyond CSS," not a stub left unfinished.

## Files

- `theme.json` — manifest (`id: "expo"`, `parent: "default"`).
- `src/Theme.php` — minimal `ExtensionInterface` implementation.
- `theme.css` — the theme's CSS override, copied unchanged from
  `expo-1.0.1/theme.css`.

`expo-1.0.1/screenshot.png` (a PEM-catalog preview thumbnail, not
referenced by `theme.css` or any template) and `expo-1.0.1/index.php`
(legacy directory-listing-guard boilerplate with no function under
this fork's router) were intentionally not carried over — neither is
an asset the theme actually uses at runtime. `expo-1.0.1/` has no
`pem_metadata.txt` to copy.

## Not yet done

Not verified end-to-end against a live `piwigo17-rewrite-sql` instance.
