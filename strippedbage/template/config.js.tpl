{* template for config variables assignation *}
{literal}
<script type="text/javascript">
// configuration options
var options = { {/literal}
{if $BODY_ID=='theCategoryPage'}
	animatedMenu:{if $strippedbage.animatedMenu}true{else}false{/if},
{/if}
{if $BODY_ID=='thePicturePage'}
	animatedTabs:{if $strippedbage.animatedTabs}true{else}false{/if},
	imageAutosize:{if $strippedbage.imageAutosize}true{else}false{/if},
	imageAutosizeTitle:{if $strippedbage.imageAutosizeTitle}true{else}false{/if},
	imageAutosizeMargin:{$strippedbage.imageAutosizeMargin},
	imageAutosizeMinHeight:{$strippedbage.imageAutosizeMinHeight},
	navThumbsFade:{$strippedbage.navThumbsFade},
	marginContainer:{$strippedbage.marginContainer},
	paddingContainer:{$strippedbage.paddingContainer},
	defaultZoomSize:"{$strippedbage.defaultZoomSize}",
	highResClickMode:"{$strippedbage.highResClickMode}",
{/if} 
	replaceActionIcons:{if $strippedbage.replaceActionIcons}true{else}false{/if}
{literal}
}
</script>
{/literal}