<!-- $Id: slideshow.tpl 1912 2007-03-16 06:30:07Z rub $ -->
<div id="imageHeaderBar">
    <!-- BEGIN stop_slideshow -->
    [ <a href="{stop_slideshow.U_SLIDESHOW}">{lang:slideshow_stop}</a> ]
    <!-- END stop_slideshow -->
 		<span class="title">{PICTURE_TITLE}</span>
      &nbsp;
				<span class="count">{PHOTO}</span>
</div>

<div id="theImage">
  {ELEMENT_CONTENT}
<!-- BEGIN legend -->
<p class="showlegend">{legend.COMMENT_IMG}</p>
<!-- END legend -->
</div>
