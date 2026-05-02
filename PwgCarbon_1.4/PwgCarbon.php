<?php
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');

global $conf, $template;
	$params = array_merge(unserialize($conf['PwgCarbon']));
	$template->assign('PwgCarbon', $params);

  
	$color= array(
	'1'		=> 'a60000',//rouge
	'2'		=> '008500',//vert
	'3'		=> '15adff',//bleu
	'4'		=> 'ffd11d',//jaune
	'5'		=> '000',//noir
	'6'		=> 'fff',//blanc
	'7'		=> '512c06',//marron
	'8'		=> '7f005d',//pourpre
	'9'		=> 'FF9900',//orange
	'10'	=> '939393',//substitution texte noir
	'11'	=> 'BC640D',//substitution texte marron
	'12'	=> '757575',//gris
	'13'	=> 'D166B2',//violet
	'14'	=> 'FC0A0A',//rouge clair
	'15'	=> '4c4c4c',//gris
 );
  
  
  
$def_bg=$params['color_bg'];
$color_bg = $color[$def_bg];
$def_theme=$params['color_theme'];
$color_theme = $color[$def_theme];
$def_thumbreflex=$params['thumbreflex'];

$x_pos=-($def_theme*400);
$y_pos=-(($params['th']*400)-400);

if($params['color_theme']=="5"){
$color_texte = $color['10'];}
else if($params['color_theme']=="7"){
$color_texte = $color['11'];}
else
{$color_texte = $color_theme;}


		

		
if ($params['imgtheme'] == 1 )
		{
		$template->block_html_head('', '
		<style media="screen" type="text/css">
#bg_th_left, #bg_th_right{background-position:'.$x_pos.'px '.$y_pos.'px;}
 		</style>

		');
		};


	
$template->block_html_head('', '
<style media="screen" type="text/css">
body{background-image:url(themes/PwgCarbon/images/background/bg'.$params['bg'].'.png); background-color:#'.$color_bg.'; color:#'.$color_texte.';}
#header_bgDef{background-image:url(themes/PwgCarbon/images/background/bg'.$params['hd'].'.png);background-color:#'.$color_bg.';}
#headertransi{background-color:#'.$color_theme.';}
</style>
');

if($params['color_theme']=="7" || $params['color_theme']=="5" || $params['color_theme']=="1" || $params['color_theme']=="2" || $params['color_theme']=="8")
	{$color_texte_menu = $color['6'];
	$color_texte_hover = $color['6'];
	}
else
	{$color_texte_menu = $color['12'];
	$color_texte_hover = $color['15'];}
	
if($params['color_theme']=="8")
	{$color_texte_titremenu = $color['13'];
	$color_sub=$color_texte_titremenu;}
elseif($params['color_theme']=="7")
	{$color_texte_titremenu = $color['11'];
	$color_sub=$color_texte_titremenu;}
elseif($params['color_theme']=="5")
	{$color_texte_titremenu = $color['10'];
	$color_sub=$color_texte_titremenu;}	
elseif($params['color_theme']=="6")
	{$color_texte_titremenu = $color['6'];
	$color_sub=$color['5'];}	
elseif($params['color_theme']=="1")
	{$color_texte_titremenu = $color['14'];
	$color_sub=$color_texte_titremenu;}		
else
	{$color_texte_titremenu = $color_theme;
	$color_sub = $color['6'];}
	
	
if ($params['colormenu'] == 1 )
		{
		$template->block_html_head('', '
		<style media="screen" type="text/css">
		.sub p{ color:#'.$color_sub.';}
		ul#topnav .sub ul li a:hover{color:#'.$color_texte_hover.';}
		ul#topnav li.current, ul#topnav li.liSub, ul#topnav li a{ color:#'.$color_texte_titremenu.';}
		ul#topnav li .sub, ul#topnav li #loger{background-color:#'.$color_theme.';}
		li.liSub:hover a span.dd_wrapper{background:#'.$color_theme.';}
		.activate {background:#'.$color_theme.';}
		#topnav dt a { color:#'.$color_texte_titremenu.';}
		</style>

		');
		};
?>