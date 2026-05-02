================================================================================
===          MIXMAX TEMPLATE WITH 3 THEMES: FRESH, MINIMAL, WIPFLEX          ===
================================================================================
=== Made by: MathiasM                                                        ===
=== Release: 1.0.0                                                           ===
=== Date: 2008-02-03                                                         ===
=== Compatibility: 1.7.0, 1.7.1                                              ===
================================================================================

Note: Many quirks with IE6

Put the "mixmax" folder in the "template" folder of your phpwebgallery
installation.
it should look like:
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


To get all the (small) innovation from this template, you must add these entries to your
*.local.lang.php.

I provide the english and french translations.

ENGLISH:
	$lang['navigate_with_order'] ="Browse by category sorting:";
	$lang['content_from_here'] ="Show all content from here:";
	$lang['mode_created_hint'] = 'In calendar view by creation date';
	$lang['mode_flat_hint'] = "In one step";
	$lang['mode_normal_hint'] = 'In standard view';
	$lang['mode_posted_hint'] = "In calendar view by posted date";
	$lang['start_filter_hint'] = 'Only recent items';
	$lang['stop_filter_hint'] = 'All items';
	$lang['%.2f (rated %d times, standard deviation = %.2f)'] = '%.2f <span class="techinfo">(%d notes)</span>'


FRENCH:
	$lang['navigate_with_order'] ="Naviguer par catégorie avec un tri:";
	$lang['content_from_here'] ="Voir tout le contenu à partir d'ici:";
	$lang['mode_created_hint'] = 'En calendrier par date de création';
	$lang['mode_flat_hint'] = "D'un seul bloc";
	$lang['mode_normal_hint'] = 'En vue normale';
	$lang['mode_posted_hint'] = "En calendrier par date d'ajout";
	$lang['start_filter_hint'] = 'Seulement les éléments récents';
	$lang['stop_filter_hint'] = 'Tous les éléments';
	$lang['%.2f (rated %d times, standard deviation = %.2f)'] = '%.2f <span class="techinfo">(%d votes)</span>'


If you enable comments and hits count under thumbnails, i suggest adding this:
	$lang['%d comment'] = '%d comm.';
	$lang['%d comments'] = '%d comm.';
	$lang['%d hit'] = '%d';
	$lang['%d hits'] = '%d';


In picture.php, comment the javascript call to get numbers instead of nice rate
buttons.

If you change the default size of thumbnails, add this to your
template-common/local-layout.css:
.thumb {
	line-height: 153px; /* thumb max height + 3px */
	width: 160px; /* thumb max width + 10px */
}
This is an exemple for 150x120 thumbnails

Enjoy!
If you need support, open a topic on the "extensions" forum

=== Icons:

Most icons come from Mark James' silk icon theme http://www.famfamfam.com/lab/icons/silk/
They are licensed under a  Creative Commons Attribution 2.5 License :
http://creativecommons.org/licenses/by/2.5/
Some are made from combinations of them
Some are from the Tango project http://tango.freedesktop.org/Tango_Icon_Library
They are licensed under a Creative Commons Attribution Share-Alike license:
http://creativecommons.org/licenses/by-sa/2.5/

If you reuse this template, respect the icons licenses.

If you want to have an overview of what have been made, you can have a look at
the MODIFY.txt file.

=== END OF README                                                            ===
