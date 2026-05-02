<?php
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');

global $conf, $template;
    $params = array_merge(unserialize($conf['Slimi']));
	$template->assign('Slimi', $params);

  
  $template->block_html_head('', '
<style media="screen" type="text/css">
body{background:'.$params['bg_slimi'].'}
#infoBlock,#imageHeaderBar, #carousel,#menubar{background:'.$params['bd_slimi'].'}
#theHeader p, #theHeader h1{color:'.$params['title_slimi'].'}
</style>
  ');
?>