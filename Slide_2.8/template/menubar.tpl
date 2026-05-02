<div id="menubar">	
<span id="menu_start">
		<a href="index.php?/categories"></a>
</span>
		
	<div id="menu" >
		<ul id="topnav">	
				{foreach from=$blocks key=id item=block}
					<span id="{$id}" >
					<li class="liSub">
						{if not empty($block->template)}
						{include file=$block->template|@get_extent:$id }
						{else}
						{$block->raw_content}
						{/if}
					</li>
					</span>
				{/foreach}
		</ul>
		


				<div id="search">
					<form action="{$ROOT_URL}qsearch.php" method="get" id="quicksearch">
						<p style="margin:0;padding:0"{*this <p> is for html validation only - does not affect positioning*}>
							<input type="text" name="q" id="qsearchInput"/>
							<input type="submit" value=" " id="submitSearch" />	
						</p>
					</form>
				<script type="text/javascript">var qsearch_prompt="{'Quick search'|@translate|@escape:'javascript'}";</script>
				</div>
			</div>
		</div>

