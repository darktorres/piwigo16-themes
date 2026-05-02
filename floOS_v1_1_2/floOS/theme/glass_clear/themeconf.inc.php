<?php
$themeconf = array(
  'template' => 'floOS',
  'theme' => 'glass_clear',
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
  
  </script>
  <!--[if lt IE 7]>
<style>
	#menubar dl, #section_in {
	background:  #FFF!important;
	}
	/* contenu "section" */
	#section_up_left, #section_up, #section_up_right, #section_left, #section_bottom_left, #section_bottom, #section_bottom_right, #section_right{
	background:none!important;
	}
</style>
<![endif]-->
<!--[if IE 7]>
<style>
	#menubar dl, #section_in {
	background:  #FFF!important;
	}
	/* contenu "section" */
	#section_up_left, #section_up, #section_up_right, #section_left, #section_bottom_left, #section_bottom, #section_bottom_right, #section_right{
	background:none!important;
	}
	BODY#theCommentsPage .content,
	BODY#theUploadPage .content,
	BODY#theRegisterPage .content,
	BODY#theIdentificationPage .content,
	BODY#theProfilePage .content,
	BODY#theSearchPage .content,
	BODY#theAboutPage .content,
	BODY#thePopuphelpPage .content,
	BODY#thePasswordPage .content,
	BODY#theNotificationPage .content,
	BODY#theTagsPage .content,
	BODY#theNBMPage .content,
	#action_pict,
	#comments
	{
	background:  #FFF!important;
	}
	BODY, H1, H2, H3, DT,
	INPUT.rateButtonSelected, A, A:hover  {
	  color:#000;
	}
	#menubar ul {
	font-size:100%;
    color:#000;
	}
	#menubar DT {
		color:#000;
	}
	#menubar ul A, h2 A, h3 A{
		color:#000;
	}

</style>

<![endif]-->

  ',
);
?>
