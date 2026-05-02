<dt>
  {if isset($U_START_FILTER)}
  <a id="icon_start_filter" class="button" href="{$U_START_FILTER}" title="{'start_filter_hint'|@translate}" rel="nofollow"></a>
  {/if}
  {if isset($U_STOP_FILTER)}
  <a id="icon_stop_filter" class="button" href="{$U_STOP_FILTER}" title="{'stop_filter_hint'|@translate}"></a>
  {/if}
  <a href="{$block->data.U_CATEGORIES}">{'Categories'|@translate}</a>
</dt>
<dd>
  {$block->data.MENU_CATEGORIES_CONTENT}
  {if isset($block->data.U_UPLOAD)}
  <ul>
    <li>
      <a href="{$block->data.U_UPLOAD}">{'upload_picture'|@translate}</a>
    </li>
  </ul>
  {/if}
  <p class="totalImages">{$pwg->l10n_dec('%d element', '%d elements', $block->data.NB_PICTURE)}</p>
</dd>
