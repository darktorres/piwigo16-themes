<?php
/*
Theme Name: Wood
Version: 1.1
Description: Piwigo theme.
Theme URI: http://piwigo.org/ext/extension_view.php?eid=641
Author: Miklfe
Author URI: http://piwigo.org
*/
$themeconf = array(
  'name'  => 'Wood',
  'parent' => 'PwgCarbon_dft',
  'local_head'  => 'local_head.tpl'
);


add_event_handler('loc_begin_index', 'modify_nb_thumbnail_page');
function modify_nb_thumbnail_page()
{
global $user, $page;
	$user['nb_image_page']=999;
	$page['nb_image_page']=999;

}


?>
