<?php
$themeconf = array(
  'template' => 'mixmax',
  'theme' => 'fresh',
  'template_dir' => 'template/mixmax',
  'icon_dir' => 'template/mixmax/icon',
  'admin_icon_dir' => 'template/mixmax/icon/admin',
  'mime_icon_dir' => 'template/mixmax/icon/mimetypes/',
  'local_head' => '<!--[if IE]>
<style type="text/css">
#menubar DD UL LI {
	margin: 5px;
	font-size:100%;
	background: url(template/mixmax/theme/fresh/images/luxd-g.png) no-repeat 2px left !important;
	list-style : none none none !important;
	line-height : 1em;
}

INPUT { background-color: #ffd;}
#theAdminPage INPUT {background-color: #E6F5C0;}
#copyright A { color: #cf0;}
#thePicturePage #rateForm { border: 1px solid #E6F5C0; }
#menubar * LI.selected {
	list-style : none none none !important;
	background: url(template/mixmax/theme/fresh/images/luxd-g.png) no-repeat 4px left !important;
	line-height : 1em;
  background-color: #cf0 !important;
	margin: 0 1em 0 5px; padding: 3px 1.4em 3px 0;
}

</style>
<!--> <![endif]-->',
);

$lang['Theme: fresh']='Theme mixmax/fresh ; icons under CC License';
?>
