<!-- **GBL** >IDENTIFICATION> -->

<div id="content" class="content">

  <div class="titrePage">
    <ul class="categoryActions">
      <li><a id="icon_lost_password" class="button" href="{$U_LOST_PASSWORD}" title="{'Forgot your password?'|@translate}"><!-- <img src="{$ROOT_URL}{$themeconf.icon_dir}/lost_password.png" class="button" alt="{'Forgot your password?'|@translate}">--> </a></li>
      {if isset($U_REGISTER) }
      <li><a id="icon_register" class="button" href="{$U_REGISTER}" title="{'Create a new account'|@translate}"><!-- <img src="{$ROOT_URL}{$themeconf.icon_dir}/register.png" class="button" alt="{'Register'|@translate}"/> --></a></li>
      {/if}
      <li><a id="icon_home" class="button" href="{$U_HOME}" title="{'Go through the gallery as a visitor'|@translate}"><!-- <img src="{$ROOT_URL}{$themeconf.icon_dir}/home.png" class="button" alt="{'home'|@translate}"/> --></a></li>
    </ul>
    <h2>{'Identification'|@translate}</h2>
  </div>

{include file='dialogs.tpl'}


<form action="{$F_LOGIN_ACTION}" method="post" name="login_form" class="properties" id="identification">
  <fieldset>
    <legend>{'Connection settings'|@translate}</legend>

    <input type="hidden" name="redirect" value="{$U_REDIRECT}">

    <ul>
      <li>
        <div class="property">
          <label for="username">{'Username'|@translate}</label>
        </div>
        <input tabindex="1" class="login" type="text" name="username" id="username" size="25" maxlength="40" />
      </li>

      <li>
        <div class="property">
          <label for="password">{'Password'|@translate}</label>
        </div>
        <input tabindex="2" class="login" type="password" name="password" id="password" size="25" maxlength="25" />
      </li>

      {if $authorize_remembering }
      <li>
        <div class="property">
          <label for="remember_me">{'remember_me'|@translate}</label>
        </div>
        <input tabindex="3" type="checkbox" name="remember_me" id="remember_me" value="1">
      </li>
      {/if}
    </ul>
  </fieldset>

  <p><input class="submit" tabindex="4" type="submit" name="login" value="{'Submit'|@translate}"></p>

  <p>
    {if isset($U_REGISTER) }
    <a id="icon_register2" class="button" href="{$U_REGISTER}" title="{'Create a new account'|@translate}"><!-- <img src="{$ROOT_URL}{$themeconf.icon_dir}/register.png" class="button" alt="{'Register'|@translate}"> {'Register'|@translate}--></a>
    {/if}
    <a id="icon_lost_password2" class="button" href="{$U_LOST_PASSWORD}" title="{'Forgot your password?'|@translate}"><!-- <img src="{$ROOT_URL}{$themeconf.icon_dir}/lost_password.png" class="button" alt="{'Forgot your password?'|@translate}"> {'Forgot your password?'|@translate} --></a>
  </p>

</form>





<script type="text/javascript"><!--
document.login_form.username.focus();
//--></script>

</div> <!-- content -->
<!-- **GBL** <IDENTIFICATION< -->
