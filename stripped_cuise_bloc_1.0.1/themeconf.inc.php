<?php
/*
Theme Name: Cuise stripped & columns
Version: 1.0.1
Description: Cuise theme (sous-thème de stripped_black_bloc)
Theme URI: http://piwigo.org/ext/extension_view.php?eid=652
Author: cljosse 
Author URI: http://cl.josse.free.fr
*/


global $themeconf ;
 

$themeconf = array(
  'name' => 'stripped_cuise_bloc',
  'theme_dir' => 'stripped_cuise_bloc',
  'img_dir' => 'themes/stripped_cuise_bloc/images',

  'parent' => 'stripped_black_bloc',
  'icon_dir' => 'themes/stripped_cuise_bloc/icon',

  'admin_icon_dir' => 'themes/default/icon/admin',
  'mime_icon_dir' => 'themes/default/icon/mimetypes/',
  'local_head' => 'local_head.tpl',
  'load_parent_local_head' => true,
);

?>
