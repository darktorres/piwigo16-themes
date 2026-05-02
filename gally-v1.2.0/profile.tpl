<!-- **GBL** >PROFILE> -->

<div id="content" class="content">

{if isset($errors) and count($errors)}
<div id="div_errors" class="errors">
  <div>
    <ul>
      {foreach from=$errors item=error}
      <li>{$error}</li>
      {/foreach}
    </ul>
    <form>
      <input class="submit" type="button" value="{'ok'|@translate}" onclick="closeDiv('div_errors');">
    </form>
  </div>
</div>
{/if}

  <div class="titrePage">
    <ul class="categoryActions">
      <li><a id="icon_home" class="button" href="{$U_HOME}" title="{'return to homepage'|@translate}"><!--<img src="{$ROOT_URL}{$themeconf.icon_dir}/home.png" class="button" alt="{'home'|@translate}"/>--></a></li>
    </ul>
    <h2>{'Profile'|@translate}</h2>
  </div>

{$PROFILE_CONTENT}
</div> <!-- content -->


<!-- **GBL** <PROFILE< -->
