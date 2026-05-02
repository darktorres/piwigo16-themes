<dt>{'Related tags'|@translate}</dt>
<dd>
  <div id="menuTagCloud">
    {foreach from=$block->data item=tag}
    <span>{strip}
      <a class="tagLevel{$tag.level} sTipOnTop" href="{$tag.URL}" title="{'display photos linked to this tag'|@translate}">{$tag.name}</a>
      {if !empty($tag.U_ADD) }
      <a class="tagaddbutton sTipOnTop" href="{$tag.U_ADD}"
        title="{$pwg->l10n_dec('%d photo is also linked to current tags', '%d photos are also linked to current tags', $tag.counter)}"
        rel="nofollow">
        <span class="add_tag"></span>
      </a>
      {/if}
    </span>{/strip}
    {/foreach}
  </div>
</dd>
