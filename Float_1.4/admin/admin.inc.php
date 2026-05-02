<?php
load_language('theme.lang', PHPWG_THEMES_PATH.'Float/');


if (isset($_POST['default']))
{
  $params  = array(							
						'bg_float'			=> '#FFA800',
						'bd_float'			=> '#4F4F4F',
						'title_float'		=> '#4F4F4F',

					);
  
  conf_update_param('Float', pwg_db_real_escape_string(serialize($params)));

  array_push($page['infos'], l10n('Your configuration settings are saved'));

  load_conf_from_db();
}


if (isset($_POST['submit']))
{
  $params  = array(	
					'bg_float'			=> $_POST['bg_float'],
					'bd_float'			=> $_POST['bd_float'],
					'title_float'		=> $_POST['title_float'],

					);
  
  conf_update_param('Float', pwg_db_real_escape_string(serialize($params)));

  array_push($page['infos'], l10n('Your configuration settings are saved'));

  load_conf_from_db();
}



$params = array_merge(unserialize($conf['Float']));

$template->assign(array(
						'selected_bg_float'			=> $params['bg_float'],
						'selected_bd_float'			=> $params['bd_float'],
						'selected_title_float'		=> $params['title_float'],
						));



$template->set_filenames(array('theme_admin_content' => dirname(__FILE__) . '/admin.tpl'));
$template->assign('options', unserialize($conf['Float']));
$template->assign_var_from_handle('ADMIN_CONTENT', 'theme_admin_content');
 ?>