<?php
/*
Theme Name: Slim
Version: 2.0
Description: Slim.
Theme URI: http://piwigo.org/ext/extension_view.php?eid=643
Author:Miklfe [piwitheme.fr]
Author URI: http://piwitheme.fr 
*/


	global $conf, $user, $Slim;

$themeconf = array(
	'name'  		=> 'Slim',
	'parent' 		=> 'default',
	'local_head'	=> 'local_head.tpl',


);

load_language('theme.lang', PHPWG_THEMES_PATH.'Full_Background/');


$Slim = array_merge( unserialize( $conf['Slim'] ), (array)$Slim );



add_event_handler('loc_begin_index', 'modify_nb_thumbnail_page');
if(!function_exists('modify_nb_thumbnail_page'))
{
	function modify_nb_thumbnail_page()
	{
	global $user, $page, $conf;
		$page['nb_image_page']=999;
		$conf['nb_categories_page']=999;
	}
}

add_event_handler('loc_begin_index', 'block_expand');
if(!function_exists('block_expand'))
{
	function block_expand()
	{
	global $user;
		$user['expand']=true;
	}
}

add_event_handler('init', 'load_Slim' );
function load_Slim()
{
	include('Slim.php');
}

if($user['theme']=='Slim')
{
if($Slim['style_slim']=='2')
{
   add_event_handler('blockmanager_apply', 'sans_comm' );
   function sans_comm( $menu_ref_arr )
{
    $menu = & $menu_ref_arr[0];
	$block = $menu->get_block( 'mbMenu' );
	unset( $block->data['comments'] );
}
}
}
?>