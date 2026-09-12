import { setDerivativeSwitchOverride } from "../../../piwigo17-rewrite/themes/default/js/picture";
import { pwg_getPageData } from "../../../piwigo17-rewrite/themes/default/js/pageData";
import {
  css,
  hide,
  offset,
  show,
  width,
  height,
} from "../../../piwigo17-rewrite/themes/default/js/vendor/utils/dom";

// Real port of legacy's photo.autosize.js -- RVAS ("responsive viewport
// auto-size"): picks the best-fitting derivative for the visitor's real
// viewport size/DPR instead of the fixed size Theme::onRenderElementContent()
// (picture_content_asize.latte) rendered from the phavsz cookie's last known
// value. Real data (rvas_derivatives/rvas_cookie_path/rvas_pending) comes off
// ModusPictureContentAsizeView::exposedPageData(), the page-data replacement
// for legacy's own inline {footer_script}RVAS = {...}{/footer_script}.

interface RvasDerivative {
  w: number;
  h: number;
  url: string;
  type: string;
}

interface AvailableSize {
  w: number;
  h: number;
  dpr: number;
  zoom: number;
}

const derivatives = pwg_getPageData<RvasDerivative[]>("rvas_derivatives");
const cookiePath = pwg_getPageData<string>("rvas_cookie_path");
const rvasPending = pwg_getPageData<boolean>("rvas_pending");

// legacy's own RVAS.disable -- set once changeImgSrc()'s override runs (a
// manual "Photo sizes" switcher pick), so a resize before that image finishes
// loading doesn't fight the visitor's own explicit choice.
let disableAutoResize = false;

// legacy's own $img.data("natural-w") -- avoids re-swapping src/usemap on
// every resize once a large-enough derivative is already loaded.
const naturalWidthCache = new WeakMap<HTMLImageElement, number>();

function getAvailableSize(): AvailableSize {
  const theImage = document.getElementById("theImage");
  const w = theImage instanceof HTMLElement ? width(theImage) : 0;

  let zoom = 1;
  let docHeight = window.innerHeight;
  if (
    document.documentElement.clientWidth > window.innerWidth &&
    window.innerWidth
  ) {
    zoom = document.documentElement.clientWidth / window.innerWidth;
  }
  docHeight = Math.floor(docHeight * zoom);

  const top = theImage instanceof HTMLElement ? offset(theImage).top : 0;
  const availableHeight = docHeight - Math.ceil(top);

  const dpr =
    window.devicePixelRatio && window.devicePixelRatio > 1
      ? window.devicePixelRatio
      : 1;
  const availableWidth = Math.floor(w * dpr);
  const scaledHeight = Math.floor(availableHeight * dpr);

  document.cookie = `pwg_ext_modus_phavsz=${availableWidth}x${scaledHeight}x${dpr};path=${cookiePath}`;

  return { w: availableWidth, h: scaledHeight, dpr, zoom };
}

function getScaledSize(
  d: RvasDerivative,
  available: AvailableSize,
): { w: number; h: number } {
  const ratioW = d.w / available.w;
  const ratioH = d.h / available.h;

  if (ratioW > 1 || ratioH > 1) {
    if (ratioW > ratioH) {
      return {
        w: available.w / available.dpr,
        h: Math.floor(d.h / ratioW / available.dpr),
      };
    }
    return {
      w: Math.floor(d.w / ratioH / available.dpr),
      h: available.h / available.dpr,
    };
  }

  return {
    w: Math.round(d.w / available.dpr),
    h: Math.round(d.h / available.dpr),
  };
}

function onMainImageLoad(): void {
  const theMainImage =
    document.querySelector<HTMLImageElement>("#theMainImage");
  if (!theMainImage) {
    return;
  }
  const attrW = theMainImage.getAttribute("width");
  const attrH = theMainImage.getAttribute("height");
  css(theMainImage, {
    width: attrW ?? "auto",
    height: attrH ?? "auto",
  });
  hide(document.querySelectorAll(".img-loader-derivatives"));
  show(theMainImage);
}

function chooseBestDerivative(
  available: AvailableSize,
): RvasDerivative | undefined {
  let best: RvasDerivative | undefined;
  for (const d of derivatives) {
    if (
      d.w > available.w * available.zoom ||
      d.h > available.h * available.zoom
    ) {
      if (available.dpr > 1 || best === undefined) {
        best = d;
      }
      break;
    }
    best = d;
  }
  return best;
}

/** null means "no change needed, bail out of chooseDerivative entirely" -- matches legacy's own bare `return;` at this point. */
function tryApplyDprDerivative(
  theMainImage: HTMLImageElement,
  best: RvasDerivative,
  available: AvailableSize,
  relaxed: boolean,
): { changed: boolean } | null {
  const rescaled = getScaledSize(best, available);
  if (theMainImage.hasAttribute("width") && available.zoom === 1) {
    const changeRatio = rescaled.h / height(theMainImage);
    const limit = relaxed ? 1.25 : 1.15;
    if (
      (changeRatio >= 1 && changeRatio < limit) ||
      (changeRatio < 1 &&
        changeRatio > 1 / limit &&
        width(theMainImage) < available.w / available.dpr)
    ) {
      return null;
    }
  }

  const naturalW = naturalWidthCache.get(theMainImage);
  if (naturalW === undefined || naturalW < best.w) {
    theMainImage.width = rescaled.w;
    theMainImage.height = rescaled.h;
    theMainImage.src = best.url.replace(/&amp;/g, "&");
    theMainImage.removeAttribute("usemap");
    naturalWidthCache.set(theMainImage, best.w);
    return { changed: true };
  }
  theMainImage.width = rescaled.w;
  theMainImage.height = rescaled.h;
  return { changed: false };
}

