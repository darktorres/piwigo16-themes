// P61 Phase 7-B: real click-to-open PhotoSwipe wiring for the picture
// page's own thumbnail carousel (`picture_carousel.latte`) -- the theme-
// specific integration logic `themes/default/js/vendor/widgets/
// photoswipe.ts`'s own docblock deliberately leaves out of the shared
// engine: multi-resolution-by-viewport image switching, inline video
// playback, and reading this theme's own settings (`thumbnailLinkTo`/
// `photoswipeEnabled`) off the carousel container's `data-*` attributes.
//
// Real legacy `_photoswipe_js.tpl`'s own `getItems()` reads the exact
// same per-size `data-src-*`/`data-size-*` shape from each carousel
// `<a>` -- ported here as `pickVariant()`, using the same real
// `1335`-device-pixel viewport threshold legacy's own `beforeResize`
// listener used to choose between "large" and "xlarge". Unlike legacy,
// this is decided ONCE at gallery-open time, not re-evaluated on window
// resize: the shared engine has no `invalidateCurrItems()`-equivalent
// to swap a slide's `src` after it starts loading, and most viewers
// never resize mid-session -- a real, documented, honest simplification
// rather than extending the shared engine's own surface for this port's
// sake alone.
//
// Autoplay and in-lightbox share buttons need NO bespoke logic here at
// all -- `photoswipe.ts` already implements both internally, driven
// purely by `PhotoSwipeOptions.autoplayIntervalMs`/`shareButtons`. Share
// button URLs are read directly off this page's own already-rendered
// `.darkroom-share-buttons` anchors (`Theme::onGetPageAssets()`'s real,
// already-absolute picture/large-image URLs, P61 Phase 6-C) rather than
// re-threading the same settings through a second data channel.
import { escapeHtml } from "../../../piwigo17-rewrite/themes/default/js/vendor/utils/dom";
import {
  photoswipe,
  type PhotoSwipeItem,
  type ShareButton,
} from "../../../piwigo17-rewrite/themes/default/js/vendor/widgets/photoswipe";

const XLARGE_VIEWPORT_THRESHOLD = 1335;
const MOBILE_MAX_WIDTH = 767;

interface DarkroomItemMeta {
  isVideo: boolean;
  videoUrl?: string;
  videoWidth?: number;
  videoHeight?: number;
}

let itemsMeta: DarkroomItemMeta[] = [];
let videoOverlay: HTMLDivElement | null = null;

function numberAttr(el: HTMLElement, name: string): number | undefined {
  const raw = el.getAttribute(name);
  if (raw === null || raw === "") {
    return undefined;
  }
  const value = Number(raw);
  return Number.isFinite(value) ? value : undefined;
}

interface Variant {
  src: string;
  w: number;
  h: number;
}

function pickVariant(el: HTMLElement): Variant | undefined {
  const useXlarge = window.innerWidth * window.devicePixelRatio >= XLARGE_VIEWPORT_THRESHOLD;
  const bySize = (prefix: string): Variant | undefined => {
    const src = el.getAttribute(`data-${prefix}-url`);
    if (src === null) {
      return undefined;
    }
    return { src, w: numberAttr(el, `data-${prefix}-w`) ?? 0, h: numberAttr(el, `data-${prefix}-h`) ?? 0 };
  };

  if (useXlarge) {
    return bySize("xlarge") ?? bySize("large") ?? bySize("medium");
  }
  return bySize("large") ?? bySize("xlarge") ?? bySize("medium");
}

function buildTitle(el: HTMLElement): string {
  const name = el.getAttribute("data-name") ?? "";
  const description = el.getAttribute("data-description") ?? "";
  const heading = `<div>${escapeHtml(name)}</div>`;
  return description === "" ? heading : `${heading}<ul><li>${escapeHtml(description)}</li></ul>`;
}

function buildGalleryItems(elements: HTMLElement[]): PhotoSwipeItem[] {
  const meta: DarkroomItemMeta[] = [];
  const items: PhotoSwipeItem[] = [];
  for (const el of elements) {
    // eslint-disable-next-line @typescript-eslint/no-non-null-assertion -- only elements pickVariant() already approved are ever registered.
    const variant = pickVariant(el)!;
    items.push({ src: variant.src, w: variant.w, h: variant.h, title: buildTitle(el) });
    const videoUrl = el.getAttribute("data-video-url");
    const videoWidth = numberAttr(el, "data-video-w");
    const videoHeight = numberAttr(el, "data-video-h");
    meta.push({
      isVideo: videoUrl !== null,
      ...(videoUrl !== null ? { videoUrl } : {}),
      ...(videoWidth !== undefined ? { videoWidth } : {}),
      ...(videoHeight !== undefined ? { videoHeight } : {}),
    });
  }
  itemsMeta = meta;
  return items;
}

function clearVideoOverlay(): void {
  videoOverlay?.remove();
  videoOverlay = null;
}

function onGalleryChange(index: number): void {
  clearVideoOverlay();
  const meta = itemsMeta[index];
  if (meta === undefined || !meta.isVideo || meta.videoUrl === undefined) {
    return;
  }
  const scrollWrap = document.querySelector<HTMLElement>(".pswp__scroll-wrap");
  if (scrollWrap === null) {
    return;
  }
  const overlay = document.createElement("div");
  overlay.className = "darkroom-pswp-video";
  const video = document.createElement("video");
  video.src = meta.videoUrl;
  video.controls = true;
  video.autoplay = true;
  overlay.append(video);
  scrollWrap.append(overlay);
  videoOverlay = overlay;
}

function buildShareButtons(): ShareButton[] {
  const links = document.querySelectorAll<HTMLAnchorElement>(".darkroom-share-buttons a");
  return Array.from(links).map((link, index) => ({
    id: `darkroom-${String(index)}`,
    label: link.textContent?.trim() ?? link.title,
    // Already a real, absolute, fixed-for-this-session URL (Theme::onGetPageAssets(),
    // P61 Phase 6-C) -- no {{url}}/{{image_url}} placeholder needed, and
    // photoswipe.ts's own .replace() calls are harmless no-ops without one.
    url: link.href,
  }));
}

function initGallery(): void {
  const container = document.querySelector<HTMLElement>(".darkroom-carousel");
  if (container === null || container.getAttribute("data-photoswipe-enabled") !== "1") {
    return;
  }
  const thumbnailLinkTo = container.getAttribute("data-thumbnail-link-to") ?? "picture";
  if (thumbnailLinkTo === "picture") {
    return;
  }
  const isMobile = window.matchMedia(`(max-width: ${String(MOBILE_MAX_WIDTH)}px)`).matches;
  if (thumbnailLinkTo === "photoswipe_mobile_only" && !isMobile) {
    return;
  }

  const allItems = Array.from(container.querySelectorAll<HTMLAnchorElement>(".darkroom-carousel-item"));
  const eligible = allItems.filter((el) => pickVariant(el) !== undefined);
  if (eligible.length === 0) {
    return;
  }

  const autoplayIntervalMs = numberAttr(container, "data-photoswipe-interval-ms");
  const shareButtons = buildShareButtons();

  photoswipe(eligible, {
    rel: "darkroom-carousel",
    getItems: () => buildGalleryItems(eligible),
    getThumbBounds: (index) => eligible[index]?.getBoundingClientRect(),
    ...(shareButtons.length > 0 ? { shareButtons } : {}),
    ...(autoplayIntervalMs !== undefined ? { autoplayIntervalMs } : {}),
    onChange: onGalleryChange,
    onClose: clearVideoOverlay,
  });
}

initGallery();
