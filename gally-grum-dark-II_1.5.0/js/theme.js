/* -----------------------------------------------------------------------------
  GALLY-GRUM-DARK-II
  Template for Piwigo
  ------------------------------------------------------------------------------
  file: js/theme.js
  file release:  1.0.0
  theme release: 1.5.0
  ------------------------------------------------------------------------------
  author: grum at piwigo.org
  << May the Little SpaceFrog be with you >>
  ------------------------------------------------------------------------------
  Specific JS for the theme

  see the release_notes.txt file for more informations
----------------------------------------------------------------------------- */

var gallyGrumDarkII=null;

$(document).ready(
  function()
  {
    gallyGrumDarkII=new GallyGrumDarkII();
  }
);


function GallyGrumDarkII ()
{
  function init()
  {
    // apply specific actions for categories pages
    if($('#theCategoryPage').length>0)
    {
      setCatThumbHeight();
      setTipPosition_Category();
    }
    // apply specific actions for picture pages
    if($('#thePicturePage').length>0)
    {
      setTipPosition_Picture();
    }
    setTipPosition_Menu();
  }

  /**
   * set the same height for all category block
   */
  function setCatThumbHeight()
  {
    var maxH=0;

    $('div ul.thumbnailCategories li div.thumbnailCategory').each(
     function (index)
     {
        height=$(this).height();
        if(height>maxH) maxH=height;
     }
    );

    $('div ul.thumbnailCategories li div.thumbnailCategory').height(maxH);
  }

  function setTipPosition_Category()
  {
    $('#categoryActionsID a.button').addClass('sTipOnLeft');
    $('div ul.thumbnailCategories li div.thumbnailCategory').addClass('sTipOnTop');
  }

  function setTipPosition_Picture()
  {
    $('#imageToolBar div.navButtons a.navButton').addClass('sTipOnLeft').removeClass('sTipOnTop');
    $('#imageToolBar div.randomButtons a.button').addClass('sTipOnRight').removeClass('sTipOnTop');
  }

  function setTipPosition_Menu()
  {
    $('#menubar span').removeClass('sTipOnTop');
    $('#menuTagCloud a').removeClass('sTipOnTop').addClass('sTipOnRight');
  }

  init();
}