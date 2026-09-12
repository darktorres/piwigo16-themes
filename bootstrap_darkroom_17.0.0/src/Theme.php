<?php

declare(strict_types=1);

namespace Piwigo\Theme\BootstrapDarkroom;

use Closure;
use Override;
use Piwigo\Metadata\Event\FormatExifData;
use Piwigo\PluginConfig\ExtensionContext;
use Piwigo\PluginConfig\ExtensionInterface;

/**
 * `ExtensionInterface` implementation for the `bootstrap_darkroom` theme
 * port (piwigo17-rewrite's P61).
 *
 * Real legacy `include/themecontroller.php` hooks NOT ported here, with
 * the reasons confirmed by reading the real legacy source directly, not
 * the port analysis's own summary of it:
 * - `hideMenus()` (`blockmanager_apply`) is gated on
 *   `comments_type === 'disqus'`/`comments_disqus_shortname` -- neither
 *   exists anywhere in this fork (no Disqus integration at all), so the
 *   condition can never be true. `Menu\MenubarRenderer.php`'s own
 *   `activateComments` check already omits the Comments menu link
 *   entirely when comments are disabled -- a strictly more general,
 *   already-correct mechanism with no per-theme override needed.
 * - `checkIfHomepage()`/`stripBreadcrumbs()` need no event subscription
 *   at all -- see `ExtensionContext::currentSection()`'s own docblock
 *   (P61-A). Both become plain reads from wherever darkroom's own
 *   View/template code needs them.
 * - `assignConfig()` only ever read per-skin config knobs
 *   (`bootstrap_darkroom_navbar_*`) that don't exist in this port's
 *   one-fixed-palette design (§1 of the port analysis).
 * - `setInitValues()` only ever assigned legacy JS-loading/plugin-flag
 *   bookkeeping (`bootstrap_darkroom_core_js_in_header`,
 *   `loaded_plugins`) fully superseded by `Asset\AssetContribution`/
 *   `PageAssets` and the deliberately-out-of-scope third-party-plugin
 *   template family (§5.10) respectively.
 * - `showUpgradeWarning()` is a one-time migration off pre-2018
 *   theme-selector values with no reachable path on a fresh port.
 * - `registerPictureTemplates()`/`returnPageStart()`/
 *   `getAllThumbnailsInCategory()` are real but belong to later phases
 *   (6/7), not this manifest/skeleton phase.
 */
final class Theme implements ExtensionInterface
{
    private ?ExtensionContext $context = null;

    /**
     * Real legacy `themeconf.inc.php` boot-time video-extension
     * registration: `$conf['file_ext'] = array_merge($conf['file_ext'],
     * $video_ext, array_map('strtoupper', $video_ext));` with
     * `$video_ext = ['mp4', 'm4v']`.
     */
    #[Override]
    public function boot(ExtensionContext $context): void
    {
        $this->context = $context;

        $videoExtensions = ['mp4', 'm4v'];
        $config = $context->config();
        $config->fileExtensions = [
            ...$config->fileExtensions,
            ...$videoExtensions,
            ...array_map(strtoupper(...), $videoExtensions),
        ];
    }

    #[Override]
    public function install(): void {}

    #[Override]
    public function activate(): void {}

    #[Override]
    public function deactivate(): void {}

    #[Override]
    public function uninstall(): void {}

    #[Override]
    public function update(string $oldVersion, string $newVersion): void {}

    /**
     * @return array<class-string, Closure|list<Closure>>
     */
    #[Override]
    public function subscribedEvents(): array
    {
        return [
            FormatExifData::class => $this->onFormatExifData(...),
        ];
    }

    /**
     * Real legacy `exifReplacements()` port: a configurable table of
     * per-EXIF-tag string replacements. Safe to register from this
     * skeleton phase onward, ahead of Phase 3's real settings page --
     * `ExtensionContext::getSetting()`'s own `$default` param makes an
     * unset setting a true no-op (`$replacements` empty, loop never
     * runs), not a placeholder needing a later rewrite.
     */
    public function onFormatExifData(FormatExifData $event): FormatExifData
    {
        if ($event->exif === null) {
            return $event;
        }

        $replacements = $this->requireContext()
            ->getSetting('bootstrap_darkroom_ps_exif_replacements', []);
        if (! is_array($replacements)) {
            return $event;
        }

        $exif = $event->exif;
        foreach ($replacements as $tag => $replacement) {
            if (! is_string($tag) || ! is_array($replacement) || ! array_key_exists($tag, $exif) || ! is_string($exif[$tag])) {
                continue;
            }
            if (! isset($replacement[0], $replacement[1]) || ! is_string($replacement[0]) || ! is_string($replacement[1])) {
                continue;
            }
            $exif[$tag] = str_replace($replacement[0], $replacement[1], $exif[$tag]);
        }
        $event->exif = $exif;

        return $event;
    }

    private function requireContext(): ExtensionContext
    {
        $context = $this->context;
        assert($context !== null, 'Theme::boot() must run before this method -- every real caller (ThemeRegistry) guarantees this.');

        return $context;
    }
}
