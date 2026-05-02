<link href="../theme.css" rel="stylesheet" type="text/css" />
{* $Id$ *}
{*
		{if isset($comment.IN_EDIT)}
		<a name="edit_comment"></a>
		<form  method="post" action="{$comment.U_EDIT}" class="filter" id="editComment">
			<fieldset>
				<legend>{'Edit a comment'|@translate}</legend>
				<label>{'Comment'|@translate}<textarea name="content" id="contenteditid" rows="5" cols="80">{$comment.CONTENT|@escape}</textarea></label>
				<input type="hidden" name="key" value="{$comment.KEY}">
				<input type="hidden" name="image_id" value="{$comment.IMAGE_ID|@default:$current.id}">
				<input class="submit" type="submit" value="{'Submit'|@translate}">
			</fieldset>
		</form>
		{else}
<table>
 	<tr>
    	<td id="des_m_p" class="padding">
    		<div class="text" id="scroll">
				
                
			</div>
            {if isset($comment.U_DELETE) or isset($comment.U_VALIDATE) or isset($comment.U_EDIT) }

		{/if}
		</td>
	</tr>
</table>
		
		{/if}
</fieldset>
</li>
{/foreach}
</ul>

		*}



<ul class="thumbnailCategories"> 
{foreach from=$comments item=comment name=comment_loop}
	<li>
	<fieldset>	
		<legend>
<b>{$comment.AUTHOR}</b> - {$comment.DATE}        	
        	<spacer height="18" width="44">&nbsp;</spacer>
        </legend>
<div class="actions" style="float:right">
		{if isset($comment.U_DELETE)}
			<a href="{$comment.U_DELETE}" title="{'delete this comment'|@translate}" onclick="return confirm('{'Are you sure?'|@translate|@escape:javascript}');">
				<img src="{$ROOT_URL}{$themeconf.icon_dir}/delete.png" alt="[delete]">
			</a>
		{/if}
		{if isset($comment.U_EDIT) and !isset($comment.IN_EDIT)}
			<a class="editComment" href="{$comment.U_EDIT}#edit_comment" title="{'edit this comment'|@translate}">
				<img src="{$ROOT_URL}{$themeconf.icon_dir}/edit.png" alt="[edit]">
			</a>
		{/if}
		{if isset($comment.U_VALIDATE)}
			<a href="{$comment.U_VALIDATE}" title="{'validate this comment'|@translate}">
				<img src="{$ROOT_URL}{$themeconf.icon_dir}/validate_s.png" alt="[validate]">
			</a>
		{/if}
		</div>
<table>
 <tbody>
 <tr> 

    <td class="padding">
	{* image *}
{if isset($comment.TN_SRC)}
	<a href="{$comment.U_PICTURE}">
		<img src="{$comment.TN_SRC}" alt="{$comment.ALT}">
	</a>
    {else}
<spacer height="18" width="44">&nbsp;</spacer>
{/if}	</td>

	<td id="des_m_p" class="padding">
    	<div class="text" id="scroll">
        {* comment *}
  {$comment.CONTENT}      
        
		</div>
	</td>
</tr>
 
</tbody></table>
</fieldset>	

</li>
{/foreach}
</ul>