{html_head}
	<script src="themes/Slide/admin/js/jquery.screwdefaultbuttonsV2.min.js" type="text/javascript"></script>
	<style media="screen" type="text/css">
		{literal}
			#opt{width:100%; display:inline-block}
			.black{width:500px;height:281px;background:url("themes/Slide/admin/images/black.jpg");display:inline-block;margin-right:50px}
			.white{width:500px;height:281px;background:url("themes/Slide/admin/images/white.jpg");display:inline-block;margin-right:50px}
			.content form{text-align:center}
			.check{display:inline-block;height:140px}
			.inOpt{display:inline-block;margin:0 50px}
		{/literal}
	</style>

	<script type="text/javascript">
	{literal}
		$(function(){
		
			$('input:radio').screwDefaultButtons({
				image: 'url("themes/Slide/admin/images/radioSmall_Blue.png")',
				width: 35,
				height: 35
			});
			
		});
	{/literal}
	</script>
{/html_head}
	
	
	
<div class="titrePage">
<h2>Slide</h2>
</div>

<form action="" method="post">



<fieldset>
<legend>{'Slide'|@translate}</legend>

<div id="opt">
		<div class="inOpt"><div class="black"></div><div class="check"><input type="radio" name="color_theme" value="1" {if $selected_color_theme=='1'}checked="checked"{/if} ></div></div>
		<div class="inOpt"><div class="white"></div><div class="check"><input type="radio" name="color_theme" value="2" {if $selected_color_theme=='2'}checked="checked"{/if} ></div></div>
		
</div>

</fieldset>
<p><input type="submit" name="submit" value="{'Submit'|@translate}" {$TAG_INPUT_ENABLED}>
</form>

