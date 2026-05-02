{* template for config variables assignation *}
{literal}
<script type="text/javascript">
// configuration options
var options = { {/literal}
{if $BODY_ID=='theCategoryPage'}
	animatedMenu:{if $strippedwhite.animatedMenu}true{else}false{/if},
{/if}
{if $BODY_ID=='thePicturePage'}
	animatedTabs:{if $strippedwhite.animatedTabs}true{else}false{/if},
	imageAutosize:{if $strippedwhite.imageAutosize}true{else}false{/if},
	imageAutosizeTitle:{if $strippedwhite.imageAutosizeTitle}true{else}false{/if},
	imageAutosizeMargin:{$strippedwhite.imageAutosizeMargin},
	imageAutosizeMinHeight:{$strippedwhite.imageAutosizeMinHeight},
	navThumbsFade:{$strippedwhite.navThumbsFade},
	marginContainer:{$strippedwhite.marginContainer},
	paddingContainer:{$strippedwhite.paddingContainer},
	defaultZoomSize:"{$strippedwhite.defaultZoomSize}",
	highResClickMode:"{$strippedwhite.highResClickMode}",
{/if} 
	replaceActionIcons:{if $strippedwhite.replaceActionIcons}true{else}false{/if}
{literal}
}
</script>
{/literal}