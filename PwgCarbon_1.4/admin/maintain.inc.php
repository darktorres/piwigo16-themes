<?php

function theme_activate($id, &$errors)
{
  global $conf;

  if (!isset($conf['PwgCarbon']))
  {
    $config = array(
						'color_bg'				=> '4',
						'color_theme'			=> '4', 
						'th'					=> '1',
						'bg'     				=> '1',
						'hd'					=> '4',
						'thumbreflex'	 		=> '1',
						'imgtheme'				=> '1',
						'colormenu'				=> '0',	
						'lytebox'				=> '0',
						'menuident'				=> '1',
					);
      
    $query = "
INSERT INTO " . CONFIG_TABLE . " (param,value,comment)
VALUES ('PwgCarbon' , '".pwg_db_real_escape_string(serialize($config))."' , 'PwgCarbon theme parameters');";

    pwg_query($query);
  }
}

function theme_deactivate()
{

  $query = "DELETE FROM " . CONFIG_TABLE . " WHERE param='PwgCarbon';";
  pwg_query($query);
}

?>