{php}
	global $conf;
	$this->assign('LEVEL_SEPARATOR', $conf[ 'level_separator' ]);
{/php}
<div class="titrePage">
	<div class="browsePath">
		<h2><a href="{$U_HOME}" title="{'return to homepage'|@translate}">{'Home'|@translate}</a>{$LEVEL_SEPARATOR}{'Profile'|@translate}</h2>
	</div>
</div>
<div id="content">
	{if isset($errors)}
		<div class="errors">
			<ul>
				{foreach from=$errors item=error}
					<li>{$error}</li>
				{/foreach}
			</ul>
		</div>
	{/if}
	{$PROFILE_CONTENT}
</div> <!-- content -->