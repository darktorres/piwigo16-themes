<!-- $Id: cat_move.tpl 939 2005-11-17 20:13:36Z chrisaga $ -->
<div class="titrePage">
  <ul class="categoryActions">
    <li><a href="{U_HELP}" onclick="popuphelp(this.href); return false;" title="{lang:Help}"><img src="template/yoga-roomy/theme/help.png" class="button" alt="(?)"></a></li>
  </ul>
  <h2>{lang:Move categories}</h2>
</div>

<form method="post" action="{F_ACTION}">
  <fieldset>
    <legend>{lang:Virtual categories movement}</legend>
<table class="doubleSelect">
  <tr>
    <td><h3>{lang:Virtual categories to move}</h3></td>
    <td><h3>{lang:New parent category}</h3></td>
  </tr>
  <tr>
    <td>
    <label>
      <select class="categoryList" name="selection[]" multiple="multiple" size=30>
        <!-- BEGIN category_option_selection -->
        <option {category_option_selection.SELECTED} value="{category_option_selection.VALUE}">{category_option_selection.OPTION}</option>
        <!-- END category_option_selection -->
      </select>
    </label>
    </td>

    <td>
    <label>
      <select class="categoryList" name="parent">
        <!-- BEGIN category_option_parent -->
        <option {category_option_parent.SELECTED} value="{category_option_parent.VALUE}">{category_option_parent.OPTION}</option>
        <!-- END category_option_parent -->
      </select>
    </label>
    </td>
  </tr>
</table>


  </fieldset>

  <p>
    <input type="submit" name="submit" value="{lang:Submit}">
    <input type="reset" name="reset" value="{lang:Reset}">
  </p>

</form>
