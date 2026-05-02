<!-- **GBL** >MAINPAGE_CATEGORIES> -->

<ul class="thumbnailCategories">
  {foreach from=$category_thumbnails item=cat name=cat_loop}
  <li class="odd{if ($smarty.foreach.cat_loop.iteration-1) % 2 == 0}0{else}1{/if}">
    <div class="thumbnailCategory" onclick="window.location='{$cat.URL}';">
      <div class="description">

        <p class="thumbCatDescNbImg">{$cat.CAPTION_NB_IMAGES}</p>

        <h3>
          {$cat.NAME}
            {if !empty($cat.icon_ts)}
            <span class="button {if $cat.icon_ts.IS_CHILD_DATE}id_recent_cat_by_child{else}id_recent_cat{/if}"></span>
            {/if}
        </h3>

        <div class="illustration">
          <img {if isset($cat.EXTRA_CLASS)}class="{$cat.EXTRA_CLASS}"{/if} src="{$pwg->derivative_url($derivative_params, $cat.representative.src_image)}" alt="{$cat.TN_ALT}" title="{$cat.NAME|@replace:'"':' '|@strip_tags:false} - {'display this album'|@translate}">
        </div>

        <div class="text">
          {if isset($cat.INFO_DATES) }
          <p class="thumbCatDescNfoDate">{$cat.INFO_DATES}</p>
          {/if}

          {if not empty($cat.DESCRIPTION)}
          <p class="thumbCatDesc">{$cat.DESCRIPTION}</p>
          {/if}
        </div>
      </div>
    </div>
  </li>
  {/foreach}
</ul>

<!-- **GBL** <MAINPAGE_CATEGORIES< -->
