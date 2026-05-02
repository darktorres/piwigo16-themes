{php}
	global $conf;
	$this->assign('LEVEL_SEPARATOR', $conf[ 'level_separator' ]);
{/php}
<div class="titrePage">
	<div class="browsePath">
		<h2><a href="{$U_HOME}" title="{'Go through the gallery as a visitor'|@translate}">{'Home'|@translate}</a>{$LEVEL_SEPARATOR}{'Notification'|@translate}</h2>
	</div>
</div>
<div id="content">
	{if not empty($errors)}
		<div class="errors">
			<ul>
				{foreach from=$errors item=error}
					<li>{$error}</li>
				{/foreach}
			</ul>
		</div>
	{/if}
	{if not empty($infos)}
		<div class="infos">
			<ul>
				{foreach from=$infos item=info}
					<li>{$info}</li>
				{/foreach}
			</ul>
		</div>
	{/if}
</div>