{if $load_css} 
	<!--[if lt IE 7]>
		<link rel="stylesheet" type="text/css" href="{$ROOT_URL}themes/strippedwhite/fix-ie5-ie6.css">
	<![endif]-->
	<!--[if lt IE 8]>
		<link rel="stylesheet" type="text/css" href="{$ROOT_URL}themes/strippedwhite/fix-ie7.css">
	<![endif]-->
	{combine_css path="themes/default/print.css" order=-10}

	{if !$strippedwhite.noLowercase}
		{combine_css path="themes/`$theme.id`/lowercase.css" order=-10}
	{/if}

{/if}

	{if $BODY_ID=='theCategoryPage' || $BODY_ID=='thePicturePage'}
		{include file='config.js.tpl'}
	{/if}

	{if ($BODY_ID=='theCategoryPage')}
		{combine_script id='scripts-tcp' load='header' require='jquery.effects.blind' path='themes/strippedwhite/js/scripts-tcp.js'}
	{/if}

	{if $BODY_ID=='thePicturePage'}
		{combine_script id='scripts-tpp' load='header' require='jquery' path='themes/strippedwhite/js/scripts-tpp.js'}
	{/if}

	{if ($BODY_ID=='theMapListPage')}
		{combine_script id='scripts-tml' load='header' require='jquery' path='themes/strippedwhite/js/scripts-tml.js'}
	{/if}


  <script type="text/javascript">
    document.documentElement.className = 'js';
  </script>
