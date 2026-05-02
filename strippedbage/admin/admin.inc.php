<?php











// Need upgrade?











global $conf;











if (!isset($conf['strippedbage']))





  include(PHPWG_THEMES_PATH.'strippedbage/admin/upgrade.inc.php');











load_language('theme.lang', PHPWG_THEMES_PATH.'strippedbage/');











$config= array ();











if(isset($_POST['submit_strippedbage']))





{





	$config['hideMenu']=isset($_POST['f_hideMenu']);





	$config['animatedMenu']=isset($_POST['f_animatedMenu']);





	$config['animatedTabs']=isset($_POST['f_animatedTabs']);





	$config['replaceActionIcons']=isset($_POST['f_replaceActionIcons']);





	$config['noLowercase']=!isset($_POST['f_forceLowercase']);





	$config['showTitleOnBrowsePath']=isset($_POST['f_showTitleOnBrowsePath']);





	$config['showDescriptionInsteadOfTitle']=isset($_POST['f_showDescriptionInsteadOfTitle']);





	$config['useNavigationArrows']=isset($_POST['f_useNavigationArrows']);





	$config['infoTabAdminOnly']=isset($_POST['f_infoTabAdminOnly']);





	$config['imageAutosize']=isset($_POST['f_imageAutosize']);





	$config['imageAutosizeTitle']=isset($_POST['f_imageAutosizeTitle']);





	if (isset($_POST['f_imageAutosizeMargin'])) { $config['imageAutosizeMargin']=intval($_REQUEST['f_imageAutosizeMargin']); }





	if (isset($_POST['f_imageAutosizeMinHeight'])) { $config['imageAutosizeMinHeight']=intval($_REQUEST['f_imageAutosizeMinHeight']); }





	$config['navThumbsFade']=150;





	$config['marginContainer']=30;





	$config['paddingContainer']=10;





	$config['defaultZoomSize']='full';





	$config['highResClickMode']='zoom';











	





	$query = '





UPDATE '.CONFIG_TABLE.'





SET value = "'.addslashes(serialize($config)).'"





WHERE param = "strippedbage"





;';





  pwg_query($query);











  array_push($page['infos'], l10n('Information data registered in database'));











  load_conf_from_db();





}











$template->set_filenames(array(





    'theme_admin_content' => dirname(__FILE__) . '/admin.tpl'));











$template->assign('options', unserialize($conf['strippedbage']));











$template->assign_var_from_handle('ADMIN_CONTENT', 'theme_admin_content');





  





?>