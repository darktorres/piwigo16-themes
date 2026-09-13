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
	document.querySelector("#content.darkroom-content")?.classList.toggle("is-list-view", e === "list"), document.querySelector("#btn-grid")?.classList.toggle("is-active", e === "grid"), document.querySelector("#btn-list")?.classList.toggle("is-active", e === "list");
	let t = r("darkroom_view_cookie_path");
	document.cookie = `pwg_ext_bootstrap_darkroom_view=${e};path=${t}`;
}
document.querySelector("#btn-grid")?.addEventListener("click", () => {
	i("grid");
}), document.querySelector("#btn-list")?.addEventListener("click", () => {
	i("list");
});
//#endregion
