<?php

function theme_activate($id, &$errors)
{
  global $conf;

  if (!isset($conf['Junk']))
  {
    $config = array(
		'style'	=> 'green',
		'tab'	=>'0',
	);
      
    $query = "
INSERT INTO " . CONFIG_TABLE . " (param,value,comment)
VALUES ('Junk' , '".pwg_db_real_escape_string(serialize($config))."' , 'Junk theme parameters');";

    pwg_query($query);
  }
}

function theme_deactivate()
{

  $query = "DELETE FROM " . CONFIG_TABLE . " WHERE param='Junk';";
  pwg_query($query);
}

?>