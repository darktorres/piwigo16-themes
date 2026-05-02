<!-- $Id: cat_modify.tpl 939 2005-11-17 20:13:36Z chrisaga $ -->
<div class="titrePage">
  <ul class="categoryActions">
    <li><a href="{U_HELP}" onclick="popuphelp(this.href); return false;" title="{lang:Help}"><img src="template/white/theme/help.png" class="button" alt="(?)"></a></li>
  </ul>
  <h2>{lang:title_edit_cat}</h2>
</div>

<h3>{CATEGORIES_NAV}</h3>

<ul class="categoryActions">
  <li><a href="{U_JUMPTO}" title="{lang:jump to category}"><img src="./template/white/theme/category_jump-to.png" class="button" alt="{lang:jump to}" /></a></li>
  <!-- BEGIN elements -->
  <li><a href="{elements.URL}" title="{lang:manage category elements}"><img src="./template/white/theme/category_elements.png" class="button" alt="{lang:elements}" /></a></li>
  <!-- END elements -->
  <li><a href="{U_CHILDREN}" title="{lang:manage sub-categories}"><img src="./template/white/theme/category_children.png" class="button" alt="{lang:sub-categories}" /></a></li>
  <!-- BEGIN permissions -->
  <li><a href="{permissions.URL}" title="{lang:edit category permissions}" ><img src="./template/white/theme/category_permissions.png" class="button" alt="{lang:permissions}" /></a></li>
  <!-- END permissions -->
  <!-- BEGIN delete -->
  <li><a href="{delete.URL}" title="{lang:delete category}"><img src="./template/white/theme/category_delete.png" class="button" alt="{lang:delete}" /></a></li>
  <!-- END delete -->
</ul>

<form action="{F_ACTION}" method="POST" id="cat_modify" name="commentaire">

<fieldset>
  <legend>{lang:Informations}</legend>
  <table>
    <!-- BEGIN server -->
    <tr>
      <td><strong>{L_REMOTE_SITE}</strong></td>
      <td>{server.SITE_URL}</td>
    </tr>
    <!-- END server -->
    <!-- BEGIN storage -->
    <tr>
      <td><strong>{L_STORAGE}</strong></td>
      <td class="row1">{storage.CATEGORY_DIR}</td>
    </tr>
    <!-- END storage -->
    <tr>
      <td><strong>{L_EDIT_NAME}</strong></td>
      <td colspan="2">
        <input type="text" name="name" value="{CAT_NAME}" maxlength="60"/>
      </td>
    </tr>

    <tr>
      <td rowspan="2"><strong>{lang:tools_bar_cat_title}</strong></td>
      <td colspan="2">
        <div id="outils">
          <img class="out" title="{lang:tools_bar_cat_paragraph}" src="template/white/theme/tools_bar_cat/text_pilcrow.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="paragraph();">
          <img class="out" title="{lang:tools_bar_cat_bold}" src="template/white/theme/tools_bar_cat/text_bold.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="bold();">
          <img class="out" title="{lang:tools_bar_cat_italic}" src="template/white/theme/tools_bar_cat/text_italic.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="italic();">
          <img class="out" title="{lang:tools_bar_cat_under}" src="template/white/theme/tools_bar_cat/text_underline.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="under();">
          <img class="out" title="{lang:tools_bar_cat_barre}" src="template/white/theme/tools_bar_cat/text_barre.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="barre();">
          <img class="out" title="{lang:tools_bar_cat_h1}" src="template/white/theme/tools_bar_cat/text_heading_1.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="head_1();">
          <img class="out" title="{lang:tools_bar_cat_h2}" src="template/white/theme/tools_bar_cat/text_heading_2.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="head_2();">
          <img class="out" title="{lang:tools_bar_cat_h3}" src="template/white/theme/tools_bar_cat/text_heading_3.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="head_3();">
          <img class="out" title="{lang:tools_bar_cat_h4}" src="template/white/theme/tools_bar_cat/text_heading_4.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="head_4();">
          <img class="out" title="{lang:tools_bar_cat_h5}" src="template/white/theme/tools_bar_cat/text_heading_5.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="head_5();">
          <img class="out" title="{lang:tools_bar_cat_h6}" src="template/white/theme/tools_bar_cat/text_heading_6.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="head_6();">
          <img class="out" title="{lang:tools_bar_cat_subscript}" src="template/white/theme/tools_bar_cat/text_subscript.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="sub_text();">
          <img class="out" title="{lang:tools_bar_cat_superscript}" src="template/white/theme/tools_bar_cat/text_superscript.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="sup_text();">
        </div>
      </td>
    </tr>
    <tr>
      <td style="width: 70px;">
        <div id="outils">
          <img class="out" title="{lang:tools_bar_cat_sign}" src="template/white/theme/tools_bar_cat/text_signature.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="blockquote();">
          <img class="out" title="{lang:tools_bar_cat_code}" src="template/white/theme/tools_bar_cat/text_code.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="code();">
          <img class="out" title="{lang:tools_bar_cat_comment}" src="template/white/theme/tools_bar_cat/text_comment.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="comment();">
        </div>
      </td>
      <td>
        <div id="outils">
          <img class="out" title="{lang:tools_bar_cat_list}" src="template/white/theme/tools_bar_cat/text_list_bullets.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="list();">
          <img class="out" title="{lang:tools_bar_cat_link}" src="template/white/theme/tools_bar_cat/link.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="link();">
          <img class="out" title="{lang:tools_bar_cat_email_link}" src="template/white/theme/tools_bar_cat/email_link.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="email_link();">
          <img class="out" title="{lang:tools_bar_cat_image_link}" src="template/white/theme/tools_bar_cat/image_link.png" align="middle" onMouseOver="this.className='over';" onMouseOut="this.className='out';" onclick="image_link();">
        </div>
    </tr>

    <tr>
      <td><strong>{L_EDIT_COMMENT}</strong></td>
      <td colspan="2">
        <textarea name="comment" class="description">{CAT_COMMENT}</textarea>
      </td>
    </tr>
  </table>
