<?php

declare(strict_types=1);

namespace Piwigo\Theme\Modus;

use Override;
use Piwigo\Asset\AssetContribution;
use Piwigo\Asset\HasPageAssets;
use Piwigo\Asset\LoadMode;
use Piwigo\Controller\Projection\PictureElement;
use Piwigo\Core\ExposesPageData;
use Piwigo\Core\View;
use Piwigo\Image\DerivativeImage;
use Piwigo\Template\Latte\Attribute\Template;

/**
 * `picture_content_asize.latte`'s own typed view -- modus's real
 * replacement for core's `PictureContentView`, constructed by
 * {@see Theme::onRenderElementContent()}. Real legacy
 * `picture_content_asize.tpl`/`themeconf.inc.php`'s `modus_picture_content()`
 * (P29.6 Phase 6, item 31): the retina-aware "RVAS" (responsive viewport
 * auto-size) bootstrap that `photo-autosize.ts` (Phase 7, item 35) reads
 * off {@see exposedPageData()} to pick the best-fitting derivative for the
 * visitor's actual viewport/DPR, instead of the fixed size core's own
 * cookie-only `picture_deriv` selection renders.
 *
 * `$uniqueDerivatives` serves two purposes at once, exactly like legacy's
 * own single `$current.unique_derivatives`: the `<map>` `<area>` coordinates
 * below (identical math to `PictureContentView`'s own) and the `RVAS.
 * derivatives` list `photo-autosize.ts` picks from -- both need "every
 * real, distinct, definable-type derivative except square/thumb", not the
 * narrower "Photo sizes" switcher set (`PictureContentView::$sizeOptions`,
 * only populated when `picture_sizes_icon` is on).
 */
#[Template('picture_content_asize.latte')]
final readonly class ModusPictureContentAsizeView implements View, HasPageAssets, ExposesPageData
{
    /**
     * @param array<string, DerivativeImage> $uniqueDerivatives keyed by
     *    IMG_* type, every real distinct derivative except square/thumb
     */
    public function __construct(
        public string $altImg,
        public string $cookiePath,
        public ?int $pdfViewerFilesizeThreshold,
        public PictureElement $current,
        public DerivativeImage $selectedDerivative,
        public array $uniqueDerivatives,
        public bool $rvasPending,
        public string $rootUrl,
        public string $iconDir,
    ) {}

    /**
     * @return list<AssetContribution>
     */
    #[Override]
    public function pageAssets(): array
    {
        return [
            AssetContribution::script(
                'modus-photo-autosize',
                'themes/modus/dist/photo-autosize.js',
                loadMode: LoadMode::Footer,
                version: '17.0.0',
            ),
        ];
    }

    /**
     * @return array<string, string|int|float|bool|null|array<mixed>>
     */
    #[Override]
    public function exposedPageData(): array
    {
        $derivatives = [];
        foreach ($this->uniqueDerivatives as $type => $derivative) {
            $size = $derivative->getSize();
            if ($size === null) {
                continue;
            }
            $derivatives[] = [
                'w' => $size->width,
                'h' => $size->height,
                'url' => $derivative->getUrl(),
                'type' => $type,
            ];
        }

        $data = [
            'rvas_derivatives' => $derivatives,
            'rvas_cookie_path' => $this->cookiePath,
            'rvas_pending' => $this->rvasPending,
        ];

        if (! $this->selectedDerivative->isCached()) {
            $data['error_icon'] = $this->rootUrl . $this->iconDir . '/errors_small.png';
        }

        return $data;
    }

    /**
     * @return list<string>
     */
    #[Override]
    public function exposedStrings(): array
    {
        return [];
    }
}
