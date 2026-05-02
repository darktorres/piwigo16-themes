<?php



if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');



global $prefixeTable, $conf;



if (!isset($conf['strippedred']))

{

    $config = array(

	'hideMenu'						=> true,

	'animatedMenu'					=> true,

	'animatedTabs'					=> true,

	'replaceActionIcons'			=> true,

	'noLowercase'					=> false,

	'showTitleOnBrowsePath'			=> false,

	'showDescriptionInsteadOfTitle'	=> false,

	'useNavigationArrows'			=> true,

	'infoTabAdminOnly'				=> false,

	'imageAutosize'					=> true,

	'imageAutosizeTitle'			=> true,

	'imageAutosizeMargin'			=> 60,

	'imageAutosizeMinHeight'		=> 200,

	'navThumbsFade'					=> 150,

	'marginContainer'				=> 30,

	'paddingContainer'				=> 10,

	'defaultZoomSize'				=> 'full',

	'highResClickMode'				=> 'zoom',

      );

      

    $query = '

INSERT INTO ' . CONFIG_TABLE . ' (param,value,comment)

VALUES ("strippedred" , "'.addslashes(serialize($config)).'" , "strippedred theme parameters");';



    pwg_query($query);

  }



?>