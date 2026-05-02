<?php





/*





Theme Name: strippedbage





Version: 2.2.1



Description: strippedbage Theme





Theme URI: http://piwigo.org/ext/extension_view.php?eid=536





Author: Julien Capitaine (Zaphod on Piwigo forums)
Reskin: by Steven




Author URI: http://www.audreyetjulien.fr/galerie





*/

















// Need upgrade?











global $conf;











if (!isset($conf['strippedbage']))





  include(PHPWG_THEMES_PATH.'strippedbage/admin/upgrade.inc.php');











add_event_handler('loc_begin_page_header', 'set_config_values');











function set_config_values()





{





	global $conf, $template;











	$config = unserialize( $conf['strippedbage'] );





	$template->assign( 'strippedbage', $config );





}





	





$themeconf = array(





  'parent' => 'default',





  'load_parent_css' => false,





  'load_parent_local_head' => false,





  'name' => 'strippedbage',





  'theme_dir' => 'strippedbage',





  'icon_dir' => 'themes/strippedbage/icon',





  'admin_icon_dir' => 'themes/default/icon/admin',





  'mime_icon_dir' => 'themes/default/icon/mimetypes/',





  'local_head' => 'local_head.tpl',

  

);











load_language('theme.lang', PHPWG_THEMES_PATH.'strippedbage/');











pwg_set_session_var('show_metadata', true);











// max number of thumbnails by page 











add_event_handler('loc_begin_index', 'modify_nb_thumbnail_page');





function modify_nb_thumbnail_page()





{





	global $user, $page;





	{





		$maxth=15;





		$user['nb_image_page']=$maxth;





		$page['nb_image_page']=$maxth;





	}





}











?>