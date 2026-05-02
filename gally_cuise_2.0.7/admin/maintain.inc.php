<?php

include_once(PHPWG_THEMES_PATH.'gally-default/admin/GallyDefault.class.inc.php');

function theme_activate($id, $version, &$errors)
{
  $errors=GallyDefault::activate($id, $version, '1.4.0', $errors);
}

function theme_deactivate()
{
  GallyDefault::deactivate();
}

?>
