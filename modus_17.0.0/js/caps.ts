import { pwg_getPageData } from "../../../piwigo17-rewrite/themes/default/js/pageData";

// Real port of legacy's modus_on_end_index() -- a one-shot device-
// capability probe (DPR x viewport width x viewport height) the *next*
// request's Theme::boot() promotes into the session, which
// onGetIndexDerivativeParams() (index thumbnail HDPI selection) and the
// category-listing crop math both read. Namespaced (pwg_ext_modus_caps),
// unlike legacy's own bare `caps` cookie -- this is entirely modus's own
// concept, no core cookie contract to interop with.
//
// modus_caps_needed is false once the session already has a value (set
// server-side, Theme::onGetPageAssets()) -- matches legacy's own
// `!pwg_get_session_var('caps')` gate, so this never rewrites the cookie
// on every single page load once it's known.
if (pwg_getPageData<boolean>("modus_caps_needed")) {
  const cookiePath = pwg_getPageData<string>("modus_caps_cookie_path");
  try {
    const dpr = window.devicePixelRatio || 1;
    document.cookie = `pwg_ext_modus_caps=${dpr}x${document.documentElement.clientWidth}x${document.documentElement.clientHeight};path=${cookiePath}`;
  } catch {
    document.cookie = `pwg_ext_modus_caps=1x1x1;path=${cookiePath}`;
  }
}
