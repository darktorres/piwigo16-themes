<div id="content" class="content">

  <div class="titrePage" id='titrePageID'>

    {if isset($MENUBAR)}
      {if #menuAnimated# == "noswitch"}
        {$MENUBAR}
      {else}
      <div id="menuswitcher">
        <a id="icon_menu" class="button" onclick="gallyCP.switchmenu('', '{$ROOT_URL}{$themeconf.icon_dir}/');">&nbsp;
        </a>
      </div>
      {/if}
    {/if}


    <ul class="categoryActions">
{if $display_mode == 'letters'}
      <li><a href="{$U_CLOUD}" title="{'cloud'|@translate}" id="icon_cloud" class="button"></a></li>
{/if}

{if $display_mode == 'cloud'}
      <li><a href="{$U_LETTERS}" title="{'letters'|@translate}" id="icon_tag_letters" class="button"></a></li>
{/if}

      <li><a id="icon_home" class="button" href="{$U_HOME}" title="{'Home'|@translate}"></a></li>
    </ul>
    <h2>{'Tags'|@translate}</h2>
  </div>

{include file='infos_errors.tpl'}

  {if #menuAnimated# != "noswitch" and isset($MENUBAR)}
    {$MENUBAR}
  {/if}

{if isset($tags)}
  {if $display_mode == 'cloud'}
  <div id="fullTagCloud">
    {foreach from=$tags item=tag}
    <span><a href="{$tag.URL}" class="tagLevel{$tag.level}" title="{$pwg->l10n_dec('%d photo', '%d photos', $tag.counter)}<br>{'display photos linked to this tag'|@translate}">{$tag.name}</a></span>
    {/foreach}
  </div>
  {/if}

  {if $display_mode == 'letters'}
  <table class="tagLetters">
    <tr>
      <td valign="top">
    {foreach from=$letters item=letter}
  <fieldset class="tagLetter">
    <legend class="tagLetterLegend">{$letter.TITLE}</legend>
    <table class="tagLetterContent">
      {foreach from=$letter.tags item=tag}
      <tr class="tagLine">
        <td><a href="{$tag.URL}" title="{'display photos linked to this tag'|@translate}" class="sTipOnTop">{$tag.name}</a></td>
        <td class="nbEntries">{$pwg->l10n_dec('%d photo', '%d photos', $tag.counter)}</td>
      </tr>
      {/foreach}
    </table>
  </fieldset>
      {if isset($letter.CHANGE_COLUMN) }
      </td>
      <td valign="top">
      {/if}
    {/foreach}
      </td>
    </tr>
  </table>
  {/if}
{/if}

</div> <!-- content -->
