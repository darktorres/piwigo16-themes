<dt class="titre_acordeon"><a href="#"><img src="{$ROOT_URL}{$themeconf.icon_dir}/menu/small_resizable.png" class="button_res" alt="[_]">{$block->get_title()|@translate}</a></dt>
<dd>
  <ul>
    {foreach from=$block->data item=link}
    <li> <a href="{$link.URL}"
					{if isset($link.new_window) }onclick="window.open(this.href, '{$link.new_window.NAME|@escape:'javascript'}','{$link.new_window.FEATURES|@escape:'javascript'}'); return false;"{/if}
				> {$link.LABEL} </a> </li>
    {/foreach}
  </ul>
</dd>
