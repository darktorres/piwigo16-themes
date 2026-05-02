<?php
/*
Theme Name: Gally/Minimalist
Version: 1.5.0
Description: simple white minimalist theme
Theme URI: http://piwigo.org/ext/extension_view.php?eid=629
Author: Grum
Author URI: http://www.grum.fr
*/

include_once(PHPWG_THEMES_PATH.'gally-default/admin/GallyFunctions.class.inc.php');

$themeconf = array(
  'name' => 'gally-minimalist',
  'theme' => 'gally-minimalist',
  'parent' => 'gally-default',
  'icon_dir' => 'themes/gally-minimalist/icon',
  'mime_icon_dir' => 'themes/gally-minimalist/icon/mimetypes/',
);

GallyFunctions::expandMenu($themeconf['theme']);

?>
