<!-- $Id: index.tpl 1900 2007-03-12 22:33:53Z rub $ -->


{MENUBAR}
<div id="content">
  <!-- UNCOMMENT TO DISPLAY SPECIAL CATS / you should remove spaces in BEGIN and at the end of comment tags>
		<ul class="imenu">
    <!-- B E G I N special_cat -- >
    <li><a href="{special_cat.URL}" title="{special_cat.TITLE}" {special_cat.REL}>{special_cat.NAME}</a></li>
    <!-- END special_cat -- >
	</ul -->
  <div class="titrePage">
    <ul class="categoryActions">
      <li>&nbsp;</li>
      <li>
      {lang:Display}:
      <select onchange="document.location = this.options[this.selectedIndex].value;">
      <!-- BEGIN start_filter -->
		  	<option value="{start_filter.URL}">{lang:start_filter_hint}</option>
		  <!-- END start_filter -->
		  <!-- BEGIN stop_filter -->
		  	<option value="{stop_filter.URL}">{lang:stop_filter_hint}</option>
		  <!-- END stop_filter -->

      <!-- BEGIN preferred_image_order -->
      <optgroup label="{lang:navigate_with_order}">
        <!-- BEGIN order -->
        <option value="{preferred_image_order.order.URL}" {preferred_image_order.order.SELECTED_OPTION}>{preferred_image_order.order.DISPLAY}</option>
        <!-- END order -->
      </optgroup>
      <!-- END preferred_image_order -->
      <optgroup label="{lang:content_from_here}">
      	<!-- BEGIN mode_normal -->
      	<option value="{mode_normal.URL}">{lang:mode_normal_hint}</option>
      <!-- END mode_normal -->

      <!-- BEGIN flat -->
      	<option value="{flat.URL}">{lang:mode_flat_hint}</option>
      <!-- END flat -->

      <!-- BEGIN mode_posted -->
      	<option value="{mode_posted.URL}">{lang:mode_posted_hint}</option>
      <!-- END mode_posted -->
      <!-- BEGIN mode_created -->
      	<option value="{mode_created.URL}">{lang:mode_created_hint}</option>
      <!-- END mode_created -->
      </optgroup>
      </select>
      </li>
			<li>&nbsp;</li> <!-- needed for Fx2 -->

      <!-- BEGIN caddie -->
      <li><a href="{caddie.URL}" title="{lang:add to caddie}"><img src="{pwg_root}{themeconf:icon_dir}/caddie_add.png" class="button" alt="{lang:caddie}"/></a></li>
      <!-- END caddie -->

      <!-- BEGIN edit -->
      <li><a href="{edit.URL}" title="{lang:edit category informations}"><img src="{pwg_root}{themeconf:icon_dir}/category_edit.png" class="button" alt="{lang:edit}"/></a></li>
      <!-- END edit -->

      <!-- BEGIN search_rules -->
      <li><a href="{search_rules.URL}" style="border:none;" onclick="popuphelp(this.href); return false;" title="{lang:Search rules}"><img src="{pwg_root}{themeconf:icon_dir}/search_rules.png" class="button" alt="(?)"></a></li>
      <!-- END search_rules -->

      {PLUGIN_INDEX_ACTIONS}
    </ul>

  <h2>{TITLE}</h2>
  <!-- BEGIN calendar -->
  <!-- BEGIN views -->
  <div class="calendarViews">{lang:calendar_view}:
    <select onchange="document.location = this.options[this.selectedIndex].value;">
    <!-- BEGIN view -->
      <option value="{calendar.views.view.VALUE}" {calendar.views.view.SELECTED}>{calendar.views.view.CONTENT}</option>
    <!-- END view -->
    </select>
  </div>
  <!-- END views -->
  <!-- END calendar -->

  <!-- BEGIN calendar -->
  <h2 id="cal_title">{calendar.TITLE}</h2>
  <!-- END calendar -->

  </div> <!-- titrePage -->

{PLUGIN_INDEX_CONTENT_BEGIN}
<!-- BEGIN calendar -->
<!-- BEGIN navbar -->
<div class="calendarBar">
<!-- BEGIN prev -->
	<div style="float:left">&laquo; <a href="{calendar.navbar.prev.URL}">{calendar.navbar.prev.LABEL}</a></div>
<!-- END prev -->
<!-- BEGIN next -->
	<div style="float:right"><a href="{calendar.navbar.next.URL}">{calendar.navbar.next.LABEL}</a> &raquo;</div>
<!-- END next -->
	{calendar.navbar.BAR}&nbsp;
</div>
<!-- END navbar -->

<!-- BEGIN calbar -->
<div class="calendarCalBar">{calendar.calbar.BAR}</div>
<!-- END calbar -->
<!-- END calendar -->

{MONTH_CALENDAR}
{CATEGORIES}
{THUMBNAILS}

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

<!-- BEGIN related_tags -->
  <ul id="fullTagCloud">
    <li>{lang:Related tags}:</li>
    <!-- BEGIN tag -->
    <li><a href="{related_tags.tag.URL}" class="{related_tags.tag.CLASS}" title="{related_tags.tag.TITLE}">{related_tags.tag.NAME}</a></li>
    <!-- END tag -->
  </ul>
<!-- END related_tags -->

{PLUGIN_INDEX_CONTENT_END}
</div> <!-- content -->
