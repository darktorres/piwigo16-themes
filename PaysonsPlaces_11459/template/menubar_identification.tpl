{strip}
	{if isset($USERNAME)}
<a href="#">{'Hello'|@translate} {$USERNAME} !</a>

	
    {else}
<a href="{$U_LOGIN}" rel="nofollow">{'Login'|@translate}</a>

{/if}      
      <ul class="navigation-2">
	
    {if isset($U_LOGOUT)}
	<li><a href="{$U_LOGOUT}">{'Logout'|@translate}</a></li>
	{/if}
    
	{if isset($U_PROFILE)}
	<li><a href="{$U_PROFILE}" title="{'customize the appareance of the gallery'|@translate}">{'Customize'|@translate}</a></li>
	{/if}
    
	{if isset($U_ADMIN)}
	<li><a href="{$U_ADMIN}" title="{'available for administrators only'|@translate}">{'Administration'|@translate}</a></li>
	{/if}
    
	</ul>
{/strip}
	
