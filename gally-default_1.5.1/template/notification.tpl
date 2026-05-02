<!-- **GBL** >NOTIFICATION> -->

{html_head}
<link rel="alternate" type="application/rss+xml" title="{'Photos only RSS feed'|@translate}" href="{$U_FEED_IMAGE_ONLY}">
<link rel="alternate" type="application/rss+xml" title="{'Complete RSS feed (photos, comments)'|@translate}" href="{$U_FEED}">
{/html_head}

<div id="content" class="content">

  <div class="titrePage" id='titrePageID'>

    {if isset($MENUBAR)}
      {if #menuAnimated# == "noswitch"}
        {$MENUBAR}
      {else}
      <div id="menuswitcher">
        <a id="icon_menu" class="button" onclick="gallyCP.switchmenu('', '{$ROOT_URL}{$themeconf.icon_dir}/');">&nbsp;
        </a>
      </div>
      {/if}
    {/if}

    <ul class="categoryActions">
      <li><a id="icon_home" class="button" href="{$U_HOME}" title="{'Home'|@translate}"></a></li>
    </ul>
    <h2>{'Notification'|@translate}</h2>
  </div>

  {if #menuAnimated# != "noswitch" and isset($MENUBAR)}
    {$MENUBAR}
  {/if}

  <div id="content2">
    <p>{'The RSS notification feed provides notification on news from this website : new photos, updated albums, new comments. Use a RSS feed reader.'|@translate}</p>

    <p><span class="rssFeed"></span><a href="{$U_FEED_IMAGE_ONLY}">{'Photos only RSS feed'|@translate}</a></p>
    <p><span class="rssFeed"></span><a href="{$U_FEED}">{'Complete RSS feed (photos, comments)'|@translate}</a></p>
  </div>
</div>

<!-- **GBL** <NOTIFICATION< -->
