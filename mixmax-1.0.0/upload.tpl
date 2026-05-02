<div id="content">

  <div class="titrePage">
    <ul class="categoryActions">
      <li><a href="{U_HOME}" title="{lang:return to homepage}"><img src="{themeconf:icon_dir}/home.png" class="button" alt="{lang:home}"/></a></li>
    </ul>
    <h2>{lang:upload_title}</h2>
  </div>

  <!-- BEGIN upload_not_successful -->
    <!-- BEGIN errors -->
		<div class="errors">
      <ul>
        <!-- BEGIN error -->
        <li>{upload_not_successful.errors.error.ERROR}</li>
        <!-- END error -->
      </ul>
    </div>
    <!-- END errors -->
      <p>{ADVISE_TITLE}</p>
			<ul style="margin-left: 40%">
      	<!-- BEGIN advise -->
      	<li>{upload_not_successful.advise.ADVISE}</li>
      	<!-- END advise -->
    	</ul>
  <form enctype="multipart/form-data" class="properties" method="post" action="{F_ACTION}">
		<ul>
		  <li>
      <span class="property">&nbsp;</span><input name="picture" type="file" value="" />
  	</li>
    <!-- BEGIN fields -->
    <!-- username  -->
    <li>
      <span class="property"><label for="username">{lang:upload_username}</label>
				<span style="color:red;">*</span>
			</span>
      <input name="username" type="text" value="{NAME}" />
    </li>
    <!-- mail address  -->
    <li>
      <span class="property"><label for="mail_address">{lang:mail_address}</label>
			 <span style="color:red;">*</span>
			</span>
      <input name="mail_address" type="text" value="{EMAIL}" />
    </li>
    <!-- name of the picture  -->
    <li>
      <span class="property"><label for="name">{lang:upload_name}</label></span>
      <input name="name" type="text" value="{NAME_IMG}" />
    </li>
    <!-- author  -->
    <li>
      <span class="property"><label for="author">{lang:upload_author}</label></span>
      <input name="author" type="text" value="{AUTHOR_IMG}" />
    </li>
    <!-- date of creation  -->
    <li>
      <span class="property"><label for="date_creation">{lang:upload_creation_date}</label></span>
      <input name="date_creation" type="text" value="{DATE_IMG}" />
    </li>
    <!-- comment  -->
    <li>
      <span class="property"><label for="comment">{lang:comment}</label></span>
       <textarea name="comment" rows="3" cols="40" style="overflow:auto">{COMMENT_IMG}</textarea>
    </li>
    <!-- END fields -->
    </ul>
    <p>
      <input class="submit" name="submit" type="submit" value="{lang:submit}" />
    </p>
  </form>
  <!-- END upload_not_successful -->
  <!-- BEGIN upload_successful -->
  {lang:upload_successful}<br />
  <p>
    <a href="{U_RETURN}">[ {lang:home} ]</a>
  </p>
  <!-- END upload_successful -->
  <!-- BEGIN note -->
  <div style="text-align:left;margin: 5px;"><span style="color:red;">*</span> : {lang:mandatory}</div>
  <!-- END note -->
</div> <!-- content -->
