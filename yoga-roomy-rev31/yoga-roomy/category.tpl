<!-- $Id: category.tpl 973 2005-12-03 23:53:26Z chrisaga $ -->
<script type="text/javascript">
function cocher()
{ 
	var formu = document.getElementById('dl');
	for ( n=0;n<formu.elements.length;n++)
	{ 
		if (formu.elements[n].type=="checkbox")
		{ 
			formu.elements[n].checked="true";
	 	}
	} 
}
</script>
<script src="template/yoga-roomy/dtree.js" type="text/javascript"></script>
<div id="menubar">
<!-- BEGIN links -->
<dl>
  <dt>{lang:Links}</dt>
  <dd>
    <ul>
      <!-- BEGIN link -->
      <li><a href="{links.link.URL}">{links.link.LABEL}</a></li>
      <!-- END link -->
    </ul>
  </dd>
</dl>
<!-- END links -->
<dl>
  <dt><a href="{U_HOME}">{L_CATEGORIES}</a></dt>
  <dd>
   <!-- mod menu java:start -->
	<div class="dtree">
	<script type="text/javascript">
	<!--
	d=new dTree('d');
	d.config.useCookies=false;
	d.config.useLines=false;
	d.config.closeSameLevel=false;
	d.config.inOrder=true;
	d.icondir='template/yoga-roomy/images/dtree/';
	d.add(0,-1,'Photos','.','Accueil');
    {MENU_CATEGORIES_CONTENT}
	document.write(d);
	d.openTo({CATEGORY_ID}, true);
	//-->
	</script>
	<noscript>
	Sorry, folder view can only be displayed with Javascript support turned on in your browser.<BR><BR>Please go to your browser preferences and enable Javascript for this site.
	</noscript>
	</div>
<!-- mod menu java:end -->
    <p class="totalImages">{NB_PICTURE} {L_TOTAL}</p>
  </dd>
</dl>
<dl>
  <dt>{L_SPECIAL_CATEGORIES}</dt>
  <dd>
    <ul>
      <!-- BEGIN special_cat -->
      <li><a href="{special_cat.URL}" title="{special_cat.TITLE}">{special_cat.NAME}</a></li>
      <!-- END special_cat -->
    </ul>
  </dd>
</dl>
<dl>
  <dt>{L_SUMMARY}</dt>
  <dd>
    <ul>
      <!-- BEGIN summary -->
      <li><a href="{summary.U_SUMMARY}" title="{summary.TITLE}">{summary.NAME}</a></li>
      <!-- END summary -->
      <!-- BEGIN upload -->
      <li><a href="{upload.U_UPLOAD}">{L_UPLOAD}</a></li>
      <!-- END upload -->
    </ul>
  </dd>
</dl>
<dl>
  <dt>{L_IDENTIFY}</dt>
  <dd>
    <!-- BEGIN hello -->
    <p>{L_HELLO}&nbsp;{USERNAME}&nbsp;!</p>
    <!-- END hello -->
    <ul>
      <!-- BEGIN register -->
      <li><a href="{U_REGISTER}">{L_REGISTER}</a></li>
      <!-- END register -->
      <!-- BEGIN login -->
      <li><a href="{F_IDENTIFY}">{lang:Connection}</a></li>
      <!-- END login -->
      <!-- BEGIN logout -->
      <li><a href="{U_LOGOUT}">{L_LOGOUT}</a></li>
      <!-- END logout -->
      <!-- BEGIN profile -->
      <li><a href="{U_PROFILE}" title="{L_PROFILE_HINT}">{L_PROFILE}</a></li>
      <!-- END profile -->
      <!-- BEGIN admin -->
      <li><a href="{U_ADMIN}" title="{L_ADMIN_HINT}">{L_ADMIN}</a></li>
      <!-- END admin -->
    </ul>
    <!-- BEGIN quickconnect -->
    <form method="post" action="{F_IDENTIFY}" class="filter" id="quickconnect">
      <fieldset>
        <legend>{lang:Connection}</legend>
    
        <label>
          {lang:Username}
          <input type="text" name="username" size="15" value="">
        </label>
        
        <label>
          {L_PASSWORD}
          <input type="password" name="password" size="15">
        </label>
        
        <!-- BEGIN remember_me -->
        <label>
          {L_REMEMBER_ME}
          <input type="checkbox" class="checkbox" name="remember_me" value="1">
        </label>
        <!-- END remember_me -->
    
        <p>
         <input type="submit" name="login" value="{lang:submit}">
        </p>
    
      </fieldset>    
    </form>
    <!-- END quickconnect -->
  </dd>
</dl>
</div> <!-- menubar -->

<div id="content">
  <div class="titrePage">
    <ul class="categoryActions">
      <li>&nbsp;</li>
      <!-- BEGIN caddie -->
      <li><a href="{caddie.URL}" title="{lang:add to caddie}"><img src="./template/yoga-roomy/theme/caddie_add.png" class="button" alt="{lang:caddie}"/></a></li>
      <!-- END caddie -->
      <!-- BEGIN edit -->
      <li><a href="{edit.URL}" title="{lang:edit category informations}"><img src="./template/yoga-roomy/theme/category_edit.png" class="button" alt="{lang:edit}"/></a></li>
      <!-- END edit -->
    </ul>
    <h2>{TITLE}</h2>
  </div>
