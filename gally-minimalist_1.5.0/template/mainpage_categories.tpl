<!-- **GBL** >MAINPAGE_CATEGORIES> -->

<ul class="thumbnailCategories">
  {foreach from=$category_thumbnails item=cat name=cat_loop}
  <li class="odd{if ($smarty.foreach.cat_loop.iteration-1) % 2 == 0}0{else}1{/if}">
    <div class="thumbnailCategory"  onclick="window.location='{$cat.URL}';" title="{$cat.NAME|@replace:'"':' '|@strip_tags:false}<br>{'display this album'|@translate}">
      <div class="description">


        {if ($smarty.foreach.cat_loop.iteration-1) % 2 == 0}
        <h3 class="odd0">
          {$cat.NAME}
            {if !empty($cat.icon_ts)}
              <span title="{$cat.icon_ts.TITLE}" class="button id_recent_cat{if $cat.icon_ts.IS_CHILD_DATE}_by_child{/if}">&nbsp;</span>
            {/if}
        </h3>
        {/if}

        <div class="imgContainer">
          <img {if isset($cat.EXTRA_CLASS)}class="{$cat.EXTRA_CLASS}"{/if} src="{$pwg->derivative_url($derivative_params, $cat.representative.src_image)}" alt="{$cat.TN_ALT}">
        </div>

        {if ($smarty.foreach.cat_loop.iteration-1) % 2 == 1}
        <h3 class="odd1">
          {$cat.NAME}
            {if !empty($cat.icon_ts)}
            <span class="button {if $cat.icon_ts.IS_CHILD_DATE}id_recent_cat_by_child{else}id_recent_cat{/if}"></span>
            {/if}
        </h3>
        {/if}



      </div>


    </div>
  </li>
  {/foreach}
</ul>

<!-- **GBL** <MAINPAGE_CATEGORIES< -->
