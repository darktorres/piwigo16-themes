{* template for the js config *}
{literal}
<script type="text/javascript">
// configuration options for interfaces
var options = { {/literal}
  imageHaveHighRes:{if isset($high)}true{else}false{/if},
{if $BODY_ID=='thePicturePage'}
  imageAutoScroll:{if #imageAutoScroll#=='yes'}true{else}false{/if},
  imageSimulateHighRes:{if #imageSimulateHighRes#=='yes'}true{else}false{/if},
  imageCenterMode:"{#imageCenterMode#}",
  imageCenterOffset:{#imageCenterOffset#},
  imageCenterTopMin:{#imageCenterTopMin#},
  imageCenterTopBorder:"{#imageCenterTopBorder#}",
  imageScrollMinDeadArea:{#imageScrollMinDeadArea#},
  interfaceAnimated:"{#interfaceAnimated#}",
  interfaceCanSwitch:{if #interfaceCanSwitch#=='yes'}true{else}false{/if},
  interfaceHidden:{if #interfaceHidden#=='yes'}true{else}false{/if},
  interfaceOnImage:"{#interfaceOnImage#}",
  marginContainer:{#marginContainer#},
  paddingContainer:{#paddingContainer#},
  tabsAnimated:{if #tabsAnimated#=='yes'}true{else}false{/if},
  tabsHidden:{#tabsHidden#},
  tabsVisible:{#tabsVisible#},
  tabsPosition:"{#tabsPosition#}",
  metaNumCols:{#metaNumCols#},
  commentRows:{#commentRows#},
  interfaceTimerDelay:{#interfaceTimerDelay#},
  defaultZoomSize:"{#defaultZoomSize#}",
  highResClickMode:"{#highResClickMode#}",
{/if} {if $BODY_ID=='theCategoryPage' or isset($MENUBAR)}
  menuAnimated:"{#menuAnimated#}",
  menuWidth:"{#menuWidth#}",
  menuMaxWidth:"{#menuMaxWidth#}",
  menuMSIEMaxWidth:"{#menuMSIEMaxWidth#}",
{/if}
  manageTips:{if #manageTips#=='yes'}true{else}false{/if},
  manageTipsPos:"{#manageTipsPos#}",
  tipsSize:{#tipsSize#},
  animateDelay:{#animateDelay#},
  themePath:"{$themeconf.icon_dir}"
{literal}
};
</script>
{/literal}
