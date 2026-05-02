{* template for config variables assignation *}
{literal}
<script type="text/javascript">
// configuration options
var options = { {/literal}
{if $BODY_ID=='theCategoryPage'}
	animatedMenu:{if $strippedred.animatedMenu}true{else}false{/if},
{/if}
{if $BODY_ID=='thePicturePage'}
	animatedTabs:{if $strippedred.animatedTabs}true{else}false{/if},
	imageAutosize:{if $strippedred.imageAutosize}true{else}false{/if},
	imageAutosizeTitle:{if $strippedred.imageAutosizeTitle}true{else}false{/if},
	imageAutosizeMargin:{$strippedred.imageAutosizeMargin},
	imageAutosizeMinHeight:{$strippedred.imageAutosizeMinHeight},
	navThumbsFade:{$strippedred.navThumbsFade},
	marginContainer:{$strippedred.marginContainer},
	paddingContainer:{$strippedred.paddingContainer},
	defaultZoomSize:"{$strippedred.defaultZoomSize}",
	highResClickMode:"{$strippedred.highResClickMode}",
{/if} 
	replaceActionIcons:{if $strippedred.replaceActionIcons}true{else}false{/if}
{literal}
}
</script>
{/literal}