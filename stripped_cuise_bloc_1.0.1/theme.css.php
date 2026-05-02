<?php  
global $themeconf,$theme, $icon_dir,$mytheme; 
$root=$mytheme;
$fond= $root . "images/cbmt.gif"; 
header('content-type: text/css');
/*
 header('HTTP/1.0 304 Not Modified');
 header('Cache-Control: max-age=3600, must-revalidate');
 */
 ;?>
 <!-------------- MON THEME -------------------------> 
html, body{margin:0px;
background:Transparent url(<?php echo $fond ;?>)  ;
}
BODY, html,#thePicturePage,  #imageHeaderBar {   
background:Transparent url(<?php echo $fond ;?>)  ;
}
#the_page, #content, .content, .thumbnailCategory{   
background:Transparent url(<?php echo $fond ;?>)  ;
}

#infoSwitcher{
background:black;
}
.contentWithMenu, .contentWithMenu #theImage{
background:grey url(<?php echo $fond ;?>)  ;
 

}

#comments{
color:black;
  background: url(<?php echo $root ; ?>images/bp3.jpg) ;
}

#imageInfos{
 background:url(<?php echo $root ; ?>images/bp3.jpg) ;
 /* opacity:0.5;
  filter:alpha(opacity:50);*/

}
/* menubar ---*/

#menubar { 
  z-index:950;
  font-weight:bold;  
  background:url(<?php echo $root ; ?>images/bp1.jpg) ;
  margin-top:0px
} 
#menubar:hover { 
  background:url(<?php echo $root ; ?>images/bp3.jpg) ;

} 
#menubar DT {
background:url(<?php echo $root ; ?>images/button-bg.png);
}
#menubar li {
	list-style-position: inside;
	list-style-image: url(<?php echo $root ; ?>images/small_bullet_0.png);
}
#menubar li li {
	list-style-position: inside;
	list-style-image: url(<?php echo $root ; ?>images/small_bullet_2.png);
}
#menubar li li li{
	list-style-position: inside;
	list-style-image: url(<?php echo $root ; ?>images/small_bullet_vert.png);
}
#menubar li li li li{
	list-style-position: inside;
	list-style-image: url(<?php echo $root ; ?>images/small_bullet_bleu.png);
}
/*--------- Categorie ---------------------*/

.titrePage, .navigationBar, #imageHeaderBar,.calendarTitle {  
    background: url(<?php echo $root ; ?>images/button-bg.png);
} 
.calendarBar{
 background: url(<?php echo $root ; ?>images/button-bg.png);
}
#copyright{
background:url(<?php echo $root ; ?>images/button-bg.png);
} 
#imageHeaderBar{background:url(<?php echo $root ; ?>images/button-bg.png);} 
#theComments{background:url(<?php echo $root ; ?>images/bph.png);} 

div ul.thumbnails SPAN.wrap2:hover {
 
}
.thumbnails .wrap2 {
 display: table-cell;
 
}
.thumbnails .wrap2 img {
margin-top:5px
 
}

.thumbnails span.thumbLegend{
height:2em;
}
SPAN.wrap2 {cursor:pointer;
  background:url(<?php echo $root ; ?>images/bp3.jpg) ;
   -moz-border-radius: 8px;  /* round corners with Geko */
  border-radius: 8px 8px; /* round corners with CSS3 compliant browsers */

}
SPAN.wrap2:hover {cursor:pointer;
  background:url(<?php echo $root ; ?>images/bp0.jpg) ;
}
SPAN.wrap1 { 
  background:url(<?php echo $root ; ?>images/bp3.jpg) ;
   -moz-border-radius: 8px;  /* round corners with Geko */
  border-radius: 8px 8px; /* round corners with CSS3 compliant browsers */
}


.thumbnailCategory{
  background:url(<?php echo $root ; ?>images/bph.png);

} 
.thumbnailCategory:hover{
  background:url(<?php echo $root ; ?>images/bph.png);
} 

 
#imageToolBar H2{
                 backgroundColor:transparent;                  
                 }
.imageToolBarBg{background:url(<?php echo $root ; ?>images/button-bg.png);} 
#navThumbPrevContainer{background:url(<?php echo $root ; ?>images/bp3.jpg);background-position:center;}
#navThumbNextContainer{background:url(<?php echo $root ; ?>images/bp3.jpg); background-position:center;}
 
 #navThumbNextContainer{ position: static
}


