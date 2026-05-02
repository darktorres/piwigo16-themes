<?php

if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');

global $prefixeTable, $conf;

if (!isset($conf['stripped-galleria']))
{
  $config = array(
'clicknext'						=> false,
'transition'					=> 'slide',
'lightbox'						=> 'none'
    );
    
  $query = "
INSERT INTO " . CONFIG_TABLE . " (param,value,comment)
VALUES ('stripped-galleria' , '".pwg_db_real_escape_string(serialize($config))."' , 'stripped-galleria theme parameters');";

  pwg_query($query);
  load_conf_from_db();
}

?>