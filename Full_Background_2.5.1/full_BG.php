<?php
define('PHPWG_ROOT_PATH','../../');
include_once(PHPWG_ROOT_PATH.'include/common.inc.php');

$id=$_POST['id'];

 $query = '
	UPDATE '.IMAGES_TABLE.' SET hit = hit+1  WHERE id = '.$id.'
	;';
	pwg_query($query);
	
$query ='
	SELECT hit FROM '.IMAGES_TABLE.' WHERE id = '.$id.'
	;';
  $hitImage = pwg_db_fetch_assoc(pwg_query($query));
echo $hitImage['hit'];
 
?>
