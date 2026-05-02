{* $Id: mainpage_categories.tpl 2231 2008-03-01 13:12:07Z rvelices $ *}

<ul class="thumbnailCategories">
  {foreach from=$category_thumbnails item=cat}
  <li>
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
        <p>{$cat.INFO_DATES}</p>
        {/if}
        <p>{$cat.CAPTION_NB_IMAGES}</p>
        <p class="cat_description">{$cat.DESCRIPTION}</p>
		</div>
      </div>
    </div>
  </li>
  {/foreach}
</ul>

