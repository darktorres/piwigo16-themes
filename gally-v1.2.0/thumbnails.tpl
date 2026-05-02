<!-- **GBL** >THUMBNAILS> -->
{if !empty($thumbnails)}
<ul class="thumbnails">
{foreach from=$thumbnails item=thumbnail}
  <li>
    <table class="wrap1">
      <tr>
        <td>
          <span class="wrap2">
          <a href="{$thumbnail.URL}">
            <img class="thumbnail" src="{$thumbnail.TN_SRC}" alt="{$thumbnail.TN_ALT}" title="{$thumbnail.TN_TITLE}" />
          </a>
          </span>
        </td>
      </tr>
      <tr>
        <td>
          <span class="thumbLegend">

          {if !empty($thumbnail.NAME)}{$thumbnail.NAME}{/if}
          {if !empty($thumbnail.ICON_TS)}{$thumbnail.ICON_TS}{/if}

          {if isset($thumbnail.NB_COMMENTS)}
          <span class="{if 0==$thumbnail.NB_COMMENTS}zero {/if}nb-comments">
          <br />
          {$pwg->l10n_dec('%d comment', '%d comments',$thumbnail.NB_COMMENTS)}
          </span>
          {/if}

          {if isset($thumbnail.NB_HITS)}
          <span class="{if 0==$thumbnail.NB_HITS}zero {/if}nb-hits">
          <br />
          {$pwg->l10n_dec('%d hit', '%d hits',$thumbnail.NB_HITS)}
          </span>
          {/if}
          </span>
        </td>
      </tr>
    </table>
  </li>
{/foreach}
</ul>
{/if}


<!-- **GBL** <THUMBNAILS< -->
