import { pwg_getPageData } from "../../../piwigo17-rewrite/themes/default/js/pageData";
import { width as elementWidth } from "../../../piwigo17-rewrite/themes/default/js/vendor/utils/dom";

// Real port of legacy's thumb.arrange.js (RVGTLine/RVGThumbs) -- the
// justified-row masonry reflow for the photo grid Theme::
// onIndexThumbnailsRendered() (item 37) lays out server-side at its own
// non-DPR-adjusted row height.
//
// Deliberately not ported: the RVTS_loaded custom-event listener (a
// documented convention from an unrelated AJAX infinite-scroll plugin,
// rv_tscroller, that modus's own theme never references -- see
// docs/PLAN.md's own P29.6 item 36 resolution) and the
// "!$.isReady"-guarded re-process (a script loaded in the footer, as
// this one always is, runs after the DOM is already ready by
// definition -- that branch is unreachable dead code in practice).

interface ThumbElement {
  img: HTMLImageElement;
  w: number;
  h: number;
}

// legacy's own $elt.data("w")/.data("h") cache: reposition() overwrites
// each <img>'s real width/height attributes on every pass, so a later
// process() call (a resize) must not re-derive sizes from those
// already-modified attributes -- it needs the *original*,
// once-measured natural size, cached per element for the page's
// lifetime.
const naturalSizeCache = new WeakMap<
  HTMLImageElement,
  { w: number; h: number }
>();

class RvgtLine {
  elements: ThumbElement[] = [];
  width = 0;
  elementsWidth = 0;
  maxHeight = 0;
  firstThumbIndex = 0;

  constructor(
    private readonly margin: number,
    private readonly rowHeight: number,
  ) {}

  add(img: HTMLImageElement, absIndex: number): void {
    if (this.elements.length === 0) {
      this.firstThumbIndex = absIndex;
    }

    let natural = naturalSizeCache.get(img);
    if (!natural) {
      const attrW = parseInt(img.getAttribute("width") ?? "", 10);
      let w: number;
      let h: number;
      if (attrW > 0) {
        w = attrW;
        h = parseInt(img.getAttribute("height") ?? "", 10) || 0;
      } else {
        w = elementWidth(img);
        h = img.offsetHeight;
      }
      if (h > this.rowHeight) {
        w = Math.round((w * this.rowHeight) / h);
        h = this.rowHeight;
      }
      natural = { w, h };
      naturalSizeCache.set(img, natural);
    }

    this.elements.push({ img, w: natural.w, h: natural.h });
    if (natural.h > this.maxHeight) {
      this.maxHeight = natural.h;
    }
    this.width += this.margin + natural.w;
    this.elementsWidth += natural.w;
  }

  clear(): void {
    this.elements = [];
    this.width = 0;
    this.elementsWidth = 0;
    this.maxHeight = 0;
  }
}

interface RvgtOptions {
  hMargin: number;
  rowHeight: number;
  resizeThreshold: number;
  resizeFactor: number;
  extraRowHeight: number;
}

class RvgThumbs {
  private readonly opts: RvgtOptions;
  private prevContainerWidth = 0;

  constructor(
    private readonly container: HTMLElement,
    hMargin: number,
    rowHeight: number,
  ) {
    container.style.textAlign = "left";

    const dpr = window.devicePixelRatio;
    this.opts =
      dpr > 1
        ? {
            hMargin,
            rowHeight: Math.round(rowHeight / dpr) + 6,
            resizeThreshold: 1.01,
            resizeFactor: 0.95,
            extraRowHeight: 6,
          }
        : {
            hMargin,
            rowHeight,
            resizeThreshold: 1.12,
            resizeFactor: 0.8,
            extraRowHeight: 0,
          };

    this.process(0);

    window.addEventListener("resize", () => {
      if (
        Math.abs(elementWidth(this.container) - this.prevContainerWidth) > 1
      ) {
        this.process(0);
      }
    });
  }

