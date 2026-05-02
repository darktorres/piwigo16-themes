<div id="scrolltotop"><a href="#">{'Scroll to top'|@translate}</a></div>
<div id="copyright">
  {if isset($U_REGISTER)}<a href="{$U_REGISTER}" title="{'Create a new account'|@translate}" rel="nofollow">{'Register'|@translate}</a>{/if}
  {if isset($U_LOGIN)} - <a href="{$U_LOGIN}" rel="nofollow">{'Login'|@translate}</a>{/if}
  {if isset($U_LOGOUT)}<a href="{$U_LOGOUT}">{'Logout'|@translate}</a>{/if}
  {if isset($U_PROFILE)} - <a href="{$U_PROFILE}" title="{'customize the appareance of the gallery'|@translate}">{'Customize'|@translate}</a>{/if}
  {if isset($U_ADMIN)} - <a href="{$U_ADMIN}" title="{'available for administrators only'|@translate}">{'Administration'|@translate}</a>{/if}
<br/>
<a href="{$PHPWG_URL}" class="Piwigo">
<span class="Piwigo"><img alt="visit Piwigo website" src="./themes/{$themeconf.id}/images/pwg_baniere_pdp.png" /></span></a><br/>

{if isset($debug.TIME)}
	{'Page generated in'|@translate} {$debug.TIME} ({$debug.NB_QUERIES} {'SQL queries in'|@translate} {$debug.SQL_TIME}) -
{/if}
{*
	Please, do not remove this copyright. If you really want to,
			contact us on http://piwigo.org to find a solution on how
			to show the origin of the script...
*}
	<span class="legend">
  {if isset($debug.TIME)}{'Page generated in'|@translate} {$debug.TIME} ({$debug.NB_QUERIES} {'SQL queries in'|@translate} {$debug.SQL_TIME}) - {/if}
  <script type="text/javascript"> document.write('Vous utilisez ' + BrowserDetect.browser + ' ' + BrowserDetect.version + ' sur ' + BrowserDetect.OS + '.'); </script>
	{if isset($CONTACT_MAIL)}
	- {'Contact'|@translate}
	<a href="mailto:{$CONTACT_MAIL}?subject={'A comment on your site'|@translate|@escape:url}">{'Webmaster'|@translate}</a>
	{/if}

 - <a href="about.php" alt="Legals informations" title="Informations complémentaires">{'About'|@translate}</a>
 {if ($VERSION != "")} - v{$VERSION}{/if}</span>
{get_combined_scripts load='footer'}

{if isset($footer_elements)}
{foreach from=$footer_elements item=v}
{$v}
{/foreach}
{/if}
</div> {* copyright *}
{if isset($debug.QUERIES_LIST)}
<div id="debug">
{$debug.QUERIES_LIST}
</div>
{/if}
</div>{* the_page *}
</body>
</html>