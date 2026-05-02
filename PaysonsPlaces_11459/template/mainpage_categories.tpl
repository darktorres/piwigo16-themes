<link rel="stylesheet" type="text/css" href="../theme.css">
<ul class="thumbnailCategories">
{foreach from=$category_thumbnails item=cat}
	<li>

<fieldset>	
		<legend>
        	<a href="{$cat.URL}">{$cat.NAME}</a>
		{if !empty($cat.icon_ts)}
			<img src="{$ROOT_URL}{$themeconf.icon_dir}/recent{if $cat.icon_ts.IS_CHILD_DATE}_by_child{/if}.png" alt="(!)" width="44" height="18" title="{$cat.icon_ts.TITLE}" />
		{else}
        <spacer width="44" height="18">&nbsp;</spacer>
        {/if}
        </legend>

<table >
 <tr >
    <td class="padding">
	<a href="{$cat.URL}">
				<img src="{$cat.TN_SRC}" alt="{$cat.TN_ALT}" title="{$cat.NAME|@replace:'"':' '} - {'display this album'|@translate}">
			</a>
	</td>
{if not empty($cat.DESCRIPTION)}
    <td class="padding" id="des_m_p">
    	<div id="scroll" class="text">
			<p>{$cat.DESCRIPTION}</p>
		</div>

        {else}
    <td class="padding" id="cat_box">
    	<div id="scroll" class="text">
			<p>&nbsp;</p>
		</div>
	</div>
{/if}
	</td>
</tr>
 
</table>
</fieldset>	

</li>
{/foreach}
</ul>