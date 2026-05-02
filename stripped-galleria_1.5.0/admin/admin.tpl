<div class="titrePage">
	<h2>stripped-galleria Theme Configuration</h2>
</div>

<form method="post" class="properties" action="" ENCTYPE="multipart/form-data" name="form" class="properties">
	<div>
		<fieldset>
			<legend>{'Galleria script options'|@translate}</legend>
			<ul>
				<li><label>
					<span class="property">{'Click on image action'|@translate}</span>&nbsp;
					<select name="f_clickAction">
						<option value="nothing" {if (!($options.clicknext) && ($options.lightbox=="none"))}selected{/if}>{'do nothing'|@translate}</option>
						<option value="next" {if ($options.clicknext)}selected{/if}>{'display next picture'|@translate}</option>
						<option value="lightbox" {if ($options.lightbox=="normal")}selected{/if}>{'opens image in a lightbox'|@translate}</option>
						<option value="lightboxHD" {if ($options.lightbox=="hd")}selected{/if}>{'opens HD image in a lightbox'|@translate}</option>
					</select>
				</label></li>
				<li><label>
					<span class="property">{'Transition function'|@translate}</span>&nbsp;
					<select name="f_transition" style="min-width:150px;">
						<option value="slide" {if ($options.transition=="slide")}selected{/if}>slide</option>
						<option value="fade" {if ($options.transition=="fade")}selected{/if}>fade</option>
						<option value="fadeslide" {if ($options.transition=="fadeslide")}selected{/if}>fadeslide</option>
					</select>
				</label></li>
			</ul>
		</fieldset>
	</div>
	<p><input class="submit" type="submit" value="{'Submit'|@translate}" name="submit_stripped-galleria" /></p>
</form>