<!-- **GBL** >ABOUT> -->
<div id="content" class="content">
  <div class="titrePage">
    <ul class="categoryActions">
      <li>
        <a id="icon_home" class="button" href="{$U_HOME}" title="{'return to homepage'|@translate}">
          <!-- <img src="{$themeconf.icon_dir}/home.png" class="button" alt="{'home'|@translate}"/>-->
        </a>
      </li>
    </ul>
    <h2>{'About'|@translate}</h2>
  </div>
  <div id="content2">
    <ul>
      {$ABOUT_MESSAGE}
      {if isset($THEME_ABOUT) }
      <li>{$THEME_ABOUT}</li>
      {/if}
    </ul>
  </div>
</div>
<!-- **GBL** <ABOUT< -->
