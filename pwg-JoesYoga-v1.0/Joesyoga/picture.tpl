<!-- BEGIN information -->
 <div class="pleaseNote">{information.INFORMATION}</div>
<!-- END information -->

  <div id="browsePath_id">
    <a href="{U_HOME}">{L_HOME}</a>{LEVEL_SEPARATOR}{CATEGORY}
  </div>  

<div id="PrevNext">
<table width="15em">
 <tr>
  <td width="50%" align="center">
  <!-- BEGIN previous -->
  <a href="{previous.U_IMG}" title="{L_PREV_IMG}{previous.TITLE_IMG}">
  <img src="{previous.IMG}" class="thumbLink prev" alt="{previous.TITLE_IMG}">
  </a>
  <!-- END previous -->
  </td>
  <td width="50%" align="center">
  <!-- BEGIN next -->
  <a href="{next.U_IMG}" title="{L_NEXT_IMG}{next.TITLE_IMG}">
  <img src="{next.IMG}" class="thumbLink next" alt="{next.TITLE_IMG}">
  </a>
  <!-- END next -->
  </td>
 </tr>
</table>
</div>

<div id="imageHeaderBar">
  <hr class="separation">
  <div class="boutons">
    <a href="{U_SLIDESHOW}" title="{L_SLIDESHOW}"><img src="template/Joesyoga/theme/dia.png" alt="{L_SLIDESHOW}"></a>
<!-- BEGIN previous -->
    <a class="navButton prev" href="{previous.U_IMG}" title="{L_PREV_IMG}{previous.TITLE_IMG}"><img src="template/Joesyoga/theme/gauche.png" alt="previous"></a>
<!-- END previous -->
    <a class="navButton up" href="{U_UP}" title="{L_UP_HINT}"><img src="template/Joesyoga/theme/haut.png" alt="{L_UP_ALT}"></a>
<!-- BEGIN next -->
    <a class="navButton next" href="{next.U_IMG}" title="{L_NEXT_IMG}{next.TITLE_IMG}"><img src="template/Joesyoga/theme/droite.png" alt="next"></a>
<!-- END next -->
  </div>

  <div class="contreBoutons">
     <p><br></p>
  </div>
  
  <!-- BEGIN title -->
  <h2>{TITLE}</h2>
  <!-- END title -->
  <div class="imageNumber">{PHOTO}</div>
  <hr class="separation">
</div>  
<!-- image map  navigation comme dans les albums de JAlbum. (Joe's MOD 3)-->
<map name="navigation">	
    <!-- BEGIN previous -->
		<area alt="{L_PREV_IMG}" coords="0,0,{HALF_WIDTH},{HEIGHT_IMG}" href="{previous.U_IMG}" title="{L_PREV_IMG}{previous.TITLE_IMG}">
	<!-- END previous -->	
	<!-- BEGIN next -->
		<area alt="{L_NEXT_IMG}" coords="{HALF_WIDTH},0,{WIDTH_IMG},{HEIGHT_IMG}" href="{next.U_IMG}" title="{L_NEXT_IMG}{next.TITLE_IMG}">	
	<!-- END next -->
	<area alt="" coords="0,0,{WIDTH_IMG},{HEIGHT_IMG}" nohref>
</map>

<div id="theImage">
<!-- BEGIN high -->
<a href="javascript:phpWGOpenWindow('{high.U_HIGH}','{high.UUID}','scrollbars=yes,toolbar=yes,status=yes,resizable=yes,width={high.WIDTH_IMG},height={high.HEIGHT_IMG}')">
<!-- END high -->
  <img src="{SRC_IMG}" style="width:{WIDTH_IMG}px;height:{HEIGHT_IMG}px;" alt="{ALT_IMG}" usemap="#navigation">
<!-- BEGIN high -->
</a>
  <p>{L_PICTURE_HIGH}</p>
<!-- END high -->
<!-- BEGIN legend -->
<p>{legend.COMMENT_IMG}</p>
<!-- END legend -->
<!-- BEGIN stop_slideshow -->
<p>
  [ <a href="{stop_slideshow.U_SLIDESHOW}">{L_STOP_SLIDESHOW}</a> ]
</p>
<!-- END stop_slideshow -->
</div>

<div class="info">
<table class="infoTable" summary="Some info about this picture">
  <tr>
    <td class="label">{lang:Author}</td>
    <td class="value">{INFO_AUTHOR}</td>
  </tr>
  <tr>
    <td class="label">{lang:Created on}</td>
    <td class="value">{INFO_CREATION_DATE}</td>
  </tr>
  <tr>
    <td class="label">{lang:Keywords}</td>
    <td class="value">{INFO_KEYWORDS}</td>
  </tr>
  <tr>
    <td class="label">{lang:Categories}</td>
    <td class="value">
      <ul>
        <!-- BEGIN category -->
        <li>{category.LINE}</li>
        <!-- END category -->
      </ul>
    </td>
  </tr>
</table>
</div>

</div>

<hr class="separation">

<!-- BEGIN comments -->
<div id="comments">
<h2>[{comments.NB_COMMENT}] {L_COMMENT_TITLE}</h2>

<div class="navigationBar">{comments.NAV_BAR}</div>

<!-- BEGIN comment -->
<div class="comment">
  <!-- BEGIN delete -->
  <p class="userCommentDelete">
  <a href="{comments.comment.delete.U_COMMENT_DELETE}" title="{L_DELETE_COMMENT}">
    <img src="template/Joesyoga/theme/delete.png" class="button" style="border:none;vertical-align:middle; margin-left:5px;" alt="[{L_DELETE}]"/>
  </a>
  </p>
  <!-- END delete -->
  <p class="commentInfo"><span class="author">{comments.comment.COMMENT_AUTHOR}</span> - {comments.comment.COMMENT_DATE}</p>
  <blockquote>{comments.comment.COMMENT}</blockquote>
</div>
<!-- END comment -->

<!-- BEGIN add_comment -->
<form  method="post" action="{U_ADD_COMMENT}" class="filter" id="addComment">
  <fieldset>
    <legend>{L_ADD_COMMENT}</legend>

    <!-- BEGIN author_field -->
    <label>{L_AUTHOR}<input type="text" name="author"></label>
    <!-- END author_field -->

    <!-- BEGIN author_known -->
    <input type="hidden" name="author"  value="{comments.add_comment.author_known.KNOWN_AUTHOR}">
    <!-- END author_known -->

    <label>{L_COMMENT}<textarea name="content" rows="10" cols="80"></textarea></label>

    <input type="submit" value="{L_SUBMIT}">
  </fieldset>
</form>
<!-- END add_comment -->
<!-- END comments -->

</div>
