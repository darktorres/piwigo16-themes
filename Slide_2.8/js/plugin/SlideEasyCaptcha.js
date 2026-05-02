/*
 * SlideEasyCaptcha - v1.0 - 01-01-2014
 * plugin for Slide and EasyCaptcha
 * Original by mistic100 for EasyCaptcha : http://fr.piwigo.org/ext/extension_view.php?eid=591
 * Modified by Miklfe : http://piwitheme.fr/
 *
 */
 
function _ECaptcha(){
	var $layerShow 	= $('body').data('layerShow');
if($('#the_page', $layerShow).hasClass('EC_drag')) {
		$.getScript('./plugins/EasyCaptcha/template/jquery.events/jquery.event.drag-2.2.js');
		$.getScript('./plugins/EasyCaptcha/template/jquery.events/jquery.event.drop-2.2.js',function(){
			$.getScript('./plugins/EasyCaptcha/template/drag.js');
		});
		var	$ele			= $('#the_page', $layerShow),
			$EC_opt 		= $ele.data('slideec'),
			$bd1			= $EC_opt.bd1,
			$bd2			= $EC_opt.bd2,
			$bg1			= $EC_opt.bg1,
			$bg2			= $EC_opt.bg2,
			$size			= $EC_opt.size,
			$obj			= $EC_opt.obj,
			$nb				= $EC_opt.nb,
			$txt			= $EC_opt.txt,
			$sel			= $EC_opt.sel,
			$marle			= (15+($size+5))*$nb,
			$ECcss			= '#easycaptcha, #easycaptcha_noscript{display: inline-block; position:relative; padding:10px; border-radius:8px; background:' + $bg1 + '; background:-webkit-linear-gradient(top, ' + $bg1 + ' 0%, ' + $bg2 + ' 100%); background:-moz-linear-gradient(top, ' + $bg1 + ' 0%, ' + $bg2 + ' 100%); background:-ms-linear-gradient(top, ' + $bg1 + ' 0%, ' + $bg2 + ' 100%); background:-o-linear-gradient(top, ' + $bg1 + ' 0%, ' + $bg2 + ' 100%);background:linear-gradient(to bottom, ' + $bg1 + ' 0%, ' + $bg2 + ' 100%);color: ' + $txt +' } #easycaptcha .drag_item{position:absolute; top:15px; width:' + $size + 'px; height:' + $size + 'px; border-radius:5px; border:1px solid ' + $bd1 + '; background:' + $obj + '; z-index:10; cursor:move} #easycaptcha .drag_item.active {z-index:100; opacity:0.75;} #easycaptcha .drag_item img{width' + $size + 'px; height:' + $size + 'px; border-radius: 5px;} #easycaptcha .drop_zone{padding:5px; width:' + $size + 'px; height:' + $size + 'px; margin-left:' + $marle + 'px; line-height:' + $size + 'px; background:' + $bg1 + '; background:-webkit-linear-gradient(bottom, ' + $bg1 + ' 0%, ' + $bg2 + ' 100%); background:-moz-linear-gradient(bottom, ' + $bg1 + ' 0%, ' + $bg2 + ' 100%); background:-ms-linear-gradient(bottom, ' + $bg1 + ' 0%, ' + $bg2 + ' 100%); background:-o-linear-gradient(bottom, ' + $bg1 + ' 0%, ' + $bg2 + ' 100%); background:linear-gradient(to top, ' + $bg1 + ' 0%, ' + $bg2 + ' 100%); border:1px dotted ' + $bd2 + '; border-radius:5px; text-align:center; text-transform:uppercase; color:' + $txt + ';} #easycaptcha .drop_zone.active{background:' + $sel + ';} #easycaptcha .drop_zone.valid{background:' + $sel + '; box-shadow:0 0 0 2px ' + $sel + ';}';

			
			$("<style />", {
				type: "text/css",
			}).append($ECcss).appendTo('head');

	} 
	else {
		var	$ele			= $('#the_page', $layerShow),
			$EC_opt 		= $ele.data('slideec'),
			$size			= $EC_opt.tictacsize,
			$i				= $('#commentAdd').data('now'),
			$3size			= $size/3,
			$ECcss			= '#easycaptcha table{background:url("./plugins/EasyCaptcha/tictac/gen.php?t=' + $i + '") no-repeat; width:' + $size + 'px; height:' + $size + 'px; border-collapse:collapse; display:inline-block; margin:0} #easycaptcha td{border:none; padding:0} #easycaptcha label{display: block; width:' + $3size + 'px; height:' + $3size + 'px; cursor:url("./plugins/EasyCaptcha/tictac/gen.php?cross=96") 16 16, pointer;} #easycaptcha input{display: none} #easycaptcha label.selected{background: url("./plugins/EasyCaptcha/tictac/gen.php?cross=' + $size + '") no-repeat}';
				
		$("<style />", {
			type: "text/css",
		}).append($ECcss).appendTo('head');
		
		$('#easycaptcha input').on('change', function() {
			$('#easycaptcha label').removeClass('selected');
			$(this).parent('label').addClass('selected');
		})	

	}
}
