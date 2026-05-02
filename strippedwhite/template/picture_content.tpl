{php}
	global $pwg_loaded_plugins, $conf;
	$this->assign('HDShadowbox_loaded', isset($pwg_loaded_plugins[ 'HDShadowbox' ]));
	$config = unserialize( $conf['strippedwhite'] );
	$this->assign( 'strippedwhite', $config );
{/php}
{if isset($high)}
	{if ($HDShadowbox_loaded)}
		{assign var='pwghigh' value=true}
	{else}
		{assign var='winhigh' value=true}
	{/if}
{/if}
<div id="theImg" {if ($strippedwhite.useNavigationArrows)}class="img_frame"{/if}>
	{if ($strippedwhite.useNavigationArrows) && ($DISPLAY_NAV_THUMB)}
		{if isset($previous)}
			<a href="{$previous.U_IMG}" class="img_nav img_prev">&nbsp;</a>
		{/if}
		{if isset($next)}
			<a href="{$next.U_IMG}" class="img_nav img_next">&nbsp;</a>
		{/if}
	{/if}

	{if isset($pwghigh)}<a href="{$high.U_HIGH}" rel="shadowbox">{/if}
	<img src="{$SRC_IMG}" style="width:{$WIDTH_IMG}px;height:{$HEIGHT_IMG}px;" alt="{$ALT_IMG}" {if isset($winhigh) }onclick="openDisplayHigh('{$high.U_HIGH}');" class="pointer"{/if} 
		{if isset($high)}
			title="{'Click on the photo to see it in high definition'|@translate}"
		{/if}>
	{if isset($pwghigh)}</a>{/if}
</div>