.infoTable{background:url(<?php echo $root ; ?>images/bph.png)}

INPUT[type="submit"], input[type="button"], input[type="reset"] {
font-family:"Trebuchet MS";
 background:url(<?php echo $root ; ?>images/bp0.jpg);
}

fieldset { background:url(<?php echo $root ; ?>images/bph.png);}

fieldset legend {
border:none;
background:url(<?php echo $root ; ?>images/bph.png);}

#subContent{background:url(<?php echo $fond ;?>);}

#theTabsContainer{ visibility:visible; background:url(<?php echo $root ; ?>icon/1x1transp.gif) }
#theMapListPage{ /*background:url(<?php echo $root ; ?>icon/1x1transp.gif)*/ }
 #irandompicinner{
  width:60%;
 }


/*===========  Couleur ==================*/
<?php 
$C_FFB0B0 = '#FFB0B0' ;
$C_802020 = '#802020' ;
$C_800000 = '#800000';
$C_ffffff = '#ffffff';
$C_B0FFB0 = '#B0FFB0';
$C_208020 = '#208020';
$C_008000 = '#008000';
$C_DEDEDE = '#050505';

$lien_a = '#0f0f0f' ;
$a_Hover= '#4080FF';  //ffff80

$C_101010 = '#f0f0f0';
$C_101010 = 'Transparent';

$C_303030 = '#606060';
 $border_color = '#606060';

$tag_hover ='transparent';
$C_606060 = '#303030';

$C_000000= "#000000";
$C_333333= "#f3f3f3";
$C_999999= "#999999";
$C_f0f0f0= "#f0f0f0";
$C_CCC= "#333";
?>

h1, h3, input.rateButtonSelected{
color:<?php echo $C_CCC ; ?>;  
}
div.errors {
  background:<?php echo $C_FFB0B0 ; ?>;
  border:4px solid <?php echo $C_802020 ; ?>;
  color:<?php echo $C_802020 ; ?>;  
}
div.errors a {
  color:<?php echo $C_800000 ; ?>;  
}
div.errors button {
  color:<?php echo $C_ffffff ; ?>;
  background:<?php echo $C_802020 ; ?>; 
}
div.errors button:hover {
  color:<?php echo $C_FFB0B0 ; ?>;
}
div.errors button:active {
  color:<?php echo $C_802020 ; ?>;
  background:<?php echo $C_ffffff ; ?>;
}
div.infos {
  background:<?php echo $C_B0FFB0 ;?>;
  border:4px solid <?php echo $C_208020 ;?>;
  color:<?php echo $C_208020 ;?>;
 
}
div.infos a {
  color:<?php echo $C_008000 ;?>;
  
}
div.infos button {
  color:<?php echo $C_ffffff ; ?>;
  background:<?php echo $C_208020 ;?>;
}
div.infos button:hover {
  color:<?php echo $C_B0FFB0 ;?>;
}
div.infos button:active {
  color:<?php echo $C_208020 ;?>;
  background:<?php echo $C_ffffff ; ?>;
}


div.ui-widget-overlay {
  opacity:0.88;
  filter:alpha(opacity:88);
}

/*
 page
*/
body, #menubar {
  color:<?php echo $C_DEDEDE ;?>;
  
}




.additional_info {
  border-right:1px <?php echo $border_color ;?> dotted;
  
}

 
 
div.ui-widget-overlay ,#additional_infoTOP, #additional_infoBOTTOM{
  background:<?php echo $C_101010 ;?>;
}



#subContent h2 {
  border-bottom:1px solid <?php echo $border_color ;?>; 
}

.thumbnailCategory {
  border-bottom: 1px <?php echo $border_color ;?> solid;
  
}

.thumbnailCategory:hover {
  background-color:<?php echo $C_303030 ;?>;
}
.illustration a img {
  border:2px <?php echo $border_color ; ?> solid;
}

p.thumbCatDesc {
  border-top:1px <?php echo $border_color ;?> dotted;
 
}

div ul.thumbnails img, #linkPrev img, #linkNext img {
  border:1px solid <?php $border_color ; ?>;
}





.copyright {

 background:yellow url(<?php echo $root ; ?>images/bph.jpg) ;
  border-top:1px <?php echo $border_color ;?> solid;
}


#menubar {
  border:1px <?php echo $border_color ;?> solid; 
}

