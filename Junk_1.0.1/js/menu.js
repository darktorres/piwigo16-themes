/*
 * menu - v1.0 - 2013-10-01
 * plugin menu for piwitheme
 * http://piwitheme.fr/
 *
 */
 
(function($) {

	$(document).ready(function(){
		
		$('li.liSub dt').addClass('dd_wrapper');
		$('li.liSub dd').addClass('sub');
		
		$('.sub ul li').on('click',function(){
			var $href = $(this).find('a').attr('href');
			document.location = $href;
		})	

		$('.mcol').columnize({ 
			columns		: 4,
			doneFunc	: function(){
				$('.sub').hide().css('opacity',1);
			}
		});	
		
		function megaHoverOver(){
			$(this).find('.sub').stop().slideDown(200);
			$(this).find('canvas').stop().animate({	top:'0'}, 200);

		};
		
		function megaHoverOut(){
		$(this).find('.sub').stop().slideUp(200);
		$(this).find('canvas').stop().animate({	top:'80'}, 200);
		};
		
		var $configSub 	= {
							over	: megaHoverOver,   
							out		: megaHoverOut 	   
							};
	
		$('#topnav li').hoverIntent($configSub);
	
/*		$('.ident').mouseenter(function(){
			if($(this).children('div').is(':hidden')){
				$(this).addClass('activate').children('div').slideDown(200).attr(':visible');
			}
		});
		$('.cl_wrapper').click(function(){
			if($(this).next('div').is(':visible')){
				$(this).next('div').slideUp(200, function(){
					$(this).hide()
				});
				$(this).next('div').attr(':hidden'); 
				$(this).parent().removeClass('activate');
			}
		});
		$('.close').click(function(){
			$(this).parent().slideUp(200, function(){
					$(this).hide().attr(':hidden')
				});
				$('.ident').removeClass('activate');
		});*/
		
		$('#qsearchInput').focus(function(){
			if($('#qsearchInput').attr('value') == qsearch_prompt){
				$('#qsearchInput').attr('value', '')
			}
		});
		$('#qsearchInput').blur(function(){
			if($('#qsearchInput').attr('value') != qsearch_prompt){
				$('#qsearchInput').attr('value', qsearch_prompt)
			}
		});
	});	
})(jQuery);
