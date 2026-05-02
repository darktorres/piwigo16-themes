{php}
	global $template, $stripped;
	$template->assign( 'stripped', $stripped );
{/php}

{if ($BODY_ID=='theCategoryPage')}
	{combine_script id='scripts-slide' load='header' path='themes/stripped-slide/js/scripts-slide.js'}
{/if}
