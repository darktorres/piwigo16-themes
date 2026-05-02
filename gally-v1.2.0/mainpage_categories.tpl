<!-- **GBL** >MAINPAGE_CATEGORIES> -->

<ul class="thumbnailCategories">
  {foreach from=$category_thumbnails item=cat name=catloop}
  <li class="odd{if ($smarty.foreach.catloop.iteration-1) % 2 == 0}0{else}1{/if}">
    <div class="thumbnailCategory">
      <div class="illustration">
        <a href="{$cat.URL}">
          <img src="{$cat.TN_SRC}" alt="{$cat.TN_ALT}" title="{$cat.NAME|@replace:'"':' '} - {'hint_category'|@translate}">
        </a>
      </div>
      <div class="description">
        <h3>
          <a href="{$cat.URL}">{$cat.NAME}</a>
          {$cat.ICON_TS}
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
    </div>
  </li>
  {/foreach}
</ul>

<!-- **GBL** <MAINPAGE_CATEGORIES< -->
