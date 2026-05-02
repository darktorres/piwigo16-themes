<div class="titrePage">
	<h2>stripped-slide Theme Configuration</h2>
</div>

<form method="post" class="properties" action="" ENCTYPE="multipart/form-data" name="form" class="properties">
	<div>
		<fieldset>
			<legend>{'Slide zone options'|@translate}</legend>
			<ul>
				<li>
					<label for="maxHeight"><span class="property">{'Maximum image height'|@translate}</span>&nbsp;</label>
					<input type="text" id="maxHeight" name="f_maxHeight" size="3" maxlength="4" value="{$options.maxHeight}" style="text-align:center;">&nbsp;px
				</li>
			</ul>
		</fieldset>
	</div>
	<p><input class="submit" type="submit" value="{'Submit'|@translate}" name="submit_stripped-slide" /></p>
</form>