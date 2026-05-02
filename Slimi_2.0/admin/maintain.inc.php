<?php

function theme_activate($id, $version, &$errors)
	{
	global $conf;

	if (!isset($conf['Slimi']))
		{
		$config = array(
						'lytebox_slimi'		=> '1',
						'bg_slimi'			=> '#FFA800',
						'bd_slimi'			=> '#4F4F4F',
						'title_slimi'		=> '#4F4F4F',
						'carousel_speed'	=> '3'
						);
		  
		$query = "
	INSERT INTO " . CONFIG_TABLE . " (param,value,comment)
	VALUES ('Slimi' , '".pwg_db_real_escape_string(serialize($config))."' , 'Slimi theme parameters');";

		pwg_query($query);
		}
	}

function theme_deactivate()
	{
    $query = "DELETE FROM " . CONFIG_TABLE . " WHERE param='Slimi';";
	pwg_query($query);
	}

?>