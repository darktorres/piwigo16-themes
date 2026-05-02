<!-- $Id: cat_options.tpl,v 1.2 2005/09/14 21:57:05 plg Exp $ -->
<div class="titrePage">
  <ul class="categoryActions">
    <li><a href="{U_HELP}" onclick="popuphelp(this.href); return false;" title="{lang:Help}"><img src="template/hpsam-beige/theme/help.png" alt="(?)"></a></li>
  </ul>
  <h2>{lang:title_cat_options}</h2>
</div>

<form method="post" action="{F_ACTION}" id="cat_options">
  <fieldset>
    <legend>{L_SECTION}</legend>
    {DOUBLE_SELECT}
  </fieldset>
</form>

<p class="information">{L_CAT_OPTIONS_INFO}</div>

