{if isset($U_LOGIN)}
<dt>{'Quick connect'|@translate}</dt>
<dd>
		<form method="post" action="{$U_LOGIN}" id="quickconnect">
{*		<fieldset>*}
		<div>
			<label for="username">{'Username'|@translate}</label><br>
			<input type="text" name="username" id="username" value="">
		</div>
		<p>
		<div>
			<label for="password">{'Password'|@translate}</label>
			<input type="password" name="password" id="password" value="">
		</div>

			{if $AUTHORIZE_REMEMBERING}
				<p>
				<div>
					<label for="remember_me">{'Auto login'|@translate}
					<input type="checkbox" name="remember_me" id="remember_me" value="1">
					</label>
				</div>
			{/if}
		<p>
		<p>
		<div class="submit_block">
			<input type="hidden" name="redirect" value="{$smarty.server.REQUEST_URI|@urlencode}">
			<input class="submit" type="submit" name="login" value="{'Submit'|@translate}">
			<ul class="actions">
				<li><a href="{$U_LOST_PASSWORD}" title="{'Forgot your password?'|@translate}" rel="nofollow">{'Forgot your password?'|@translate}</a></li>
			</ul>
		</div>

{*		</fieldset>*}
		</form>
</dd>
{/if}


