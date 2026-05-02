<div class="titrePage">
	<div class="browsePath">
		{if empty($THUMBNAILS) || (!empty($CATEGORIES)) }
			<span id="menuswitcher" title="{'Show/hide menu'|@translate}">{'Menu'|@translate}</span><span class="arrow"> »</span>
		{/if}
		<h2>{$TITLE}</h2>
	</div>
	{if isset($U_EDIT) or isset($U_SLIDESHOW) or !empty($PLUGIN_INDEX_ACTIONS) or !empty($THUMBNAILS) }
		<div class="categoryActionsContainer">
			<ul class="categoryActions group1">
				{if !empty($PLUGIN_INDEX_ACTIONS)}{$PLUGIN_INDEX_ACTIONS}{/if}
				{if isset($U_EDIT)}
					<li class="mainAction"><a href="{$U_EDIT}" title="{'edit'|@translate}">{'edit'|@translate}</a></li>
				{/if}
				{if isset($U_CADDIE) }
					<li class="mainAction"><a href="{$U_CADDIE}" title="{'add to caddie'|@translate}">{'caddie'|@translate}</a></li>
				{/if}
				{if (!empty($THUMBNAILS) && $downloadLink) }
					<li class="mainAction"><a id="downloadlink" href="" title="{'download this file'|@translate}" style="display: none;">{'download'|@translate}</a></li>
				{/if}
			</ul>
		</div>
	{/if}
</div>
<div id="content" {if !$stripped.hideMenu}class="menuShown"{/if}>
{if empty($CATEGORIES) &! empty($THUMBNAILS) }
		{$THUMBNAILS}
{else}
	{$MENUBAR}
	<div id="content_cell">
		{if !empty($PLUGIN_INDEX_CONTENT_BEFORE)}<div class="subcontent">{$PLUGIN_INDEX_CONTENT_BEFORE}</div>{/if}
		<div id="subcontent">
			{if isset($chronology.TITLE) }
				<h2>{$chronology.TITLE}</h2>
			{/if}
			{if isset($chronology_views) }
				{if isset($U_MODE_POSTED) }
					<a href="{$U_MODE_POSTED}" rel="nofollow">{'display a calendar by posted date'|@translate}</a>
				{/if}
				{if isset($U_MODE_CREATED) }
					<a href="{$U_MODE_CREATED}" rel="nofollow">{'display a calendar by creation date'|@translate}</a>
				{/if}
				<div class="calendarViews">{'View'|@translate}:
					<select onchange="document.location = this.options[this.selectedIndex].value;">
						{foreach from=$chronology_views item=view}
							<option value="{$view.VALUE}"{if $view.SELECTED} selected="selected"{/if}>{$view.CONTENT}</option>
						{/foreach}
					</select>
				</div>
			{/if}

			{if !empty($PLUGIN_INDEX_CONTENT_BEGIN)}<div class="content_block">{$PLUGIN_INDEX_CONTENT_BEGIN}</div>{/if}
			{if !empty($category_search_results) }
				<div>{'Album results for'|@translate} <strong>{$QUERY_SEARCH}</strong> :
					{foreach from=$category_search_results item=res name=res_loop}
					{if !$smarty.foreach.res_loop.first} &mdash; {/if}
					{$res}
					{/foreach}
				</div>
			{/if}
			{if !empty($tag_search_results) }
				<div>{'Tag results for'|@translate} <strong>{$QUERY_SEARCH}</strong> :
					{foreach from=$tag_search_results item=res name=res_loop}
						{if !$smarty.foreach.res_loop.first} &mdash; {/if}
						{$res}
					{/foreach}
				</div>
			{/if}
			{if isset($FILE_CHRONOLOGY_VIEW) }
				{include file=$FILE_CHRONOLOGY_VIEW}
			{/if}

			{if !empty($CONTENT_DESCRIPTION) }
				<div class="content_block"><div class="additional_info">
					{$CONTENT_DESCRIPTION}
				</div></div>
			{/if}

			{if !empty($CATEGORIES) }{$CATEGORIES}{/if}
			{if !empty($PLUGIN_INDEX_CONTENT_END) }<div class="content_block">{$PLUGIN_INDEX_CONTENT_END}</div>{/if}
		</div> <!-- subcontent -->
		{if !empty($PLUGIN_INDEX_CONTENT_AFTER)}<div class="subcontent">{$PLUGIN_INDEX_CONTENT_AFTER}</div>{/if}
	</div>
{/if}
	<div style="clear: both;"></div>
</div>
 