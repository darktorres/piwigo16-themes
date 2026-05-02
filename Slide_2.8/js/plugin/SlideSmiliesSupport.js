/*
 * SlideMyPiwiShop - v1.0 - 01-01-2014
 * plugin for Slide and Smilies Support
 * Original by mistic100, P@t, Atadilo for Smilies Support : http://fr.piwigo.org/ext/extension_view.php?eid=159
 * Modified by Miklfe : http://piwitheme.fr/
 *
 */



function _SmiliesSupport(){
	var $layerShow 	= $('body').data('layerShow');
	
	if($('#the_page', $layerShow).hasClass('thePicturePage') && $layerShow.attr('id')!='layer-0') {
		$.getScript('./plugins/SmiliesSupport/template/markitup/jquery.markitup.js', function(){
			$('body').removeClass('MyPiwiShop').addClass('MyPiwiShopReady');

			var $ele 		= $('#content', $layerShow),
			
				$SmS_repr 	= $ele.data('smiliessupportr'),				
				$SmS_Tid 	= $ele.data('smiliessupporttid'),
				$T_id		= $ele.find('div [id=' + $SmS_Tid + ']');
				
			$('#allsmilies').addClass('noSlide').removeClass('slide');
			
			if ($('.markItUp').length == 0) {
				$T_id.markItUp({
					markupSet: []
				});
				$('.markItUpHeader>ul').css('width', '22');
			} else {
				$('.markItUpHeader>ul').css('width', '+=22');
			}

			$('#SmiliesSupport').appendTo('.markItUpHeader ul:first-child');

			$('#allsmilies').hover(function(){ 
				$T_id.focus();
				$('#smiliesdiv').css('display', ''); 
			});

			$('#smiliesdiv img').click(function() {
				var $emoticon = jQuery(this).attr('title');
				$.markItUp({
					replaceWith: $emoticon
				});
			
				$('#smiliesdiv').css('display', 'none');
				
				
				return false;
			});
			
			var $SmS_css = '#SmiliesSupport table img:hover {border:1px solid #08e;margin:-1px;border-radius:2px;cursor:pointer} #allsmilies{background-size:contain;background-image:url("' + $SmS_repr + '")';

			$("<style />", {
				type: "text/css",
			}).append($SmS_css).appendTo('head');
		});
	}
};

