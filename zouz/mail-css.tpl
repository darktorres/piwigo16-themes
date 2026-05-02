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
  color: #802060;
  font-size: 15px;
  height: 18px;
  margin: 0px 0px 0px -5px;
  padding: 5px;
  width: 658px;
}
#nbm_message, #nbm_recent_post {ldelim}
  background: #FFF2FB;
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
  color: #802060;
  border-bottom: 1px dotted #802060;
  text-decoration: none;
}
a:hover {ldelim}
  color: #401030;
  border-bottom: 1px solid #401030;
}
img {ldelim}
  background: #802060;
  border: 3px ridge #FFBFEA;
  margin: 10px 10px 20px 10px;
  padding: 10px;
  vertical-align: top;
}
img:hover {ldelim}
  background: #401030;
  border: 3px ridge #FFBFEA;
  padding: 10px;
}
hr{ldelim}
  color: #802060;
  width: 668px;
}
#nbm_message hr {ldelim}
  width: 658px;
}
