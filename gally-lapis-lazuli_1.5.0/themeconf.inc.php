<?php
/*
Theme Name: Gally/Lapis-lazuli
Version: 1.5.0
Description: Blue theme
Theme URI: http://piwigo.org/ext/extension_view.php?eid=380
Author: Grum
Author URI: http://www.grum.fr
*/

include_once(PHPWG_THEMES_PATH.'gally-default/admin/GallyFunctions.class.inc.php');

$themeconf = array(
  'name' => 'gally-lapis-lazuli',
  'theme' => 'gally-lapis-lazuli',
  'parent' => 'gally-default',
  'icon_dir' => 'themes/gally-lapis-lazuli/icon',
  'mime_icon_dir' => 'themes/gally-lapis-lazuli/icon/mimetypes/',
);

GallyFunctions::expandMenu($themeconf['theme']);

?>
