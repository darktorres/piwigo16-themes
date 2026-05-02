{php}
	global $template, $stripped;
	$template->assign( 'stripped', $stripped );
{/php}

<!--[if lt IE 7]>{include file='ie6.tpl'}<![endif]-->

{if ($BODY_ID=='theCategoryPage')}
	{combine_script id='galleriaScript' require='jquery' load='header' path='themes/stripped-galleria/galleria/galleria-1.2.6.min.js'}
	{combine_script id='galleriaHistoryScript' require='jquery,galleriaScript' load='header' path='themes/stripped-galleria/galleria/plugins/history/galleria.history.min.js'}
	{if ($stripped.themeStyle == 'white')}
		{combine_script id='galleriaTheme' require='galleriaScript' load='footer' path='themes/stripped-galleria/galleria/themes/classicwhite/galleria.classic.min.js'}
	{else}
		{combine_script id='galleriaTheme' require='galleriaScript' load='footer' path='themes/stripped-galleria/galleria/themes/classic/galleria.classic.min.js'}
	{/if}
{/if}
