//#region themes/default/js/vendor/utils/dom.ts
var e = /* @__PURE__ */ new WeakMap();
function t(e) {
	return "data-" + e.replace(/([A-Z])/g, "-$1").toLowerCase();
}
function n(e) {
	if (e === "true") return !0;
	if (e === "false") return !1;
	if (e === "null") return null;
	if (String(Number(e)) === e) return Number(e);
	if (/^(?:\{.*\}|\[.*\])$/s.test(e)) try {
		return JSON.parse(e);
	} catch {
		return e;
	}
	return e;
}
function r(r, a) {
	let o = e.get(r);
	if (o?.has(a) === !0) return o.get(a);
	let s = r.getAttribute(t(a));
	if (s === null) return;
	let c = n(s);
	return i(r, a, c), c;
}
function i(t, n, r) {
	let i = e.get(t);
	i === void 0 && (i = /* @__PURE__ */ new Map(), e.set(t, i)), i.set(n, r);
}
var a = /* @__PURE__ */ new WeakMap();
function o(e, t) {
	return a.get(e)?.get(t);
}
function s(e, t, n) {
	let r = a.get(e);
	r === void 0 && (r = /* @__PURE__ */ new Map(), a.set(e, r)), r.set(t, n);
}
var c = /* @__PURE__ */ new Map();
function l(e) {
	return e.ownerDocument.defaultView?.getComputedStyle(e).display ?? "";
}
function u(e) {
	return l(e) === "none" || !e.ownerDocument.contains(e);
}
function d() {
	return document.documentElement.dir === "rtl";
}
function ee(e, t) {
	let n = t.createElement(e);
	t.body.appendChild(n);
	let r = t.defaultView?.getComputedStyle(n).display ?? "";
	return n.remove(), r;
}
function f(e) {
	let t = c.get(e);
	if (t !== void 0) return t;
	let n = ee(e, document);
	if (n === "none" || n === "") {
		let t = document.createElement("iframe");
		t.setAttribute("frameborder", "0"), t.width = "0", t.height = "0", document.documentElement.appendChild(t);
		let r = t.contentWindow?.document;
		r !== void 0 && (r.open(), r.close(), n = ee(e, r)), t.remove();
	}
	return c.set(e, n), n;
}
function p(e) {
	return e instanceof Element ? [e] : Array.from(e);
}
function te(e, t) {
	let n = p(e).filter((e) => e instanceof HTMLElement), r = [];
	n.forEach((e, n) => {
		let i = o(e, "olddisplay"), { display: a } = e.style;
		if (t) i === void 0 && a === "none" && (e.style.display = ""), e.style.display === "" && u(e) && (i = f(e.nodeName), s(e, "olddisplay", i));
		else {
			let t = u(e);
			(a !== "" && a !== "none" || !t) && s(e, "olddisplay", t ? a : l(e));
		}
		r[n] = typeof i == "string" ? i : void 0;
	}), n.forEach((e, n) => {
		(!t || e.style.display === "none" || e.style.display === "") && (e.style.display = t ? r[n] ?? "" : "none");
	});
}
var ne = [
	"height",
	"width",
	"opacity",
	"marginTop",
	"marginRight",
	"marginBottom",
	"marginLeft",
	"paddingTop",
	"paddingRight",
	"paddingBottom",
	"paddingLeft"
];
function re(e, t, n) {
	if (t === void 0) {
		te(e, !0);
		return;
	}
	Ae(e, ne, "show", t, n);
}
function ie(e, t, n) {
	if (t === void 0) {
		te(e, !1);
		return;
	}
	Ae(e, ne, "hide", t, n);
}
function ae(e, t, n) {
	if (typeof t == "boolean") {
		te(e, t);
		return;
	}
	if (t !== void 0) {
		Ae(e, ne, "toggle", t, n);
		return;
	}
	for (let t of p(e)) te(t, u(t));
}
var oe = /* @__PURE__ */ new WeakMap(), se = /* @__PURE__ */ new WeakMap();
function ce(e) {
	let [t = "", ...n] = e.split(".");
	return {
		type: t,
		namespaces: n.filter((e) => e !== "").sort((e, t) => e.localeCompare(t))
	};
}
function le(e, t) {
	return t.every((t) => e.includes(t));
}
function ue(e) {
	return e.match(/\S+/g) ?? [""];
}
function de(e) {
	return typeof e.addEventListener == "function" ? [e] : Array.from(e);
}
function m(e, t, n, r) {
	for (let i of de(e)) for (let e of ue(t)) fe(i, e, n, r);
}
function fe(e, t, n, r) {
	let { type: i, namespaces: a } = ce(t);
	if (i === "") return;
	let o = (t) => {
		let r = se.get(t) ?? [];
		le(a, r) && n.call(e, t);
	}, s = oe.get(e) ?? [];
	s.push({
		type: i,
		namespaces: a,
		handler: n,
		wrapped: o
	}), oe.set(e, s), e.addEventListener(i, o, r);
}
function pe(e, t, n) {
	for (let r of de(e)) for (let e of ue(t)) me(r, e, n);
}
function me(e, t, n) {
	let { type: r, namespaces: i } = ce(t), a = oe.get(e);
	if (a === void 0) return;
	let o = [];
	for (let t of a) {
		let a = r === "" || t.type === r, s = le(t.namespaces, i), c = n === void 0 || t.handler === n;
		a && s && c ? e.removeEventListener(t.type, t.wrapped) : o.push(t);
	}
	oe.set(e, o);
}
var he = {
	slow: 600,
	fast: 200,
	_default: 400
}, ge = /* @__PURE__ */ new Set([
	"opacity",
	"zIndex",
	"fontWeight",
	"lineHeight",
	"order",
	"zoom"
]);
function _e(e) {
	return .5 - Math.cos(e * Math.PI) / 2;
}
function ve(e) {
	return typeof e == "number" ? e : (typeof e == "string" ? he[e] : void 0) ?? he._default;
}
function ye(e, t) {
	return typeof e == "function" ? {
		ms: ve(),
		done: e
	} : {
		ms: ve(e),
		done: t
	};
}
var be = /* @__PURE__ */ new WeakMap();
function h(e) {
	let t = be.get(e);
	return t === void 0 && (t = {
		queue: [],
		running: null
	}, be.set(e, t)), t;
}
function xe(e) {
	let t = h(e);
	t.running = null;
	let n = t.queue.shift();
	n !== void 0 && n(() => {
		xe(e);
	});
}
function Se(e, t) {
	let n = h(e);
	n.queue.push(t), n.running === null && n.queue.length === 1 && xe(e);
}
var Ce = /^([+-]?(?:\d*\.)?\d+)([a-z%]*)$/i;
function we(e, t) {
	let n = e.ownerDocument.defaultView?.getComputedStyle(e).getPropertyValue(g(t));
	return parseFloat(n ?? "") || 0;
}
function g(e) {
	return e.replace(/[A-Z]/g, (e) => "-" + e.toLowerCase());
}
function Te(e, t, n, r) {
	e.style.setProperty(g(t), String(n) + r);
}
function Ee(e, t, n, r) {
	let i = e.ownerDocument.defaultView?.getComputedStyle(e).getPropertyValue(g(t)), a = Ce.exec((i ?? "").trim()), o = a?.[2] ?? "";
	if (a === null || o === r) return parseFloat(a?.[1] ?? "") || 0;
	let s = parseFloat(a[1] ?? "") || n || 1, c = 1, l = 20, u = e.style.getPropertyValue(g(t)), d;
	do
		c = c === 0 ? .5 : c, s /= c, Te(e, t, s, r), d = c, c = n === 0 ? 1 : we(e, t) / n, --l;
	while (d !== c && c !== 1 && l > 0);
	return e.style.setProperty(g(t), u), s;
}
var De = class {
	#e = null;
	#t = null;
	#n;
	#r;
	#i;
	#a;
	#o;
	constructor(e, t, n, r, i) {
		this.#n = e, this.#r = t, this.#i = n, this.#a = r, this.#o = i;
	}
	start() {
		if (this.#i <= 0) {
			this.#l(!0);
			return;
		}
		this.#c(0), this.#t = requestAnimationFrame((e) => {
			this.#s(e);
		});
	}
	#s(e) {
		this.#e ??= e;
		let t = e - this.#e, n = Math.min(1, t / this.#i);
		this.#c(n), n >= 1 ? this.#l(!0) : this.#t = requestAnimationFrame((e) => {
			this.#s(e);
		});
	}
	#c(e) {
		let t = _e(e);
		for (let { prop: e, from: n, to: r, unit: i } of this.#r) Te(this.#n, e, n + (r - n) * t, i);
	}
	stop(e) {
		this.#t !== null && (cancelAnimationFrame(this.#t), this.#t = null), this.#l(e);
	}
	#l(e) {
		if (this.#t !== null && (cancelAnimationFrame(this.#t), this.#t = null), e) {
			for (let { prop: e, to: t, unit: n } of this.#r) Te(this.#n, e, t, n);
			this.#a?.call(this.#n);
		}
		this.#o();
	}
};
function Oe(e, t, n, r) {
	let { ms: i, done: a } = ye(n, r);
	for (let n of p(e)) n instanceof HTMLElement && Se(n, (e) => {
		let r = Object.entries(t).map(([e, t]) => {
			let r = Ce.exec(String(t).trim()), i = parseFloat(r?.[1] ?? String(t)) || 0, a = (r?.[2] ?? "") || (ge.has(e) ? "" : "px");
			return {
				prop: e,
				from: Ee(n, e, i, a),
				to: i,
				unit: a
			};
		}), o = new De(n, r, i, a, e);
		h(n).running = o, o.start();
	});
}
function ke(e, t = !1, n = !1) {
	for (let r of p(e)) {
		let e = h(r);
		t && (e.queue = []), e.running?.stop(n);
	}
}
function Ae(e, t, n, r, i) {
	let { ms: a, done: o } = ye(r, i);
	for (let r of p(e)) r instanceof HTMLElement && Se(r, (e) => {
		let i = u(r), s = n === "toggle" ? i : n === "show";
		if (n !== "toggle" && s !== i) {
			o?.call(r), e();
			return;
		}
		let c = t.some((e) => e === "height" || e === "width"), l = r.style.overflow;
		c && (r.style.overflow = "hidden");
		let d = t.map((e) => ({
			prop: e,
			inline: r.style.getPropertyValue(g(e))
		}));
		s && re(r);
		let ee = t.map((e) => {
			let t = we(r, e), n = ge.has(e) ? "" : "px";
			return {
				prop: e,
				from: s ? +(e === "height" || e === "width") : t,
				to: s ? t : 0,
				unit: n
			};
		}), f = new De(r, ee, a, () => {
			s || ie(r), c && (r.style.overflow = l);
			for (let { prop: e, inline: t } of d) t === "" ? r.style.removeProperty(g(e)) : r.style.setProperty(g(e), t);
			o?.call(r);
		}, e);
		h(r).running = f, f.start();
	});
}
function je(e, t, n, r) {
	for (let t of p(e)) t instanceof HTMLElement && u(t) && re(t);
	Oe(e, { opacity: n }, t, r);
}
var Me = {
	width: ["right", "left"],
	height: ["top", "bottom"]
};
function _(e, t) {
	return parseFloat(e.getPropertyValue(t)) || 0;
}
function Ne(e) {
	return e.ownerDocument.defaultView?.getComputedStyle(e) ?? null;
}
function Pe(e, t, n, r) {
	let i = n === "margin" ? _(e, `margin-${t}`) : 0;
	return r ? (n === "content" && (i -= _(e, `padding-${t}`)), n !== "margin" && (i -= _(e, `border-${t}-width`))) : (i += _(e, `padding-${t}`), n !== "padding" && (i += _(e, `border-${t}-width`))), i;
}
function Fe(e, t, n, r) {
	if (n === (r ? "border" : "content")) return 0;
	let i = 0;
	for (let a of Me[t]) i += Pe(e, a, n, r);
	return i;
}
function Ie(e, t, n) {
	let r = {};
	for (let [n, i] of Object.entries(t)) r[n] = e.style.getPropertyValue(n), e.style.setProperty(n, i);
	let i = n();
	for (let [t, n] of Object.entries(r)) n === "" ? e.style.removeProperty(t) : e.style.setProperty(t, n);
	return i;
}
var Le = /^(none|table(?!-c[ea]).+)/, Re = {
	position: "absolute",
	visibility: "hidden",
	display: "block"
};
function v(e, t, n) {
	return e.offsetWidth === 0 && Le.test(l(e)) ? Ie(e, Re, () => ze(e, t, n)) : ze(e, t, n);
}
function ze(e, t, n) {
	let r = Ne(e);
	if (r === null) return 0;
	let i = r.getPropertyValue("box-sizing") === "border-box", a = !0, o = t === "width" ? e.offsetWidth : e.offsetHeight;
	if (o <= 0) {
		let n = r.getPropertyValue(t);
		parseFloat(n) < 0 && (n = e.style.getPropertyValue(t)), a = i, o = parseFloat(n) || 0;
	}
	return o + Fe(r, t, n, a);
}
function y(e) {
	return v(e, "width", "content");
}
function b(e) {
	return v(e, "height", "content");
}
function Be(e, t = !1) {
	return v(e, "width", t ? "margin" : "border");
}
function Ve(e, t = !1) {
	return v(e, "height", t ? "margin" : "border");
}
function He(e = window) {
	return e.document.documentElement.clientWidth;
}
function Ue(e = window) {
	return e.document.documentElement.clientHeight;
}
function x(e, t, n) {
	let r = typeof t == "string" ? { [t]: n } : t;
	for (let [t, n] of Object.entries(r)) {
		if (typeof n == "number" && Number.isNaN(n)) continue;
		let r = g(t), i = typeof n == "number" && !ge.has(t) ? `${n}px` : String(n);
		for (let t of p(e)) t instanceof HTMLElement && t.style.setProperty(r, i);
	}
}
function We(e, t) {
	for (let n of p(e)) n.innerHTML = t;
}
function Ge(e, t) {
	for (let n of p(e)) n.value = t;
}
function S(e, t) {
	let n = t.match(/\S+/g) ?? [];
	for (let t of p(e)) t.classList.add(...n);
}
function Ke(e, t) {
	let n = t.match(/\S+/g) ?? [];
	for (let t of p(e)) t.classList.remove(...n);
}
function C(e, t) {
	return e[t];
}
//#endregion
//#region themes/default/js/sprintf.ts
function qe(e, t) {
	let n = [];
	for (let r = t; r > 0; n[--r] = e);
	return n.join("");
}
function Je(e, t, n) {
	switch (t) {
		case "b": return e.toString(2);
		case "c": return String.fromCharCode(e);
		case "d": return parseInt(e);
		case "e": return n === void 0 ? e.toExponential() : e.toExponential(n);
		case "f": return n === void 0 ? parseFloat(e) : parseFloat(e).toFixed(n);
		case "o": return e.toString(8);
		case "s": {
			let t = String(e);
			return n === void 0 ? t : t.substring(0, n);
		}
		case "u": return Math.abs(e);
		case "x": return e.toString(16);
		case "X": return e.toString(16).toUpperCase();
		default: return e;
	}
}
function Ye(e, t, n) {
	return /[def]/.test(t) && n && e >= 0 ? "+" + String(e) : e;
}
function Xe(e) {
	return e === void 0 ? " " : e === "0" ? "0" : e.charAt(1);
}
function Ze(e, t, n, r) {
	let i = n, a = e[1] === void 0 ? t[i++] : t[Number(e[1])];
	if (a == null || a === void 0) throw Error("Too few arguments.");
	let o = e[7];
	if (/[^s]/.test(o) && typeof a != "number") throw Error("Expecting number but found " + typeof a);
	a = Je(a, o, e[6] === void 0 ? void 0 : Number(e[6])), a = Ye(a, o, e[2] !== void 0);
	let s = Xe(e[3]), c = Number(e[5]) - String(a).length - r.length, l = e[5] === void 0 ? "" : qe(s, c);
	return {
		text: r + (e[4] === void 0 ? l + String(a) : String(a) + l),
		nextI: i
	};
}
function Qe(...e) {
	let t = 0, n = e[t++], r, i = [];
	for (; n;) {
		if (r = /^[^\x25]+/.exec(n), r) {
			i.push(r[0]), n = n.substring(r[0].length);
			continue;
		}
		if (r = /^\x25{2}/.exec(n), r) {
			i.push("%"), n = n.substring(r[0].length);
			continue;
		}
		if (r = /^\x25(?:(\d+)\$)?(\+)?(0|'[^$])?(-)?(\d+)?(?:\.(\d+))?([b-fosuxX])/.exec(n), r) {
			let { text: n, nextI: a } = Ze(r, e, t, "");
			t = a, i.push(n);
		} else throw Error("Huh ?!");
		n = n.substring(r[0].length);
	}
	return i.join("");
}
//#endregion
//#region themes/default/js/vendor/utils/ajax.ts
var $e = class extends Error {
	status;
	statusText;
	responseText;
	responseJSON;
	#e;
	constructor(e, t, n, r, i) {
		super(i), this.status = e, this.statusText = t, this.responseText = n, this.#e = r, this.name = "AjaxError";
	}
	getResponseHeader(e) {
		return this.#e.get(e);
	}
};
function et(e) {
	return typeof e == "function";
}
function tt(e) {
	let t = et(e) ? e() : e;
	if (t == null) return "";
	switch (typeof t) {
		case "string": return t;
		case "number":
		case "boolean":
		case "bigint":
		case "symbol": return String(t);
		default: return Object.prototype.toString.call(t);
	}
}
function nt(e) {
	return typeof e == "object" && !!e && !Array.isArray(e);
}
function rt(e, t, n) {
	if (Array.isArray(t)) {
		t.forEach((t, r) => {
			let i = typeof t == "object" && t ? String(r) : "";
			rt(e + "[" + i + "]", t, n);
		});
		return;
	}
	if (nt(t)) {
		for (let [r, i] of Object.entries(t)) rt(e + "[" + r + "]", i, n);
		return;
	}
	n.push(encodeURIComponent(e) + "=" + encodeURIComponent(tt(t)));
}
function it(e) {
	let t = [];
	for (let [n, r] of Object.entries(e)) rt(n, r, t);
	return t.join("&");
}
function at(e) {
	return nt(e) ? it(e) : typeof e == "string" ? e : JSON.stringify(e);
}
function ot(e, t) {
	e.catch(() => void 0);
	let n = e;
	return n.done = (t) => (e.then(t, () => void 0), n), n.fail = (t) => (e.catch((e) => {
		t(e);
	}), n), n.always = (t) => (e.then(() => {
		t();
	}, () => {
		t();
	}), n), n.abort = t, n;
}
async function st(e, t, n, r, i, a, o) {
	let s = await fetch(e, {
		method: t,
		...n === void 0 ? {} : { body: n },
		headers: r,
		signal: i.signal,
		credentials: "same-origin"
	}), c = await s.text(), l = {
		status: s.status,
		statusText: s.statusText,
		responseText: c,
		getResponseHeader: (e) => s.headers.get(e)
	}, u = s.status === 204 || s.status === 304 || t === "HEAD", d, ee = a ?? ((s.headers.get("Content-Type") ?? "").includes("json") ? "json" : void 0);
	if (!u && ee === "json" && c !== "") try {
		d = JSON.parse(c), l.responseJSON = d;
	} catch {
		let e = new $e(l.status, l.statusText, c, s.headers, "Invalid JSON");
		throw o.error?.(e, "parsererror", "Invalid JSON"), o.complete?.(e, "parsererror"), e;
	}
	else u || (d = c);
	if (!s.ok) {
		let e = new $e(l.status, l.statusText, c, s.headers, s.statusText);
		throw e.responseJSON = l.responseJSON, o.error?.(e, "error", s.statusText), o.complete?.(e, "error"), e;
	}
	let f = u ? "nocontent" : "success";
	return o.success?.(d, f, l), o.complete?.(l, f), d;
}
function ct(e, t) {
	let { url: n } = e, r, i = e.json === void 0 ? e.contentType ?? "application/x-www-form-urlencoded; charset=UTF-8" : "application/json", a = e.json === void 0 ? e.data : JSON.stringify(e.json);
	if (a != null) {
		let e = at(a);
		t ? n += (n.includes("?") ? "&" : "?") + e : r = a instanceof FormData ? a : e;
	}
	return {
		url: n,
		body: r,
		contentType: i
	};
}
function lt(e) {
	let t = (e.method ?? e.type ?? "GET").toUpperCase(), n = e.dataType?.toLowerCase(), { url: r, body: i, contentType: a } = ct(e, t === "GET" || t === "HEAD"), o = { ...e.headers };
	i !== void 0 && a !== !1 && !(i instanceof FormData) && (o["Content-Type"] = a);
	let s = new AbortController();
	return e.timeout !== void 0 && e.timeout > 0 && setTimeout(() => {
		s.abort();
	}, e.timeout), ot(ut(r, t, i, o, s, n, e), () => {
		s.abort();
	});
}
async function ut(e, t, n, r, i, a, o) {
	return o.beforeSend?.({
		status: 0,
		statusText: "",
		responseText: "",
		getResponseHeader: () => null
	}), st(e, t, n, r, i, a, o);
}
//#endregion
//#region themes/default/js/vendor/widgets/colorbox.ts
var dt = "cboxElement", ft = /\.(gif|png|jp(e|g|eg)|bmp|ico|webp|jxr|svg)([#?].*)?$/i, pt = .9, mt = 600, ht = 450, gt = 300, _t = 300, w = {
	current: "image {current} of {total}",
	previous: "previous",
	next: "next",
	xhrError: "This content failed to load.",
	imgError: "This image failed to load."
};
function vt(e) {
	return e instanceof Element ? [e] : Array.from(e);
}
var T = /* @__PURE__ */ new WeakMap(), yt = [];
function bt(e, t) {
	return t.href ?? e.getAttribute("href") ?? "";
}
function xt(e, t) {
	return t.rel ?? e.getAttribute("rel") ?? "";
}
function St(e) {
	return e.getAttribute("title") ?? "";
}
function Ct(e, t) {
	return e.photo === !0 || ft.test(t);
}
function wt(e, t) {
	t.button > 0 || t.shiftKey || t.altKey || t.metaKey || t.ctrlKey || (t.preventDefault(), Yt(e));
}
function Tt(e, t = {}) {
	Ft();
	for (let n of vt(e)) T.has(n) || (yt.push(n), n.addEventListener("click", (e) => {
		wt(n, e);
	})), T.set(n, t), n.classList.add(dt);
}
var Et = !1, E, D, O, k, A, j, M, N, P, Dt, F, I, L, R, z, B;
function V(e) {
	let t = document.createElement("div");
	return t.id = "cbox" + e, t;
}
var H, U = !1, W = !1, Ot = !1, G = 0, K = 0, q = 0, kt = 0, At = 0, jt = null, Mt, Nt = [];
function Pt() {
	if (Et) return;
	Et = !0, D = document.createElement("div"), D.id = "colorbox", D.setAttribute("role", "dialog"), D.tabIndex = -1, D.style.display = "none", E = V("Overlay"), E.style.display = "none", Dt = V("LoadingOverlay");
	let e = V("LoadingGraphic");
	O = V("Wrapper"), k = V("Content"), k.style.position = "relative", F = V("Title"), I = V("Current"), L = document.createElement("button"), L.type = "button", L.id = "cboxPrevious", R = document.createElement("button"), R.type = "button", R.id = "cboxNext", z = document.createElement("button"), z.type = "button", z.id = "cboxClose", z.innerHTML = "close", k.append(F, I, L, R, Dt, e, z);
	let t = V("TopLeft");
	A = V("TopCenter");
	let n = V("TopRight"), r = document.createElement("div");
	r.append(t, A, n), j = V("MiddleLeft"), M = V("MiddleRight");
	let i = document.createElement("div");
	i.style.clear = "left", i.append(j, k, M);
	let a = V("BottomLeft");
	N = V("BottomCenter");
	let o = V("BottomRight"), s = document.createElement("div");
	s.style.clear = "left", s.append(a, N, o), O.append(r, i, s);
	for (let e of [
		t,
		A,
		n,
		j,
		M,
		a,
		N,
		o
	]) e.style.float = "left";
	P = document.createElement("div"), P.style.cssText = "position:absolute; width:9999px; visibility:hidden; display:none; max-width:none;", D.append(O, P), L.addEventListener("click", () => {
		Qt();
	}), R.addEventListener("click", () => {
		Zt();
	}), z.addEventListener("click", () => {
		$t();
	}), E.addEventListener("click", () => {
		$t();
	}), document.addEventListener("keydown", (e) => {
		U && (e.key === "Escape" ? (e.preventDefault(), $t()) : H !== void 0 && H.related.length > 1 && !e.altKey && (e.key === "ArrowLeft" ? (e.preventDefault(), Qt()) : e.key === "ArrowRight" && (e.preventDefault(), Zt())));
	});
}
function Ft() {
	Pt(), D.parentElement === null && document.body.append(E, D);
}
function It(e, t) {
	let n = xt(e, t), r;
	return n ? (r = yt.filter((e) => xt(e, T.get(e) ?? {}) === n), r.includes(e) || (r = [...r, e])) : r = [e], {
		list: r,
		index: r.indexOf(e)
	};
}
function Lt(e, t) {
	let n = e.related.length, r = ((e.index + t) % n + n) % n;
	return C(e.related, r);
}
function Rt() {
	let e = Nt;
	Nt = [];
	for (let t of e) t();
}
function zt(e) {
	let t = e.target;
	!D.contains(t) && t !== E && (e.stopPropagation(), D.focus());
}
function Bt() {
	H !== void 0 && Jt(gt);
}
function Vt(e, t) {
	let n = String(e), r = 1;
	return n.includes("%") && (r = (t === "x" ? He() : Ue()) / 100), Math.round(r * parseInt(n, 10));
}
function Ht(e, t) {
	if (e === void 0 || e === "auto") return;
	let n = Vt(e, t);
	return Number.isNaN(n) ? void 0 : n;
}
function Ut(e) {
	let t = document.createElement("div");
	return t.id = "cboxError", t.innerHTML = e, t;
}
var J, Y;
function Wt(e) {
	D.style.top = String(e.top) + "px", D.style.left = String(e.left) + "px", D.style.width = String(e.width) + "px", D.style.height = String(e.height) + "px";
}
function Gt() {
	let e = parseFloat(D.style.width) || 0, t = parseFloat(D.style.height) || 0, n = String(e - K) + "px", r = String(t - q) + "px";
	A.style.width = n, N.style.width = n, k.style.width = n, k.style.height = r, j.style.height = r, M.style.height = r;
}
function Kt(e, t, n, r) {
	if (Y !== void 0 && (cancelAnimationFrame(Y), Y = void 0), n <= 0) {
		Wt(t), Gt(), r();
		return;
	}
	let i = performance.now(), a = (o) => {
		let s = Math.min(1, (o - i) / n), c = _e(s);
		Wt({
			top: e.top + (t.top - e.top) * c,
			left: e.left + (t.left - e.left) * c,
			width: e.width + (t.width - e.width) * c,
			height: e.height + (t.height - e.height) * c
		}), Gt(), s < 1 ? Y = requestAnimationFrame(a) : (Y = void 0, r());
	};
	Y = requestAnimationFrame(a);
}
function qt(e, t) {
	let n = e + kt + K, r = t + At + q, i = window.scrollX + Math.round(Math.max(He() - n, 0) / 2);
	return {
		top: window.scrollY + Math.round(Math.max(Ue() - r, 0) / 2),
		left: i,
		width: n,
		height: r
	};
}
function Jt(e, t) {
	window.removeEventListener("resize", Bt);
	let n = qt(H.w, H.h), r = J?.width === n.width && J.height === n.height && J.top === n.top && J.left === n.left, i = J ?? {
		...n,
		width: 0,
		height: 0
	};
	D.style.visibility = "visible", O.style.width = "9999px", O.style.height = "9999px", Kt(i, n, r ? 0 : e, () => {
		J = n, W = !1, O.style.width = String(n.width) + "px", O.style.height = String(n.height) + "px", setTimeout(() => {
			window.addEventListener("resize", Bt);
		}, 1), t?.();
	});
}
function Yt(e) {
	if (Ot) return;
	let t = T.get(e) ?? {}, n = It(e, t);
	if (H = {
		el: e,
		opts: t,
		related: n.list,
		index: n.index,
		w: 0,
		h: 0
	}, !U) {
		U = !0, W = !0, jt = document.activeElement instanceof HTMLElement ? document.activeElement : null, D.style.visibility = "hidden", D.style.display = "block", D.style.opacity = "";
		let e = document.createElement("div");
		e.id = "cboxLoadedContent", e.style.cssText = "width:0; height:0; overflow:hidden; visibility:hidden", k.style.width = "", k.style.height = "", B?.remove(), B = e, k.prepend(e), q = b(A) + b(N) + (Ve(k, !0) - b(k)), K = y(j) + y(M) + (Be(k, !0) - y(k)), At = Ve(e, !0), kt = Be(e, !0);
		let t = Vt(mt, "x"), n = Vt(ht, "y");
		H.w = t - kt - K, H.h = n - At - q, e.style.width = "", e.style.height = String(H.h) + "px", Jt(0), F.style.display = "none", I.style.display = "none", R.style.display = "none", L.style.display = "none", D.focus(), document.addEventListener("focus", zt, !0);
	}
	E.style.opacity = String(pt), E.style.cursor = "pointer", E.style.visibility = "visible", E.style.display = "block", Xt();
}
function Xt() {
	G += 1;
	let e = G;
	W = !0, Rt();
	let t = H, { opts: n } = t, r = bt(t.el, n), i = Ht(n.width, "x"), a = Ht(n.height, "y");
	if (t.w = i === void 0 ? 0 : i - kt - K, t.h = a === void 0 ? 0 : a - At - q, Mt = setTimeout(() => {
		Dt.style.display = "block";
	}, 100), n.inline === !0) {
		let e = r ? document.querySelector(r) : null;
		if (e !== null) {
			let t = document.createElement("div");
			t.style.display = "none", e.before(t), Nt.push(() => {
				t.replaceWith(e);
			}), X(e);
		}
	} else if (Ct(n, r)) {
		let n = new Image();
		n.className = "cboxPhoto", n.addEventListener("error", () => {
			X(Ut(w.imgError));
		}), n.addEventListener("load", () => {
			e === G && setTimeout(() => {
				n.style.width = String(n.naturalWidth) + "px", n.style.height = String(n.naturalHeight) + "px", t.related.length > 1 && (n.style.cursor = "pointer", n.addEventListener("click", () => {
					Zt();
				})), X(n);
			}, 1);
		}), n.src = r;
	} else r && (async () => {
		try {
			let t = await lt({
				url: r,
				dataType: "html"
			});
			if (e !== G) return;
			let n = document.createElement("div");
			n.innerHTML = t, X(n);
		} catch {
			if (e !== G) return;
			X(Ut(w.xhrError));
		}
	})();
}
function X(e) {
	if (!U) return;
	let t = H;
	B?.remove();
	let n = document.createElement("div");
	n.id = "cboxLoadedContent", n.appendChild(e), B = n, n.style.display = "none", P.style.display = "block", P.appendChild(n);
	let r = t.w || y(n);
	n.style.width = String(r) + "px", n.style.overflow = "auto";
	let i = t.h || b(n);
	n.style.height = String(i) + "px", k.prepend(n), P.style.display = "none", e instanceof HTMLImageElement && (e.style.float = "none"), Jt(gt, () => {
		if (!U) return;
		F.innerHTML = St(t.el), F.style.display = "", n.style.display = "", n.style.height = "";
		let e = t.related.length;
		if (e > 1) {
			I.innerHTML = w.current.replace("{current}", String(t.index + 1)).replace("{total}", String(e)), I.style.display = "", R.style.display = "", R.innerHTML = w.next, L.style.display = "", L.innerHTML = w.previous;
			for (let e of [Lt(t, -1), Lt(t, 1)]) {
				let t = T.get(e) ?? {}, n = bt(e, t);
				n && Ct(t, n) && (new Image().src = n);
			}
		} else I.style.display = "none", R.style.display = "none", L.style.display = "none";
		clearTimeout(Mt), Dt.style.display = "none", W = !1, t.opts.onComplete?.();
	});
}
function Zt() {
	W || H === void 0 || H.related.length < 2 || Yt(Lt(H, 1));
}
function Qt() {
	W || H === void 0 || H.related.length < 2 || Yt(Lt(H, -1));
}
function $t() {
	!U || Ot || (Ot = !0, U = !1, Y !== void 0 && (cancelAnimationFrame(Y), Y = void 0), window.removeEventListener("resize", Bt), document.removeEventListener("focus", zt, !0), ke(E), je(E, _t, 0), ke(D), je(D, _t, 0, () => {
		D.style.display = "none", E.style.display = "none", Rt(), B?.remove(), B = void 0, setTimeout(() => {
			Ot = !1, jt?.focus();
		}, 1);
	}));
}
//#endregion
//#region themes/default/js/vendor/widgets/slider.ts
var en = /* @__PURE__ */ new WeakMap();
function tn(e) {
	return e instanceof Element ? [e] : Array.from(e);
}
function Z(e, t) {
	if (t <= e.min) return e.min;
	if (t >= e.max) return e.max;
	let n = e.step > 0 ? e.step : 1, r = (t - e.min) % n, i = t - r;
	return Math.abs(r) * 2 >= n && (i += r > 0 ? n : -n), parseFloat(i.toFixed(5));
}
function Q(e, t) {
	if (t.isRange) {
		let e = 0;
		t.handles.forEach((n, r) => {
			let i = (C(t.values, r) - t.min) / (t.max - t.min) * 100;
			x(n, "insetInlineStart", `${i}%`), r === 0 && t.rangeEl !== null && x(t.rangeEl, "insetInlineStart", `${i}%`), r === 1 && t.rangeEl !== null && x(t.rangeEl, "width", `${i - e}%`), e = i;
		});
		return;
	}
	let n = C(t.values, 0), r = t.max === t.min ? 0 : (n - t.min) / (t.max - t.min) * 100;
	x(C(t.handles, 0), "insetInlineStart", `${r}%`), t.rangeEl !== null && (t.range === "min" ? x(t.rangeEl, "width", `${r}%`) : t.range === "max" && x(t.rangeEl, "width", `${100 - r}%`));
}
function nn(e, t) {
	return e.isRange ? {
		value: C(e.values, t),
		values: e.values.slice()
	} : { value: C(e.values, 0) };
}
function rn(e, t, n = new Event("change")) {
	e.lastChangedValue = t, e.change?.(n, nn(e, t));
}
function an(e, t, n, r, i) {
	let a = r;
	if (t.isRange) {
		let r = +(n === 0), o = C(t.values, r);
		if ((n === 0 && a > o || n === 1 && a < o) && (a = o), a === t.values[n]) return;
		let s = t.values.slice();
		s[n] = a, t.slide?.(i, {
			value: a,
			values: s
		}) !== !1 && (t.values[n] = a, Q(e, t));
		return;
	}
	a !== t.values[0] && t.slide?.(i, { value: a }) !== !1 && (t.values[0] = a, Q(e, t));
}
function on(e, t) {
	let n = 0, r = Infinity;
	return e.values.forEach((i, a) => {
		let o = Math.abs(t - i);
		(o < r || o === r && (a === e.lastChangedValue || i === e.min)) && (r = o, n = a);
	}), n;
}
function sn(e, t, n) {
	let r = e.getBoundingClientRect(), i = Math.min(1, Math.max(0, (n.clientX - r.left) / r.width)), a = d() ? 1 - i : i;
	return Z(t, t.min + a * (t.max - t.min));
}
function $(e) {
	return en.get(e);
}
function cn(e) {
	m(e, "mousedown", (t) => {
		let n = $(e);
		if (n === void 0) return;
		let r = t;
		r.preventDefault();
		let i = sn(e, n, r), a = on(n, i), o = C(n.handles, a);
		S(o, "ui-state-active"), o.focus(), an(e, n, a, i, r);
		let s = (t) => {
			let n = $(e);
			if (n === void 0) return;
			let r = sn(e, n, t);
			an(e, n, a, r, t);
		}, c = (t) => {
			pe(document, "mousemove", s), pe(document, "mouseup", c), Ke(o, "ui-state-active");
			let n = $(e);
			n !== void 0 && (n.stop?.(t, nn(n, a)), rn(n, a, t));
		};
		m(document, "mousemove", s), m(document, "mouseup", c);
	});
}
function ln(e, t, n) {
	m(t, "click", (e) => {
		e.preventDefault();
	}), m(t, "keydown", (r) => {
		let i = $(e);
		if (i === void 0) return;
		let a = r, o = C(i.values, n), s, c = d(), l = c ? "ArrowLeft" : "ArrowRight", u = c ? "ArrowRight" : "ArrowLeft";
		switch (a.key) {
			case "Home":
				s = i.min;
				break;
			case "End":
				s = i.max;
				break;
			case "PageUp":
				s = Z(i, o + (i.max - i.min) / 5);
				break;
			case "PageDown":
				s = Z(i, o - (i.max - i.min) / 5);
				break;
			case "ArrowUp":
			case l:
				if (o === i.max) return;
				s = Z(i, o + i.step);
				break;
			case "ArrowDown":
			case u:
				if (o === i.min) return;
				s = Z(i, o - i.step);
				break;
			default: return;
		}
		a.preventDefault(), S(t, "ui-state-active"), an(e, i, n, s, a), Ke(t, "ui-state-active"), i.stop?.(a, nn(i, n)), rn(i, n, a);
	});
}
function un() {
	let e = document.createElement("a");
	return e.className = "ui-slider-handle ui-state-default ui-corner-all", e.href = "#", e.tabIndex = 0, e;
}
function dn(e, t) {
	let n = t.min ?? 0, r = t.max ?? 100, i = t.step ?? 1, a = t.range === !0, o = a ? t.values ?? [n, n] : [t.value ?? 0], s = a ? 2 : 1, c = en.get(e), l = c?.handles.slice(0, s) ?? [];
	for (let e of c?.handles.slice(s) ?? []) e.remove();
	for (; l.length < s;) {
		let t = un();
		e.appendChild(t), ln(e, t, l.length), l.push(t);
	}
	let u = c?.rangeEl ?? null;
	if (t.range !== void 0 && t.range !== !1) {
		u === null && (u = document.createElement("div"), e.appendChild(u));
		let n = "ui-slider-range ui-widget-header ui-corner-all";
		(t.range === "min" || t.range === "max") && (n += ` ui-slider-range-${t.range}`), u.className = n;
	} else u !== null && (u.remove(), u = null);
	S(e, "ui-slider ui-slider-horizontal ui-widget ui-widget-content ui-corner-all");
	let d = {
		min: n,
		max: r,
		step: i,
		range: t.range ?? !1,
		isRange: a,
		values: o,
		lastChangedValue: 0,
		handles: l,
		rangeEl: u,
		slide: t.slide,
		change: t.change,
		stop: t.stop
	};
	en.set(e, d), c === void 0 && cn(e), Q(e, d);
}
function fn(e, t, n, r) {
	let i = tn(e).filter((e) => e instanceof HTMLElement);
	if (typeof t == "object") {
		for (let e of i) dn(e, t);
		return;
	}
	let [a] = i;
	if (a === void 0) return;
	let o = en.get(a);
	if (o !== void 0) {
		if (t === "value") return o.values[0];
		if (t === "values") {
			let e = n;
			o.values[e] = Z(o, r), Q(a, o), rn(o, e);
			return;
		}
		if (n === "value") {
			if (r !== void 0) {
				o.values[0] = Z(o, r), Q(a, o), rn(o, 0);
				return;
			}
			return o.values[0];
		}
		if (n === "values") return o.values.slice();
	}
}
//#endregion
//#region ../piwigo16-themes/modus_17.0.0/js/settings.ts
var pn = 200, mn = 400;
function hn(e) {
	return e.value;
}
var gn = document.querySelectorAll("#album_thumb_size"), _n = document.querySelectorAll("#album_thumb_size_info"), vn = document.querySelectorAll("input[name='album_thumb_size']"), yn = gn[0];
yn !== void 0 && fn(gn, {
	range: "min",
	min: pn,
	max: mn,
	value: r(yn, "value") ?? pn,
	slide: (e, t) => {
		We(_n, Qe("%d pixels", hn(t)));
	},
	stop: (e, t) => {
		Ge(vn, String(hn(t)));
	}
}), m(document.querySelectorAll("input[name='use_album_square_thumbs']"), "change", () => {
	ae(document.querySelectorAll("#album_square_thumbs"));
}), Tt(document.querySelectorAll(".themeBoxes a"), { rel: "group1" }), m(document.querySelectorAll("input[name='skin']"), "change", (e) => {
	let t = e.currentTarget;
	if (!(t instanceof Element)) return;
	for (let e of document.querySelectorAll(".themeBoxModusConfig")) Ke(e, "themeDefault");
	let n = t.closest(".themeBoxModusConfig");
	n !== null && S(n, "themeDefault");
});
//#endregion
