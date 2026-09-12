<?php

declare(strict_types=1);

namespace Piwigo\Theme\BootstrapDarkroom;

use Piwigo\Core\View;
use Piwigo\Template\Latte\Attribute\Template;

/**
 * `about.latte`'s own typed view -- static content, no real props
 * (legacy's own `admin/template/about.tpl` is entirely static too, no
 * `$theme_config` reads at all).
 */
#[Template('themes/bootstrap_darkroom/template/about.latte')]
final readonly class BootstrapDarkroomAboutView implements View {}
