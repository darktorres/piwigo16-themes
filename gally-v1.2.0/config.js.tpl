{* template for the js config *}
{literal}
<script type="text/javascript">
// configuration options for interfaces
options = { {/literal}
{if $BODY_ID=='thePicturePage'}
  imageAutoScroll:{if #imageAutoScroll#=='yes'}true{else}false{/if},
  imageCenterMode:"{#imageCenterMode#}",
  imageCenterOffset:{#imageCenterOffset#},
  imageCenterTopMin:{#imageCenterTopMin#},
  imageCenterTopBorder:"{#imageCenterTopBorder#}",
  interfaceAnimated:"{#interfaceAnimated#}",
  interfaceHidden:{if #interfaceHidden#=='yes'}true{else}false{/if},
  interfaceOnImage:"{#interfaceOnImage#}",
  margin_container:{#margin_container#},
  tabsAnimated:{if #tabsAnimated#=='yes'}true{else}false{/if},
  tabsHidden:{#tabsHidden#},
  tabsVisible:{#tabsVisible#},
  tabsPosition:"{#tabsPosition#}",
  metaNumCols:{#metaNumCols#},
  commentRows:{#commentRows#},
  interfaceTimerDelay:{#interfaceTimerDelay#},
{/if} {if $BODY_ID=='theCategoryPage'}
  menuAnimated:"{#menuAnimated#}",
  menuWidth:"{#menuWidth#}",
  menuMaxWidth:"{#menuMaxWidth#}",
  menuMSIEMaxWidth:"{#menuMSIEMaxWidth#}",
{/if}
  animateDelay:{#animateDelay#}
{literal}
}
</script>
{/literal}
