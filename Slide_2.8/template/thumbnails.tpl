{combine_script id='jquery.ajaxmanager' path='themes/default/js/plugins/jquery.ajaxmanager.js' load='footer'}
{combine_script id='thumbnails.loader' path='themes/default/js/thumbnails.loader.js' require='jquery.ajaxmanager' load='footer'}
{strip}

{*define_derivative name='derivative_params' type='small'*}
	{foreach from=$thumbnails item=thumbnail}
	{assign var=derivative value=$pwg->derivative($derivative_params, $thumbnail.src_image)}
		<li>
		<span class="wrap1">
			<span class="wrap2">
			<div class="thumbnailCategory">
				<div class="illustration">
					<a href="{$thumbnail.URL}">
					<img class="thumbnail" {if !$derivative->is_cached()}data-{/if}src="{$derivative->get_url()}" alt="{$thumbnail.TN_ALT}" title="{$thumbnail.TN_TITLE}">
					{if $SHOW_THUMBNAIL_CAPTION }
						<div class=description>
							<span class="thumbLegend">
								<span class="thumbName">{$thumbnail.NAME}</span>
								{if !empty($thumbnail.icon_ts)}
									<img title="{$thumbnail.icon_ts.TITLE}" src="{$ROOT_URL}{$themeconf.icon_dir}/recent.png" alt="(!)">
								{/if}
								{if isset($thumbnail.NB_COMMENTS)}
								<span class="{if 0==$thumbnail.NB_COMMENTS}zero {/if}nb-comments">
								<br>
								{$pwg->l10n_dec('%d comment', '%d comments',$thumbnail.NB_COMMENTS)}
								</span>
								{/if}
								{if isset($thumbnail.NB_HITS)}
								<span class="{if 0==$thumbnail.NB_HITS}zero {/if}nb-hits">
								<br>
								{$pwg->l10n_dec('%d hit', '%d hits',$thumbnail.NB_HITS)}
								</span>
								{/if}
							</span>
						</div>
					{/if}	
					</a>
				</div>
				</div>
			</span>
		</span>
		</li>
	{/foreach}
{/strip}
