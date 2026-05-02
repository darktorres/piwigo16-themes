<!-- **GBL** >INDEX> -->

{if !empty($PLUGIN_INDEX_CONTENT_BEFORE)}{$PLUGIN_INDEX_CONTENT_BEFORE}{/if}

<div id="content" class="content">
  <div class="titrePage" id='titrePageID'>

    {if #menuAnimated# == "noswitch"}
      {$MENUBAR}
    {else}
    <div id="menuswitcher">
      <a id="icon_menu" class="button" onclick="gallyCP.switchmenu('', '{$ROOT_URL}{$themeconf.icon_dir}/');">&nbsp;
      </a>
    </div>
    {/if}

      {if !empty($image_orders)}
      <div id="sortOrderBox" class="switchBox switchBoxCat">
        <div class="switchBoxTitle">{'Sort order'|@translate}</div>
        {foreach from=$image_orders item=image_order name=loop}{if !$smarty.foreach.loop.first}<br>{/if}
        {if $image_order.SELECTED}
        <span>&#x2714; </span>{$image_order.DISPLAY}
        {else}
        <span style="visibility:hidden">&#x2714; </span><a href="{$image_order.URL}" rel="nofollow">{$image_order.DISPLAY}</a>
        {/if}
        {/foreach}
      </div>
      {/if}

    <div class="categoryActionsContent" id="categoryActionsContent">
      <div class="categoryActionsContentBG">&nbsp;</div>

      {if !empty($image_derivatives)}
      <div id="derivativeSwitchBox" class="switchBox switchBoxCat">
        <div class="switchBoxTitle">{'Photo sizes'|@translate}</div>
        {foreach from=$image_derivatives item=image_derivative name=loop}
        {if !$smarty.foreach.loop.first}<br>{/if}
        {if $image_derivative.SELECTED}
        <span>&#x2714; </span>{$image_derivative.DISPLAY}
        {else}
        <span style="visibility:hidden">&#x2714; </span>
        <a href="{$image_derivative.URL}" rel=nofollow">{$image_derivative.DISPLAY}</a>
        {/if}
        {/foreach}
      </div>
      {/if}

      <ul class="categoryActions" id="categoryActionsID">
        <li>&nbsp;</li>
        {if !empty($image_orders) }
        <li><a title="{'Sort order'|@translate}" id="icon_sort" class="button"></a></li>
        {/if}

        {if !empty($image_derivatives) }
        <li><a title="{'Photo sizes'|@translate}" id="icon_derivatives" class="button"></a></li>
        {/if}


        {if isset($favorite)}
        <li><a href="{$favorite.U_FAVORITE}" title="{'delete all photos from your favorites'|@translate}" id="icon_delall_favorite" class="button"></a></li>
        {/if}

        {if isset($U_CADDIE)}
        <li><a href="{$U_CADDIE}" title="{'Add tocaddie'|@translate}" id="icon_caddie" class="button"></a></li>
        {/if}

        {if isset($U_EDIT)}
        <li><a href="{$U_EDIT}" title="{'Edit album'|@translate}" id="icon_category_edit" class="button" ></a></li>
        {/if}

        {if isset($U_SEARCH_RULES)}
        <li><a href="{$U_SEARCH_RULES}" style="border:none;" onclick="popuphelp(this.href); return false;" title="{'Search rules'|@translate}" rel="nofollow" id="icon_search_rules" class="button"></a></li>
        {/if}

        {if isset($U_SLIDESHOW)}
        <li><a href="{$U_SLIDESHOW}" title="{'slideshow'|@translate}" rel="nofollow" id="icon_start_slideshow" class="button"></a></li>
        {/if}

        {if isset($U_MODE_FLAT)}
        <li><a href="{$U_MODE_FLAT}" title="{'display all photos in all sub-albums'|@translate}" rel="nofollow" id="icon_flat" class="button"></a></li>
        {/if}

        {if isset($U_MODE_NORMAL)}
        <li><a href="{$U_MODE_NORMAL}" title="{'return to normal view mode'|@translate}" id="icon_normal_mode" class="button"></a></li>
        {/if}

        {if isset($U_MODE_POSTED)}
        <li><a href="{$U_MODE_POSTED}" title="{'display a calendar by posted date'|@translate}" rel="nofollow" id="icon_calendar" class="button"></a></li>
        {/if}

        {if isset($U_MODE_CREATED)}
        <li><a href="{$U_MODE_CREATED}" title="{'display a calendar by creation date'|@translate}" rel="nofollow" id="icon_calendar_created" class="button"></a></li>
        {/if}

        {if !empty($PLUGIN_INDEX_ACTIONS)}{$PLUGIN_INDEX_ACTIONS}{/if}
      </ul>
    </div>

    <div class="browsePath">
      <div class="browsePathBG">&nbsp;</div>
      <h2 class='treeLinks'>{$TITLE|replace:' / ':' &#124; '}</h2>
    </div>

  </div> <!-- titrePage -->

{if #menuAnimated# != "noswitch"}
  {$MENUBAR}
{/if}


<div id="subContent">
  <div class="titrePage{if !(isset($chronology_views) or isset($chronology.TITLE))}Empty{/if}" id="titreContent1">
    {if isset($chronology_views)}
    <div class="calendarViews">{'View'|@translate}:
      <select onchange="document.location = this.options[this.selectedIndex].value;">
        {foreach from=$chronology_views item=view}
        <option value="{$view.VALUE}"{if $view.SELECTED} selected="selected"{/if}>{$view.CONTENT}</option>
        {/foreach}
      </select>
    </div>
    {/if}

    {if isset($chronology.TITLE)}
    <h2 class="calendarTitle">{$chronology.TITLE}</h2>
    {/if}
  </div>

  {if isset($errors) or not empty($infos)}
  {include file='infos_errors.tpl'}
  {/if}
  {if !empty($PLUGIN_INDEX_CONTENT_BEGIN)}{$PLUGIN_INDEX_CONTENT_BEGIN}{/if}

  {if !empty($category_search_results)}
  <div style="font-size:16px;text-align:left;margin:10px">{'Album results for'|@translate} <strong>{$QUERY_SEARCH}</strong> :
    <em><strong>
    {foreach from=$category_search_results item=res name=res_loop}
    {if !$smarty.foreach.res_loop.first} &mdash; {/if}
    {$res}
    {/foreach}
    </strong></em>
  </div>
  {/if}

  {if !empty($tag_search_results)}
  <div style="font-size:16px;text-align:left;margin:10px">{'Tag results for'|@translate} <strong>{$QUERY_SEARCH}</strong> :
    <em><strong>
    {foreach from=$tag_search_results item=res name=res_loop}
    {if !$smarty.foreach.res_loop.first} &mdash; {/if}
    {$res}
    {/foreach}
    </strong></em>
  </div>
  {/if}

  {if isset($FILE_CHRONOLOGY_VIEW)}
  {include file=$FILE_CHRONOLOGY_VIEW}
  {/if}

  {if !empty($CATEGORIES) or !empty($THUMBNAILS) or !empty($CONTENT_DESCRIPTION)}
  <table id="thumbContents"><tr>
    {if !empty($CONTENT_DESCRIPTION) }
    <td class="additional_info" id="additional_infoID">
      <div id="additional_infoLEFT">
        {$CONTENT_DESCRIPTION}
      </div>
    </td>
    {/if}

    {if !empty($CATEGORIES) or !empty($THUMBNAILS)}
    <td id="thumbContainer">
      <div id="thumbSubContainer">

        <div id="additional_infoTOP">
          {if !empty($CONTENT_DESCRIPTION_TOP) }
          {$CONTENT_DESCRIPTION_TOP}
          {/if}
        </div>

        {if !empty($CATEGORIES)}<div id="categories">{$CATEGORIES}</div>{/if}
        {if !empty($THUMBNAILS)}<div id="thumbnails">{$THUMBNAILS}</div>{/if}

        <div id="additional_infoBOTTOM">
          {if !empty($CONTENT_DESCRIPTION_BOTTOM) }
          {$CONTENT_DESCRIPTION_BOTTOM}
          {/if}
        </div>

      </div>
    </td>
    {/if}
  </tr></table>
  {/if}

  {if !empty($navbar)}{include file='navigation_bar.tpl'|@get_extent:'navbar'}{/if}

</div>{* subContent *}



{if !empty($PLUGIN_INDEX_CONTENT_END) }{$PLUGIN_INDEX_CONTENT_END}{/if}
</div> {* content *}

{if !empty($PLUGIN_INDEX_CONTENT_AFTER)}{$PLUGIN_INDEX_CONTENT_AFTER}{/if}
<!-- **GBL** <INDEX< -->
