import {
  cssValue,
  css,
  find,
  isVisible,
  on,
  outerHeight,
  position,
} from "../../../piwigo17-rewrite/themes/default/js/vendor/utils/dom";

// Real port of the legacy menuh.js (2 handlers): the mobile #menuSwitcher
// toggle for the whole horizontal #menubar, and the per-<dt> dropdown
// toggle used only when the menu has been switched to its narrow, vertical
// layout (menuh.css.tpl's max-width:640px breakpoint sets #menubar DT's
// display to block; on the wide/horizontal layout DD already opens via
// pure CSS :hover, so this handler is a no-op there -- matching legacy's
// own early return).

const menuSwitcher = document.querySelector<HTMLElement>("#menuSwitcher");
const menubar = document.querySelector<HTMLElement>("#menubar");

if (menuSwitcher !== null && menubar !== null) {
  on(menuSwitcher, "click", () => {
    if (isVisible(menubar)) {
      css(menubar, "display", "");
      return;
    }

    for (const el of document.querySelectorAll(
      ".categoryActions, .actionButtons, .switchBox",
    )) {
      css(el, "display", "");
    }

    const { top } = position(menuSwitcher);
    css(menubar, "top", `${top + outerHeight(menuSwitcher, true)}px`);
    css(menubar, "display", "block");
  });
}

on(document.querySelectorAll("#menubar dt"), "click", (event) => {
  const dt = event.currentTarget;
  if (!(dt instanceof HTMLElement)) {
    return;
  }
  if (cssValue(dt, "display") !== "block") {
    return; // menu is horizontal -- DD opens via CSS :hover instead
  }

  const dl = dt.closest("dl");
  const dd = dl === null ? [] : find(dl, ":scope > dd");
  const firstDd = dd[0];
  if (firstDd === undefined) {
    return;
  }

  css(dd, "display", isVisible(firstDd) ? "" : "block");
});
