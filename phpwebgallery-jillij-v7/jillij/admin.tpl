<div id="menu">
	<table class="sidetable" cellpadding="0" cellspacing="0"><tr><td><nobr>
		<ul id="menuList" class="adxm adxmV">

			<li class="submenu"><a href="#"><b>{lang:links}</b></a>
				<ul id="subList">
					<li><a href="{U_RETURN}">{lang:home}</a></li>
					<li><a href="{U_ADMIN}" >{lang:admin}</a></li>
				</ul>
			</li>
			<li class="submenu"><a href="#"><b>{lang:general}</b></a>
				<ul id="subList">
					<li><a href="{U_FAQ}">{lang:instructions}</a></li>
					<li><a href="{U_SITES}">{lang:remote_sites}</a></li>
					<li><a href="{U_HISTORY}">{lang:history}</a></li>
					<li><a href="{U_CAT_UPDATE}">{lang:update}</a></li>
					<li><a href="{U_MAINTENANCE}">{lang:Maintenance}</a></li>
				</ul>
			</li>
			<li class="submenu"><a href="#"><b>{lang:config}</b></a>
				<ul id="subList">
					<li><a href="{U_CONFIG_GENERAL}">{lang:general}</a></li>
					<li><a href="{U_CONFIG_COMMENTS}">{lang:comments}</a></li>
					<li><a href="{U_CONFIG_DISPLAY}">{lang:conf_default}</a></li>
				</ul>
			</li>
			<li class="submenu"><a href="#"><b>{lang:categories}</b></a>
				<ul id="subList">
					<li><a href="{U_CATEGORIES}">{lang:manage}</a></li>
					<li><a href="{U_MOVE}">{lang:Move}</a></li>
					<li><a href="{U_CAT_UPLOAD}">{lang:upload}</a></li>
					<li><a href="{U_CAT_COMMENTS}">{lang:comments}</a></li>
					<li><a href="{U_CAT_VISIBLE}">{lang:lock}</a></li>
					<li><a href="{U_CAT_STATUS}">{lang:cat_security}</a></li>
					<!-- BEGIN representative -->
					<li><a href="{representative.URL}">{lang:Representative}</a></li>
					<!-- END representative -->
				</ul>
			</li>
			<li class="submenu"><a href="#"><b>{lang:pictures}</b></a>
				<ul id="subList">
					<li><a href="{U_WAITING}">{lang:waiting}</a></li>
					<li><a href="{U_THUMBNAILS}">{lang:thumbnails}</a></li>
					<li><a href="{U_COMMENTS}">{lang:comments}</a></li>
					<li><a href="{U_CADDIE}">{lang:Caddie}</a></li>
				</ul>
			</li>
			<li class="submenu"><a href="#"><b>{lang:identification}</b></a>
				<ul id="subList">
					<li><a href="{U_USERS}">{lang:users}</a></li>
					<li><a href="{U_GROUPS}">{lang:groups}</a></li>
				</ul>
			</li>
			<li>
				<ul>
					<li>
					</li>
				</ul>
			</li>
		</ul>
	</nobr></td></tr></table>
</div>

<div id="content">
  <!-- BEGIN errors -->
  <div id="errors">
    <ul>
      <!-- BEGIN error -->
      <li>{errors.error.ERROR}</li>
      <!-- END error -->
    </ul>
  </div>
  <!-- END errors -->

  <!-- BEGIN infos -->
  <div id="infos">
    <ul>
      <!-- BEGIN info -->
      <li>{infos.info.INFO}</li>
      <!-- END info -->
    </ul>
  </div>
  <!-- END infos -->

  {ADMIN_CONTENT}
</div>
