{* $Id: about.tpl 2352 2008-05-20 00:27:26Z patdenice $ *}
<div id="content" class="content">
  <div class="titrePage">
    <ul class="categoryActions">
      <li>
        <a href="{$U_HOME}" title="{'return to homepage'|@translate}">
          <img src="{$themeconf.icon_dir}/home.png" class="button" alt="{'home'|@translate}"/>
        </a>
      </li>
    </ul>
    <h2>{'About'|@translate}</h2>
  </div>
  <div id="autre_content">
    <ul>
      {$ABOUT_MESSAGE}
      {if isset($THEME_ABOUT) }
      <li>{$THEME_ABOUT}</li>
      {/if}
    </ul>
  </div>
</div>
