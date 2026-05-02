{php}
	global $conf;
	$this->assign('LEVEL_SEPARATOR', $conf[ 'level_separator' ]);
{/php}
<div class="titrePage">
	<div class="browsePath">
		<h2><a href="{$U_HOME}" title="{'return to homepage'|@translate}">{'Home'|@translate}</a>{$LEVEL_SEPARATOR}{'About'|@translate}</h2>
	</div>
</div>
<div id="content">
	<div id="piwigoAbout">
		{$ABOUT_MESSAGE}
		{if isset($THEME_ABOUT) }
			<ul>
				<li>{$THEME_ABOUT}</li>
			</ul>
		{/if}
	</div>
</div>
