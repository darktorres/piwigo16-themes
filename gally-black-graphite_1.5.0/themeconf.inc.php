<?php
/*
Theme Name: Gally/Black-graphite
Version: 1.5.0
Description: simple dark-grey theme (inspired from Zaphod's theme <STRIPPED>)
Theme URI: http://piwigo.org/ext/extension_view.php?eid=485
Author: Grum
Author URI: http://www.grum.fr
*/

include_once(PHPWG_THEMES_PATH.'gally-default/admin/GallyFunctions.class.inc.php');

$themeconf = array(
  'name' => 'gally-black-graphite',
  'theme' => 'gally-black-graphite',
  'parent' => 'gally-default',
  'icon_dir' => 'themes/gally-black-graphite/icon',
  'mime_icon_dir' => 'themes/gally-black-graphite/icon/mimetypes/',
);

GallyFunctions::expandMenu($themeconf['theme']);

?>
