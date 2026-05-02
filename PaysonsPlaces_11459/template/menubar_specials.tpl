<a href="#">{'Specials'|@translate}</a>
      <ul class="navigation-2">{strip}
		{foreach from=$block->data item=link}
		<li><a href="{$link.URL}" title="{$link.TITLE}"{if isset($link.REL)} {$link.REL}{/if}>{$link.NAME}</a></li>
		{/foreach}
	{/strip}</ul>

