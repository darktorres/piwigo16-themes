//#region themes/default/js/vendor/utils/dom.ts
function e(e) {
	return e.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#x27;").replace(/\//g, "&#x2F;");
}
function t(e, t) {
	return e[t];
}
//#endregion
//#region themes/default/js/vendor/widgets/photoswipe.ts
var n, r = 1.33;
function i(e) {
	return Math.sin(Math.PI / 2 * e);
}
function a(e) {
	let t = e - 1;
	return t * t * t + 1;
}
function o(e) {
	return -(Math.cos(Math.PI * e) - 1) / 2;
}
function s(e = 0, t = 0) {
	return {
		x: e,
		y: t
	};
}
function c(e, t) {
	let n = document.createElement("button");
	return n.type = "button", n.className = `pswp__button pswp__button--${e}`, n.title = t, n;
}
function l(e, t) {
	let n = e.initialZoomLevel / e.fitRatio;
	t.style.transform = `translate3d(${String(e.initialPosition.x)}px, ${String(e.initialPosition.y)}px, 0) scale(${String(n)})`;
}
function u(e) {
	return e.el.querySelector(".pswp__zoom-wrap");
}
function d(e, t, n, r) {
	let i = performance.now(), a = () => {
		let o = performance.now() - i, s = Math.min(1, o / e);
		n(t(s)), s < 1 ? requestAnimationFrame(a) : r?.();
	};
	requestAnimationFrame(a);
}
var f = /* @__PURE__ */ new WeakMap(), p = [];
function m(e, t) {
	return t.rel ?? e.getAttribute("rel") ?? "";
}
function h(e, t) {
	let n = m(e, t), r;
	return n ? (r = p.filter((e) => m(e, f.get(e) ?? {}) === n), r.includes(e) || (r = [...r, e])) : r = [e], {
		list: r,
		index: r.indexOf(e)
	};
}
function g(e, t = {}) {
	let n = e instanceof Element ? [e] : Array.from(e);
	for (let e of n) f.has(e) || (p.push(e), e.addEventListener("click", (t) => {
		b(e, t);
	})), f.set(e, t);
}
function _(e) {
	return {
		...e,
		fitRatio: 1,
		initialZoomLevel: 1,
		initialPosition: s(),
		boundsCenter: s(),
		boundsMin: s(),
		boundsMax: s(),
		vGapTop: 0,
		loaded: !1,
		loading: !1,
		loadError: !1
	};
}
var v = class {
	items;
	options;
	currentIndex;
	positionIndex = -1;
	containerShiftIndex = 0;
	indexDiff = 0;
	root;
	bg;
	scrollWrap;
	container;
	holders;
	ui;
	viewportSize = s();
	slideSize = s();
	mainScrollPos = 0;
	zoomLevel = 1;
	startZoomLevel = 1;
	panOffset = s();
	startPanOffset = s();
	currPanDist = s();
	bgOpacity = 1;
	isOpen = !1;
	isDragging = !1;
	isZooming = !1;
	moved = !1;
	zoomStarted = !1;
	opacityChanged = !1;
	verticalDragInitiated = !1;
	wasOverInitialZoom = !1;
	direction = null;
	isFirstMove = !1;
	mainScrollShifted = !1;
	mainScrollAnimating = !1;
	pointers = /* @__PURE__ */ new Map();
	startPoint = s();
	currPoint = s();
	startMainScrollPos = 0;
	midZoomPoint = s();
	currCenterPoint = s();
	startPointsDistance = 0;
	posPoints = [];
	gestureStartTime = 0;
	gestureCheckSpeedTime = 0;
	rafId;
	momentumRafId;
	controlsVisible = !0;
	idleTimer;
	autoplayId;
	lastFocusedEl = null;
	lastTapTime = 0;
	lastTapPoint = s();
	onKeyDown = (e) => {
		e.key === "Escape" ? (e.preventDefault(), e.stopImmediatePropagation(), this.close()) : e.key === "ArrowLeft" && !e.altKey && !e.ctrlKey && !e.metaKey ? (e.preventDefault(), e.stopImmediatePropagation(), this.prev()) : e.key === "ArrowRight" && !e.altKey && !e.ctrlKey && !e.metaKey && (e.preventDefault(), e.stopImmediatePropagation(), this.next());
	};
	onResize = () => {
		this.updateSize();
	};
	onWheel = (e) => {
		this.handleWheel(e);
	};
	constructor(e, t, n) {
		this.items = e, this.options = n, this.currentIndex = Math.min(Math.max(t, 0), e.length - 1), this.root = document.createElement("div"), this.root.className = "pswp", this.root.tabIndex = -1, this.root.setAttribute("role", "dialog"), this.root.setAttribute("aria-hidden", "true"), this.bg = document.createElement("div"), this.bg.className = "pswp__bg", this.scrollWrap = document.createElement("div"), this.scrollWrap.className = "pswp__scroll-wrap", this.container = document.createElement("div"), this.container.className = "pswp__container";
		let r = () => {
			let e = document.createElement("div");
			return e.className = "pswp__item", this.container.append(e), {
				el: e,
				index: -1
			};
		};
		this.holders = [
			r(),
			r(),
			r()
		], this.ui = this.buildUi(), this.scrollWrap.append(this.container, this.ui.root), this.root.append(this.bg, this.scrollWrap);
	}
	buildUi() {
		let e = document.createElement("div");
		e.className = "pswp__ui";
		let t = document.createElement("div");
		t.className = "pswp__top-bar";
		let n = document.createElement("div");
		n.className = "pswp__counter";
		let r = c("close", "Close (Esc)"), i = c("share", "Share"), a = c("fs", "Toggle fullscreen"), o = c("zoom", "Zoom in/out"), s = c("autoplay", "Slideshow"), l = document.createElement("div");
		l.className = "pswp__preloader", t.append(n, i, a, o, s, r, l);
		let u = document.createElement("div");
		u.className = "pswp__share-modal pswp__share-modal--hidden";
		let d = document.createElement("div");
		d.className = "pswp__share-tooltip", u.append(d);
		let f = c("arrow--left", "Previous (arrow left)"), p = c("arrow--right", "Next (arrow right)"), m = document.createElement("div");
		m.className = "pswp__caption";
		let h = document.createElement("div");
		return h.className = "pswp__caption__center", m.append(h), e.append(t, u, f, p, m), r.addEventListener("click", () => {
			this.close();
		}), f.addEventListener("click", () => {
			this.prev();
		}), p.addEventListener("click", () => {
			this.next();
		}), o.addEventListener("click", () => {
			this.toggleZoom();
		}), a.addEventListener("click", () => {
			this.toggleFullscreen();
		}), i.addEventListener("click", () => {
			this.toggleShareModal();
		}), s.addEventListener("click", () => {
			this.toggleAutoplay();
		}), {
			root: e,
			caption: m,
			counter: n,
			closeBtn: r,
			prevBtn: f,
			nextBtn: p,
			zoomBtn: o,
			fsBtn: a,
			autoplayBtn: s,
			shareBtn: i,
			shareModal: u,
			preloader: l
		};
	}
	get currItem() {
		return this.items[this.currentIndex];
	}
	getLoopedIndex(e) {
		let t = this.items.length;
		return e > t - 1 ? e - t : e < 0 ? t + e : e;
	}
	open() {
		document.body.append(this.root), document.body.style.overflow = "hidden", this.lastFocusedEl = document.activeElement instanceof HTMLElement ? document.activeElement : null, this.updateSize();
		for (let e = 0; e < 3; e++) {
			let n = this.currentIndex + e - 1;
			this.setContent(t(this.holders, e), n);
		}
		this.calculateItemSize(this.currItem), this.updateCurrZoomItem(), this.applyPan(), this.isOpen = !0, this.root.setAttribute("aria-hidden", "false"), document.addEventListener("keydown", this.onKeyDown, !0), window.addEventListener("resize", this.onResize), this.root.addEventListener("wheel", this.onWheel, { passive: !1 }), this.scrollWrap.addEventListener("pointerdown", this.onPointerDown);
		let e = this.options.getThumbBounds?.(this.currentIndex);
		this.playOpenAnimation(e), this.updateUi(), this.root.focus();
	}
	close() {
		if (!this.isOpen) return;
		this.isOpen = !1, this.removeListeners(), this.stopAutoplay(), this.stopRenderLoop(), this.momentumRafId !== void 0 && cancelAnimationFrame(this.momentumRafId);
		let e = this.options.getThumbBounds?.(this.currentIndex);
		this.playCloseAnimation(e, () => {
			this.destroy(), this.options.onClose?.();
		});
	}
	destroy() {
		this.removeListeners(), document.body.style.overflow = "", this.root.remove(), this.lastFocusedEl?.focus(), n === this && (n = void 0);
	}
	removeListeners() {
		document.removeEventListener("keydown", this.onKeyDown, !0), window.removeEventListener("resize", this.onResize), this.root.removeEventListener("wheel", this.onWheel), this.scrollWrap.removeEventListener("pointerdown", this.onPointerDown);
	}
	setContent(e, t) {
		let n = this.getLoopedIndex(t), r = this.items[n];
		if (e.el.innerHTML = "", e.index = n, !r) return;
		let i = document.createElement("div");
		if (i.className = "pswp__zoom-wrap", e.el.append(i), r.loaded && r.img) {
			i.append(r.img), this.calculateItemSize(r), l(r, i);
			return;
		}
		let a = document.createElement("div");
		a.className = "pswp__img-placeholder", i.append(a), this.loadItem(n, r, (t) => {
			e.index === n && (a.remove(), !(t.loadError || !t.img) && (this.calculateItemSize(t), i.append(t.img), l(t, i), n === this.currentIndex && (this.updateCurrZoomItem(), this.applyPan())));
		});
	}
	loadItem(e, t, n) {
		if (t.loaded || t.loading) {
			t.loaded && n(t);
			return;
		}
		t.loading = !0;
		let r = new Image();
		r.className = "pswp__img", r.alt = t.title ?? "", r.addEventListener("load", () => {
			t.loading = !1, t.loaded = !0, t.img = r, this.options.onChange?.(e, t), n(t);
		}), r.addEventListener("error", () => {
			t.loading = !1, t.loadError = !0, n(t);
		}), r.src = t.src;
	}
	calculateItemSize(e) {
		let t = this.viewportSize.x, n = this.viewportSize.y - e.vGapTop, r = t / e.w, i = n / e.h;
		e.fitRatio = Math.min(r, i, 1), e.initialZoomLevel = e.fitRatio;
		let a = e.w * e.fitRatio, o = e.h * e.fitRatio;
		e.boundsCenter = s(Math.round((t - a) / 2), Math.round((n - o) / 2) + e.vGapTop), e.boundsMin = { ...e.boundsCenter }, e.boundsMax = { ...e.boundsCenter }, e.initialPosition = { ...e.boundsCenter };
	}
	panBoundsFor(e, t) {
		let n = e.w * t, r = e.h * t, i = this.viewportSize.x, a = this.viewportSize.y - e.vGapTop, o = s(Math.round((i - n) / 2), Math.round((a - r) / 2) + e.vGapTop);
		return {
			center: o,
			min: s(n > i ? 0 : o.x, r > a ? e.vGapTop : o.y),
			max: s(n > i ? Math.round(i - n) : o.x, r > a ? Math.round(a - r) + e.vGapTop : o.y)
		};
	}
	applyPan() {
		let e = u(this.holders[1]);
		if (!e) return;
		let t = this.zoomLevel / this.currItem.fitRatio;
		e.style.transform = `translate3d(${String(this.panOffset.x)}px, ${String(this.panOffset.y)}px, 0) scale(${String(t)})`;
	}
	setMainScroll(e) {
		this.mainScrollPos = e, this.container.style.transform = `translate3d(${String(e)}px, 0, 0)`;
	}
	updateSize() {
		this.viewportSize = s(this.scrollWrap.clientWidth, this.scrollWrap.clientHeight), this.slideSize = s(this.viewportSize.x + Math.round(this.viewportSize.x * .12), this.viewportSize.y), this.setMainScroll(this.slideSize.x * this.positionIndex);
		for (let e = 0; e < 3; e++) {
			let n = t(this.holders, e);
			n.el.style.transform = `translate3d(${String((e + this.containerShiftIndex) * this.slideSize.x)}px, 0, 0)`;
			let r = this.items[n.index];
			if (r?.loaded === !0) {
				this.calculateItemSize(r);
				let e = u(n);
				e && l(r, e);
			}
		}
		this.updateCurrZoomItem(), this.applyPan();
	}
	updateCurrZoomItem() {
		let e = this.panBoundsFor(this.currItem, this.currItem.initialZoomLevel);
		this.startZoomLevel = this.zoomLevel = this.currItem.initialZoomLevel, this.panOffset = { ...e.center };
	}
	goTo(e) {
		let t = this.getLoopedIndex(e), n = t - this.currentIndex;
		this.indexDiff = n, this.currentIndex = t, this.positionIndex -= n, this.setMainScroll(this.slideSize.x * this.positionIndex), this.updateCurrItem();
	}
	next() {
		this.goTo(this.currentIndex + 1);
	}
	prev() {
		this.goTo(this.currentIndex - 1);
	}
	updateCurrItem() {
		if (this.indexDiff === 0) return;
		let e = Math.abs(this.indexDiff);
		e >= 3 && (this.containerShiftIndex += this.indexDiff + (this.indexDiff > 0 ? -3 : 3), e = 3);
		for (let t = 0; t < e; t++) if (this.indexDiff > 0) {
			let n = this.holders.shift();
			this.holders.push(n), this.containerShiftIndex++, n.el.style.transform = `translate3d(${String((this.containerShiftIndex + 2) * this.slideSize.x)}px, 0, 0)`, this.setContent(n, this.currentIndex - e + t + 2);
		} else {
			let n = this.holders.pop();
			this.holders.unshift(n), this.containerShiftIndex--, n.el.style.transform = `translate3d(${String(this.containerShiftIndex * this.slideSize.x)}px, 0, 0)`, this.setContent(n, this.currentIndex + e - t - 2);
		}
		this.indexDiff = 0, this.calculateItemSize(this.currItem), this.updateCurrZoomItem(), this.applyPan(), this.updateUi(), this.options.onChange?.(this.currentIndex, this.currItem);
	}
	onPointerDown = (e) => {
		if (e.button > 0 || (e.target instanceof Element ? e.target : null)?.closest("a, button") && this.pointers.size === 0) return;
		e.preventDefault(), this.pointers.set(e.pointerId, s(e.pageX, e.pageY)), this.scrollWrap.setPointerCapture(e.pointerId), this.scrollWrap.addEventListener("pointermove", this.onPointerMove), this.scrollWrap.addEventListener("pointerup", this.onPointerUp), this.scrollWrap.addEventListener("pointercancel", this.onPointerUp);
		let t = this.pointers.size;
		if ((!this.isDragging || t === 1) && (this.isDragging = this.isFirstMove = !0, this.zoomStarted = this.opacityChanged = this.verticalDragInitiated = this.mainScrollShifted = this.moved = this.wasOverInitialZoom = !1, this.direction = null, this.startPanOffset = { ...this.panOffset }, this.currPanDist = s(), this.startPoint = this.currPoint = s(e.pageX, e.pageY), this.startMainScrollPos = this.slideSize.x * this.positionIndex, this.posPoints = [{
			t: performance.now(),
			x: e.pageX,
			y: e.pageY
		}], this.gestureCheckSpeedTime = this.gestureStartTime = performance.now(), this.startRenderLoop()), !this.isZooming && t > 1) {
			let e = [...this.pointers.values()];
			this.startZoomLevel = this.zoomLevel, this.isZooming = !0, this.currPanDist = s(), this.startPanOffset = { ...this.panOffset };
			let [t, n] = [e[0], e[1]];
			this.currCenterPoint = s((t.x + n.x) / 2, (t.y + n.y) / 2), this.midZoomPoint = s(Math.abs(this.currCenterPoint.x) - this.panOffset.x, Math.abs(this.currCenterPoint.y) - this.panOffset.y), this.startPointsDistance = Math.hypot(t.x - n.x, t.y - n.y);
		}
	};
	pendingMove;
	onPointerMove = (e) => {
		e.preventDefault();
		let t = this.pointers.get(e.pointerId);
		if (t && (t.x = e.pageX, t.y = e.pageY), this.isDragging) {
			if (!this.direction && !this.moved && !this.isZooming) {
				if (this.mainScrollPos !== this.slideSize.x * this.positionIndex) this.direction = "h";
				else {
					let t = Math.abs(e.pageX - this.currPoint.x) - Math.abs(e.pageY - this.currPoint.y);
					Math.abs(t) >= 10 && (this.direction = t > 0 ? "h" : "v");
				}
			}
			this.pendingMove = e;
		}
	};
	startRenderLoop() {
		this.stopRenderLoop();
		let e = () => {
			this.isDragging && (this.rafId = requestAnimationFrame(e), this.renderMovement());
		};
		this.rafId = requestAnimationFrame(e);
	}
	stopRenderLoop() {
		this.rafId !== void 0 && (cancelAnimationFrame(this.rafId), this.rafId = void 0);
	}
	renderMovement() {
		if (!this.pendingMove) return;
		let e = [...this.pointers.values()], t = e[0];
		this.isZooming && e.length > 1 ? this.renderPinchZoom(t, e[1]) : this.renderPanOrScroll(t), this.pendingMove = void 0;
	}
	renderPinchZoom(e, t) {
		this.currPoint = e, this.zoomStarted ||= !0;
		let n = Math.hypot(e.x - t.x, e.y - t.y), i = 1 / this.startPointsDistance * n * this.startZoomLevel;
		i > this.currItem.initialZoomLevel + this.currItem.initialZoomLevel / 15 && (this.wasOverInitialZoom = !0);
		let a = this.currItem.initialZoomLevel, o = r;
		if (i < a) {
			if (!this.wasOverInitialZoom && this.startZoomLevel <= this.currItem.initialZoomLevel) {
				let e = 1 - (a - i) / (a / 1.2);
				this.setBgOpacity(e), this.opacityChanged = !0;
			} else i = a - Math.min((a - i) / a, 1) * (a / 3);
		} else i > o && (i = o + Math.min((i - o) / (a * 6), 1) * a);
		let c = s((e.x + t.x) / 2, (e.y + t.y) / 2);
		this.currPanDist.x += c.x - this.currCenterPoint.x, this.currPanDist.y += c.y - this.currCenterPoint.y, this.currCenterPoint = c, this.panOffset = s(this.calculatePanOffset("x", i), this.calculatePanOffset("y", i)), this.zoomLevel = i, this.applyPan();
	}
	renderPanOrScroll(e) {
		let t = s(e.x - this.currPoint.x, e.y - this.currPoint.y);
		if (this.direction && (this.isFirstMove && (this.isFirstMove = !1, Math.abs(t.x) >= 10 && (t.x -= e.x - this.startPoint.x), Math.abs(t.y) >= 10 && (t.y -= e.y - this.startPoint.y)), this.currPoint = e, t.x !== 0 || t.y !== 0)) {
			if (this.direction === "v" && !this.canPan()) {
				this.currPanDist.y += t.y, this.panOffset.y += t.y;
				let e = this.verticalDragOpacityRatio();
				this.verticalDragInitiated = !0, this.setBgOpacity(e), this.applyPan();
				return;
			}
			if (performance.now() - this.gestureCheckSpeedTime > 50) {
				let t = {
					t: performance.now(),
					x: e.x,
					y: e.y
				};
				this.posPoints = this.posPoints.length > 2 ? [...this.posPoints.slice(1), t] : [...this.posPoints, t], this.gestureCheckSpeedTime = performance.now();
			}
			this.moved = !0, this.panOrMoveMainScroll("x", t) || (this.panOrMoveMainScroll("y", t), this.panOffset.x = Math.round(this.panOffset.x), this.panOffset.y = Math.round(this.panOffset.y), this.applyPan());
		}
	}
	canPan() {
		return this.zoomLevel !== this.currItem.initialZoomLevel;
	}
	verticalDragOpacityRatio() {
		let e = this.panOffset.y - this.currItem.initialPosition.y;
		return 1 - Math.abs(e / (this.viewportSize.y / 2));
	}
	setBgOpacity(e) {
		this.bgOpacity = e, this.bg.style.opacity = String(e);
	}
	calculatePanOffset(e, t) {
		let n = this.midZoomPoint[e];
		return this.startPanOffset[e] + this.currPanDist[e] + n - n * (t / this.startZoomLevel);
	}
	panOrMoveMainScroll(e, t) {
		let n = this.panBoundsFor(this.currItem, this.zoomLevel), r = this.panOffset[e] + t[e], i = r > n.min[e] || r < n.max[e] ? .35 : 1;
		return e === "x" && this.direction === "h" && !this.zoomStarted ? this.resolveHorizontalScrollOrPan(t, n, r, i) : (!this.mainScrollAnimating && !this.mainScrollShifted && this.zoomLevel > this.currItem.fitRatio && (this.panOffset[e] += t[e] * i), !1);
	}
	resolveHorizontalScrollOrPan(e, t, n, r) {
		let i = this.mainScrollPos + e.x, a = this.mainScrollPos - this.startMainScrollPos, { newMainScrollPos: o, newPanPos: s } = e.x > 0 ? this.scrollTargetDraggingRight(t, n, i, a) : this.scrollTargetDraggingLeft(t, n, i, a);
		return o !== void 0 && (this.setMainScroll(o), this.mainScrollShifted = o !== this.startMainScrollPos), t.min.x !== t.max.x && (s === void 0 ? this.mainScrollShifted || (this.panOffset.x += e.x * r) : this.panOffset.x = s), o !== void 0;
	}
	scrollTargetDraggingRight(e, t, n, r) {
		return ((t > e.min.x ? e.min.x - this.startPanOffset.x : 0) <= 0 || r < 0) && this.items.length > 1 ? { newMainScrollPos: r < 0 && n > this.startMainScrollPos ? this.startMainScrollPos : n } : e.min.x === e.max.x ? {} : { newPanPos: t };
	}
	scrollTargetDraggingLeft(e, t, n, r) {
		return ((t < e.max.x ? this.startPanOffset.x - e.max.x : 0) <= 0 || r > 0) && this.items.length > 1 ? { newMainScrollPos: r > 0 && n < this.startMainScrollPos ? this.startMainScrollPos : n } : e.min.x === e.max.x ? {} : { newPanPos: t };
	}
	releasePointer(e) {
		this.pointers.delete(e.pointerId), this.scrollWrap.removeEventListener("pointermove", this.onPointerMove), this.scrollWrap.removeEventListener("pointerup", this.onPointerUp), this.scrollWrap.removeEventListener("pointercancel", this.onPointerUp);
		let n = this.pointers.size;
		return n === 1 && (this.startPoint = t([...this.pointers.values()], 0)), n === 0 && !this.direction && !this.mainScrollAnimating && !this.moved && !this.zoomStarted && this.handleTap(e), n === 0 && (this.isDragging = !1, this.stopRenderLoop()), this.isZooming && n < 2 && (this.isZooming = !1), this.pendingMove = void 0, n;
	}
	onPointerUp = (e) => {
		let t = this.releasePointer(e);
		if (!this.moved && !this.zoomStarted && !this.mainScrollAnimating && !this.verticalDragInitiated || t > 0) return;
		if (this.verticalDragInitiated) {
			this.finishVerticalDrag();
			return;
		}
		let n = this.calculateSwipeSpeed("x");
		if (!((this.mainScrollShifted || this.mainScrollAnimating) && this.finishSwipeMainScroll(n)) && !this.mainScrollAnimating) {
			if (this.zoomStarted) {
				this.completeZoomGesture();
				return;
			}
			!this.mainScrollShifted && this.zoomLevel > this.currItem.fitRatio && this.completePanGesture();
		}
	};
	handleTap(e) {
		let t = performance.now(), n = s(e.pageX, e.pageY), r = Math.abs(n.x - this.lastTapPoint.x) < 25 && Math.abs(n.y - this.lastTapPoint.y) < 25;
		if (t - this.lastTapTime < 300 && r) {
			this.lastTapTime = 0, this.zoomToward(n);
			return;
		}
		this.lastTapTime = t, this.lastTapPoint = n, !(e.target instanceof Element ? e.target : null)?.closest(".pswp__caption, .pswp__top-bar, button") && setTimeout(() => {
			this.lastTapTime === t && this.toggleControls();
		}, 300);
	}
	zoomToward(e) {
		let t = this.currItem.initialZoomLevel;
		this.zoomLevel === t ? this.zoomTo(t < .7 ? 1 : r, e, 333) : this.zoomTo(t, e, 333);
	}
	toggleZoom() {
		this.zoomToward(s(this.viewportSize.x / 2, this.viewportSize.y / 2));
	}
	calculateSwipeSpeed(e) {
		let n, r;
		if (this.posPoints.length > 1) {
			let i = t(this.posPoints, this.posPoints.length - 2);
			n = performance.now() - this.gestureCheckSpeedTime + 50, r = i[e];
		} else n = performance.now() - this.gestureStartTime, r = this.startPoint[e];
		let i = this.currPoint[e] - r, a = Math.abs(i) > 20 ? i / n : 0;
		return Math.abs(a) < .1 && (a = 0), a;
	}
	finishVerticalDrag() {
		if (this.verticalDragOpacityRatio() < .75) {
			this.close();
			return;
		}
		let e = this.panOffset.y, t = this.bgOpacity;
		d(300, a, (n) => {
			this.panOffset.y = (this.currItem.initialPosition.y - e) * n + e, this.setBgOpacity((1 - t) * n + t), this.applyPan();
		});
	}
	finishSwipeMainScroll(e) {
		let t = this.currPoint.x - this.startPoint.x, n = 0;
		t > 30 && e >= 0 ? n = -1 : t < -30 && e <= 0 && (n = 1);
		let r = !1;
		n !== 0 && (this.currentIndex = this.getLoopedIndex(this.currentIndex + n), this.indexDiff += n, this.positionIndex -= n, r = !0);
		let i = this.slideSize.x * this.positionIndex, o = Math.abs(i - this.mainScrollPos), s = Math.abs(e) > 0 ? o / Math.abs(e) : 333;
		s = Math.min(Math.max(s, 250), 400), this.mainScrollAnimating = !0;
		let c = this.mainScrollPos;
		return d(s, a, (e) => {
			this.setMainScroll(c + (i - c) * e);
		}, () => {
			this.mainScrollAnimating = !1, this.mainScrollShifted = !1, r && this.updateCurrItem();
		}), r;
	}
	completeZoomGesture() {
		let e = this.zoomLevel, t = this.currItem.initialZoomLevel, n = r;
		if (this.zoomLevel < t ? e = t : this.zoomLevel > n && (e = n), this.opacityChanged && !this.wasOverInitialZoom && this.zoomLevel < t) {
			this.close();
			return;
		}
		if (this.opacityChanged) {
			let t = this.bgOpacity;
			this.zoomTo(e, void 0, 200, a, (e) => {
				this.setBgOpacity((1 - t) * e + t);
			});
		} else this.zoomTo(e, void 0, 200, a);
	}
	completePanGesture() {
		let e = s(this.calculateSwipeSpeed("x"), this.calculateSwipeSpeed("y"));
		if (Math.abs(e.x) <= .05 && Math.abs(e.y) <= .05) {
			this.bounceBackIfNeeded();
			return;
		}
		this.runMomentum(e);
	}
	bounceBackIfNeeded() {
		let e = this.panBoundsFor(this.currItem, this.zoomLevel);
		["x", "y"].forEach((t) => {
			let n;
			if (this.panOffset[t] > e.min[t] ? n = e.min[t] : this.panOffset[t] < e.max[t] && (n = e.max[t]), n !== void 0) {
				let e = this.panOffset[t];
				d(300, i, (r) => {
					this.panOffset[t] = e + (n - e) * r, this.applyPan();
				});
			}
		});
	}
	runMomentum(e) {
		let t = e.x, n = e.y, r = 1, i = 1, a = performance.now(), o = this.panBoundsFor(this.currItem, this.zoomLevel), s = () => {
			let e = performance.now(), c = e - a;
			a = e, r *= 1 - c / 10 * .050000000000000044, i *= 1 - c / 10 * .050000000000000044, this.panOffset.x += t * r * c, this.panOffset.y += n * i * c, this.applyPan();
			let l = Math.abs(t * r), u = Math.abs(n * i);
			if (l < .05 && u < .05) {
				this.panOffset.x = Math.round(this.panOffset.x), this.panOffset.y = Math.round(this.panOffset.y), this.applyPan(), this.bounceBackIfNeeded();
				return;
			}
			(this.panOffset.x > o.min.x || this.panOffset.x < o.max.x || this.panOffset.y > o.min.y || this.panOffset.y < o.max.y) && (t = 0, n = 0), this.momentumRafId = requestAnimationFrame(s);
		};
		this.momentumRafId = requestAnimationFrame(s);
	}
	zoomTo(e, t, n, r = o, i) {
		t && (this.startZoomLevel = this.zoomLevel, this.midZoomPoint = s(Math.abs(t.x) - this.panOffset.x, Math.abs(t.y) - this.panOffset.y), this.startPanOffset = { ...this.panOffset }, this.currPanDist = s());
		let a = this.panBoundsFor(this.currItem, e), c = s(e === this.currItem.initialZoomLevel ? this.currItem.initialPosition.x : Math.min(Math.max(this.calculatePanOffset("x", e), a.max.x), a.min.x), e === this.currItem.initialZoomLevel ? this.currItem.initialPosition.y : Math.min(Math.max(this.calculatePanOffset("y", e), a.max.y), a.min.y)), l = this.zoomLevel, u = { ...this.panOffset };
		if (n <= 0) {
			this.zoomLevel = e, this.panOffset = c, this.applyPan(), i?.(1);
			return;
		}
		d(n, r, (t) => {
			t === 1 ? (this.zoomLevel = e, this.panOffset = c) : (this.zoomLevel = (e - l) * t + l, this.panOffset = s((c.x - u.x) * t + u.x, (c.y - u.y) * t + u.y)), i?.(t), this.applyPan();
		});
	}
	handleWheel(e) {
		if (this.zoomLevel <= this.currItem.fitRatio) {
			Math.abs(e.deltaY) > 2 ? this.close() : e.preventDefault();
			return;
		}
		e.preventDefault(), e.stopPropagation();
		let t = this.panBoundsFor(this.currItem, this.zoomLevel), n = this.panOffset.x - e.deltaX, r = this.panOffset.y - e.deltaY;
		this.panOffset.x = Math.min(Math.max(n, t.max.x), t.min.x), this.panOffset.y = Math.min(Math.max(r, t.max.y), t.min.y), this.applyPan();
	}
	playOpenAnimation(e) {
		if (this.root.style.opacity = "1", !e) {
			this.setBgOpacity(1);
			return;
		}
		let t = this.currItem, n = t.initialZoomLevel, r = { ...t.initialPosition };
		this.zoomLevel = e.width / t.w, this.panOffset = s(e.left, e.top), this.applyPan(), this.setBgOpacity(.001), requestAnimationFrame(() => {
			d(333, a, (i) => {
				this.zoomLevel = (n - e.width / t.w) * i + e.width / t.w, this.panOffset = s((r.x - e.left) * i + e.left, (r.y - e.top) * i + e.top), this.setBgOpacity(i), this.applyPan();
			});
		});
	}
	playCloseAnimation(e, t) {
		if (!e) {
			d(333, a, (e) => {
				this.setBgOpacity(1 - e), this.root.style.opacity = String(1 - e);
			}, t);
			return;
		}
		let n = this.currItem, r = e.width / n.w, i = this.zoomLevel, o = { ...this.panOffset }, c = this.bgOpacity;
		d(333, a, (t) => {
			this.zoomLevel = (r - i) * t + i, this.panOffset = s((e.left - o.x) * t + o.x, (e.top - o.y) * t + o.y), this.setBgOpacity(c - t * c), this.applyPan();
		}, t);
	}
	updateUi() {
		if (!this.controlsVisible) return;
		this.ui.counter.textContent = `${String(this.currentIndex + 1)} / ${String(this.items.length)}`;
		let e = this.ui.caption.querySelector(".pswp__caption__center");
		e && (e.innerHTML = this.currItem.title ?? ""), this.ui.caption.classList.toggle("pswp__caption--empty", this.currItem.title === void 0 || this.currItem.title === ""), this.ui.root.classList.toggle("pswp__ui--one-slide", this.items.length === 1), this.resetIdleTimer();
	}
	toggleControls() {
		this.controlsVisible = !this.controlsVisible, this.ui.root.classList.toggle("pswp__ui--hidden", !this.controlsVisible), this.controlsVisible && this.updateUi();
	}
	resetIdleTimer() {
		this.idleTimer !== void 0 && clearTimeout(this.idleTimer), this.ui.root.classList.remove("pswp__ui--idle"), this.idleTimer = setTimeout(() => {
			this.ui.root.classList.add("pswp__ui--idle");
		}, 4e3);
	}
	toggleFullscreen() {
		document.fullscreenElement ? document.exitFullscreen() : this.root.requestFullscreen();
	}
	toggleShareModal() {
		this.ui.shareModal.classList.toggle("pswp__share-modal--hidden") || this.renderShareLinks();
	}
	renderShareLinks() {
		let e = this.options.shareButtons ?? [], t = this.ui.shareModal.querySelector(".pswp__share-tooltip");
		if (!t) return;
		let n = this.currItem, r = window.location.href, i = this.options.getShareText?.(this.currentIndex) ?? n.title ?? "";
		t.innerHTML = e.map((e) => {
			let t = e.url.replace("{{url}}", encodeURIComponent(r)).replace("{{image_url}}", encodeURIComponent(n.src)).replace("{{raw_image_url}}", n.src).replace("{{text}}", encodeURIComponent(i)), a = e.download === !0 ? " download" : "";
			return `<a href="${t}" target="_blank" rel="noopener" class="pswp__share--${e.id}"${a}>${e.label}</a>`;
		}).join("");
	}
	toggleAutoplay() {
		if (this.autoplayId !== void 0) {
			this.stopAutoplay();
			return;
		}
		let e = this.options.autoplayIntervalMs ?? 3500;
		this.ui.autoplayBtn.classList.add("pswp__button--autoplay-active"), this.autoplayId = setInterval(() => {
			this.next();
		}, e);
	}
	stopAutoplay() {
		this.autoplayId !== void 0 && (clearInterval(this.autoplayId), this.autoplayId = void 0, this.ui.autoplayBtn.classList.remove("pswp__button--autoplay-active"));
	}
};
function y(e, t, r) {
	e.length !== 0 && (n?.destroy(), n = new v(e.map(_), t, r), n.open());
}
function b(e, t) {
	if (t.button > 0 || t.shiftKey || t.altKey || t.metaKey || t.ctrlKey) return;
	t.preventDefault();
	let n = f.get(e) ?? {}, r = n.getItems?.() ?? [], { index: i } = h(e, n);
	y(r, n.index ?? i, n);
}
//#endregion
//#region ../piwigo16-themes/bootstrap_darkroom_17.0.0/js/gallery.ts
var x = 1335, S = 767, C = [], w = null;
function T(e, t) {
	let n = e.getAttribute(t);
	if (n === null || n === "") return;
	let r = Number(n);
	return Number.isFinite(r) ? r : void 0;
}
function E(e) {
	let t = window.innerWidth * window.devicePixelRatio >= x, n = (t) => {
		let n = e.getAttribute(`data-${t}-url`);
		if (n !== null) return {
			src: n,
			w: T(e, `data-${t}-w`) ?? 0,
			h: T(e, `data-${t}-h`) ?? 0
		};
	};
	return t ? n("xlarge") ?? n("large") ?? n("medium") : n("large") ?? n("xlarge") ?? n("medium");
}
function D(t) {
	let n = t.getAttribute("data-name") ?? "", r = t.getAttribute("data-description") ?? "", i = `<div>${e(n)}</div>`;
	return r === "" ? i : `${i}<ul><li>${e(r)}</li></ul>`;
}
function O(e) {
	let t = [], n = [];
	for (let r of e) {
		let e = E(r);
		n.push({
			src: e.src,
			w: e.w,
			h: e.h,
			title: D(r)
		});
		let i = r.getAttribute("data-video-url"), a = T(r, "data-video-w"), o = T(r, "data-video-h");
		t.push({
			isVideo: i !== null,
			...i === null ? {} : { videoUrl: i },
			...a === void 0 ? {} : { videoWidth: a },
			...o === void 0 ? {} : { videoHeight: o }
		});
	}
	return C = t, n;
}
function k() {
	w?.remove(), w = null;
}
function A(e) {
	k();
	let t = C[e];
	if (t === void 0 || !t.isVideo || t.videoUrl === void 0) return;
	let n = document.querySelector(".pswp__scroll-wrap");
	if (n === null) return;
	let r = document.createElement("div");
	r.className = "darkroom-pswp-video";
	let i = document.createElement("video");
	i.src = t.videoUrl, i.controls = !0, i.autoplay = !0, r.append(i), n.append(r), w = r;
}
function j() {
	let e = document.querySelectorAll(".darkroom-share-buttons a");
	return Array.from(e).map((e, t) => ({
		id: `darkroom-${String(t)}`,
		label: e.textContent?.trim() ?? e.title,
		url: e.href
	}));
}
function M() {
	let e = document.querySelector(".darkroom-carousel");
	if (e === null || e.getAttribute("data-photoswipe-enabled") !== "1") return;
	let t = e.getAttribute("data-thumbnail-link-to") ?? "picture";
	if (t === "picture") return;
	let n = window.matchMedia(`(max-width: ${String(S)}px)`).matches;
	if (t === "photoswipe_mobile_only" && !n) return;
	let r = Array.from(e.querySelectorAll(".darkroom-carousel-item")).filter((e) => E(e) !== void 0);
	if (r.length === 0) return;
	let i = T(e, "data-photoswipe-interval-ms"), a = j();
	g(r, {
		rel: "darkroom-carousel",
		getItems: () => O(r),
		getThumbBounds: (e) => r[e]?.getBoundingClientRect(),
		...a.length > 0 ? { shareButtons: a } : {},
		...i === void 0 ? {} : { autoplayIntervalMs: i },
		onChange: A,
		onClose: k
	});
}
M();
//#endregion
