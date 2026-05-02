<?php
$themeconf = array(
  'template' => 'yoga',
  'template_dir' => 'template/yoga',
  'theme' => 'Lineaments',
  'icon_dir' => PHPWG_ROOT_PATH.'template/yoga/theme/Lineaments/icon',
  'admin_icon_dir' => PHPWG_ROOT_PATH.'template/yoga/theme/Lineaments/icon/admin',
  'mime_icon_dir' => PHPWG_ROOT_PATH.'template/yoga/icon/mimetypes/',
  'local_head' => '<!--[if lt IE 7]>
  <link rel="stylesheet" type="text/css" href="'.PHPWG_ROOT_PATH.'template/yoga/theme/Lineaments/fix-ie5-ie6.css">
<![endif]-->'
);
$lang['Theme: Lineaments'] = '<br />'
                          . '+ Lineaments active theme by P@t (and boulde!) is available in / '
                          . 'Montblanc, le thème actif de P@t (et boulde!), est disponible sur : '
                          . '</li><li>&nbsp;'
                          . '&nbsp; <a href="http://phpwebgallery.net/ext/extension_view.php?eid=133" '
                          . ' onclick="window.open(this.href, \'\');'
                          . 'return false;">PhpWebGallery Extensions Manager</a></li></ul>';

// Set template extenssion to move filter button
add_event_handler('init', 'set_Lineaments_template_extension');
function set_Lineaments_template_extension()
{
  global $template;
  $template->set_extents(array(
    'menubar.tpl' => 'menubar',
    'menubar_categories.tpl' => 'mbCategories'),
  dirname(__FILE__).'/template-extension/');
}
?>
