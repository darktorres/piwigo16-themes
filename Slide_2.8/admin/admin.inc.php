<?php
load_language('theme.lang', PHPWG_THEMES_PATH.'Slide/');


if (isset($_POST['submit']))
{
  $params  = array(	
					'color_theme'		=> $_POST['color_theme']
					);
  
  conf_update_param('Slide', pwg_db_real_escape_string(serialize($params)));

  array_push($page['infos'], l10n('Your configuration settings are saved'));

  load_conf_from_db();
}



$params = array_merge(unserialize($conf['Slide']));

$template->assign(array(
						'selected_color_theme'	=> $params['color_theme']
						));



$template->set_filenames(array('theme_admin_content' => dirname(__FILE__) . '/admin.tpl'));
$template->assign('options', unserialize($conf['Slide']));
$template->assign_var_from_handle('ADMIN_CONTENT', 'theme_admin_content');
 ?>