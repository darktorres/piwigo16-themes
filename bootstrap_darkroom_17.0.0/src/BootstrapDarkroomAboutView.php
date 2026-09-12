<?php

declare(strict_types=1);

namespace Piwigo\Theme\BootstrapDarkroom;

use Piwigo\Core\View;
use Piwigo\Template\Latte\Attribute\Template;

/**
 * `darkroom_about.latte`'s own typed view -- static content, no real
 * props (legacy's own `admin/template/about.tpl` is entirely static
 * too, no `$theme_config` reads at all).
 *
 * Filename is theme-namespaced, not a bare `about.latte` -- a real,
 * P61 Phase 5 self-caught bug: `Piwigo\Controller\Projection\AboutView`
 * (core's own public "About" page) resolves its own `#[Template('about.latte')]`
 * bare name through `TemplateLocator`'s theme-chain walk, child-first --
 * a plain `themes/bootstrap_darkroom/template/about.latte` would have
 * shadowed that real page for every visitor once this theme is active,
 * not just this admin settings tab. `modus`'s own settings page
 * (`modus_admin.latte`) already established this exact naming
 * convention; this class just hadn't followed it yet.
 */
#[Template('themes/bootstrap_darkroom/template/darkroom_about.latte')]
final readonly class BootstrapDarkroomAboutView implements View {}