#menubar dt {
  background-color: <?php echo $border_color ;?>; 
  backgroundColor:transparent; 
}

.calBackDate {
  color:<?php echo $C_000000 ;?>;
 
}
.calForeDate {
  color: #fff;
 
}


td.calDayCellEmpty {
  color:<?php echo $C_303030 ;?>;

}



table.calMonth td.calDayCellFull:hover {
  background-color:<?php echo $C_ffffff ; ?>;
}



/*
  inputs
*/
input[type="text"], input[type="password"], select, textarea, file {

 background: <?php echo $C_f0f0f0 ;?>;
 color:<?php echo $C_333333 ;?>;

}

input:focus, select:focus {
  background: <?php echo $C_ffffff ; ?>;
  color:<?php echo $C_000000 ;?>;
}

input[type="submit"], input[type="button"], input[type="reset"], button {
 
  border-bottom:1px <?php echo $border_color ;?> solid;
  border-right:1px <?php echo $border_color ;?> solid;
  border-top:1px <?php echo $C_ffffff ; ?> solid;
  border-left:1px <?php echo $C_ffffff ; ?> solid;

}

input[type="submit"]:active, input[type="button"]:active, input[type="reset"]:active {
  border-bottom:1px <?php echo $C_ffffff ; ?> solid;
  border-right:1px <?php echo $C_ffffff ; ?> solid;
  border-top:1px <?php echo $border_color ;?> solid;
  border-left:1px <?php echo $border_color ;?> solid;
}

fieldset {
  border:1px <?php echo $border_color ;?> dotted;
}

fieldset legend {
  backgroundColor:<?php echo $C_000000 ;?>;
}
/*  picture page*/
.switchBox { 

  border: 1px solid <?php echo $border_color ; ?>;
  
 background:  url(<?php echo $root ; ?>images/bgh.png); 
   background:url(<?php echo $root ; ?>images/bp3.jpg) ;

}

#theImgHighBg {
  background-color:<?php echo $C_000000 ;?>;
  opacity:0.88;
  filter:alpha(opacity:88);
}


.imageNumber {
  border:1px <?php echo $C_999999 ;?> solid;
}

#theImgContainer {
  border:8px <?php echo $border_color ; ?> solid;
}


#imageToolBarContainer {
  border-bottom:1px <?php echo $border_color ;?> solid;
}


#imageToolBar h2 {
  color:<?php echo $C_f0f0f0 ;?>;
}


.navThumbPrevContent a img, .navThumbNextContent a img {
  border:1px <?php echo $border_color ;?> solid;
}

.navThumbPrevContent a:hover img, .navThumbNextContent a:hover img {
  border:1px <?php echo $border_color ;?> solid;
}



.infoTable .label { 
  border-left:1px dotted <?php echo $border_color ;?>;
}

.infoTable tr:hover {
  background-color:<?php echo $C_303030 ;?>;
}
.infoTable tr.emptyrow:hover {
  background:transparent;
}
.commentDetail {
  border-bottom:1px dotted <?php echo $C_606060 ;?>;
}
 

.commentDetail .description .author,
.commentDetail .description .date {
 
  color:<?php echo $C_f0f0f0 ;?>;
}
#titleComment h3:hover {
  background:<?php echo $C_303030 ;?>;
}
/*
 * tabs
*/
 
#theTabsBg {
    background-position: center top;
     background-repeat: repeat-x;
  background-attachment: fixed;
 background:url(<?php echo $root ; ?>images/bph.png);
}

#theTabsheets li.tab {
 
 background-color:Transparent;
  background-position: center;
  background:url(<?php echo $root ; ?>images/bph.png);
 // border:1px solid <?php echo $C_606060 ;?>;
 
}

 
 

/*
  tags
*/
 
#fullTagCloud SPAN a:hover {
  background:<?php echo $tag_hover ;?>; 
 
}

 
 

.mandatorystar {
  color:#A04040;
}

 
/*
  help
*/
#thePopuphelpPage h1 {
  background:<?php echo $C_606060 ;?>;
}


#iSimpleTipContent { background: <?php echo $C_ffffff ; ?>;
  color: <?php echo $C_303030 ;?>;
}
div.content ul.categoryActions li.menuf ul.flag-pan .flags:hover, .menuf a img.flags {
  border:1px solid <?php echo $C_303030 ;?>;
}

div.content ul.categoryActions li.menuf ul.flag-pan .flags {
  border:1px solid <?php echo $C_000000 ;?>;
}

