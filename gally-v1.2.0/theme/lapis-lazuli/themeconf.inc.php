<?php
$themeconf = array(
  'template' => 'gally',
  'theme' => 'lapis-lazuli',
  'template_dir' => 'template/gally',
  'icon_dir' => 'template/gally/theme/lapis-lazuli/icon',
  'admin_icon_dir' => 'template/gally/icon',
  'mime_icon_dir' => 'template/gally/icon/mimetypes/',
  'local_head' => '<!-- no theme specific head content -->',
);

global $user;
$user["expand"] = true; /* Forced to assign subcategory links inside each category on index page */
?>