  private process(startIndex: number): void {
    const containerWidth = elementWidth(this.container);
    const maxExtraMarginPerThumb = 1;
    this.prevContainerWidth = containerWidth;

    const imgs = Array.from(
      this.container.querySelectorAll<HTMLImageElement>(
        ":scope > li > a > img",
      ),
    );
    const line = new RvgtLine(this.opts.hMargin, this.opts.rowHeight);

    for (let i = startIndex; i < imgs.length; i++) {
      const img = imgs[i];
      if (!img) {
        continue;
      }
      line.add(img, i);
      if (
        line.width >=
        containerWidth - maxExtraMarginPerThumb * line.elements.length
      ) {
        this.processLine(line, containerWidth, false);
        line.clear();
      }
    }

    if (line.elements.length > 0) {
      this.processLine(line, containerWidth, true);
    }
  }

  private processLine(
    line: RvgtLine,
    containerWidth: number,
    lastLine: boolean,
  ): void {
    const [first] = line.elements;
    if (!first) {
      return;
    }

    const rowHeight = this.effectiveRowHeight(
      line,
      containerWidth,
      lastLine,
      first.h,
    );

    let toRecover = lastLine ? 0 : line.width - containerWidth;
    let elementsWidthRemaining = line.elementsWidth;

    for (let i = 0; i < line.elements.length; i++) {
      const el = line.elements[i];
      if (!el) {
        continue;
      }
      let eltW = el.w;
      const eltH = el.h;
      let eltToRecover: number;

      if (i === line.elements.length - 1) {
        eltToRecover = toRecover;
      } else {
        eltToRecover = Math.round((toRecover * eltW) / elementsWidthRemaining);
      }
      toRecover -= eltToRecover;
      elementsWidthRemaining -= eltW;

      let finalH = eltH;
      if (eltH > rowHeight) {
        eltW = Math.round((eltW * rowHeight) / eltH);
        finalH = rowHeight;
        eltToRecover -= el.w - eltW;
        if (lastLine) {
          eltToRecover = 0;
        }
      }

      RvgThumbs.reposition(
        el.img,
        eltW,
        finalH,
        eltW - eltToRecover,
        rowHeight,
      );
    }
  }

  /** The row height a line actually renders at -- shrunk when the line overflows the container beyond opts.resizeThreshold, or capped for a short last line. */
  private effectiveRowHeight(
    line: RvgtLine,
    containerWidth: number,
    lastLine: boolean,
    firstElementHeight: number,
  ): number {
    const rowHeight = line.maxHeight ? line.maxHeight : firstElementHeight;

    if (line.width / containerWidth <= this.opts.resizeThreshold) {
      return lastLine
        ? Math.min(rowHeight, this.opts.rowHeight - this.opts.extraRowHeight)
        : rowHeight;
    }

    const ratio =
      line.elementsWidth / (line.elementsWidth + containerWidth - line.width);
    let adjustedRowHeight =
      rowHeight / (1 + (ratio - 1) * this.opts.resizeFactor);
    adjustedRowHeight = 6 * Math.round(adjustedRowHeight / 6);
    if (adjustedRowHeight < rowHeight / ratio) {
      adjustedRowHeight = Math.ceil(rowHeight / ratio);
      const missing =
        this.opts.rowHeight - this.opts.extraRowHeight - adjustedRowHeight;
      if (missing > 0 && missing < 6) {
        adjustedRowHeight += missing;
      }
    }

    return adjustedRowHeight < rowHeight ? adjustedRowHeight : rowHeight;
  }

  private static reposition(
    img: HTMLImageElement,
    imgW: number,
    imgH: number,
    liW: number,
    liH: number,
  ): void {
    // Real DOM writes, not css()/attr() helpers -- legacy's own comment:
    // "JQuery .attr and .css functions add too much overhead", already
    // true of its own reposition() before this port.
    img.setAttribute("width", String(imgW));
    img.setAttribute("height", String(imgH));

    const a = img.parentElement;
    if (a instanceof HTMLElement) {
      a.style.left = `${Math.round((liW - imgW) / 2)}px`;
      a.style.top = `${Math.round((liH - imgH) / 2)}px`;

      const li = a.parentElement;
      if (li instanceof HTMLElement) {
        li.style.width = `${liW}px`;
        li.style.height = `${liH}px`;
      }
    }
  }
}

const thumbsContainer = document.getElementById("thumbnails");
if (thumbsContainer) {
  new RvgThumbs(
    thumbsContainer,
    pwg_getPageData<number>("modus_thumb_grid_h_margin"),
    pwg_getPageData<number>("modus_thumb_grid_row_height"),
  );
}
