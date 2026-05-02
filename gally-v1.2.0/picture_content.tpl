<!-- **GBL** >PICTURE_CONTENT> -->
{if isset($high) }
<a href="javascript:phpWGOpenWindow('{$high.U_HIGH}','{$high.UUID}','scrollbars=yes,toolbar=no,status=no,resizable=yes')">
{/if}
  <div id="theImgContainer">
    <img id="theImg" src="{$SRC_IMG}" style="width:{$WIDTH_IMG}px;height:{$HEIGHT_IMG}px;" alt="{$ALT_IMG}"
      {if isset($COMMENT_IMG)}
        title="{$COMMENT_IMG|@strip_tags:false|@replace:'"':' '}" {else} title="{$current.TITLE|@replace:'"':' '} - {$ALT_IMG}"
      {/if}>
  </div>
{if isset($high) }
</a>
  <p>{'picture_high'|@translate}</p>
{/if}
<!-- **GBL** <PICTURE_CONTENT< -->