ul.flag-pan {
 
  border:1px solid <?php echo $C_303030 ;?>;
}

div.content ul.categoryActions li.menuf ul li a,
div.content ul.categoryActions li.menuf ul li.languageSwitchBoxTitle {
  color:<?php echo $C_DEDEDE ;?>;
}
div.content ul.categoryActions li.menuf ul li a:hover {
  color:<?php echo $a_Hover ;?>;
}


/*
 * Comment editor compatibility
*/
div#ce-content.content, div#ce-message-block.content  {
 
  border:1px solid <?php echo $C_606060 ;?>;
}
ul.categoryActions li a{margin:0px;padding:0px;
 /* vertical-align: middle;*/
  text-align: center;
  cursor:pointer
}
ul.categoryActions li {
}

.img_button{ height:25px;width:25px;
 border:1px solid white;
   -moz-border-radius: 3px;  /* round corners with Geko */
  border-radius: 3px 3px; /* round corners with CSS3 compliant browsers */
}
#bp_cla {
  background-position:-588px +28px;
   height:23px;width:24px;
 border:1px solid white;
   -moz-border-radius: 3px;  /* round corners with Geko */
  border-radius: 3px 3px; /* round corners with CSS3 compliant browsers */
}
#bp_cla.button:hover {
  background-position:-588px +28px;
}
.pwg-icon-map{
   background-image: url(<?php echo $root ; ?>icon/map_s.png)
}
 #derivativeSwitchBox {color:"red",display:"block",z-index:100} 
   #derivativeSwitchBox a{color:"red",display:"block",z-index:100} 

   a.button, a.navButton, span.button, #icon_menu{
    background-image: url(icon/buttons.png)
   }


 a {
  color: <?php echo $lien_a ;?>;
}

A:hover {
  color: <?php echo $a_Hover ;?>;
}

#theHeader, #menuswitcher{
color: <?php echo $lien_a ;?>;
}
#menuswitcher:hover,h2 a:hover{
color: <?php echo $a_Hover ;?>;
}
.browsePath, #theHeader, #imageTitle, .randomButtons, #footer_left, #copyright{
color:<?php echo $lien_a ;?>;
} 



ul.categoryActions li a{
color:<?php echo $lien_a ;?>;
} 
ul.categoryActions li a:hover{
color: <?php echo $a_Hover ;?>;
} 
/*==============================================================*/
#theHeader *, h2 a , .titrePage a, .footer_login *, .navigationBar a, #tabZone *{
color:<?php echo $lien_a ;?>;
} 
#theHeader *:hover, .titrePage a:hover, .footer_login *:hover, .navigationBar a:hover, #tabZone *:hover {
color: <?php echo $a_Hover ;?>;
} 
.browsePath, #theHeader, #imageTitle, .randomButtons, #footer_left, #copyright, #tabZone {  
border:0px;  
   background: url(<?php echo $root ; ?>images/button-bg.png) ;
color:<?php echo $lien_a ;?>;
}

.titrePage .categoryActions {  
border:0px;  
top:0px;
   background: url(<?php echo $root ; ?>images/button-bg.png) ;
     color:<?php echo $lien_a ;?>;  
   }

.gmapsMarkup {
   background:  url(<?php echo $root ; ?>images/bp3.jpg);
min-width:300px;
}
.content bloc_stuff .isotope .isotope-item{
         -moz-border-radius: 8px;  /* round corners with Geko */
        border-radius: 8px 8px; /* round corners with CSS3 compliant browsers */
      background:  url(<?php echo $root ; ?>images/bp3.jpg) ;
min-width:250px;
width:auto;
}
.content_block, #the_page .middle_block,   .content_block .additional_info{  
        margin:0px; padding:5px;
        border-color:<?php echo $border_color ;?>;  
        color:<?php echo $lien_a ;?>;  
         -moz-border-radius: 8px;  /* round corners with Geko */
        border-radius: 8px 8px; /* round corners with CSS3 compliant browsers */
      background:  url(<?php echo $root ; ?>images/bp3.jpg) ;
 
   }
 .titrePage img{
 float:none;
 width:10px;height:10px
 }
/*==============================================================*/
#languageSwitchBox a{
 color:<?php echo $lien_a ;?>;  
}
#languageSwitchBox a:hover{
color: <?php echo $a_Hover ;?>;
}