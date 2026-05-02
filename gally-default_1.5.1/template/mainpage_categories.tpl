<!-- **GBL** >MAINPAGE_CATEGORIES> -->

<ul class="thumbnailCategories">
  {foreach from=$category_thumbnails item=cat name=cat_loop}
  <li class="odd{if ($smarty.foreach.cat_loop.iteration-1) % 2 == 0}0{else}1{/if}">
    <div class="thumbnailCategory"  onclick="window.location='{$cat.URL}';" title="{$cat.NAME|@replace:'"':' '|@strip_tags:false}<br>{'display this album'|@translate}">
      <div class="illustration">

          <img {if isset($cat.EXTRA_CLASS)}class="{$cat.EXTRA_CLASS}"{/if} src="{$pwg->derivative_url($derivative_params, $cat.representative.src_image)}" alt="{$cat.TN_ALT}">

      </div>
      <div class="description">
        <h3>
          {$cat.NAME}
            {if !empty($cat.icon_ts)}
              <span title="{$cat.icon_ts.TITLE}" class="button id_recent_cat{if $cat.icon_ts.IS_CHILD_DATE}_by_child{/if}">&nbsp;</span>
            {/if}
        </h3>
        <div class="text">
          {if isset($cat.INFO_DATES) }
          <p class="thumbCatDescNfoDate">{$cat.INFO_DATES}</p>
          {/if}
          <p class="thumbCatDescNbImg">{$cat.CAPTION_NB_IMAGES}</p>
          {if not empty($cat.DESCRIPTION)}
          <p class="thumbCatDesc">{$cat.DESCRIPTION}</p>
          {/if}
        </div>
      </div>
      <div class='fixHeight'></div>
    </div>
  </li>
  {/foreach}
</ul>

<!-- **GBL** <MAINPAGE_CATEGORIES< -->
