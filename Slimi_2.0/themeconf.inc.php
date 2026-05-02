<?php
/*
Theme Name: Slimi
Version: 2.0
Description: Piwigo theme.
Theme URI: http://piwigo.org/ext/extension_view.php?eid=644
Author:Miklfe [piwitheme.fr]
Author URI: http://piwitheme.fr
*/


	global $conf, $user, $Slimi, $template;

$themeconf = array(
	'name'  		=> 'Slimi',
	'parent' 		=> 'Slim',
	'local_head'	=> 'local_head.tpl',


);



$Slimi = array_merge( unserialize( $conf['Slimi'] ), (array)$Slimi );



if($Slimi['lytebox_slimi']=='1')
{
   add_event_handler('blockmanager_apply', 'no_comm' );
   function no_comm( $menu_ref_arr )
{
    $menu = & $menu_ref_arr[0];
	$block = $menu->get_block( 'mbMenu' );
	unset( $block->data['comments'] );
}
}


add_event_handler('init', 'load_Slimi' );
function load_Slimi()
{
	include('slimi.php');
}
?>