// P61 Phase 7-C: real port of legacy `theme.js`'s own `#btn-grid`/
// `#btn-list` click handlers (`getAllThumbnailsInCategory` context --
// `index.tpl`'s real grid/list view toggle). Legacy wrote a bare `view`
// cookie via the (now-dropped) jQuery cookie plugin and rebuilt every
// Bootstrap card's own DOM classes by hand
// (`card-img-top`/`card-img-left`, `.col-outer`); this port needs only
// one class toggle on `#content` (`is-list-view`) since the CSS Grid
// layout (`theme.css`) already reads that ancestor class directly --
// no per-thumbnail DOM rewriting at all. The cookie itself is
// namespaced per this port's own `ExtensionCookie` convention
// (`pwg_ext_bootstrap_darkroom_view`, matching `modus`'s own real
// `pwg_ext_modus_caps` naming), written directly via `document.cookie`
// using the real cookie path `Theme::onGetPageAssets()` exposes
// (`darkroom_view_cookie_path`) -- the same real pattern `modus`'s own
// `caps.ts`/`photo-autosize.ts` already use for a theme-written cookie
// the server also needs to read back.
//
// No-ops entirely when `#btn-grid`/`#btn-list` aren't present (every
// page but `index.latte`) -- contributed unconditionally, same
// established "no per-View asset hook reachable" compromise `modus`'s
// own `caps.ts`/`modus-async.ts` already accept.
import { pwg_getPageData } from "../../../piwigo17-rewrite/themes/default/js/pageData";

const COOKIE_NAME = "pwg_ext_bootstrap_darkroom_view";

function setViewMode(mode: "grid" | "list"): void {
  const content = document.querySelector<HTMLElement>("#content.darkroom-content");
  content?.classList.toggle("is-list-view", mode === "list");

  document.querySelector("#btn-grid")?.classList.toggle("is-active", mode === "grid");
  document.querySelector("#btn-list")?.classList.toggle("is-active", mode === "list");

  const cookiePath = pwg_getPageData<string>("darkroom_view_cookie_path");
  document.cookie = `${COOKIE_NAME}=${mode};path=${cookiePath}`;
}

document.querySelector("#btn-grid")?.addEventListener("click", () => {
  setViewMode("grid");
});
document.querySelector("#btn-list")?.addEventListener("click", () => {
  setViewMode("list");
});
