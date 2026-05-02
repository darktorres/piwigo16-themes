<div id="header_manage">
	<span id="menu_start">
		<a href="index.php?/categories"></a>
	</span>
	<span id="connect" class="hm_link {if isset($U_LOGIN)}unloged{/if}"><p>{if isset($U_LOGIN)}{'Login'|@translate}{else}<a href="{$U_LOGOUT}">{'Logout'|@translate}</a>{/if}</p></span>
	{if isset($U_REGISTER)}
	<span class="hm_link register">
		<p><a href="{$U_REGISTER}" title="{'Create a new account'|@translate}" rel="nofollow">{'Register'|@translate}</a></p>
	</span>
	{/if}
	{if isset($USERNAME)}
	<div class="hm_link logeduser">
	<span>
	<p>{'Hello'|@translate} {$USERNAME} !</p>
	</span>
	<div id="userlog">
	<ul>
	{if isset($U_PROFILE)}
	<li><a href="{$U_PROFILE}" title="{'customize the appareance of the gallery'|@translate}">{'Customize'|@translate}</a></li>
	{/if}
	{if isset($U_ADMIN)}
	<li><a href="{$U_ADMIN}" title="{'available for administrators only'|@translate}">{'Administration'|@translate}</a></li>
	{/if}
	</ul>
	</div>
	</div>
	{/if}

		<div id="search">
			<form action="{$ROOT_URL}qsearch.php" method="get" id="quicksearch" onsubmit="return this.q.value!='' && this.q.value!=qsearch_prompt;">
				<p style="margin:0;padding:0"{*this <p> is for html validation only - does not affect positioning*}>
					<input type="text" name="q" id="qsearchInput" onfocus="if (value==qsearch_prompt) value='';" onblur="if (value=='') value=qsearch_prompt;" />
					<input type="submit" value=" " id="go"/>	
				</p>
			</form>
			<script type="text/javascript">var qsearch_prompt="{'Quick search'|@translate|@escape:'javascript'}"; document.getElementById('qsearchInput').value=qsearch_prompt;</script>
		</div>

</div>
<div id=nav_wrapper>	

	<div id="menu" >
		<ul id="topnav">
					<li id="firstli"></li>
				{foreach from=$blocks key=id item=block}
					<li id="{$id}" class="liSub">
						{if not empty($block->template)}
							{include file=$block->template|@get_extent:$id }
						{else}
							{$block->raw_content}
						{/if}
					<div class="canvas">
					</div>
					</li>
				{/foreach}
		</ul>
	</div>
</div>