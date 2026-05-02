<?php
/*
Theme Name: PwgCarbon
Version: 1.4
Description: theme PwgCarbon pour Piwigo.
Theme URI: http://piwigo.org/ext/extension_view.php?eid=640
Author:Miklfe [piwitheme.fr]
Author URI: http://piwitheme.fr
*/

	global $conf, $user, $PwgCarbon, $template;
			
				
$themeconf = array(
	'name'						=> 'PwgCarbon',
	'parent'					=> 'PwgCarbon_dft',
	'load_parent_css' 			=> true,
	'load_parent_local_head'	=> false,
	'local_head'  				=> 'local_head.tpl',
	'admin_icon_dir'			=> 'themes/default/icon/admin',
	'mime_icon_dir' 			=> 'themes/default/icon/mimetypes/',
	);

add_event_handler('init', 'load_PwgCarbon' );
function load_PwgCarbon()
{
	include('PwgCarbon.php');
	}

?>