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
function i(e) {
	return n().strings[e];
}
//#endregion
//#region themes/default/js/vendor/utils/email.ts
function a(e) {
	let t = e.indexOf("@");
	if (t <= 0 || t !== e.lastIndexOf("@")) return !1;
	let n = e.slice(0, t), r = e.slice(t + 1);
	if (/\s/.test(n) || /\s/.test(r)) return !1;
	let i = r.lastIndexOf(".");
	return i > 0 && i < r.length - 1;
}
//#endregion
//#region themes/default/js/scripts.ts
function o(e, t, n) {
	let r = new Image();
	r.src = e;
	let i, a, o = r.complete;
	o ? (i = r.width + 40, a = r.height + 40) : (i = 640, a = 480);
	let s = window.open(e, t, n + ",left=2,top=1,width=" + String(i) + ",height=" + String(a));
	s && !o && (r.onload = function() {
		s.resizeTo(r.width + 50, r.height + 100);
	});
}
function s(e) {
	window.open(e, "dc_popup", "alwaysRaised=yes,dependent=yes,toolbar=no,height=420,width=500,menubar=no,resizable=yes,scrollbars=yes,status=no");
}
function c(e, t, n) {
	e.addEventListener(t, n, !1);
}
function l(e) {
	let t = document.getElementById(e);
	t && t.focus();
}
document.addEventListener("click", function(e) {
	e.target.closest("[data-confirm]") && !confirm(i("Are you sure?")) && e.preventDefault();
});
function u(e, t, n) {
	let r = document.querySelector("#" + e), a = document.querySelector("#" + t), o = document.getElementById(n);
	if (!r || !a || !o) return;
	let s = r, l = a, u = o;
	function d() {
		l.value !== "" && s.value !== l.value ? u.textContent = i("The passwords do not match") : u.textContent = "";
	}
	c(s, "blur", d), c(s, "keyup", d), c(l, "blur", d), c(l, "keyup", d);
}
function d(e, t) {
	let n = document.querySelector("#" + e), r = document.getElementById(t);
	if (!n || !r) return;
	let o = n, s = r;
	function l() {
		o.value !== "" && !a(o.value) ? s.textContent = i("mail address must be like xxx@yyy.eee (example : jack@altern.org)") : s.textContent = "";
	}
	c(o, "blur", l);
}
u("password", "password_conf", "password_conf-error"), d("mail_address", "mail_address-error"), u("use_new_pwd", "passwordConf", "passwordConf-error"), window.popuphelp = s, window.pwg_tryFocus = l;
//#endregion
//#region themes/default/js/vendor/utils/dom.ts
var f = /* @__PURE__ */ new WeakMap();
function p(e, t) {
	return f.get(e)?.get(t);
}
function m(e, t, n) {
	let r = f.get(e);
	r === void 0 && (r = /* @__PURE__ */ new Map(), f.set(e, r)), r.set(t, n);
}
var h = /* @__PURE__ */ new Map();
function g(e) {
	return e.ownerDocument.defaultView?.getComputedStyle(e).display ?? "";
}
function _(e) {
	return g(e) === "none" || !e.ownerDocument.contains(e);
}
function v(e, t) {
	let n = t.createElement(e);
	t.body.appendChild(n);
	let r = t.defaultView?.getComputedStyle(n).display ?? "";
	return n.remove(), r;
}
function ee(e) {
	let t = h.get(e);
	if (t !== void 0) return t;
	let n = v(e, document);
	if (n === "none" || n === "") {
		let t = document.createElement("iframe");
		t.setAttribute("frameborder", "0"), t.width = "0", t.height = "0", document.documentElement.appendChild(t);
		let r = t.contentWindow?.document;
		r !== void 0 && (r.open(), r.close(), n = v(e, r)), t.remove();
	}
	return h.set(e, n), n;
}
function y(e) {
	return e instanceof Element ? [e] : Array.from(e);
}
function b(e, t) {
	let n = y(e).filter((e) => e instanceof HTMLElement), r = [];
	n.forEach((e, n) => {
		let i = p(e, "olddisplay"), { display: a } = e.style;
		if (t) i === void 0 && a === "none" && (e.style.display = ""), e.style.display === "" && _(e) && (i = ee(e.nodeName), m(e, "olddisplay", i));
		else {
			let t = _(e);
			(a !== "" && a !== "none" || !t) && m(e, "olddisplay", t ? a : g(e));
		}
		r[n] = typeof i == "string" ? i : void 0;
	}), n.forEach((e, n) => {
		(!t || e.style.display === "none" || e.style.display === "") && (e.style.display = t ? r[n] ?? "" : "none");
	});
}
var x = [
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
function S(e, t, n) {
	if (t === void 0) {
		b(e, !0);
		return;
	}
	M(e, x, "show", t, n);
}
function C(e, t, n) {
	if (t === void 0) {
		b(e, !1);
		return;
	}
	M(e, x, "hide", t, n);
}
function te(e, t, n) {
	if (typeof t == "boolean") {
		b(e, t);
		return;
	}
	if (t !== void 0) {
		M(e, x, "toggle", t, n);
		return;
	}
	for (let t of y(e)) b(t, _(t));
}
var w = /* @__PURE__ */ new WeakMap(), ne = /* @__PURE__ */ new WeakMap();
function re(e) {
	let [t = "", ...n] = e.split(".");
	return {
		type: t,
		namespaces: n.filter((e) => e !== "").sort((e, t) => e.localeCompare(t))
	};
}
function ie(e, t) {
	return t.every((t) => e.includes(t));
}
function ae(e) {
	return e.match(/\S+/g) ?? [""];
}
function oe(e) {
	return typeof e.addEventListener == "function" ? [e] : Array.from(e);
}
function se(e, t, n, r) {
	for (let i of oe(e)) for (let e of ae(t)) ce(i, e, n, r);
}
function ce(e, t, n, r) {
	let { type: i, namespaces: a } = re(t);
	if (i === "") return;
	let o = (t) => {
		let r = ne.get(t) ?? [];
		ie(a, r) && n.call(e, t);
	}, s = w.get(e) ?? [];
	s.push({
		type: i,
		namespaces: a,
		handler: n,
		wrapped: o
	}), w.set(e, s), e.addEventListener(i, o, r);
}
var T = {
	slow: 600,
	fast: 200,
	_default: 400
}, le = /* @__PURE__ */ new Set([
	"opacity",
	"zIndex",
	"fontWeight",
	"lineHeight",
	"order",
	"zoom"
]);
function ue(e) {
	return .5 - Math.cos(e * Math.PI) / 2;
}
function E(e) {
	return typeof e == "number" ? e : (typeof e == "string" ? T[e] : void 0) ?? T._default;
}
function de(e, t) {
	return typeof e == "function" ? {
		ms: E(),
		done: e
	} : {
		ms: E(e),
		done: t
	};
}
var D = /* @__PURE__ */ new WeakMap();
function O(e) {
	let t = D.get(e);
	return t === void 0 && (t = {
		queue: [],
		running: null
	}, D.set(e, t)), t;
}
function k(e) {
	let t = O(e);
	t.running = null;
	let n = t.queue.shift();
	n !== void 0 && n(() => {
		k(e);
	});
}
function fe(e, t) {
	let n = O(e);
	n.queue.push(t), n.running === null && n.queue.length === 1 && k(e);
}
function pe(e, t) {
	let n = e.ownerDocument.defaultView?.getComputedStyle(e).getPropertyValue(A(t));
	return parseFloat(n ?? "") || 0;
}
function A(e) {
	return e.replace(/[A-Z]/g, (e) => "-" + e.toLowerCase());
}
function j(e, t, n, r) {
	e.style.setProperty(A(t), String(n) + r);
}
var me = class {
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
		let t = ue(e);
		for (let { prop: e, from: n, to: r, unit: i } of this.#r) j(this.#n, e, n + (r - n) * t, i);
	}
	stop(e) {
		this.#t !== null && (cancelAnimationFrame(this.#t), this.#t = null), this.#l(e);
	}
	#l(e) {
		if (this.#t !== null && (cancelAnimationFrame(this.#t), this.#t = null), e) {
			for (let { prop: e, to: t, unit: n } of this.#r) j(this.#n, e, t, n);
			this.#a?.call(this.#n);
		}
		this.#o();
	}
};
function M(e, t, n, r, i) {
	let { ms: a, done: o } = de(r, i);
	for (let r of y(e)) r instanceof HTMLElement && fe(r, (e) => {
		let i = _(r), s = n === "toggle" ? i : n === "show";
		if (n !== "toggle" && s !== i) {
			o?.call(r), e();
			return;
		}
		let c = t.some((e) => e === "height" || e === "width"), l = r.style.overflow;
		c && (r.style.overflow = "hidden");
		let u = t.map((e) => ({
			prop: e,
			inline: r.style.getPropertyValue(A(e))
		}));
		s && S(r);
		let d = t.map((e) => {
			let t = pe(r, e), n = le.has(e) ? "" : "px";
			return {
				prop: e,
				from: s ? +(e === "height" || e === "width") : t,
				to: s ? t : 0,
				unit: n
			};
		}), f = new me(r, d, a, () => {
			s || C(r), c && (r.style.overflow = l);
			for (let { prop: e, inline: t } of u) t === "" ? r.style.removeProperty(A(e)) : r.style.setProperty(A(e), t);
			o?.call(r);
		}, e);
		O(r).running = f, f.start();
	});
}
var he = {
	width: ["right", "left"],
	height: ["top", "bottom"]
};
function N(e, t) {
	return parseFloat(e.getPropertyValue(t)) || 0;
}
function P(e) {
	return e.ownerDocument.defaultView?.getComputedStyle(e) ?? null;
}
function ge(e, t, n, r) {
	let i = n === "margin" ? N(e, `margin-${t}`) : 0;
	return r ? (n === "content" && (i -= N(e, `padding-${t}`)), n !== "margin" && (i -= N(e, `border-${t}-width`))) : (i += N(e, `padding-${t}`), n !== "padding" && (i += N(e, `border-${t}-width`))), i;
}
function _e(e, t, n, r) {
	if (n === (r ? "border" : "content")) return 0;
	let i = 0;
	for (let a of he[t]) i += ge(e, a, n, r);
	return i;
}
function ve(e, t, n) {
	let r = {};
	for (let [n, i] of Object.entries(t)) r[n] = e.style.getPropertyValue(n), e.style.setProperty(n, i);
	let i = n();
	for (let [t, n] of Object.entries(r)) n === "" ? e.style.removeProperty(t) : e.style.setProperty(t, n);
	return i;
}
var ye = /^(none|table(?!-c[ea]).+)/, be = {
	position: "absolute",
	visibility: "hidden",
	display: "block"
};
function F(e, t, n) {
	return e.offsetWidth === 0 && ye.test(g(e)) ? ve(e, be, () => I(e, t, n)) : I(e, t, n);
}
function I(e, t, n) {
	let r = P(e);
	if (r === null) return 0;
	let i = r.getPropertyValue("box-sizing") === "border-box", a = !0, o = t === "width" ? e.offsetWidth : e.offsetHeight;
	if (o <= 0) {
		let n = r.getPropertyValue(t);
		parseFloat(n) < 0 && (n = e.style.getPropertyValue(t)), a = i, o = parseFloat(n) || 0;
	}
	return o + _e(r, t, n, a);
}
function L(e) {
	return F(e, "width", "content");
}
function R(e) {
	return F(e, "height", "content");
}
function xe(e, t = !1) {
	return F(e, "width", t ? "margin" : "border");
}
function Se(e, t = !1) {
	return F(e, "height", t ? "margin" : "border");
}
function Ce(e = window) {
	return e.document.documentElement.clientWidth;
}
function z(e) {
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
function we(e) {
	let t = e.ownerDocument.documentElement, n = e.offsetParent;
	for (; n != null && n.nodeName.toLowerCase() !== "html" && P(n)?.getPropertyValue("position") === "static";) n = n.offsetParent;
	return n ?? t;
}
function B(e) {
	let t = P(e), n = {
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
		let t = we(e);
		r = z(e), t.nodeName.toLowerCase() !== "html" && (n = z(t));
		let i = P(t);
		i !== null && (n.top += N(i, "border-top-width"), n.left += N(i, "border-left-width"));
	}
	return {
		top: r.top - n.top - (t === null ? 0 : N(t, "margin-top")),
		left: r.left - n.left - (t === null ? 0 : N(t, "margin-left"))
	};
}
function V(e, t, n) {
	let r = typeof t == "string" ? { [t]: n } : t;
	for (let [t, n] of Object.entries(r)) {
		if (typeof n == "number" && Number.isNaN(n)) continue;
		let r = A(t), i = typeof n == "number" && !le.has(t) ? `${n}px` : String(n);
		for (let t of y(e)) t instanceof HTMLElement && t.style.setProperty(r, i);
	}
}
function Te(e) {
	if (document.readyState === "complete") {
		setTimeout(e);
		return;
	}
	if (document.readyState !== "loading") {
		setTimeout(e);
		return;
	}
	document.addEventListener("DOMContentLoaded", () => {
		e();
	});
}
//#endregion
//#region themes/default/js/switchbox.ts
function H(e, t) {
	document.querySelectorAll(e).forEach((e) => {
		e.addEventListener("click", function(n) {
			let r = document.querySelectorAll(t), [i] = r;
			V(r, "left", Math.min(B(e).left, Ce() - (i === void 0 ? 0 : xe(i, !0)) - 5)), V(r, "top", B(e).top + Se(e, !0)), te(r), n.preventDefault(), n.stopPropagation();
		});
	}), document.querySelectorAll(t).forEach((e) => {
		se(e, "mouseleave click", function() {
			C(e);
		});
	});
}
//#endregion
//#region themes/default/js/ratingAutoQueue.ts
var U = null, Ee = [];
function De(e) {
	U === null ? Ee.push(e) : U(e);
}
//#endregion
//#region themes/default/js/vendor/utils/ajax.ts
var W = class extends Error {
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
function Oe(e) {
	return typeof e == "function";
}
function ke(e) {
	let t = Oe(e) ? e() : e;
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
function G(e) {
	return typeof e == "object" && !!e && !Array.isArray(e);
}
function K(e, t, n) {
	if (Array.isArray(t)) {
		t.forEach((t, r) => {
			let i = typeof t == "object" && t ? String(r) : "";
			K(e + "[" + i + "]", t, n);
		});
		return;
	}
	if (G(t)) {
		for (let [r, i] of Object.entries(t)) K(e + "[" + r + "]", i, n);
		return;
	}
	n.push(encodeURIComponent(e) + "=" + encodeURIComponent(ke(t)));
}
function Ae(e) {
	let t = [];
	for (let [n, r] of Object.entries(e)) K(n, r, t);
	return t.join("&");
}
function je(e) {
	return G(e) ? Ae(e) : typeof e == "string" ? e : JSON.stringify(e);
}
function Me(e, t) {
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
async function Ne(e, t, n, r, i, a, o) {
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
	}, u = s.status === 204 || s.status === 304 || t === "HEAD", d, f = a ?? ((s.headers.get("Content-Type") ?? "").includes("json") ? "json" : void 0);
	if (!u && f === "json" && c !== "") try {
		d = JSON.parse(c), l.responseJSON = d;
	} catch {
		let e = new W(l.status, l.statusText, c, s.headers, "Invalid JSON");
		throw o.error?.(e, "parsererror", "Invalid JSON"), o.complete?.(e, "parsererror"), e;
	}
	else u || (d = c);
	if (!s.ok) {
		let e = new W(l.status, l.statusText, c, s.headers, s.statusText);
		throw e.responseJSON = l.responseJSON, o.error?.(e, "error", s.statusText), o.complete?.(e, "error"), e;
	}
	let p = u ? "nocontent" : "success";
	return o.success?.(d, p, l), o.complete?.(l, p), d;
}
function Pe(e, t) {
	let { url: n } = e, r, i = e.json === void 0 ? e.contentType ?? "application/x-www-form-urlencoded; charset=UTF-8" : "application/json", a = e.json === void 0 ? e.data : JSON.stringify(e.json);
	if (a != null) {
		let e = je(a);
		t ? n += (n.includes("?") ? "&" : "?") + e : r = a instanceof FormData ? a : e;
	}
	return {
		url: n,
		body: r,
		contentType: i
	};
}
function Fe(e) {
	let t = (e.method ?? e.type ?? "GET").toUpperCase(), n = e.dataType?.toLowerCase(), { url: r, body: i, contentType: a } = Pe(e, t === "GET" || t === "HEAD"), o = { ...e.headers };
	i !== void 0 && a !== !1 && !(i instanceof FormData) && (o["Content-Type"] = a);
	let s = new AbortController();
	return e.timeout !== void 0 && e.timeout > 0 && setTimeout(() => {
		s.abort();
	}, e.timeout), Me(Ie(r, t, i, o, s, n, e), () => {
		s.abort();
	});
}
async function Ie(e, t, n, r, i, a, o) {
	return o.beforeSend?.({
		status: 0,
		statusText: "",
		responseText: "",
		getResponseHeader: () => null
	}), Ne(e, t, n, r, i, a, o);
}
//#endregion
//#region themes/default/js/picture.ts
var q = null;
function Le(e) {
	q = e;
}
function Re(e, t, n) {
	let i = document.querySelector("#theMainImage");
	i && (i.removeAttribute("width"), i.removeAttribute("height"), i.src = e, i.useMap = "#map" + n), V(document.querySelectorAll("#derivativeSwitchBox .switchCheck"), "visibility", "hidden");
	let a = document.getElementById("derivativeChecked" + n);
	a && V(a, "visibility", "visible"), document.cookie = "picture_deriv=" + t + ";path=" + r("cookie_path");
}
var J = document.getElementById("derivativeSwitchBox");
J && J.addEventListener("click", function(e) {
	let t = e.target.closest("[data-derivative-url]");
	if (!t) return;
	e.preventDefault();
	let n = t.dataset.derivativeUrl, r = t.dataset.derivativeTypeSave, i = t.dataset.derivativeTypeMap;
	q ? q(n, r, i) : Re(n, r, i);
}), H("#derivativeSwitchLink", "#derivativeSwitchBox");
var Y = document.getElementById("originalLink");
Y && Y.addEventListener("click", function(e) {
	e.preventDefault(), o(Y.dataset.originalUrl, "xxx", "scrollbars=yes,toolbar=no,status=no,resizable=yes");
}), Te(function() {
	document.getElementById("downloadSwitchBox") && (document.getElementById("downloadSwitchLink")?.removeAttribute("href"), H("#downloadSwitchLink", "#downloadSwitchBox"));
});
async function ze(e, t) {
	if (e.disabled !== !0) {
		e.disabled = !0;
		try {
			await Fe({
				url: r("root_url") + "api/v1/session/caddie",
				method: "POST",
				json: { imageIds: [t] },
				headers: { "X-CSRF-Token": r("csrf_token") }
			}), e.disabled = !1;
		} catch (t) {
			alert(t instanceof W ? String(t.status) + " " + t.statusText : String(t)), document.location.href = e.href;
		}
	}
}
var X = document.getElementById("caddieLink");
X && X.addEventListener("click", function(e) {
	e.preventDefault(), ze(X, r("image_id"));
}), De({
	rootUrl: r("root_url"),
	image_id: r("image_id"),
	onSuccess: function(e) {
		let t = document.getElementById("updateRate");
		t && (t.innerHTML = i("Update your rating")), t = document.getElementById("ratingScore"), t && (t.innerHTML = String(e.score)), t = document.getElementById("ratingCount"), t && (e.count === 1 ? t.innerHTML = ("(" + i("%d rate") + ")").replace("%d", String(e.count)) : t.innerHTML = ("(" + i("%d rates") + ")").replace("%d", String(e.count)));
	}
});
//#endregion
//#region ../piwigo16-themes/modus_17.0.0/js/photo-autosize.ts
var Z = r("rvas_derivatives"), Be = r("rvas_cookie_path"), Ve = r("rvas_pending"), Q = !1, $ = /* @__PURE__ */ new WeakMap();
function He() {
	let e = document.getElementById("theImage"), t = e instanceof HTMLElement ? L(e) : 0, n = 1, r = window.innerHeight;
	document.documentElement.clientWidth > window.innerWidth && window.innerWidth && (n = document.documentElement.clientWidth / window.innerWidth), r = Math.floor(r * n);
	let i = e instanceof HTMLElement ? z(e).top : 0, a = r - Math.ceil(i), o = window.devicePixelRatio && window.devicePixelRatio > 1 ? window.devicePixelRatio : 1, s = Math.floor(t * o), c = Math.floor(a * o);
	return document.cookie = `pwg_ext_modus_phavsz=${s}x${c}x${o};path=${Be}`, {
		w: s,
		h: c,
		dpr: o,
		zoom: n
	};
}
function Ue(e, t) {
	let n = e.w / t.w, r = e.h / t.h;
	return n > 1 || r > 1 ? n > r ? {
		w: t.w / t.dpr,
		h: Math.floor(e.h / n / t.dpr)
	} : {
		w: Math.floor(e.w / r / t.dpr),
		h: t.h / t.dpr
	} : {
		w: Math.round(e.w / t.dpr),
		h: Math.round(e.h / t.dpr)
	};
}
function We() {
	let e = document.querySelector("#theMainImage");
	if (!e) return;
	let t = e.getAttribute("width"), n = e.getAttribute("height");
	V(e, {
		width: t ?? "auto",
		height: n ?? "auto"
	}), C(document.querySelectorAll(".img-loader-derivatives")), S(e);
}
function Ge(e) {
	let t;
	for (let n of Z) {
		if (n.w > e.w * e.zoom || n.h > e.h * e.zoom) {
			(e.dpr > 1 || t === void 0) && (t = n);
			break;
		}
		t = n;
	}
	return t;
}
function Ke(e, t, n, r) {
	let i = Ue(t, n);
	if (e.hasAttribute("width") && n.zoom === 1) {
		let t = i.h / R(e), a = r ? 1.25 : 1.15;
		if (t >= 1 && t < a || t < 1 && t > 1 / a && L(e) < n.w / n.dpr) return null;
	}
	let a = $.get(e);
	return a === void 0 || a < t.w ? (e.width = i.w, e.height = i.h, e.src = t.url.replace(/&amp;/g, "&"), e.removeAttribute("usemap"), $.set(e, t.w), { changed: !0 }) : (e.width = i.w, e.height = i.h, { changed: !1 });
}
function qe(e, t, n, r) {
	if (e.hasAttribute("width")) {
		let i = t.h / R(e), a = r ? 2 : 1.15;
		if (i >= 1 && i < a || i < 1 && i > 1 / a && L(e) < n.w) return null;
	}
	return e.width = t.w, e.height = t.h, e.src = t.url.replace(/&amp;/g, "&"), e.useMap = "#map" + t.type, { changed: !0 };
}
function Je(e) {
	V(document.querySelectorAll("#derivativeSwitchBox .switchCheck"), "visibility", "hidden");
	let t = document.getElementById("derivativeChecked" + e);
	t && V(t, "visibility", "visible");
}
function Ye(e) {
	let t = document.querySelector("#theMainImage"), n = He(), r = Ge(n);
	if (r !== void 0 && t) {
		let i = n.dpr > 1 ? Ke(t, r, n, e) : qe(t, r, n, e);
		if (i === null) return;
		i.changed && Je(r.type);
	}
	t && (t.removeEventListener("load", We), t.addEventListener("load", We));
}
Le((e, t, n) => {
	Q = !0;
	let i = document.querySelector("#theMainImage");
	i && C(i), S(document.querySelectorAll(".img-loader-derivatives")), i && (i.removeAttribute("width"), i.removeAttribute("height"), i.src = e, i.useMap = "#map" + n), V(document.querySelectorAll("#derivativeSwitchBox .switchCheck"), "visibility", "hidden");
	let a = document.getElementById("derivativeChecked" + n);
	a && V(a, "visibility", "visible"), document.cookie = `picture_deriv=${t};path=${r("cookie_path")}`;
	let o = window.devicePixelRatio || 1;
	if (o === 1) {
		C(document.querySelectorAll(".img-loader-derivatives")), i && S(i);
		return;
	}
	let s = Z.find((e) => e.type === n);
	s === void 0 || !i || (i.width = Math.floor(s.w / o), i.height = Math.floor(s.h / o));
}), window.addEventListener("resize", () => {
	let e = document.body.clientWidth;
	window.location.search.includes("slideshow") || (e < 1262 ? document.documentElement.classList.remove("wide") : document.documentElement.classList.add("wide")), Q ? He() : Ye(!1);
}), document.addEventListener("click", (e) => {
	let t = document.querySelector("#theMainImage");
	if (!t || t.hasAttribute("usemap") || e.target !== t) return;
	let n = t.getBoundingClientRect(), r = (e.clientX - n.left) / t.clientWidth, i = e.clientY - n.top;
	if (r < .3) {
		let e = document.getElementById("linkPrev");
		e instanceof HTMLAnchorElement && i > 15 && (window.location.href = e.href);
	} else if (r > .7) {
		let e = document.getElementById("linkNext");
		e instanceof HTMLAnchorElement && i > 15 && (window.location.href = e.href);
	} else if (i / t.clientHeight < .5 && i > 15) {
		let e = document.querySelector(".pwg-icon-arrow-n")?.closest("a");
		e && (window.location.href = e.href);
	}
}), Ye(!Ve);
//#endregion
