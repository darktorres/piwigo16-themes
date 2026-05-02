<?php
/*
Theme Name: PwgCarbon_dft
Version: 1.6
Description: theme PwgCarbon_dft pour Piwigo.
Theme URI: http://piwigo.org/ext/extension_view.php?eid=639
Author:Miklfe [piwitheme.fr]
Author URI: http://piwitheme.fr 
*/



load_language('theme.lang', PHPWG_THEMES_PATH.'PwgCarbon_dft/');

				
$themeconf = array(
	'name'						=> 'PwgCarbon_dft',
	'parent'					=> 'default',
	'load_parent_css' 			=> true,
	'load_parent_local_head'	=> false,
	'local_head'  				=> 'local_head.tpl',
	'icon_dir' 					=> 'themes/PwgCarbon_dft/icon/',

	);



add_event_handler('get_categories_menu_sql_where', 'mic_get_categories_menu_sql_where', EVENT_HANDLER_PRIORITY_NEUTRAL, 3 );
if(!function_exists('mic_get_categories_menu_sql_where'))
{
	function mic_get_categories_menu_sql_where($where){	
		global $page;
			$where = '1';
		return $where;
	}

}


  
  
?>