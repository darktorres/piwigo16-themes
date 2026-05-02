<!-- **GBL** >PASSWORD> -->
{if isset($MENUBAR)}{$MENUBAR}{/if}

<div id="content" class="content">

  <div class="titrePage">
    <ul class="categoryActions">
      <li><a id="icon_home" class="button" href="{$U_HOME}" title="{'Home'|@translate}"></a></li>
    </ul>
    <h2>{'Password forgotten'|@translate}</h2>
  </div>

{include file='infos_errors.tpl'}

{if $action != 'none'}
  <form id="lostPassword" action="{$form_action}?action={$action}{if isset($key)}&amp;key={$key}{/if}" method="post">
    <input type="hidden" name="pwg_token" value="{$PWG_TOKEN}">

    {if $action == 'lost'}
      <div class="message">{'Please enter your username or email address.'|@translate} {'You will receive a link to create a new password via email.'|@translate}</div>

      <p>
        <label>
          {'Username or email'|@translate}
          <br>
          <input type="text" id="username_or_email" name="username_or_email" size="40" maxlength="40"{if isset($username_or_email)} value="{$username_or_email}"{/if}>
        </label>
      </p>

      <p class="bottomButtons"><input type="submit" name="submit" value="{'Change my password'|@translate}"></p>
    {elseif $action == 'reset'}

      <div class="message">{'Hello'|@translate} <em>{$username}</em>. {'Enter your new password below.'|@translate}</div>

      <p>
        <label>
          {'New password'|@translate}
          <br>
          <input type="password" name="use_new_pwd" id="use_new_pwd" value="">
        </label>
      </p>

      <p>
        <label>
          {'Confirm Password'|@translate}
          <br>
          <input type="password" name="passwordConf" id="passwordConf" value="">
        </label>
      </p>

      <p class="bottomButtons"><input type="submit" name="submit" value="{'Submit'|@translate}"></p>
    {/if}

  </form>
{/if}

  <script type="text/javascript">
  {if $action == 'lost'}
    {literal}
      try{
        document.getElementById('username_or_email').focus();
      }
      catch(e){}
    {/literal}
    {elseif $action == 'reset'}
    {literal}
      try{
        document.getElementById('use_new_pwd').focus();
      }
      catch(e){}
    {/literal}
  {/if}
  </script>
</div> <!-- content -->
<!-- **GBL** <PASSWORD< -->