<!-- MOD SUBCATIFY : start -->
<!-- BEGIN subcats -->
<fieldset>
<legend>{L_SUBCATS}</legend>
<ul class="subcats">
  <!-- BEGIN line -->
  <!-- BEGIN thumbnail -->
  <li>
    <div class="subcats-container">
      <div class="subcats-picture">
        <a href="{subcats.line.thumbnail.U_IMG_LINK}">
          <img class="thumbnail" src="{subcats.line.thumbnail.IMAGE}"
               alt="{subcats.line.thumbnail.IMAGE_ALT}"
               title="{subcats.line.thumbnail.IMAGE_TITLE}">
        </a>
      </div>
      <div class="subcats-text">
        <!-- BEGIN category_name -->
        <h3>
          {thumbnails.line.thumbnail.IMAGE_TS}
          <a href="{subcats.line.thumbnail.U_IMG_LINK}">{subcats.line.thumbnail.category_name.NAME}</a>
        </h3>
        <!-- END category_name -->
        <p>{subcats.line.thumbnail.CAT_COMMENT}</p>
      </div>
      <div class="spacer"></div>
    </div>
  </li>
  <!-- END thumbnail -->
  <!-- END line -->
</ul>
</fieldset>

<!-- END subcats -->
<!-- MOD SUBCATIFY : end -->

<!-- BEGIN calendar -->
<div class="navigationBar">{calendar.YEARS_NAV_BAR}</div>
<div class="navigationBar">{calendar.MONTHS_NAV_BAR}</div>
<!-- END calendar -->

<!-- BEGIN thumbnails -->
<fieldset>
<legend>{L_PICTURES}</legend>
<form id="dl" action="archive.php" target="_blank" method="post">
<ul class="thumbnails">
  <!-- BEGIN line -->
  <!-- BEGIN thumbnail -->
  <li>
    <span class="wrap1">
      <span class="wrap2">
        <a href="{thumbnails.line.thumbnail.U_IMG_LINK}">
          <img class="thumbnail" src="{thumbnails.line.thumbnail.IMAGE}"
	  alt="{thumbnails.line.thumbnail.IMAGE_ALT}"
	  title="{thumbnails.line.thumbnail.IMAGE_TITLE}">
        </a>
      </span>
      <span class="thumbLegend">
      <!-- BEGIN element_name -->
      {thumbnails.line.thumbnail.element_name.NAME}
      <input name="nom[]" class="{thumbnails.line.thumbnail.INPUT_TYPE}" type="{thumbnails.line.thumbnail.INPUT_TYPE}" value="{thumbnails.line.thumbnail.IMAGE_ALT}" />
      <!-- END element_name -->
      <!-- BEGIN category_name -->
      [{thumbnails.line.thumbnail.category_name.NAME}]
      <!-- END category_name -->
      {thumbnails.line.thumbnail.IMAGE_TS}
      <!-- BEGIN nb_comments -->
      <br />{thumbnails.line.thumbnail.nb_comments.NB_COMMENTS} {L_COMMENT}
      <!-- END nb_comments -->
     </span>
    </span>
  </li>
  <!-- END thumbnail -->
  <!-- END line -->
<!-- BEGIN download -->
			<div class="download">
				<fieldset>
				<legend>{thumbnails.download.TITLE}</legend>
				<input name="path" type="hidden" value="{thumbnails.download.IMAGES_PATH}" />
				<input name="all" type="button" value="{thumbnails.download.SELECT_ALL}" onclick="cocher();" />
				<input name="submit" type="submit" value="{thumbnails.download.START_DL}" />
				<input name="reset" type="reset" value="{thumbnails.download.UNCHECK}" />
				</fieldset>
			</div>
<!-- END download -->
</ul>
</fieldset>
<!-- END thumbnails -->

<!-- BEGIN cat_infos -->
<!-- BEGIN navigation -->
<div class="navigationBar">
{cat_infos.navigation.NAV_BAR}
</div>
<!-- END navigation -->
<!-- BEGIN comment -->
<div class="additional_info">{cat_infos.comment.COMMENTS}</div>
<!-- END comment -->
<!-- END cat_infos -->

</div> <!-- content -->

<!-- BEGIN news -->
	<div id="content">
	<h2><a href="{U_NEWS}" title="{L_HINT_NEWS}">{L_NEWS_TITLE}</a></h2>
			<table class="tablecompact">
				<!-- BEGIN a_news -->
				<tr class="newsThrow">
					<td class="newsTitle">
					{news.a_news.TITLE}
					</td>
					<td class="newsInfo">
					<span class="newsAuthor">{news.a_news.NEWS_AUTHOR}</span> - <span class="newsDate">{news.a_news.NEWS_DATE}</span>
					</td>
				</tr>
				<tr >
					<td class="newsContent" colspan="2">
					<!-- BEGIN no_news_translation -->
					<div class="newsNoTranslation">({L_NO_NEWS_TRANSLATION})</div>
					<!-- END no_news_translation -->
					{news.a_news.CONTENT}
					<!-- BEGIN read_more -->
					<a class="newsReadMoreLink" href="{news.a_news.read_more.URL}" title="{L_READ_MORE}">({L_READ_MORE})</a>
					<!-- END read_more -->
					</td>
				</tr>
				<!-- END a_news -->
			</table>
		<br />
</div> <!-- content -->
<!-- END news -->
