{combine_script id='hoverIntent' load='footer' require='jquery' path='themes/Junk/js/jquery.hoverIntent.js'}
{combine_script id='columnizer' load='footer' require='jquery' path='themes/Junk/js/jquery.columnizer.js'}
{combine_script id='menu' load='footer' require='jquery' path='themes/Junk/js/menu.js'}
{combine_script id='punk' load='footer'  path='themes/Junk/js/junk.js'}
{footer_script}
  var  p_pict_descr = "on", p_pict_comment = "off";
{/footer_script}

{if $BODY_ID=='thePicturePage'}
	{combine_script id='scripts_pp' load='footer' require='jquery' path='themes/Junk/js/scripts_pp.js'}
{/if}

{combine_css id='color' path='themes/Junk/theme_color.css' template=true}
