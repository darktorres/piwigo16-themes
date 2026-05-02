<!-- **GBL** >SLIDESHOW> -->

<div id="content">
  <div id="imageHeaderBar" class="slideShow">
    <div class="imageNumber">{$PHOTO}</div>
      <div class="browsePath slideShow">
      {if isset($U_SLIDESHOW_STOP) }
      <a href="{$U_SLIDESHOW_STOP}">{'stop the slideshow'|@translate}</a>
      {/if}
      {* if $SHOW_PICTURE_NAME_ON_TITLE *}
        &#124; <span class="showtitle">{$current.TITLE}</span>
      {* /if *}
    </div>

  </div>

  <div id="imageToolBar">
    <div id="imageToolBarContainer" class="uiImg">
        <div class="imageToolBarBg">&nbsp;</div>
        {include file='picture_nav_buttons.tpl'|@get_extent:'picture_nav_buttons'}
    </div>
  </div>

  <div id="theImage">
    {$ELEMENT_CONTENT}
    {if isset($COMMENT_IMG)}
    <p class="showlegend">{$COMMENT_IMG}</p>
    {/if}
  </div>
</div>
<!-- **GBL** <SLIDESHOW< -->
