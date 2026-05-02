<div class="titrePage">
  <h2>Sobre</h2>
</div>

<form method="post" class="properties" action="" ENCTYPE="multipart/form-data" name="form" class="properties">
<div id="configContent">
  <fieldset id="mainConfCheck">
    <legend></legend>
      <ul>
        <li>
          <span class="property">{'Display page banner on home page'|@translate}</span>
          <input type="checkbox" name="sbre[home]" value="true" {if $sbre.home}checked="checked"{/if}>
        </li>
        <li>
          <span class="property">{'Display page banner on categories pages'|@translate}</span>
          <input type="checkbox" name="sbre[categories]" value="true" {if $sbre.categories}checked="checked"{/if}>
        </li>
        <li>
          <span class="property">{'Display page banner on picture page'|@translate}</span>
          <input type="checkbox" name="sbre[picture]" value="true" {if $sbre.picture}checked="checked"{/if}>
        </li>
        <li>
          <span class="property">{'Display page banner on other pages'|@translate}</span>
          <input type="checkbox" name="sbre[other]" value="true" {if $sbre.other}checked="checked"{/if}>
        </li>
      </ul>
  </fieldset>
</div>
<p><input class="submit" type="submit" value="{'Submit'|@translate}" name="submit" /></p>
</form>