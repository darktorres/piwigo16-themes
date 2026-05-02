jQuery("document").ready(function(jQuery) {
	
	// SlideZone autosize function

	if (options.imageAutosize) {

		jQuery(window).resize(function () {

			var Fenetre = jQuery(window);
			var the_page = jQuery("#the_page");
			var imgSlideZone = jQuery(".imgSlideZone");
			var imgSlideImg = jQuery(".imgSlideImg");
			
			if (imgSlideZone.length == 0) return;

			var marge = the_page.height() - imgSlideImg.height();

			var Hmin = options.imageAutosizeMinHeight;

			var newH = Fenetre.height() - marge;
			if (newH < Hmin) newH = Hmin;
			if (newH > SlideMaxHeight) newH = SlideMaxHeight;
			imgSlideImg.css("height",newH+"px");

			return;

		});
		
		jQuery(window).resize();
		jQuery(window).resize();
	
	}
	
});
