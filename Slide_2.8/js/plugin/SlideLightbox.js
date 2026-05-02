/*
 * SlideLightbox - v1.0 - 01-01-2014
 * plugin for Slide and Lightbox
 * Original by P@t for Lightbox : http://fr.piwigo.org/ext/extension_view.php?eid=591
 * Modified by Miklfe : http://piwitheme.fr/
 *
 */
 
/*$template->func_combine_script(array('id'=>'jquery.colorbox', 'path'=>'themes/default/js/plugins/jquery.colorbox.min.js'));
$template->func_combine_css(array('id'=>'colorbox','path'=>'plugins/lightbox/theme/'.$params['theme'].'/colorbox.css'));*/
 	function _lightbox(){
	
			var $layerShow 	= $('body').data('layerShow'),
				$lightbox_opt = $('#the_page', $layerShow).data('lightbox');
			if ($('body').hasClass('lightbox')){
				$('body').removeClass('lightbox').addClass('lightboxReady');
			$.getScript('./themes/default/js/plugins/jquery.colorbox.min.js', function(){
			$('<style />', {
				type: "text/css",
				src	: "plugins/lightbox/theme/' + $lightbox_opt.theme + '/colorbox.css",
			}).appendTo('head');
				_lightbox_init($layerShow,$lightbox_opt)
			})
		}else{
			_lightbox_init($layerShow,$lightbox_opt)
		};
	
	
	
		function _lightbox_init($layerShow,$lightbox_opt){
				
				$('a[rel=colorbox0]').attr("href", function () {
					return this.name;
				});
				$('a[rel=colorbox0]').colorbox({
					current: "",
					transition: $lightbox_opt.transition,
					speed: $lightbox_opt.speed,
					initialWidth: $lightbox_opt.initialWidth,
					initialHeight: $lightbox_opt.initialHeight,
					width: $lightbox_opt.width,
					height: $lightbox_opt.height
				},
				function() {
					$.post("plugins/lightbox/save_history.php", {
						imgid: this.id,
						catid: $lightbox_opt.catid,
						section: $lightbox_opt.section,
						tagids: $lightbox_opt.tagids
					});
				});
			
			$(document).ready(PWG_Colorbox);
			$(window).bind("RVTS_loaded", PWG_Colorbox); 
		}
	};

			
