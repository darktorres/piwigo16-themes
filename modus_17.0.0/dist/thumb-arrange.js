//#region themes/default/js/pageData.ts
var e = null;
function t(e) {
	return typeof e == "object" && !!e && "data" in e && typeof e.data == "object" && e.data !== null && "strings" in e && typeof e.strings == "object" && e.strings !== null;
}
function n() {
	if (e === null) {
		let n = document.getElementById("page-data"), r = n ? JSON.parse(n.textContent) : null;
		e = t(r) ? r : {
			data: {},
			strings: {}
		};
	}
	return e;
}
function r(e) {
	return n().data[e];
}
//#endregion
//#region themes/default/js/vendor/utils/dom.ts
function i(e) {
	return e.ownerDocument.defaultView?.getComputedStyle(e).display ?? "";
}
var a = {
	width: ["right", "left"],
	height: ["top", "bottom"]
};
function o(e, t) {
	return parseFloat(e.getPropertyValue(t)) || 0;
}
function s(e) {
	return e.ownerDocument.defaultView?.getComputedStyle(e) ?? null;
}
function c(e, t, n, r) {
	let i = n === "margin" ? o(e, `margin-${t}`) : 0;
	return r ? (n === "content" && (i -= o(e, `padding-${t}`)), n !== "margin" && (i -= o(e, `border-${t}-width`))) : (i += o(e, `padding-${t}`), n !== "padding" && (i += o(e, `border-${t}-width`))), i;
}
function l(e, t, n, r) {
	if (n === (r ? "border" : "content")) return 0;
	let i = 0;
	for (let o of a[t]) i += c(e, o, n, r);
	return i;
}
function u(e, t, n) {
	let r = {};
	for (let [n, i] of Object.entries(t)) r[n] = e.style.getPropertyValue(n), e.style.setProperty(n, i);
	let i = n();
	for (let [t, n] of Object.entries(r)) n === "" ? e.style.removeProperty(t) : e.style.setProperty(t, n);
	return i;
}
var d = /^(none|table(?!-c[ea]).+)/, f = {
	position: "absolute",
	visibility: "hidden",
	display: "block"
};
function p(e, t, n) {
	return e.offsetWidth === 0 && d.test(i(e)) ? u(e, f, () => m(e, t, n)) : m(e, t, n);
}
function m(e, t, n) {
	let r = s(e);
	if (r === null) return 0;
	let i = r.getPropertyValue("box-sizing") === "border-box", a = !0, o = t === "width" ? e.offsetWidth : e.offsetHeight;
	if (o <= 0) {
		let n = r.getPropertyValue(t);
		parseFloat(n) < 0 && (n = e.style.getPropertyValue(t)), a = i, o = parseFloat(n) || 0;
	}
	return o + l(r, t, n, a);
}
function h(e) {
	return p(e, "width", "content");
}
//#endregion
//#region ../piwigo16-themes/modus_17.0.0/js/thumb-arrange.ts
var g = /* @__PURE__ */ new WeakMap(), _ = class {
	margin;
	rowHeight;
	elements = [];
	width = 0;
	elementsWidth = 0;
	maxHeight = 0;
	firstThumbIndex = 0;
	constructor(e, t) {
		this.margin = e, this.rowHeight = t;
	}
	add(e, t) {
		this.elements.length === 0 && (this.firstThumbIndex = t);
		let n = g.get(e);
		if (!n) {
			let t = parseInt(e.getAttribute("width") ?? "", 10), r, i;
			t > 0 ? (r = t, i = parseInt(e.getAttribute("height") ?? "", 10) || 0) : (r = h(e), i = e.offsetHeight), i > this.rowHeight && (r = Math.round(r * this.rowHeight / i), i = this.rowHeight), n = {
				w: r,
				h: i
			}, g.set(e, n);
		}
		this.elements.push({
			img: e,
			w: n.w,
			h: n.h
		}), n.h > this.maxHeight && (this.maxHeight = n.h), this.width += this.margin + n.w, this.elementsWidth += n.w;
	}
	clear() {
		this.elements = [], this.width = 0, this.elementsWidth = 0, this.maxHeight = 0;
	}
}, v = class e {
	container;
	opts;
	prevContainerWidth = 0;
	constructor(e, t, n) {
		this.container = e, e.style.textAlign = "left";
		let r = window.devicePixelRatio;
		this.opts = r > 1 ? {
			hMargin: t,
			rowHeight: Math.round(n / r) + 6,
			resizeThreshold: 1.01,
			resizeFactor: .95,
			extraRowHeight: 6
		} : {
			hMargin: t,
			rowHeight: n,
			resizeThreshold: 1.12,
			resizeFactor: .8,
			extraRowHeight: 0
		}, this.process(0), window.addEventListener("resize", () => {
			Math.abs(h(this.container) - this.prevContainerWidth) > 1 && this.process(0);
		});
	}
	process(e) {
		let t = h(this.container);
		this.prevContainerWidth = t;
		let n = Array.from(this.container.querySelectorAll(":scope > li > a > img")), r = new _(this.opts.hMargin, this.opts.rowHeight);
		for (let i = e; i < n.length; i++) {
			let e = n[i];
			e && (r.add(e, i), r.width >= t - 1 * r.elements.length && (this.processLine(r, t, !1), r.clear()));
		}
		r.elements.length > 0 && this.processLine(r, t, !0);
	}
	processLine(t, n, r) {
		let [i] = t.elements;
		if (!i) return;
		let a = this.effectiveRowHeight(t, n, r, i.h), o = r ? 0 : t.width - n, s = t.elementsWidth;
		for (let n = 0; n < t.elements.length; n++) {
			let i = t.elements[n];
			if (!i) continue;
			let c = i.w, l = i.h, u;
			u = n === t.elements.length - 1 ? o : Math.round(o * c / s), o -= u, s -= c;
			let d = l;
			l > a && (c = Math.round(c * a / l), d = a, u -= i.w - c, r && (u = 0)), e.reposition(i.img, c, d, c - u, a);
		}
	}
	effectiveRowHeight(e, t, n, r) {
		let i = e.maxHeight ? e.maxHeight : r;
		if (e.width / t <= this.opts.resizeThreshold) return n ? Math.min(i, this.opts.rowHeight - this.opts.extraRowHeight) : i;
		let a = e.elementsWidth / (e.elementsWidth + t - e.width), o = i / (1 + (a - 1) * this.opts.resizeFactor);
		if (o = 6 * Math.round(o / 6), o < i / a) {
			o = Math.ceil(i / a);
			let e = this.opts.rowHeight - this.opts.extraRowHeight - o;
			e > 0 && e < 6 && (o += e);
		}
		return o < i ? o : i;
	}
	static reposition(e, t, n, r, i) {
		e.setAttribute("width", String(t)), e.setAttribute("height", String(n));
		let a = e.parentElement;
		if (a instanceof HTMLElement) {
			a.style.left = `${Math.round((r - t) / 2)}px`, a.style.top = `${Math.round((i - n) / 2)}px`;
			let e = a.parentElement;
			e instanceof HTMLElement && (e.style.width = `${r}px`, e.style.height = `${i}px`);
		}
	}
}, y = document.getElementById("thumbnails");
y && new v(y, r("modus_thumb_grid_h_margin"), r("modus_thumb_grid_row_height"));
//#endregion
