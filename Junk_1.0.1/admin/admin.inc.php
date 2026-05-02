<?php


load_language('theme.lang', PHPWG_THEMES_PATH.'elegant/');

if (isset($_POST['submit']))
{
  $params  = array(
		'style'	=> $_POST['Junk_style'],
		'tab'	=> $_POST['tab'],
	);
  
  conf_update_param('Junk', pwg_db_real_escape_string(serialize($params)));

  array_push($page['infos'], l10n('Your configuration settings are saved'));

  load_conf_from_db();
}


$template->set_filenames(
  array(
    'theme_admin_content' => dirname(__FILE__) . '/admin.tpl')
  );

$template->assign('junk', unserialize($conf['Junk']));

$template->assign_var_from_handle('ADMIN_CONTENT', 'theme_admin_content');
 ?>