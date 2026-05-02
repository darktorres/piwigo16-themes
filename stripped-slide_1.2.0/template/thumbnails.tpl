{if !empty($thumbnails)}
{php}
	global $stripped, $strippedslide;
	$this->assign( 'stripped', $stripped );
	$this->assign( 'strippedslide', $strippedslide );
{/php}
<script type="text/javascript">
{literal}var SlideMaxHeight = {/literal}{$strippedslide.maxHeight};
</script>
{literal}
<style type="text/css">
{literal}#slide .imgSlideImg { {/literal}height:{$strippedslide.maxHeight}px; max-height:{$strippedslide.maxHeight}px;{literal}}{/literal}
</style>
<div class="imgSlideZone{if ($stripped.themeStyle == 'white')} imgSlideZoneWhite{/if}">
	{strip}{foreach from=$thumbnails item=thumbnail}
		{define_derivative name='slide' height=600 width=9999}
		{assign var=derivative value=$pwg->derivative($slide, $thumbnail.src_image)}
		<img class="imgSlideImg  {if ($stripped.imageFrame)}slide_img_frame{/if}" src="{$derivative->get_url()}" alt="{$thumbnail.NAME}" title="{$thumbnail.NAME}" />
	{/foreach}{/strip}
</div>
{/if}
