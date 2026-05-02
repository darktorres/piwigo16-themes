{php}
	global $conf;
	$this->assign('LEVEL_SEPARATOR', $conf[ 'level_separator' ]);
{/php}
<div class="titrePage">
	<div class="browsePath">
		<h2><a href="{$U_HOME}" title="{'Go through the gallery as a visitor'|@translate}">{'Home'|@translate}</a>{$LEVEL_SEPARATOR}{'Password forgotten'|@translate}</h2>
	</div>
</div>
<div id="content">
	{if count($errors)}
		<div class="errors">
			<ul>
				{foreach from=$errors item=error}
					<li>{$error}</li>
				{/foreach}
			</ul>
		</div>
	{/if}
	{if count($infos)}
		<div class="infos">
			<ul>
				{foreach from=$infos item=info}
					<li>{$info}</li>
				{/foreach}
			</ul>
		</div>
	{/if}
	<form action="{$F_ACTION}" method="post" class="properties">
		<fieldset>
			<legend>{'Retrieve password'|@translate}</legend>
			<ul>
				<li>
					<span class="property">
						<label for="mail_address">{'Email address'|@translate}</label>
					</span>
					<input class="login" type="text" name="mail_address" id="mail_address" size="40" maxlength="40" >
				</li>
			</ul>
		</fieldset>
		<p><input class="submit" type="submit" name="submit" value="{'Send new password'|@translate}"></p>
	</form>
</div> <!-- content -->