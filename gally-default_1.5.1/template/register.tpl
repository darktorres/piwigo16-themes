<!-- **GBL** >REGISTER> -->


<div id="registerPage">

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
      <li><a id="icon_home" class="button" href="{$U_HOME}" title="{'Home'|@translate}"></a></li>
    </ul>
    <h2>{'Registration'|@translate}</h2>
  </div>

  {if #menuAnimated# != "noswitch" and isset($MENUBAR)}
    {$MENUBAR}
  {/if}

{include file='infos_errors.tpl'}

<form method="post" action="{$F_ACTION}" class="properties" name="register_form" id="register">
  <fieldset>
    <legend>{'Enter your personnal informations'|@translate}</legend>

    <ul>
      <li>
        <div class="property">
          <label for="login">{'Username'|@translate}</label>
        </div>
        <input type="text" name="login" id="login" value="{$F_LOGIN}" >&nbsp;<span class="mandatorystar">*</span>
      </li>
      <li>
        <div class="property">
          <label for="password">{'Password'|@translate}</label>
        </div>
        <input type="password" name="password" id="password" >&nbsp;<span class="mandatorystar">*</span>
      </li>
      <li>
        <div class="property">
          <label for="password_conf">{'Confirm Password'|@translate}</label>
        </div>
        <input type="password" name="password_conf" id="password_conf" >&nbsp;<span class="mandatorystar">*</span>
      </li>
      <li>
        <div class="property">
          <label for="mail_address">{'Email address'|@translate}</label>
        </div>
        <input type="text" name="mail_address" id="mail_address" value="{$F_EMAIL}" size=35>
         {if $obligatory_user_mail_address}<span class="mandatorystar">*</span>
         {else}
         ({'useful when password forgotten'|@translate})
         {/if}
      </li>
      <li>
        <div class="property">
          <label for="send_password_by_mail">{'Send my connection settings by email'|@translate}</label>
        </div>
        <input type="checkbox" name="send_password_by_mail" id="send_password_by_mail" value="1" checked="checked">
      </li>
    </ul>

  </fieldset>

  <p class="bottomButtons">
    <input type="hidden" name="key" value="{$F_KEY}" >
    <input class="submit" type="submit" name="submit" value="{'Register'|@translate}">
    <input class="submit" type="reset" value="{'Reset'|@translate}">
  </p>

  <p class="mandatorynfo">
    <span class="mandatorystar">*</span> : {'obligatory'|@translate}
  </p>

</form>

<script type="text/javascript"><!--
document.register_form.login.focus();
//--></script>

</div> <!-- content -->
</div> <!-- registerPage -->
<!-- **GBL** <REGISTER< -->
