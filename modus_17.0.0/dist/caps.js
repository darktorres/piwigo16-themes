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
//#region ../piwigo16-themes/modus_17.0.0/js/caps.ts
if (r("modus_caps_needed")) {
	let e = r("modus_caps_cookie_path");
	try {
		let t = window.devicePixelRatio || 1;
		document.cookie = `pwg_ext_modus_caps=${t}x${document.documentElement.clientWidth}x${document.documentElement.clientHeight};path=${e}`;
	} catch {
		document.cookie = `pwg_ext_modus_caps=1x1x1;path=${e}`;
	}
}
//#endregion
