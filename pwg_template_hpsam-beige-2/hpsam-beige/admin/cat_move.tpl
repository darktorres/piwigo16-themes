<!-- $Id: cat_move.tpl,v 1.1 2005/10/07 22:04:52 plg Exp $ -->
<div class="titrePage">
  <ul class="categoryActions">
    <li><a href="{U_HELP}" onclick="popuphelp(this.href); return false;" title="{lang:Help}"><img src="template/hpsam-beige/theme/help.png" alt="(?)"></a></li>
  </ul>
  <h2>{lang:Move categories}</h2>
</div>

<form method="post" action="{F_ACTION}">
  <fieldset>
    <legend>{lang:Virtual categories movement}</legend>

    <label>
      {lang:Virtual categories to move}

      <select class="categoryList" name="selection[]" multiple="multiple" size="30">
        <!-- BEGIN category_option_selection -->
        <option {category_option_selection.SELECTED} value="{category_option_selection.VALUE}">{category_option_selection.OPTION}</option>
        <!-- END category_option_selection -->
      </select>
    </label>

    <label>
      {lang:New parent category}

      <select class="categoryList" name="parent">
        <!-- BEGIN category_option_parent -->
        <option {category_option_parent.SELECTED} value="{category_option_parent.VALUE}">{category_option_parent.OPTION}</option>
        <!-- END category_option_parent -->
      </select>
    </label>

  </fieldset>

  <p>
    <input type="submit" name="submit" value="{lang:Submit}" class="bouton">
    <input type="reset" name="reset" value="{lang:Reset}" class="bouton">
  </p>

</form>