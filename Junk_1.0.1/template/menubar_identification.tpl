<dd>
	{if isset($U_LOGIN)}
{strip}
	<form method="post" action="{$U_LOGIN}" id="quickconnect">
	<div>
	<label for="username">{'Username'|@translate}</label><br>
	<input type="text" name="username" id="username" value="" style="width:99%">
	</div>

	<div><label for="password">{'Password'|@translate}</label><br>
	<input type="password" name="password" id="password" style="width:99%">
	</div>

	{if $AUTHORIZE_REMEMBERING}
	<div>
	<span>
	<label for="remember_me">
	<input type="checkbox" name="remember_me" id="remember_me" value="1"> {'Auto login'|@translate}
	</label></span></div>
	{/if}

	<div>
	<input type="hidden" name="redirect" value="{$smarty.server.REQUEST_URI|@urlencode}">
	<input type="submit" name="login" value="{'Submit'|@translate}">
	
	<span class="categoryActions">
	{if isset($U_REGISTER)}
		<span>
			<a href="{$U_REGISTER}" title="{'Create a new account'|@translate}" class="pwg-state-default pwg-button">
				<span >{'Create a new account'|@translate}</span>
			</a>
		</span>
	{/if}
		<span>
			<a href="{$U_LOST_PASSWORD}" title="{'Forgot your password?'|@translate}" class="pwg-state-default pwg-button">
				<span>{'Forgot your password?'|@translate}</span>
			</a>
		<span>
	</span>
	
	
	</div>

	</form>
{/strip}
	{/if}
</dd>
