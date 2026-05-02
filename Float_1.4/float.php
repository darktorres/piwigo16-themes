<?php
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');

global $conf, $template;
  $params = array_merge(unserialize($conf['Float']));

  
  $template->block_html_head('', '
<style media="screen" type="text/css">
body{background:'.$params['bg_float'].'}
.content .titrePage, .thumbContent{background:'.$params['bd_float'].'}
#theHeader p, #theHeader h1{color:'.$params['title_float'].'}
</style>
');
?>