<?php

// Need upgrade?

global $conf;

if (!isset($conf['stripped-slide']))
  include(PHPWG_THEMES_PATH.'stripped-slide/admin/upgrade.inc.php');

load_language('theme.lang', PHPWG_THEMES_PATH.'stripped-slide/');

$config= array ();

if(isset($_POST['submit_stripped-slide']))
{
	if (isset($_POST['f_maxHeight'])) { $config['maxHeight']=intval($_REQUEST['f_maxHeight']); }

	conf_update_param('stripped-slide', pwg_db_real_escape_string(serialize($config)));

	array_push($page['infos'], l10n('Information data registered in database'));

	load_conf_from_db();
}

$template->set_filenames(array(
    'theme_admin_content' => dirname(__FILE__) . '/admin.tpl'));

$template->assign('options', unserialize($conf['stripped-slide']));

$template->assign_var_from_handle('ADMIN_CONTENT', 'theme_admin_content');
  
?>