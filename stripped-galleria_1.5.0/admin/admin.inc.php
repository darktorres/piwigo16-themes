<?php

// Need upgrade?

global $conf;

if (!isset($conf['stripped-galleria']))
  include(PHPWG_THEMES_PATH.'stripped-galleria/admin/upgrade.inc.php');

load_language('theme.lang', PHPWG_THEMES_PATH.'stripped-galleria/');

$config= array ();

if(isset($_POST['submit_stripped-galleria']))
{
	$config['clicknext']=($_POST['f_clickAction'] == 'next');
	$config['lightbox']='none';
	if ($_POST['f_clickAction'] == 'lightbox') {$config['lightbox']='normal';}
	if ($_POST['f_clickAction'] == 'lightboxHD') {$config['lightbox']='hd';}
	$config['transition']=$_POST['f_transition'];

	conf_update_param('stripped-galleria', pwg_db_real_escape_string(serialize($config)));

	array_push($page['infos'], l10n('Information data registered in database'));

	load_conf_from_db();
}

$template->set_filenames(array(
    'theme_admin_content' => dirname(__FILE__) . '/admin.tpl'));

$template->assign('options', unserialize($conf['stripped-galleria']));

$template->assign_var_from_handle('ADMIN_CONTENT', 'theme_admin_content');
  
?>