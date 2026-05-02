{* $Id: mail-css.tpl 2285 2008-04-26 03:30:00Z rvelices $ *}
/* Theme gpa mail css */

/* colors used : */
/*  blue   pink  */
/* 203080 802060 */
/* 102040 401030 */
/* D0DDFF FFE0EE */
/* BFCAFF FFBFEA */
/* F2F4FF FFF2FB */

body {ldelim}
  color: #000000;
}
#the_page {ldelim}
  background: url({$ROOT_URL}template/{$themeconf.template}/mail/text/html/images/mailbody-bg.png) repeat-y scroll left top;
}
#content {ldelim}
  background: transparent url({$ROOT_URL}template/{$themeconf.template}/mail/text/html/images/header-bg.png) no-repeat scroll left top;
  padding: 72px 10px 0px 38px;
  width:668px;
}
#copyright {ldelim}
  background: transparent url({$ROOT_URL}template/{$themeconf.template}/mail/text/html/images/footer-bg.png) no-repeat scroll left bottom;
  padding: 30px 10px 32px 38px;
}
h2 {ldelim}
  background-image: url({$ROOT_URL}template/{$themeconf.template}/theme/{$themeconf.theme}/images/tableh1_bg.png);
  border-top: 1px solid #000000;
  border-bottom: 1px solid #000000;
  color: #203080;
  font-size: 15px;
  height: 18px;
  margin: 0px 0px 0px -5px;
  padding: 5px;
  width: 658px;
}
#nbm_message, #nbm_recent_post {ldelim}
  background: #F2F4FF;
  border: 1px solid #000000;
  border-top: none; 
  margin: 0px 0px 0px 0px;
  padding: 0px 5px 0px 5px;
  width: 658px;
}
#nbm_recent_post {ldelim}
  margin-top: 20px;
}
#nbm_message ul, #nbm_recent_post ul {ldelim}
  padding: 0px 5px 5px 20px;
  margin: 0px;
}
#nbm_recent_post > ul {ldelim}
  margin: 10px 0px 5px 0px;
}
#nbm_recent_post ul > a {ldelim}
  border-bottom: none;
}
p {ldelim}
  margin-bottom: 10px;
}
a {ldelim}
  color: #203080;
  border-bottom: 1px dotted #203080;
  text-decoration: none;
}
a:hover {ldelim}
  color: #102040;
  border-bottom: 1px solid #102040;
}
img {ldelim}
  background: #203080;
  border: 3px ridge #BFCAFF;
  margin: 10px 10px 20px 10px;
  padding: 10px;
  vertical-align: top;
}
img:hover {ldelim}
  background: #102040;
  border: 3px ridge #BFCAFF;
  padding: 10px;
}
hr{ldelim}
  color: #203080;
  width: 668px;
}
#nbm_message hr {ldelim}
  width: 658px;
}
