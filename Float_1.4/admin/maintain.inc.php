<?php

function theme_activate($id, $version, &$errors)
	{
	global $conf;

	if (!isset($conf['Float']))
		{
		$config = array(
						'bg_float'			=> '#FFA800',
						'bd_float'			=> '#4F4F4F',
						'title_float'		=> '#4F4F4F',
						);
		  
		$query = "
	INSERT INTO " . CONFIG_TABLE . " (param,value,comment)
	VALUES ('Float' , '".pwg_db_real_escape_string(serialize($config))."' , 'Float theme parameters');";

		pwg_query($query);
		}
	}

function theme_deactivate()
	{
    $query = "DELETE FROM " . CONFIG_TABLE . " WHERE param='Float';";
	pwg_query($query);
	}

?>