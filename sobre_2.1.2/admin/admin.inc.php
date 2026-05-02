<?php

load_language('theme.lang', PHPWG_THEMES_PATH.'sobre/');

$options = array(
  'home',
  'categories',
  'picture',
  'other',
);

if (isset($_POST['submit']))
{
  foreach ($options as $option)
  {
    $_POST['sbre'][$option] = empty($_POST['sbre'][$option]) ? false : true;
  }

  $query = '
UPDATE '.CONFIG_TABLE.'
SET value = "'.pwg_db_real_escape_string(serialize($_POST['sbre'])).'"
WHERE param = "Sobre"
;';
  pwg_query($query);

  array_push($page['infos'], l10n('Information data registered in database'));

  load_conf_from_db();
}

$template->set_filenames(array(
    'theme_admin_content' => dirname(__FILE__) . '/admin.tpl'));

$template->assign('sbre', unserialize($conf['Sobre']));

$template->assign_var_from_handle('ADMIN_CONTENT', 'theme_admin_content');


?>