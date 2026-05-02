<div id="imgContent" data-width="{$current.width}" data-height="{$current.height}" data-src="{$current.path}">
	<img src="{$current.selected_derivative->get_url()}" {$current.selected_derivative->get_size_htm()} alt="{$ALT_IMG}" id="theMainImage"  title="{if isset($COMMENT_IMG)}{$COMMENT_IMG|@strip_tags:false|@replace:'"':' '}{else}{$current.TITLE|@replace:'"':' '} - {$ALT_IMG}{/if}">

		<div id="imgHoverNav">
		{if isset($previous)}
		<a id="imgPrevHov" class=" noSlide sameLayer" href="{$previous.U_IMG}" title="{'Previous'|@translate} : {$previous.TITLE}" alt="{$previous.TITLE}">
		</a>
		{/if}

		{if isset($next)}
		<a id="imgNextHov" class="noSlide sameLayer" href="{$next.U_IMG}" title="{'Next'|@translate} : {$next.TITLE}" alt="{$next.TITLE}">
		</a>
		{/if}
	</div>
</div>