/** Same null convention as {@link tryApplyDprDerivative}. */
function tryApplyStandardDerivative(
  theMainImage: HTMLImageElement,
  best: RvasDerivative,
  available: AvailableSize,
  relaxed: boolean,
): { changed: boolean } | null {
  if (theMainImage.hasAttribute("width")) {
    const changeRatio = best.h / height(theMainImage);
    const limit = relaxed ? 2 : 1.15;
    if (
      (changeRatio >= 1 && changeRatio < limit) ||
      (changeRatio < 1 &&
        changeRatio > 1 / limit &&
        width(theMainImage) < available.w)
    ) {
      return null;
    }
  }
  theMainImage.width = best.w;
  theMainImage.height = best.h;
  theMainImage.src = best.url.replace(/&amp;/g, "&");
  theMainImage.useMap = "#map" + best.type;
  return { changed: true };
}

function updateSwitcherVisibility(type: string): void {
  css(
    document.querySelectorAll("#derivativeSwitchBox .switchCheck"),
    "visibility",
    "hidden",
  );
  const checkedEl = document.getElementById("derivativeChecked" + type);
  if (checkedEl) {
    css(checkedEl, "visibility", "visible");
  }
}

function chooseDerivative(relaxed: boolean): void {
  const theMainImage =
    document.querySelector<HTMLImageElement>("#theMainImage");
  const available = getAvailableSize();
  const best = chooseBestDerivative(available);

  if (best !== undefined && theMainImage) {
    const result =
      available.dpr > 1
        ? tryApplyDprDerivative(theMainImage, best, available, relaxed)
        : tryApplyStandardDerivative(theMainImage, best, available, relaxed);

    if (result === null) {
      return;
    }
    if (result.changed) {
      updateSwitcherVisibility(best.type);
    }
  }

  if (theMainImage) {
    theMainImage.removeEventListener("load", onMainImageLoad);
    theMainImage.addEventListener("load", onMainImageLoad);
  }
}

// Real legacy changeImgSrc() override (picture.ts's Phase 1.7 hook):
// reimplements that module-private function's own body (cookie write +
// switcher visual state -- this override cannot call it directly) before
// applying the DPR-aware rescale on top, exactly like legacy delegating to
// its own saved RVAS.changeImgSrcOrig.
setDerivativeSwitchOverride((url, typeSave, typeMap) => {
  disableAutoResize = true;

  const theMainImage =
    document.querySelector<HTMLImageElement>("#theMainImage");
  if (theMainImage) {
    hide(theMainImage);
  }
  show(document.querySelectorAll(".img-loader-derivatives"));

  if (theMainImage) {
    theMainImage.removeAttribute("width");
    theMainImage.removeAttribute("height");
    theMainImage.src = url;
    theMainImage.useMap = "#map" + typeMap;
  }
  css(
    document.querySelectorAll("#derivativeSwitchBox .switchCheck"),
    "visibility",
    "hidden",
  );
  const checkedEl = document.getElementById("derivativeChecked" + typeMap);
  if (checkedEl) {
    css(checkedEl, "visibility", "visible");
  }
  document.cookie = `picture_deriv=${typeSave};path=${pwg_getPageData<string>("cookie_path")}`;

  const dpr = window.devicePixelRatio || 1;
  if (dpr === 1) {
    hide(document.querySelectorAll(".img-loader-derivatives"));
    if (theMainImage) {
      show(theMainImage);
    }
    return;
  }

  const currentDerivative = derivatives.find((d) => d.type === typeMap);
  if (currentDerivative === undefined || !theMainImage) {
    return;
  }
  theMainImage.width = Math.floor(currentDerivative.w / dpr);
  theMainImage.height = Math.floor(currentDerivative.h / dpr);
});

window.addEventListener("resize", () => {
  const w = document.body.clientWidth;
  if (!window.location.search.includes("slideshow")) {
    if (w < 1262) {
      document.documentElement.classList.remove("wide");
    } else {
      document.documentElement.classList.add("wide");
    }
  }

  if (disableAutoResize) {
    getAvailableSize();
  } else {
    chooseDerivative(false);
  }
});

// legacy's own click-to-navigate zones on the main image: left 30%/right 30%
// go to prev/next, the middle top half goes up to the thumbnail grid --
// only when the image has no <map> (usemap means the <area> coordinates
// already own click handling).
document.addEventListener("click", (event) => {
  const theMainImage =
    document.querySelector<HTMLImageElement>("#theMainImage");
  if (
    !theMainImage ||
    theMainImage.hasAttribute("usemap") ||
    event.target !== theMainImage
  ) {
    return;
  }

  const box = theMainImage.getBoundingClientRect();
  const pct = (event.clientX - box.left) / theMainImage.clientWidth;
  const clientY = event.clientY - box.top;

  if (pct < 0.3) {
    const linkPrev = document.getElementById("linkPrev");
    if (linkPrev instanceof HTMLAnchorElement && clientY > 15) {
      window.location.href = linkPrev.href;
    }
  } else if (pct > 0.7) {
    const linkNext = document.getElementById("linkNext");
    if (linkNext instanceof HTMLAnchorElement && clientY > 15) {
      window.location.href = linkNext.href;
    }
  } else if (clientY / theMainImage.clientHeight < 0.5 && clientY > 15) {
    const upLink = document.querySelector(".pwg-icon-arrow-n")?.closest("a");
    if (upLink) {
      window.location.href = upLink.href;
    }
  }
});

if (rvasPending) {
  chooseDerivative(false);
} else {
  chooseDerivative(true);
}
