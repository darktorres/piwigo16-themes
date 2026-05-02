<?php
$themeconf = array(
  'template' => 'floOS',
  'theme' => 'nothing',
  'template_dir' => 'template/floOS',
  'icon_dir' => 'template/floOS/icon',
  'admin_icon_dir' => 'template/floOS/icon/admin',
  'mime_icon_dir' => 'template/floOS/icon/mimetypes/',
  'local_head' => '  <script type="text/javascript" src="template-common/lib/jquery.js"></script>
  <script type="text/javascript">
jQuery(document).ready(function(){
	$(".titre_acordeon").click(function() {
		$(this).next().toggle("medium");
	}).next().hide();
});
jQuery(document).ready(function(){
	$(".titre_acordeon_0").click(function() {
		$(this).next().toggle("medium");
	}).next().show();
});
  
  </script>',
);
/*
  jQuery().ready(function(){
    jQuery(\'#menubar\').accordion({
      header: ".titre_acordeon",
      event: "mouseover",
      navigation: true, 
     active: 0, 
     alwaysOpen: false, 
     autoHeight: false 
	    });
  });
*/
?>
