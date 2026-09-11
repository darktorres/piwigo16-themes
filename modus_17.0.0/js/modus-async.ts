import {
  css,
  find,
  isVisible,
  on,
  outerHeight,
  outerWidth,
  position,
  windowWidth,
} from "../../../piwigo17-rewrite/themes/default/js/vendor/utils/dom";

// Real port of legacy's modus.async.js: the 2 mobile dropdown switchers
// inserted by Phase 6's own template overrides -- #albumActionsSwitcher
// (index.latte, toggles its sibling .categoryActions) and
// #imageActionsSwitch (picture.latte, toggles the page's .actionButtons).
// Both share the exact same open/close/position logic in legacy, just
// against a different switcher/box pair -- kept as one small shared
// helper rather than duplicated twice, since the 2 call sites are
// otherwise byte-identical.

function wireSwitcher(switcherSelector: string, boxSelector: string): void {
  const switcher = document.querySelector<HTMLElement>(switcherSelector);
  const box = find(document.body, boxSelector);
  const firstBox = box[0];
  if (switcher === null || !(firstBox instanceof HTMLElement)) {
    return;
  }

  on(switcher, "click", () => {
    if (isVisible(firstBox)) {
      css(box, "display", "");
      return;
    }

    for (const el of document.querySelectorAll("#menubar, .switchBox")) {
      css(el, "display", "");
    }

    const { top, left } = position(switcher);
    css(
      box,
      "left",
      `${Math.min(left, windowWidth() - outerWidth(firstBox, true) - 5)}px`,
    );
    css(box, "top", `${top + outerHeight(switcher, true)}px`);
    css(box, "display", "block");
  });

  if (!("ontouchstart" in document)) {
    on(box, "mouseleave", () => {
      if (isVisible(switcher)) {
        css(box, "display", "");
      }
    });
  }
}

wireSwitcher("#albumActionsSwitcher", ".categoryActions");
wireSwitcher("#imageActionsSwitch", ".actionButtons");