</fieldset>

<!-- BEGIN move -->
<fieldset>
  <legend>{lang:Move}</legend>
  {lang:Parent category}
  <select name="parent">
    <!-- BEGIN parent_option -->
    <option class="{move.parent_option.CLASS}" {move.parent_option.SELECTED} value="{move.parent_option.VALUE}">{move.parent_option.OPTION}</option>
    <!-- END parent_option -->
  </select>
</fieldset>
<!-- END move -->

<fieldset>
  <legend>{lang:Options}</legend>
  <table>
    <tr>
      <td><strong>{L_EDIT_STATUS}</strong>
      <td>
	  <input type="radio" name="status" value="public" {STATUS_PUBLIC} />{L_STATUS_PUBLIC}
	  <input type="radio" name="status" value="private" {STATUS_PRIVATE} />{L_STATUS_PRIVATE}
      </td>
    </tr>
    <tr>
      <td><strong>{L_EDIT_LOCK}</strong>
      <td>
	  <input type="radio" name="visible" value="false" {LOCKED} />{L_YES}
	  <input type="radio" name="visible" value="true" {UNLOCKED} />{L_NO}
      </td>
    </tr>
    <tr>
      <td><strong>{L_EDIT_COMMENTABLE}</strong>
      <td>
          <input type="radio" name="commentable" value="true" {COMMENTABLE_TRUE} />{L_YES}
          <input type="radio"  name="commentable" value="false" {COMMENTABLE_FALSE} />{L_NO}
      </td>
    </tr>
    <!-- BEGIN upload -->
    <tr>
      <td><strong>{L_EDIT_UPLOADABLE}</strong>
      <td>
          <input type="radio" name="uploadable" value="true" {UPLOADABLE_TRUE} />{L_YES}
          <input type="radio" name="uploadable" value="false" {UPLOADABLE_FALSE} />{L_NO}
      </td>
    </tr>
    <!-- END upload -->
  </table>
</fieldset>

<p style="text-align:center;">
  <input type="submit" value="{L_SUBMIT}" name="submit" />
  <input type="reset" value="{lang:Reset}" name="reset" />
</p>

<!-- BEGIN representant -->
<fieldset>
  <legend>{lang:Representant}</legend>
  <table>
    <tr>
      <td align="center">
        <!-- BEGIN picture -->
        <a href="{representant.picture.URL}"><img src="{representant.picture.SRC}" alt="" class="miniature" /></a>
        <!-- END picture -->

        <!-- BEGIN random -->
        <img src="./template/white/theme/category_representant_random.png" class="button" alt="{lang:Random picture}" class="miniature" />
        <!-- END random -->
      </td>
      <td>
        <!-- BEGIN set_random --> 
        <p><input type="submit" name="set_random_representant" value="{L_SET_RANDOM_REPRESENTANT}" /></p>
        <!-- END set_random -->

        <!-- BEGIN delete_representant -->
        <p><input type="submit" name="delete_representant" value="{lang:Delete Representant}" /></p>
        <!-- END delete_representant -->
      </td>
    </tr>
  </table>
</fieldset>
<!-- END representant -->

</form>
