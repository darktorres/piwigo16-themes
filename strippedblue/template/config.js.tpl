{* template for config variables assignation *}
{literal}
<script type="text/javascript">
// configuration options
var options = { {/literal}
{if $BODY_ID=='theCategoryPage'}
	animatedMenu:{if $strippedblue.animatedMenu}true{else}false{/if},
{/if}
{if $BODY_ID=='thePicturePage'}
	animatedTabs:{if $strippedblue.animatedTabs}true{else}false{/if},
	imageAutosize:{if $strippedblue.imageAutosize}true{else}false{/if},
	imageAutosizeTitle:{if $strippedblue.imageAutosizeTitle}true{else}false{/if},
	imageAutosizeMargin:{$strippedblue.imageAutosizeMargin},
	imageAutosizeMinHeight:{$strippedblue.imageAutosizeMinHeight},
	navThumbsFade:{$strippedblue.navThumbsFade},
	marginContainer:{$strippedblue.marginContainer},
	paddingContainer:{$strippedblue.paddingContainer},
	defaultZoomSize:"{$strippedblue.defaultZoomSize}",
	highResClickMode:"{$strippedblue.highResClickMode}",
{/if} 
	replaceActionIcons:{if $strippedblue.replaceActionIcons}true{else}false{/if}
{literal}
}
</script>
{/literal}