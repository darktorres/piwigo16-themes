<?php
/*
Theme Name: Slide
Version: 2.8
Description: theme Slide pour Piwigo.
Theme URI: http://piwigo.org/ext/extension_view.php?eid=688
Author:Miklfe [piwitheme.fr]
Author URI: http://piwitheme.fr 
*/

global $conf, $user, $Slide;


$Slide = array_merge( unserialize( $conf['Slide'] ), (array)$Slide );

				
$themeconf = array(
	'name'						=> 'Slide',
	'parent'					=> 'elegant',
	'load_parent_css' 			=> true,
	'load_parent_local_head'	=> false,
	'local_head'  				=> 'local_head.tpl',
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
add_event_handler('get_index_derivative_params', 'derivative_params_thumb_defaut', EVENT_HANDLER_PRIORITY_NEUTRAL+1 );
function derivative_params_thumb_defaut($default)
{
  if (pwg_get_session_var('index_deriv')===null)
  {
    return ImageStdParams::get_by_type(IMG_XXSMALL);
  }
  return $default;
}

add_event_handler('loc_end_page_header', 'load_Slide' );

function load_Slide()
{
global $user; 

if($user['theme']=='Slide')
		{include('Slide.php');}
}

?>