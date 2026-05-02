<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN"
"http://www.w3.org/TR/html4/strict.dtd">
<html lang="{LANG}" dir="{DIR}">
<head>
<meta http-equiv="Content-Type" content="text/html; charset={CONTENT_ENCODING}">
<!-- BIG FIX ME BELOW (paths) -->
<link rel="stylesheet" type="text/css" href="template/jillij/default-layout.css">
<link rel="stylesheet" type="text/css" href="template/jillij/default-colors.css">
<!-- the next css is used to fix khtml (Konqueror/Safari) issue
the "text/nonsense" prevents geko based browsers to load it -->
<link rel="stylesheet" type="text/nonsense" href="template/jillij/fix-khtml.css">
<link rel="stylesheet" type="text/css" media="print" href="template/jillij/print.css">
<!-- AN OTHER FIX ME -->
<style type="text/css">
.notDoneYet {
        background: yellow;
        color: red;
}

	body
	{
	background: url("template/jillij/images/kubrickbgcolor.jpg");
	}

	#theHeader
	{
		background: url("template/jillij/images/kubrickheader.jpg") no-repeat bottom;
		border: none;
    	margin-left: auto;
    	margin-right: auto;
    	padding: 14px 0 0 0;
		height: 198px;
		width: 758px;
		width: 100%;
	}

	#smallHeader
	{
		background: url("template/jillij/images/kubricksmallheader.jpg") no-repeat bottom;
		border: none;
    	margin-left: auto;
    	margin-right: auto;
    	padding: 14px 0 0 0;
		height: 15px;
		width: 758px;
		width: 100%;
	}

	#the_page {
		background: url("template/jillij/images/kubrickbgwide.jpg") repeat-y top;
		border: none;
    	margin-left: auto;
    	margin-right: auto;
    	padding: 0 0 0 0;
		width: 758px;
		width: 100%;
	}

	#footer {
		background: url("template/jillij/images/kubrickfooter.jpg") no-repeat bottom;
		border: none;
		height: 61px;
    	margin-left: auto;
    	margin-right: auto;
    	padding: 0 0 0 0;
		width: 758px;
		width: 100%;
	}

</style>
<!-- BEGIN refresh -->
<meta http-equiv="refresh" content="{REFRESH_TIME};url={U_REFRESH}">
<!-- END refresh -->
<title>{GALLERY_TITLE}:{PAGE_TITLE}</title>
<script type="text/javascript" src="include/scripts.js"></script>
<!--[if gte IE 5.5000]>
<script type="text/javascript" src="include/pngfix.js"></script>
<![endif]-->
<script type="text/javascript">
	var CurrentPath=location.pathname.split("/");
	var File=CurrentPath[CurrentPath.length-1].split(".");
	var Name=File[0];
	if (Name=='category' || Name=='admin')
	{
		document.write('<!--[if lte IE 6]><style type="text/css" media="screen, tv, projection">@import "template/jillij/ie.css";body { behavior:url("template/jillij/code/ADxMenu.htc"); }</style><![endif]-->');
	}
	else
	{
	document.write('');
	}
</script>
</head>

<body id="{BODY_ID}">
<script type="text/javascript">
	var CurrentPath=location.pathname.split("/");
	var File=CurrentPath[CurrentPath.length-1].split(".");
	var Name=File[0];
	if (Name=='category' || Name=='admin' || Name=='popuphelp')
	{
		document.write('<div id="theHeader"><h1>{GALLERY_TITLE}</h1><p>{GALLERY_DESCRIPTION}</p></div>');
	}
	else
	{
		document.write('<div id="smallHeader"></div>');
	}
</script>
<div id="the_page">
