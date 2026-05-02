{* Bannière des pages *}
{if (!$display_sbre_banner)}
<style type="text/css">
#{$BODY_ID} #theHeader {ldelim} display: none; {rdelim}
</style>
{/if}

{* Ajout du favicon qui tourne *}
<link rel="shortcut icon" type="image/x-icon" href="{$ROOT_URL}{$themeconf.icon_dir}/favicon.gif">

{* Ajout du flux RSS dans la barre de titre (FF) *}
<link rel="alternate" type="application/rss+xml" title="{'Galerie RSS feed'|@translate}" href="./notification.php">

{* Ajout de la fonction de détéction du navigateur *}
{combine_script id='browsers.script' load='header' path='themes/sobre/js/css.js}

{footer_script require='browsers.script'}
<!--
Name_motor = navigator.product;
Version_Motor = navigator.productSub;

if ((Name_motor=="Gecko" && Version_Motor>="20100115") 
  || (BrowserDetect.browser=="Firefox" && BrowserDetect.version>=3.5) 
  || (BrowserDetect.browser=="Safari" && BrowserDetect.version>=3.1) 
  || (BrowserDetect.browser=="Opera" && BrowserDetect.version>=10) 
  || (BrowserDetect.browser=="Chrome" && BrowserDetect.version>=4))
  document.write('<link rel="stylesheet" type="text/css" href="themes/{$themeconf.id}/CSS3.css">');
// -->
{/footer_script}

{* Redirect auto from google images. See : http://technet.ameriquebec.net/2009/03/23-241-ne-perdez-pas-votre-trafic-en-provenance-de-google-images.qc *}
<script language="JavaScript" type="text/javascript">
  if (top.location != self.location) top.location.replace(self.location);
</script>

{footer_script}
{literal}
jQuery(document).ready(function(jQuery){
  stt = jQuery('#scrolltotop');
  jQuery(window).scroll(function(){
    scrollTop = jQuery(window).scrollTop();
    jQuery('#scrolltotop a').click(function(){
        jQuery('html,body').stop().scrollTop(0);
    });
    if(scrollTop >= 300){
      if(stt.css('opacity') == 0){
        stt.stop().fadeTo(2000,1);
      }
    }else{
      if(stt.css('opacity') > 0){
        stt.stop().fadeTo(500,0);  
      } 
    }
  });
  jQuery(window).scroll();
});
{/literal}
{/footer_script}