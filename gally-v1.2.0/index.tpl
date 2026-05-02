<!-- **GBL** >INDEX> -->

{if !empty($PLUGIN_INDEX_CONTENT_BEFORE)}{$PLUGIN_INDEX_CONTENT_BEFORE}{/if}

<div id="content" class="content">
  <div class="titrePage" id='titrePageID'>

    {if #menuAnimated# == "noswitch"}
      {$MENUBAR}
    {else}
    <div id="menuswitcher">
      <a id="icon_menu" class="button" onclick="switchmenu('', '{$ROOT_URL}{$themeconf.icon_dir}/');">&nbsp;
        <!-- <img  src="{$ROOT_URL}{$themeconf.icon_dir}/menu-show.png"  alt="{'mode_flat_hint'|@translate}"> -->
      </a>
    </div>
    {/if}

      <ul class="categoryActions" id="categoryActionsID">
        <li>&nbsp;</li>
        {if !empty($image_orders) }
        <li class="selector">
        {'Sort order'|@translate}:
        <select onchange="document.location = this.options[this.selectedIndex].value;">
          {foreach from=$image_orders item=image_order }
          <option value="{$image_order.URL}"{if $image_order.SELECTED} selected="selected"{/if}}>{$image_order.DISPLAY}</option>
          {/foreach}
        </select>
        </li>
        {/if}

        {if isset($favorite) }
        <li><a id="icon_delall_favorite" class="button" href="{$favorite.U_FAVORITE}" title="{'del_all_favorites_hint'|@translate}">
          <!-- <img src="{$favorite.FAVORITE_IMG}" class="button" alt="favorite" title="{'del_all_favorites_hint'|@translate}">- --></a></li>
        {/if}

        {if isset($U_CADDIE) }
        <li><a id="icon_caddie" class="button" href="{$U_CADDIE}" title="{'add to caddie'|@translate}">
          <!-- <img src="{$ROOT_URL}{$themeconf.icon_dir}/caddie_add.png" class="button" alt="{'caddie'|@translate}"/> --> </a></li>
        {/if}

        {if isset($U_EDIT) }
        <li><a id="icon_category_edit" class="button" href="{$U_EDIT}" title="{'edit category informations'|@translate}">
          <!-- <img src="{$ROOT_URL}{$themeconf.icon_dir}/category_edit.png" class="button" alt="{'edit'|@translate}"/> --></a></li>
        {/if}

        {if isset($U_SEARCH_RULES) }
        <li><a id="icon_search_rules" class="button" href="{$U_SEARCH_RULES}" style="border:none;" onclick="popuphelp(this.href); return false;" title="{'Search rules'|@translate}" rel="nofollow"><!-- <img src="{$ROOT_URL}{$themeconf.icon_dir}/search_rules.png" class="button" alt="(?)"> --></a></li>
        {/if}

        {if isset($U_SLIDESHOW) }
        <li><a id="icon_start_slideshow" class="button" href="{$U_SLIDESHOW}" title="{'slideshow'|@translate}" rel="nofollow"><!-- <img src="{$ROOT_URL}{$themeconf.icon_dir}/start_slideshow.png" class="button" alt="{'slideshow'|@translate}"/> --></a></li>
        {/if}

        {if isset($U_MODE_FLAT) }
        <li><a id="icon_flat" class="button" href="{$U_MODE_FLAT}" title="{'mode_flat_hint'|@translate}" rel="nofollow"><!-- <img src="{$ROOT_URL}{$themeconf.icon_dir}/flat.png" class="button" alt="{'mode_flat_hint'|@translate}"> --></a></li>
        {/if}

        {if isset($U_MODE_NORMAL) }
        <li><a id="icon_normal_mode" class="button" href="{$U_MODE_NORMAL}" title="{'mode_normal_hint'|@translate}"><!-- <img src="{$ROOT_URL}{$themeconf.icon_dir}/normal_mode.png" class="button" alt="{'mode_normal_hint'|@translate}"> --></a></li>
        {/if}

        {if isset($U_MODE_POSTED) }
        <li><a id="icon_calendar" class="button" href="{$U_MODE_POSTED}" title="{'mode_posted_hint'|@translate}" rel="nofollow"><!-- <img src="{$ROOT_URL}{$themeconf.icon_dir}/calendar.png" class="button" alt="{'mode_posted_hint'|@translate}"> --></a></li>
        {/if}

        {if isset($U_MODE_CREATED) }
        <li><a id="icon_calendar_created" class="button" href="{$U_MODE_CREATED}" title="{'mode_created_hint'|@translate}" rel="nofollow"><!-- <img src="{$ROOT_URL}{$themeconf.icon_dir}/calendar_created.png" class="button" alt="{'mode_created_hint'|@translate}"> --></a></li>
        {/if}

        {if !empty($PLUGIN_INDEX_ACTIONS)}{$PLUGIN_INDEX_ACTIONS}{/if}
      </ul>


  <h2>[&nbsp;{$TITLE}&nbsp;]</h2>



  </div> <!-- titrePage -->

{if #menuAnimated# != "noswitch"}
  {$MENUBAR}
{/if}


<div id="subContent">
  <div class="titrePage{if !(isset($chronology_views) or isset($chronology.TITLE))}Empty{/if}" id="titreContent1">
    {if isset($chronology_views) }
    <div class="calendarViews">{'calendar_view'|@translate}:
      <select onchange="document.location = this.options[this.selectedIndex].value;">
        {foreach from=$chronology_views item=view}
        <option value="{$view.VALUE}"{if $view.SELECTED} selected="selected"{/if}>{$view.CONTENT}</option>
        {/foreach}
      </select>
    </div>
    {/if}

    {if isset($chronology.TITLE) }
    <h2>{$chronology.TITLE}</h2>
    {/if}
  </div>

  {if !empty($PLUGIN_INDEX_CONTENT_BEGIN)}{$PLUGIN_INDEX_CONTENT_BEGIN}{/if}

  {if !empty($category_search_results) }
  <div style="font-size:16px;text-align:left;margin:10px">{'Category results for'|@translate} <strong>{$QUERY_SEARCH}</strong> :
    <em><strong>
    {foreach from=$category_search_results item=res name=res_loop}
    {if !$smarty.foreach.res_loop.first} &mdash; {/if}
    {$res}
    {/foreach}
    </strong></em>
  </div>
  {/if}

  {if !empty($tag_search_results) }
  <div style="font-size:16px;text-align:left;margin:10px">{'Tag results for'|@translate} <strong>{$QUERY_SEARCH}</strong> :
    <em><strong>
    {foreach from=$tag_search_results item=res name=res_loop}
    {if !$smarty.foreach.res_loop.first} &mdash; {/if}
    {$res}
    {/foreach}
    </strong></em>
  </div>
  {/if}

  {if isset($FILE_CHRONOLOGY_VIEW) }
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

        {if !empty($CATEGORIES) }<div id="categories">{$CATEGORIES}</div>{/if}
        {if !empty($THUMBNAILS) }<div id="thumbnails">{$THUMBNAILS}</div>{/if}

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

  {if !empty($NAV_BAR) }
  <div class="navigationBar">
    {$NAV_BAR}
  </div>
  {/if}

</div> <!-- subContent -->



{if !empty($PLUGIN_INDEX_CONTENT_END) }{$PLUGIN_INDEX_CONTENT_END}{/if}
</div> <!-- content -->

{if !empty($PLUGIN_INDEX_CONTENT_AFTER)}{$PLUGIN_INDEX_CONTENT_AFTER}{/if}
<!-- **GBL** <INDEX< -->
