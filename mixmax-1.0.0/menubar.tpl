<!-- $Id: menubar.tpl 1900 2007-03-12 22:33:53Z rub $ -->
<div id="menubar">
<!-- BEGIN links -->
<dl id="mbLinks">
  <dt>{lang:Links}</dt>
  <dd>
    <ul>
      <!-- BEGIN link -->
      <li>
        <a href="{links.link.URL}"
        <!-- BEGIN new_window -->
         onclick="window.open(this.href, 
                              '{links.link.new_window.name}',
                              '{links.link.new_window.features}'
                              ); return false;"
        <!-- END new_window -->
        >{links.link.LABEL}
        </a>
      </li>
      <!-- END link -->
    </ul>
  </dd>
</dl>
<!-- END links -->
<dl id="mbCategories">
  <dt><a href="{U_CATEGORIES}">{lang:Categories}</a></dt>
  <dd>
    {MENU_CATEGORIES_CONTENT}
  <!-- BEGIN upload -->
  <ul><li>
    <a href="{upload.U_UPLOAD}">{lang:upload_picture}</a>
  </li></ul>
  <!-- END upload -->
    <p class="totalImages">{NB_PICTURE} {lang:total}</p>
  </dd>

</dl>

<!-- BEGIN tags -->
<dl id="mbTags">
  <dt>{lang:Related tags}</dt>
  <dd>
    <ul id="menuTagCloud">
      <!-- BEGIN tag -->
      <li>
        <!-- BEGIN add -->
        <a href="{tags.tag.add.URL}" title="{tags.tag.add.TITLE}" rel="nofollow"><img src="{pwg_root}{themeconf:icon_dir}/add_tag.png" alt="+"></a>
        <!-- END add -->
        <a href="{tags.tag.URL}" class="{tags.tag.CLASS}" title="{tags.tag.TITLE}">{tags.tag.NAME}</a>
      </li>
      <!-- END tag -->
    </ul>
  </dd>
</dl>
<!-- END tags -->

</div> <!-- menubar -->
