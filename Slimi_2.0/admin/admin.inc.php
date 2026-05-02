<?php
load_language('theme.lang', PHPWG_THEMES_PATH.'Slimi/');

if (isset($_POST['default']))
{
  $params  = array(							
						'lytebox_slimi'		=> $_POST['lytebox_slimi'],
						'bg_slimi'			=> '#FFA800',
						'bd_slimi'			=> '#4F4F4F',
						'title_slimi'		=> '#4F4F4F',
						'carousel_speed'	=> '3'
					);
  
  conf_update_param('Slimi', pwg_db_real_escape_string(serialize($params)));

  array_push($page['infos'], l10n('Your configuration settings are saved'));

  load_conf_from_db();
}


if (isset($_POST['submit']))
{
  $params  = array(	
					'lytebox_slimi'		=> $_POST['lytebox_slimi'],
					'bg_slimi'			=> $_POST['bg_slimi'],
					'bd_slimi'			=> $_POST['bd_slimi'],
					'title_slimi'		=> $_POST['title_slimi'],
					'carousel_speed'	=> $_POST['carousel_speed'],

					);
  
  conf_update_param('Slimi', pwg_db_real_escape_string(serialize($params)));

  array_push($page['infos'], l10n('Your configuration settings are saved'));

  load_conf_from_db();
}



$params = array_merge(unserialize($conf['Slimi']));

$template->assign(array(
						'selected_lytebox_slimi'	=> $params['lytebox_slimi'],
						'selected_bg_slimi'			=> $params['bg_slimi'],
						'selected_bd_slimi'			=> $params['bd_slimi'],
						'selected_title_slimi'		=> $params['title_slimi'],
						'selected_carousel_speed'	=> $params['carousel_speed'],
						));



$template->set_filenames(array('theme_admin_content' => dirname(__FILE__) . '/admin.tpl'));
$template->assign('options', unserialize($conf['Slimi']));
$template->assign_var_from_handle('ADMIN_CONTENT', 'theme_admin_content');
 ?>