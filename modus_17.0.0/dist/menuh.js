//#region themes/default/js/vendor/utils/dom.ts
function e(e) {
	return e.ownerDocument.defaultView?.getComputedStyle(e).display ?? "";
}
function t(e) {
	return e instanceof HTMLElement ? !(e.offsetWidth <= 0 && e.offsetHeight <= 0) : !0;
}
function n(e) {
	return e instanceof Element ? [e] : Array.from(e);
}
var r = /* @__PURE__ */ new WeakMap(), i = /* @__PURE__ */ new WeakMap();
function a(e) {
	let [t = "", ...n] = e.split(".");
	return {
		type: t,
		namespaces: n.filter((e) => e !== "").sort((e, t) => e.localeCompare(t))
	};
}
function o(e, t) {
	return t.every((t) => e.includes(t));
}
function s(e) {
	return e.match(/\S+/g) ?? [""];
}
function c(e) {
	return typeof e.addEventListener == "function" ? [e] : Array.from(e);
}
function l(e, t, n, r) {
	for (let i of c(e)) for (let e of s(t)) u(i, e, n, r);
}
function u(e, t, n, s) {
	let { type: c, namespaces: l } = a(t);
	if (c === "") return;
	let u = (t) => {
		let r = i.get(t) ?? [];
		o(l, r) && n.call(e, t);
	}, d = r.get(e) ?? [];
	d.push({
		type: c,
		namespaces: l,
		handler: n,
		wrapped: u
	}), r.set(e, d), e.addEventListener(c, u, s);
}
var d = /* @__PURE__ */ new Set([
	"opacity",
	"zIndex",
	"fontWeight",
	"lineHeight",
	"order",
	"zoom"
]);
function f(e) {
	return e.replace(/[A-Z]/g, (e) => "-" + e.toLowerCase());
}
var p = {
	width: ["right", "left"],
	height: ["top", "bottom"]
};
function m(e, t) {
	return parseFloat(e.getPropertyValue(t)) || 0;
}
function h(e) {
	return e.ownerDocument.defaultView?.getComputedStyle(e) ?? null;
}
function g(e, t, n, r) {
	let i = n === "margin" ? m(e, `margin-${t}`) : 0;
	return r ? (n === "content" && (i -= m(e, `padding-${t}`)), n !== "margin" && (i -= m(e, `border-${t}-width`))) : (i += m(e, `padding-${t}`), n !== "padding" && (i += m(e, `border-${t}-width`))), i;
}
function _(e, t, n, r) {
	if (n === (r ? "border" : "content")) return 0;
	let i = 0;
	for (let a of p[t]) i += g(e, a, n, r);
	return i;
}
function v(e, t, n) {
	let r = {};
	for (let [n, i] of Object.entries(t)) r[n] = e.style.getPropertyValue(n), e.style.setProperty(n, i);
	let i = n();
	for (let [t, n] of Object.entries(r)) n === "" ? e.style.removeProperty(t) : e.style.setProperty(t, n);
	return i;
}
var y = /^(none|table(?!-c[ea]).+)/, b = {
	position: "absolute",
	visibility: "hidden",
	display: "block"
};
function x(t, n, r) {
	return t.offsetWidth === 0 && y.test(e(t)) ? v(t, b, () => S(t, n, r)) : S(t, n, r);
}
function S(e, t, n) {
	let r = h(e);
	if (r === null) return 0;
	let i = r.getPropertyValue("box-sizing") === "border-box", a = !0, o = t === "width" ? e.offsetWidth : e.offsetHeight;
	if (o <= 0) {
		let n = r.getPropertyValue(t);
		parseFloat(n) < 0 && (n = e.style.getPropertyValue(t)), a = i, o = parseFloat(n) || 0;
	}
	return o + _(r, t, n, a);
}
function C(e, t = !1) {
	return x(e, "height", t ? "margin" : "border");
}
function w(e) {
	let t = e.ownerDocument, n = t.documentElement;
	if (!n.contains(e)) return {
		top: 0,
		left: 0
	};
	let r = e.getBoundingClientRect(), i = t.defaultView;
	return {
		top: r.top + (i?.pageYOffset ?? n.scrollTop) - n.clientTop,
		left: r.left + (i?.pageXOffset ?? n.scrollLeft) - n.clientLeft
	};
}
function T(e) {
	let t = e.ownerDocument.documentElement, n = e.offsetParent;
	for (; n != null && n.nodeName.toLowerCase() !== "html" && h(n)?.getPropertyValue("position") === "static";) n = n.offsetParent;
	return n ?? t;
}
function E(e) {
	let t = h(e), n = {
		top: 0,
		left: 0
	}, r;
	if (t?.getPropertyValue("position") === "fixed") {
		let t = e.getBoundingClientRect();
		r = {
			top: t.top,
			left: t.left
		};
	} else {
		let t = T(e);
		r = w(e), t.nodeName.toLowerCase() !== "html" && (n = w(t));
		let i = h(t);
		i !== null && (n.top += m(i, "border-top-width"), n.left += m(i, "border-left-width"));
	}
	return {
		top: r.top - n.top - (t === null ? 0 : m(t, "margin-top")),
		left: r.left - n.left - (t === null ? 0 : m(t, "margin-left"))
	};
}
function D(e, t) {
	let n = f(t), r = h(e);
	return r === null ? "" : (n === "width" || n === "height") && e instanceof HTMLElement ? `${x(e, n, r.getPropertyValue("box-sizing") === "border-box" ? "border" : "content")}px` : r.getPropertyValue(n);
}
function O(e, t, r) {
	let i = typeof t == "string" ? { [t]: r } : t;
	for (let [t, r] of Object.entries(i)) {
		if (typeof r == "number" && Number.isNaN(r)) continue;
		let i = f(t), a = typeof r == "number" && !d.has(t) ? `${r}px` : String(r);
		for (let t of n(e)) t instanceof HTMLElement && t.style.setProperty(i, a);
	}
}
function k(e, t) {
	return n(e).flatMap((e) => Array.from(e.querySelectorAll(t)));
}
//#endregion
//#region ../piwigo16-themes/modus_17.0.0/js/menuh.ts
var A = document.querySelector("#menuSwitcher"), j = document.querySelector("#menubar");
A !== null && j !== null && l(A, "click", () => {
	if (t(j)) {
		O(j, "display", "");
		return;
	}
	for (let e of document.querySelectorAll(".categoryActions, .actionButtons, .switchBox")) O(e, "display", "");
	let { top: e } = E(A);
	O(j, "top", `${e + C(A, !0)}px`), O(j, "display", "block");
}), l(document.querySelectorAll("#menubar dt"), "click", (e) => {
	let n = e.currentTarget;
	if (!(n instanceof HTMLElement) || D(n, "display") !== "block") return;
	let r = n.closest("dl"), i = r === null ? [] : k(r, ":scope > dd"), a = i[0];
	a !== void 0 && O(i, "display", t(a) ? "" : "block");
});
//#endregion
