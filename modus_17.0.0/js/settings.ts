import { sprintf } from "../../../piwigo17-rewrite/themes/default/js/sprintf";
import { colorbox } from "../../../piwigo17-rewrite/themes/default/js/vendor/widgets/colorbox";
import {
  addClass,
  data,
  html,
  on,
  removeClass,
  setVal,
  toggle,
} from "../../../piwigo17-rewrite/themes/default/js/vendor/utils/dom";
import {
  slider,
  type SliderUIParams,
} from "../../../piwigo17-rewrite/themes/default/js/vendor/widgets/slider";

// Real UI-widget range, not a stored-value constraint -- matches
// modus_admin.tpl's own jQuery UI slider config exactly.
const MIN_ALBUM_THUMB_SIZE = 200;
const MAX_ALBUM_THUMB_SIZE = 400;

function sliderValue(ui: SliderUIParams): number {
  // eslint-disable-next-line @typescript-eslint/no-non-null-assertion -- single-handle slider, real value always present.
  return ui.value!;
}

const sizeEl = document.querySelectorAll("#album_thumb_size");
const infoEl = document.querySelectorAll("#album_thumb_size_info");
const hiddenInput = document.querySelectorAll("input[name='album_thumb_size']");

const [firstSizeEl] = sizeEl;
if (firstSizeEl !== undefined) {
  // data() already coerces a numeric-looking data-* attribute into a
  // real number -- modus_admin.latte always renders data-value, so the
  // fallback only guards a genuinely missing/malformed attribute.
  const initial =
    data<number | undefined>(firstSizeEl, "value") ?? MIN_ALBUM_THUMB_SIZE;
  slider(sizeEl, {
    range: "min",
    min: MIN_ALBUM_THUMB_SIZE,
    max: MAX_ALBUM_THUMB_SIZE,
    value: initial,
    slide: (_event: Event, ui: SliderUIParams) => {
      html(infoEl, sprintf("%d pixels", sliderValue(ui)));
    },
    stop: (_event: Event, ui: SliderUIParams) => {
      setVal(hiddenInput, String(sliderValue(ui)));
    },
  });
}

on(
  document.querySelectorAll("input[name='use_album_square_thumbs']"),
  "change",
  () => {
    toggle(document.querySelectorAll("#album_square_thumbs"));
  },
);

colorbox(document.querySelectorAll(".themeBoxes a"), { rel: "group1" });

on(document.querySelectorAll("input[name='skin']"), "change", (event) => {
  const target = event.currentTarget;
  if (!(target instanceof Element)) {
    return;
  }
  for (const box of document.querySelectorAll(".themeBoxModusConfig")) {
    removeClass(box, "themeDefault");
  }
  const box = target.closest(".themeBoxModusConfig");
  if (box !== null) {
    addClass(box, "themeDefault");
  }
});
