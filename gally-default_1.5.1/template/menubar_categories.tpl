<dt>
  {if isset($U_START_FILTER)}
  <a href="{$U_START_FILTER}" title="{'display only recently posted photos'|@translate}" rel="nofollow" id="icon_start_filter" class="button sTipOnTop"></a>
  {/if}
  {if isset($U_STOP_FILTER)}
  <a href="{$U_STOP_FILTER}" title="{'return to the display of all photos'|@translate}" id="icon_stop_filter" class="button sTipOnTop" ></a>
  {/if}
  <a href="{$block->data.U_CATEGORIES}">{'Albums'|@translate}</a>
</dt>
<dd>
  {assign var='ref_level' value=0}
  {foreach from=$block->data.MENU_CATEGORIES item=cat}
    {if $cat.LEVEL > $ref_level}
    <ul>
    {else}
      </li>
      {'</ul></li>'|@str_repeat:$ref_level-$cat.LEVEL}
    {/if}
      <li {if $cat.SELECTED}class="selected"{/if}>
        <span title="{$cat.TITLE}" {if $cat.count_categories > 0}class="sTipOnTop"{/if}>
          <a href="{$cat.URL}" {if $cat.IS_UPPERCAT}rel="up"{/if}>{$cat.NAME}</a>
          {if $cat.count_images > 0}
          <span class="{if $cat.nb_images > 0}menuInfoCat{else}menuInfoCatByChild{/if}">[{$cat.count_images}]</span>
          {/if}
          {if !empty($cat.icon_ts)}
          <span class="button {if $cat.icon_ts.IS_CHILD_DATE}id_recent_cat_by_child{else}id_recent_cat{/if}"></span>
          {/if}
        </span>
    {assign var='ref_level' value=$cat.LEVEL}
  {/foreach}
  {'</li></ul>'|@str_repeat:$ref_level}

  <p class="totalImages">{$pwg->l10n_dec('%d photo', '%d photos', $block->data.NB_PICTURE)}</p>
</dd>
