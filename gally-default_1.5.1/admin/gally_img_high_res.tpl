<p>{'gally_img_high_res_desc'|@translate}</p>
<br>
<form method="post" action="" class="general">

  <fieldset>
    <legend>{'gally_default_zoom_size'|@translate}</legend>

    <p class="leftAlign">{'gally_default_zoom_size_desc'|@translate}</p>

    <label><input type="radio" name="f_defaultZoomSize" id="idefaultZoomSize" value="full" {if $options.defaultZoomSize=="full"}checked{/if}>&nbsp;{'gally_defaultZoomSize_full'|@translate}</label><br>
    <label><input type="radio" name="f_defaultZoomSize" id="idefaultZoomSize" value="fit" {if $options.defaultZoomSize=="fit"}checked{/if}>&nbsp;{'gally_defaultZoomSize_fit'|@translate}</label>
  </fieldset>

  <fieldset>
    <legend>{'gally_display_high_res_click_mode'|@translate}</legend>

    <p class="leftAlign">{'gally_display_high_res_click_mode_desc'|@translate}</p>

    <label><input type="radio" name="f_highResClickMode" id="ihighResClickMode" value="zoom" {if $options.highResClickMode=="zoom"}checked{/if}>&nbsp;{'gally_highResClickMode_zoom'|@translate}</label><br>
    <label><input type="radio" name="f_highResClickMode" id="ihighResClickMode" value="close" {if $options.highResClickMode=="close"}checked{/if}>&nbsp;{'gally_highResClickMode_close'|@translate}</label>
  </fieldset>

  <input type="submit" value="{'Submit'|@translate}" name="submit_gally">

</form>

