<?php

function theme_activate($id, $version, &$errors)
	{
	global $conf;

	if (!isset($conf['Slide']))
		{
		$config = array(
						'style_slide'		=> '2',
						'color_theme'   	=> '1'
						);
		  
		$query = "
	INSERT INTO " . CONFIG_TABLE . " (param,value,comment)
	VALUES ('Slide' , '".pwg_db_real_escape_string(serialize($config))."' , 'Slide theme parameters');";

		pwg_query($query);
		}
	}

function theme_deactivate()
	{
    $query = "DELETE FROM " . CONFIG_TABLE . " WHERE param='Slide';";
	pwg_query($query);
	}

?>