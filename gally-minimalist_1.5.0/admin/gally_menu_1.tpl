<p>{'gally_menu_1_desc'|@translate}</p>
<br>
<form method="post" action="" class="general">

  <fieldset>
    <legend>{'gally_expand_menu'|@translate}</legend>

    <p class="leftAlign">{'gally_expand_menu_desc'|@translate}</p>

    <label><input type="radio" name="f_expandMenu" id="iexpandMenu" value="yes" {if $options.expandMenu=="yes"}checked{/if}>&nbsp;{'gally_expand_menu_yes'|@translate}</label><br>
    <label><input type="radio" name="f_expandMenu" id="iexpandMenu" value="no" {if $options.expandMenu=="no"}checked{/if}>&nbsp;{'gally_expand_menu_no'|@translate}</label>
  </fieldset>

  <input type="submit" value="{'Submit'|@translate}" name="submit_gally">

</form>

