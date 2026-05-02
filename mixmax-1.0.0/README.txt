
ADD/MODIFY in template-common/default-layout.css :
#content DIV.comment BLOCKQUOTE {
  margin-left: 180px;		/*maximum thumbnail width + ~50px */
}
#content DIV.comment .commentInfo {
	margin-left: 150px;   /*maximum thumbnail width + ~30px */
}


add to your local.lang.php
You can shorten	the auto login string by setting $lang['remember_me'] to 'auto ?'
FR:
$lang['navigate_with_order'] ="Naviguer par catégorie avec un tri:";
$lang['content_from_here'] ="Voir tous les éléments à partir d'ici:";

$lang['mode_created_hint'] = 'En calendrier par date de création';
$lang['mode_flat_hint'] = "D'un seul bloc";
$lang['mode_normal_hint'] = 'En vue normale';
$lang['mode_posted_hint'] = "En calendrier par date d'ajout";
$lang['start_filter_hint'] = 'Seulement les éléments récents';
$lang['stop_filter_hint'] = 'Tous les éléments';
$lang['%.2f (rated %d times, standard deviation = %.2f)'] =
	 '%.2f <span class="techinfo">(%d notes)</span>';
	 
	 
	 
EN:
$lang['navigate_with_order'] ="Navigate by category sorting:";
$lang['content_from_here'] ="Show content from here:";

$lang['mode_created_hint'] = 'In calendar by creation date';
$lang['mode_flat_hint'] = 'Flat view';
$lang['mode_normal_hint'] = 'Standard view';
$lang['mode_posted_hint'] = 'In calendar by posted date';
$lang['start_filter_hint'] = 'Only recent images';
$lang['stop_filter_hint'] = 'All images';
$lang['%.2f (rated %d times, standard deviation = %.2f)'] =
	 '%.2f <span class="techinfo">(%d evaluations)</span>';

