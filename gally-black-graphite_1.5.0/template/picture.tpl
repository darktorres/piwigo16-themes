<!-- **GBL** >PICTURE> -->

{include file='infos_errors.tpl'}

<div id="content" {if isset($MENUBAR)}class="pictureContent"{/if}>

  <div id="theImageHigh" style="display:none;">
    <div id="theImgHighBg"></div>
    <div id="theImgHighContainer">
      <div id="theImgHighCloseButton" onclick="gallyPP.closeDisplayHigh();"></div>
      <div id="theImgHighZoomButton" class="fit" onclick="gallyPP.switchZoomHigh();"></div>
      <div id="theImgHighContainer2">
        <img id="theImgHigh" src="" style="display:none;" alt="{$ALT_IMG}">
      </div>
    </div>
  </div>

  {if isset($MENUBAR)}
  <div id="imageHeaderBar" class="borderMenu">
    <div class="titrePage" id='titrePageID'>
      {if #menuAnimated# == "noswitch"}
          {$MENUBAR}
      {else}
        <div class="titrePage" id='titrePageID'>
          <div id="menuswitcher">
            <a id="icon_menu" class="button" onclick="gallyCP.switchmenu('', '{$ROOT_URL}{$themeconf.icon_dir}/');">&nbsp;
            </a>
          </div>
        </div>
        {$MENUBAR}
      {/if}
    </div>
  {else}
  <div id="imageHeaderBar">
  {/if}

    <div class="imageNumber">{$PHOTO}</div>
    <div class="browsePath">
      <h2>
      {$SECTION_TITLE|cat:$LEVEL_SEPARATOR|cat:$current.TITLE|replace:$LEVEL_SEPARATOR:" &#124; "}
      </h2>
    </div>
  </div> <!-- imageHeaderBar -->

  {if !empty($PLUGIN_PICTURE_BEFORE)}{$PLUGIN_PICTURE_BEFORE}{/if}

  {if $DISPLAY_NAV_THUMB}
    {if isset($previous) }
    <div id="navThumbPrev">
      <table id="navThumbPrevContainer" class="uiImg"><tr><td>
        <div class="navThumbPrevBg">&nbsp;</div>
        <div class="navThumbPrevContent">
          <a class="navThumb" id="thumbPrev" href="{$previous.U_IMG}" title="{'Previous'|@translate} : {$previous.TITLE}" rel="prev">
            <img src="{$previous.derivatives.square->get_url()}" class="thumbLink" id="linkPrev" alt="{$previous.TITLE}">
          </a>
        </div>
      </td></tr></table>
    </div> <!-- navThumbPrev -->
    {/if}

    {if isset($next) }
    <div id="navThumbNext">
      <table id="navThumbNextContainer" class="uiImg"><tr><td>
        <div class="navThumbNextBg">&nbsp;</div>
        <div class="navThumbNextContent">
          <a class="navThumb" id="thumbNext" href="{$next.U_IMG}" title="{'Next'|@translate} : {$next.TITLE}" rel="next">
            <img src="{$next.derivatives.square->get_url()}" class="thumbLink" id="linkNext" alt="{$next.TITLE}">
          </a>
        </div>
      </td></tr></table>
    </div> <!-- navThumbNext -->
    {/if}
  {/if}

  <div id="imageToolBar">
    <div id="imageToolBarContainer" class="uiImg">
        <div class="imageToolBarBg">&nbsp;</div>
    </div>
  </div> <!-- imageToolBar -->

  <div id="theImage">
    {$ELEMENT_CONTENT}

    {if isset($COMMENT_IMG)}
    <p class="imageComment">{$COMMENT_IMG}</p>
    {else}
    <p>&nbsp;</p>
    {/if}

    {if isset($U_SLIDESHOW_STOP) }
    <p>
      [ <a href="{$U_SLIDESHOW_STOP}">{'stop the slideshow'|@translate}</a> ]
    </p>
    {/if}
  </div> <!-- theImage -->

  <div id="theTabsContainer">
  <div id="theTabs" class="uiImg">
    {assign var='display_info_panel' value=false}
    {foreach from=$display_info item=displayitem}
      {if $displayitem}
        {assign var='display_info_panel' value=true}
      {/if}
    {/foreach}



    {if isset($U_SLIDESHOW_START) or isset($U_METADATA) or
        count($current.unique_derivatives)>1 or
        isset($current.U_DOWNLOAD) or isset($favorite) or !empty($U_SET_AS_REPRESENTATIVE) or
        isset($U_ADMIN) or isset($U_CADDIE)
    }

      {if count($current.unique_derivatives)>1}
      <div id="derivativeSwitchBox" class="switchBox">
        <div class="switchBoxTitle">{'Photo sizes'|@translate}</div>
        {foreach from=$current.unique_derivatives item=derivative key=derivative_type}
        <span class="switchCheck" id="derivativeChecked{$derivative_type}"{if $derivative->get_type() ne $current.selected_derivative->get_type()} style="visibility:hidden"{/if}>&#x2714; </span>
        <a onclick="gallyPP.changeImgSrc('{$derivative->get_url()|@escape:javascript}','{$derivative_type}','{$derivative->get_type()}', '{$COOKIE_PATH}')">
          {$derivative->get_type()|@translate}<span class="derivativeSizeDetails"> ({$derivative->get_size_hr()})</span>
        </a><br>
        {/foreach}
        {if isset($U_ORIGINAL)}
        <span class="switchCheck" style="visibility:hidden">&#x2714; </span><a onclick="gallyPP.openDisplayHigh('{$U_ORIGINAL}');">{'Original'|@translate}</a>
        {/if}
      </div>
      {/if}

    <div class="tab" id="tabRandomButtons">

      <div class="randomButtons">

        {if count($current.unique_derivatives)>1}
          <a id="icon_derivatives" title="{'Photo sizes'|@translate}" rel="nofollow" class="button" ></a>
        {/if}

        {if isset($U_SLIDESHOW_START)}
          <a href="{$U_SLIDESHOW_START}" title="{'slideshow'|@translate}" rel="nofollow" id="icon_start_slideshow" class="button"></a>
        {/if}

        {if isset($U_METADATA)}
          <a href="{$U_METADATA}" title="{'Show file metadata'|@translate}" rel="nofollow" id="icon_metadata" class="button"></a>
        {/if}

        {if isset($current.U_DOWNLOAD)}
          <a href="{$current.U_DOWNLOAD}" title="{'Download this file'|@translate}" id="icon_save" class="button"></a>
        {/if}

        {if isset($PLUGIN_PICTURE_ACTIONS)}{$PLUGIN_PICTURE_ACTIONS}{/if}

          {if isset($favorite)}
            <a href="{$favorite.U_FAVORITE}" title="{if $favorite.IS_FAVORITE}{'delete this photo from your favorites'|@translate}{else}{'add this photo to your favorites'|@translate}{/if}" id="icon_{if $favorite.IS_FAVORITE}del_{/if}favorite" class="button"></a>
        {/if}
          {if isset($U_SET_AS_REPRESENTATIVE)}
            <a href="{$U_SET_AS_REPRESENTATIVE}" title="{'set as album representative'|@translate}" id="icon_representative" class="button" ></a>
        {/if}
          {if isset($U_ADMIN)}
            <a href="{$U_ADMIN}" title="{'Modify information'|@translate}" id="icon_preferences" class="button"></a>
        {/if}
          {if isset($U_CADDIE) }{*caddie management BEGIN*}
          {footer_script}
          {literal}function addToCadie(aElement, rootUrl, id)
        {
          if (aElement.disabled) return;
          aElement.disabled=true;
          var y = new PwgWS(rootUrl);
          y.callService(
            "pwg.caddie.add", {image_id: id} ,
            {
              onFailure: function(num, text) { alert(num + " " + text); document.location=aElement.href; },
              onSuccess: function(result) { aElement.disabled = false; }
            }
          );
        }{/literal}
          {/footer_script}
          <a onclick="addToCadie(this, '{$ROOT_URL|@escape:'javascript'}', {$current.id}); return false;" title="{'Add to caddie'|@translate}" id="icon_caddie" class="button"></a>
          {/if}{*caddie management END*}
          {footer_script}
          $('div.randomButtons a.button').addClass('sTipOnRight');
          {/footer_script}
      </div>
    </div>
    {/if}

    <div class="tab" id="tabNavigate">
      {include file='picture_nav_buttons.tpl'|@get_extent:'picture_nav_buttons'}
    </div>

    <ul id="theTabsheets">
      {if $display_info_panel}
        <li class="tab" id="tabImageInfos"><a href="#imageInfos">{'Informations'|@translate}</a></li>
      {/if}

      {if isset($metadata)}
        {foreach from=$metadata item=meta key=id}
          <li class="tab" id="tabImageMeta{$id}"><a href="#imageMeta{$id}">{$meta.TITLE|@translate}</a></li>
        {/foreach}
      {/if}

      {if (isset($COMMENT_COUNT) and ($COMMENT_COUNT>0)) or isset($comment_add) }
        <li class="tab" id="tabTheComment">
          <a href="#theComments">{$pwg->l10n_dec('%d comment', '%d comments',$COMMENT_COUNT)}</a>
        </li>
      {/if}

    </ul>

    <div id="theTabsBg"></div>



    {if $display_info_panel}
      <div id="imageInfos" class="tabPanel">
        <div id="imageInfosRight"></div>
        <div id="imageInfosContainer">
        <div class="imageInfosBg">&nbsp;</div>

          <table class="infoTable">
            <tr  class="emptyrow" style="line-height:0px;">
              <td colspan="2">&nbsp;</td>
              <td class='cTitle'>&nbsp;</td>
              <td class='cNfo' >&nbsp;</td>
              <td class='cTitle'>&nbsp;</td>
              <td class='cNfo' >&nbsp;</td>
            </tr>

            {if $display_info.author or $display_info.created_on or $display_info.posted_on}
            <tr>
              {assign var='colspan' value=6}
              {if $display_info.author}
                {assign var='colspan' value=`$colspan-2`}
                <td class="label">{'Author'|@translate}</td>
                <td class="value" style="min-width:214px;">{if isset($INFO_AUTHOR)}{$INFO_AUTHOR}{else}{'N/A'|@translate}{/if}</td>
              {/if}

              {if $display_info.created_on}
                {assign var='colspan' value=`$colspan-2`}
                <td class="label">{'Created on'|@translate}</td>
                <td class="value">{if isset($INFO_CREATION_DATE)}{$INFO_CREATION_DATE}{else}{'N/A'|@translate}{/if}</td>
              {/if}

              {if $display_info.posted_on}
                {assign var='colspan' value=`$colspan-2`}
                <td class="label">{'Posted on'|@translate}</td>
                <td class="value">{$INFO_POSTED_DATE}</td>
              {/if}

              {if $colspan!=0}
                <td colspan="{$colspan}">&nbsp;</td>
              {/if}

            </tr>
            {/if}

            {if $display_info.dimensions or $display_info.file or $display_info.filesize}
            <tr>
              {assign var='colspan' value=6}

              {if $display_info.dimensions}
                {assign var='colspan' value=`$colspan-2`}
                <td class="label">{'Dimensions'|@translate}</td>
                <td class="value">{if isset($INFO_DIMENSIONS)}{$INFO_DIMENSIONS|@replace:"*":"x"}{else}{'N/A'|@translate}{/if}</td>
              {/if}

              {if $display_info.file}
                {assign var='colspan' value=`$colspan-2`}
                <td class="label">{'File'|@translate}</td>
                <td class="value">{$INFO_FILE}</td>
              {/if}

              {if $display_info.filesize}
                {assign var='colspan' value=`$colspan-2`}
                <td class="label">{'Filesize'|@translate}</td>
                <td class="value">{if isset($INFO_FILESIZE)}{$INFO_FILESIZE}{else}{'N/A'|@translate}{/if}</td>
              {/if}

              {if $colspan!=0}
                <td colspan="{$colspan}">&nbsp;</td>
              {/if}
            </tr>
            {/if}

            {if isset($related_tags) and $display_info.tags}
              <tr class="emptyrow"><td colspan="6">&nbsp;</td></tr>
              <tr id="infoTags">
                <td class="label">{'Tags'|@translate}</td>
                <td colspan="5" class="value">
                    {foreach from=$related_tags item=tag name=tag_loop}{if !$smarty.foreach.tag_loop.first}, {/if}
                    <a href="{$tag.URL}">{$tag.name}</a>{/foreach}
                </td>
              </tr>
            {/if}

            {if isset($related_categories) and $display_info.categories}
              <tr class="emptyrow"><td colspan="6">&nbsp;</td></tr>
              <tr id="infoCats">
                <td class="label">{'Albums'|@translate}</td>
                <td colspan="5" class="value">
                  {foreach from=$related_categories item=cat name=tag_loop}{if !$smarty.foreach.tag_loop.first},&nbsp;{/if}
                  {$cat}
                  {/foreach}
                </td>
              </tr>
            {/if}
            {if $display_info.visits}
              <tr class="emptyrow"><td colspan="6">&nbsp;</td><tr>
              <tr>
                <td class="label">{'Visits'|@translate}</td>
                <td {if !($display_info.privacy_level and isset($available_permission_levels))}colspan="5"{/if} class="value">{$INFO_VISITS}</td>

                  {if $display_info.privacy_level and isset($available_permission_levels)}
                      <td colspan="4" class="label"><a id="iPrivacyLevelLink">{'Who can see this photo?'|@translate}</a>

                        <div id="privacyLevelBox" class="switchBox">
                          {foreach from=$available_permission_levels item=label key=level}
                          <span id="levelCheck{$level}" class="switchCheck" {if $level != $current.level} style="visibility:hidden"{/if}>&#x2714; </span>
                          <a id="switchLevel{$level}" onclick="gallyPP.setPrivacyLevel('{$ROOT_URL}', {$current.id}, {$level})">{$label}</a><br>
                          {/foreach}
                        </div>
                     </td>
                  {/if}

              </tr>
            {/if}

            {if (isset($rate_summary) or isset($rating)) and  $display_info.rating_score}
              <tr id="rating">
                {if isset($rate_summary)}
                  <td class="label">{'Rating score'|@translate}</td>
                  <td class="value">
                  {if $rate_summary.count}
                    <span id="ratingScore">{$rate_summary.score}</span>
                    <span id="ratingCount">({assign var='rate_text' value='%d rates'|@translate}{$pwg->sprintf($rate_text, $rate_summary.count)})</span>
                  {else}
                    <span id="ratingScore">{'no rate'|@translate}</span> <span id="ratingCount"></span>
                  {/if}
                  </td>
                {else}
                  <td colspan="2">&nbsp;</td>
                {/if}

                {if isset($rating)}
                  <td class="label" colspan="4">
                    <span id="updateRate">{if isset($rating.USER_RATE)}{'Update your rating'|@translate}{else}{'Rate this photo'|@translate}{/if}</span>

                    <form action="{$rating.F_ACTION}" method="post" id="rateForm" style="margin:0;">
                      <div>&nbsp;
                      {foreach from=$rating.marks item=mark name=rate_loop}
                        {if !$smarty.foreach.rate_loop.first} | {/if}

                        {if isset($rating.USER_RATE) && $mark==$rating.USER_RATE}
                          <input type="button" name="rate" value="{$mark}" class="rateButtonSelected" title="{$mark}" />
                        {else}
                          <input type="submit" name="rate" value="{$mark}" class="rateButton" title="{$mark}" />
                        {/if}

                      {/foreach}

                      {combine_script id='core.scripts' load='async' path='themes/default/js/scripts.js'}
                      {combine_script id='rating' load='async' require='core.scripts' path='themes/default/js/rating.js'}


                      {footer_script}
                        var _pwgRatingAutoQueue = _pwgRatingAutoQueue||[];
                        _pwgRatingAutoQueue.push( {ldelim}rootUrl: '{$ROOT_URL}', image_id: {$current.id},
                          onSuccess : function(rating) {ldelim}
                            var e = document.getElementById("updateRate");
                            if (e) e.innerHTML = "{'Update your rating'|@translate|@escape:'javascript'}";
                            e = document.getElementById("ratingScore");
                            if (e) e.innerHTML = rating.score;
                            e = document.getElementById("ratingCount");
                            if (e) e.innerHTML = "({'%d rates'|@translate|@escape:'javascript'})".replace( "%d", rating.count);
                          {rdelim}{rdelim} );
                      {/footer_script}

                      </div>
                    </form>
                  </td>
                {else}
                  <td colspan="4">&nbsp;</td>
                {/if}
              </tr>
            {/if}

          </table>

        </div>
      </div> <!-- imageInfos -->
    {/if}

    {if isset($metadata)}
    {foreach from=$metadata item=meta key=id}
    <div id="imageMeta{$id}" class="imageMeta tabPanel">
      <div id="imageMetaContainer{$id}">
        <div class="imageMetaBg">&nbsp;</div>

        {if count($meta.lines)>0 and !array_key_exists('<!--rawContent-->', $meta.lines)}
          <table id="displaymeta{$id}" class="displaymeta infoTable">
            {foreach from=$meta.lines item=value key=label name=metaloop}
              {if ($smarty.foreach.metaloop.iteration-1) % #metaNumCols# == 0}
                {if !$smarty.foreach.metaloop.first}</tr>{/if}
                {if !$smarty.foreach.metaloop.last}<tr>{/if}
              {/if}
              <td class="label">{$label|@translate}</td>
              <td class="value">{$value}</td>
            {/foreach}
          </table>
        {else}
          {assign var='empty' value='<!--rawContent-->'}
          {$meta.lines.$empty}
        {/if}
      </div>
    </div> <!-- imageMeta -->
    {/foreach}
    {/if}


    {if (isset($COMMENT_COUNT) and ($COMMENT_COUNT>0)) or isset($comment_add) }
    <div id="theComments" class="tabPanel">
      <div id='theCommentBG'>&nbsp;</div>

      {if !empty($navbar) }{include file='navigation_bar.tpl'|@get_extent:'navbar'}{/if}

      {if isset($comment_add) or isset($comments)}
      <table id="theCommentContainer">
        <tr style="vertical-align:top;">
          {if isset($comment_add)}
          {if isset($comments)}
          <td width="50%">
          {else}
          <td>
          {/if}
            <h4>{'Add a comment'|@translate}</h4>
            <form method="post" action="{$comment_add.F_ACTION}" class="filter" id="addComment">
              <table>
                {if $comment_add.SHOW_AUTHOR}
                <tr>
                  <td>{'Author'|@translate}</td>
                  <td><input type="text" name="author"></td>
                </tr>
                {/if}
                <tr>
                  <td {if $comment_add.SHOW_AUTHOR}colspan="2"{/if}><textarea name="content" id="contentid" rows="7" cols="80">{$comment_add.CONTENT}</textarea></td>
                </tr>
                <tr>
                  <td {if $comment_add.SHOW_AUTHOR}colspan="2"{/if}>
                    <input type="hidden" name="key" value="{$comment_add.KEY}">
                    <input class="submit" type="submit" value="{'Submit'|@translate}">
                  </td>
                </tr>
              </table>
            </form>
          </td>
          {/if}

          {if isset($comments)}
          {if isset($comment_add)}
          <td width="50%">
          {else}
          <td>
          {/if}
            <div id="theCommentList">
              {include file='comment_list.tpl' comment_separator=true}
            </div>
          </td>
          {/if}

        </tr>
      </table>
      {/if}
    </div>
    {/if} {*comments*}

  </div><!-- theTabs -->
  </div>

  {if !empty($PLUGIN_PICTURE_AFTER)}{$PLUGIN_PICTURE_AFTER}{/if}

</div>

<!-- **GBL** <PICTURE< -->

