================================================================================
===          TEMPLATE MIXMAX AVEC 3 THEMES: FRESH, MINIMAL, WIPFLEX          ===
================================================================================
=== Fait par: MathiasM                                                       ===
=== Release: 1.0.0                                                           ===
=== Date: 2008-02-03                                                         ===
=== Compatibilité: 1.7.0, 1.7.1                                              ===
================================================================================

Note: plein d'imperfections sous IE6

Placer le dossier "mixmax" dans le dossier "template" de votre installation de
phpwebgallery.

Ça devrait ressembler à ça:
template
+---mixmax
Š   +---admin
Š   +---icon
Š   Š   +---admin
Š   Š   +---mimetypes
Š   +---mail
Š   Š   +---text
Š   Š       +---html
Š   Š       Š   +---admin
Š   Š       Š   +---images
Š   Š       +---plain
Š   Š           +---admin
Š   +---theme
Š       +---fresh
Š       Š   +---images
Š       +---minimal
Š       +---wipflex


Pour bénéficier des (petits) plus de ce template, vous devz ajoutez ceci à vos
fichiers *.local.lang.php.

Je fournis les versions française et anglaise.

ANGLAIS:
	$lang['navigate_with_order'] ="Browse by category sorting:";
	$lang['content_from_here'] ="Show all content from here:";
	$lang['mode_created_hint'] = 'In calendar view by creation date';
	$lang['mode_flat_hint'] = "In one step";
	$lang['mode_normal_hint'] = 'In standard view';
	$lang['mode_posted_hint'] = "In calendar view by posted date";
	$lang['start_filter_hint'] = 'Only recent items';
	$lang['stop_filter_hint'] = 'All items';
	$lang['%.2f (rated %d times, standard deviation = %.2f)'] = '%.2f <span class="techinfo">(%d notes)</span>'


FRANCAIS:
	$lang['navigate_with_order'] ="Naviguer par catégorie avec un tri:";
	$lang['content_from_here'] ="Voir tout le contenu à partir d'ici:";
	$lang['mode_created_hint'] = 'En calendrier par date de création';
	$lang['mode_flat_hint'] = "D'un seul bloc";
	$lang['mode_normal_hint'] = 'En vue normale';
	$lang['mode_posted_hint'] = "En calendrier par date d'ajout";
	$lang['start_filter_hint'] = 'Seulement les éléments récents';
	$lang['stop_filter_hint'] = 'Tous les éléments';
	$lang['%.2f (rated %d times, standard deviation = %.2f)'] = '%.2f <span class="techinfo">(%d votes)</span>'


Si vous activez l'affichage des compteurs de commentaires et de vues sous les
vignettes, je suggère d'ajouter ça:
	$lang['%d comment'] = '%d comm.';
	$lang['%d comments'] = '%d comm.';
	$lang['%d hit'] = '%d';
	$lang['%d hits'] = '%d';


Dans picture.php, commenter le javascript pour avoir les numéros à la place des
jolis images de notation.

Si vous modifiez la taille par défaut de vos vignettes, ajoutez ceci à votre
template-common/local-layout.css:
.thumb {
	line-height: 153px; /* thumb max height + 3px */
	width: 160px; /* thumb max width + 10px */
}
Ceci est un exemple pour des vignettes de 150x120.

Profitez-en!
Pour du support, ouvrez un sujet sur le forum extensions

=== Icones:

La plupart des icones viennent du theme silk de Mark James http://www.famfamfam.com/lab/icons/silk/
Elles sont disponibles sous la licence Creative Commons Attribution 2.5:
http://creativecommons.org/licenses/by/2.5/
Certaines sont une combinaison de celles-ci.
D'autres viennent du projet Tango http://tango.freedesktop.org/Tango_Icon_Library
Elles sont disponibles sous la licence Creative Commons Attribution Share-Alike:
http://creativecommons.org/licenses/by-sa/2.5/

Si vous réutilisez ce template, merci de respecter les licences des icônes.

Pour avoir un aperçu de ce qui a été fait, vous pouvez jeter un coup d'oeil au
fichier MODIFY.txt

=== FIN DU README                                                            ===
