<div class="navigationBar">
  <div class="navigationBarBG"></div>
  <div class="navigationBarFG">
    {if isset($navbar.URL_FIRST)}
    <a href="{$navbar.URL_FIRST}" rel="first">{'First'|@translate}</a><span class="separator"> | </span>
    <a href="{$navbar.URL_PREV}" rel="prev">{'Previous'|@translate}</a><span class="separator"> | </span>
    {else}
    {'First'|@translate}<span class="separator"> | </span>
    {'Previous'|@translate}<span class="separator"> | </span>
    {/if}

    {assign var='prev_page' value=0}
    {foreach from=$navbar.pages key=page item=url}
      {if $page > $prev_page+1}...{/if}
      {if $page == $navbar.CURRENT_PAGE}
      <span class="pageNumberSelected">{$page}</span>
      {else}
      <a href="{$url}">{$page}</a>
      {/if}
      {assign var='prev_page' value=$page}
    {/foreach}

    {if isset($navbar.URL_NEXT)}
    <span class="separator"> | </span><a href="{$navbar.URL_NEXT}" rel="next">{'Next'|@translate}</a>
    <span class="separator"> | </span><a href="{$navbar.URL_LAST}" rel="last">{'Last'|@translate}</a>
    {else}
    <span class="separator"> | </span>{'Next'|@translate}
    <span class="separator"> | </span>{'Last'|@translate}
    {/if}
  </div>
</div>
