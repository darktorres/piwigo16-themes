<?php

/* Lors de l'activation */
function theme_activate($id, $version, &$errors)
{
  global $prefixeTable, $conf;

  if (!isset($conf['Sobre']))
  {
    $config = array(
      'home'       => true,
      'categories' => true,
      'picture'    => false,
      'other'      => true,
      );
      
    $query = '
INSERT INTO ' . CONFIG_TABLE . ' (param,value,comment)
VALUES ("Sobre" , "'.pwg_db_real_escape_string(serialize($config)).'" , "Sobre parameters");';

    pwg_query($query);
  }
}

/* Lors de la désactivation */
function theme_deactivate()
{
  global $prefixeTable;

  $query = 'DELETE FROM ' . CONFIG_TABLE . ' WHERE param="Sobre" LIMIT 1;';
  pwg_query($query);
}

?>