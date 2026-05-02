<!-- **GBL** >PROFILE> -->

<div id="content" class="content">

{include file='infos_errors.tpl'}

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
      <li><a id="icon_home" class="button" href="{$U_HOME}" title="{'Home'|@translate}"></a></li>
    </ul>
    <h2>{'Profile'|@translate}</h2>
  </div>


  {if #menuAnimated# != "noswitch" and isset($MENUBAR)}
    {$MENUBAR}
  {/if}

{$PROFILE_CONTENT}
</div> <!-- content -->


<!-- **GBL** <PROFILE< -->
