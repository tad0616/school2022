<?php
include_once XOOPS_ROOT_PATH . '/modules/tadtools/language/' . $GLOBALS['xoopsConfig']['language'] . '/theme_common.php';
/**Custom settings of Languages **/
define('_TF_SHOW_VAR', 'Show set variable information');
define('_TF_SHOW_VAR_DESC', 'When the scene is developed, all the control variables and settings provided by tad_themes will be displayed');
define('_TF_FONT_FAMILY', 'Main font settings');
define('_TF_FONT_FAMILY_DEFAULT', 'jf-openhuninn, Mamelon, mnyylti, HanWangWeBe, HanWangMingBlack, JasonHandwriting1-Regular, JasonHandwriting2-Regular, JasonHandwriting3-Regular');
define('_TF_FONT_FAMILY_DESC', 'Enter the font name, and wrap the blank part with "". For a complete list of available fonts, please refer to <a href="' . XOOPS_URL . '/modules/tadtools/fonts.php" target="_blank" rel="noopener noreferrer">' . XOOPS_URL . '/modules/tadtools/fonts.php</a>');
define('_TF_LEFT_SPARATE', 'Left area divider');
define('_TF_LEFT_SPARATE_DESC', 'Do you want to add a separator between the left area and the main content');
define('_TF_RIGHT_SPARATE', 'Right area divider');
define('_TF_RIGHT_SPARATE_DESC', 'Is there a dividing line between the right area and the main content');
define('_TF_SPARATE_STYLE', 'The style of the left and right area dividers');
define('_TF_SPARATE_STYLE_DESC', 'The style of the left and right area dividers');
define('_TF_MY_CODE', 'CSS or JS syntax to add to the end of the page');
define('_TF_MY_CODE_DESC', 'Can load CSS or JS by yourself, ex: &lt;link href="https://fonts.googleapis.com/css?family=Noto+Sans+TC|Noto+Serif+TC&display=swap" rel="stylesheet" media="all"&gt;');
define('_TF_OG_FILE', 'Site Thumbnails');
define('_TF_OG_FILE_DESC', 'Thumbnails displayed when sharing URLs on fb or line(width at least 200px)');

define('_TF_LOGO_BG1', 'Background 1 of the logo area');
define('_TF_LOGO_BG1_DESC', 'If "Yes" will add a background 1 to the logo area');
define('_TF_LOGO_BG1_REPEAT', 'logo background 1 repeating method');
define('_TF_LOGO_BG1_REPEAT_DESC', 'Logo background 1 repeating');
define('_TF_LOGO_BG1_POSITION', 'Logo background 1 image location');
define('_TF_LOGO_BG1_POSITION_DESC', 'Logo background 1 image location');
define('_TF_LOGO_BG1_SIZE', 'logo background 1 image size');
define('_TF_LOGO_BG1_SIZE_DESC', 'logo background 1 image size');

define('_TF_LOGO_BG2', 'Background 2 of the logo area');
define('_TF_LOGO_BG2_DESC', 'If "Yes" will add a background 2 to the logo area');
define('_TF_LOGO_BG2_REPEAT', 'logo background 2 repeating method');
define('_TF_LOGO_BG2_REPEAT_DESC', 'Logo background 2 repeating');
define('_TF_LOGO_BG2_POSITION', 'Logo background 2 image location');
define('_TF_LOGO_BG2_POSITION_DESC', 'Logo background 2 image location');
define('_TF_LOGO_BG2_SIZE', 'logo background 2 image size');
define('_TF_LOGO_BG2_SIZE_DESC', 'logo background 2 image size');

define('_TF_SLIDE_TIMEOUT', 'Slide graph display time');
define('_TF_SLIDE_TIMEOUT_DESC', 'Unit is millisecond');
define('_TF_SLIDE_NAV', 'Show left and right arrows');
define('_TF_SLIDE_NAV_DESC', 'If it is "No", the icon that slides left and right will disappear');

define('_TF_DISPLAY_TYPE_NOT_FULL', 'The content is in the middle');
define('_TF_DISPLAY_TYPE_BG_FULL', 'Content is centered, background full version');
define('_TF_DISPLAY_TYPE_ALL_FULL', 'The content is full version');

define('_TF_USE_CONTAINER_WIDTH', 'Overall page display width');
define('_TF_USE_CONTAINER_WIDTH_DESC', 'e.g.: 1430px or 85%');

define('_TF_LOGO_AUTO', 'Do you want to use automatic pairing');
define('_TF_LOGO_AUTO_DESC', '');
define('_TF_LOGO_PATH', 'Illustration placement path');
define('_TF_LOGO_PATH_DESC', '');
define('_TF_LOGO_VAR', 'Automatically pair variable name');
define('_TF_LOGO_VAR_DESC', '');
define('_TF_LOGO_EXT', 'Figure extension name');
define('_TF_LOGO_EXT_DESC', '');
define('_TF_LOGO_ALIGN', 'Location of the logo');
define('_TF_LOGO_ALIGN_DESC', "Only for 'On Page' mode");
define('_TF_LOGO_ALIGN_L', 'Left');
define('_TF_LOGO_ALIGN_C', 'Center');
define('_TF_LOGO_ALIGN_R', 'right');

define('_TF_BG_COLOR', 'background-color');
define('_TF_BG_REPEAT', 'background-repeart');
define('_TF_BG_REPEAT_NORMAL', 'repeart');
define('_TF_BG_REPEAT_X', 'repeart_x');
define('_TF_BG_REPEAT_Y', 'repeart_y');
define('_TF_BG_NO_REPEAT', 'no-repeart');
define('_TF_BG_NO_REPEAT_COVER', 'no-repeart, and use background-size: cover');
define('_TF_BG_NO_REPEAT_CONTAIN', 'no-repeart, and use background-size: contain');
define('_TF_BG_ATTACHMENT', 'background');
define('_TF_BG_ATTACHMENT_SCROLL', 'scroll');
define('_TF_BG_ATTACHMENT_FIXED', 'fixed');
define('_TF_BG_POSITION', 'background-postiton');
define('_TF_BG_POSITION_LT', 'Top Left');
define('_TF_BG_POSITION_LC', 'Center Left');
define('_TF_BG_POSITION_LB', 'Lower Left');
define('_TF_BG_POSITION_RT', 'Top Right');
define('_TF_BG_POSITION_RC', 'center-right');
define('_TF_BG_POSITION_RB', 'Right Bottom');
define('_TF_BG_POSITION_CC', 'center');
define('_TF_BG_POSITION_CT', 'top-center');
define('_TF_BG_POSITION_CB', 'lower center');
define('_TF_BG_BG2', 'background-image 2');
define('_TF_BG_BG2_DESC', 'background-image 2');
define('_TF_BG_BG2_REPEAT', 'background-repeart 2');
define('_TF_BG_BG2_REPEAT_DESC', 'background-repeart 2');
define('_TF_BG_BG2_POSITION', 'background-repeart 2');
define('_TF_BG_BG2_POSITION_DESC', 'background-repeart 2');
define('_TF_BG_BG2_SIZE', 'background-size 2');
define('_TF_BG_BG2_SIZE_DESC', 'background-size 2');
define('_TF_BG_BG3', 'background-image 3');
define('_TF_BG_BG3_DESC', 'background-image 3');
define('_TF_BG_BG3_REPEAT', 'background-repeart 3');
define('_TF_BG_BG3_REPEAT_DESC', 'background-repeart 3');
define('_TF_BG_BG3_POSITION', 'background-repeart 3');
define('_TF_BG_BG3_POSITION_DESC', 'background-repeart 3');
define('_TF_BG_BG3_SIZE', 'background-size 3');
define('_TF_BG_BG3_SIZE_DESC', 'background-size 3');

define('_TF_BG_SIZE_NONE', 'none');
define('_TF_BG_SIZE_COVER', 'cover');
define('_TF_BG_SIZE_CONTAIN', 'contain');
define('_TF_BG_SIZE_FULL', '100%');

define('_TF_NAV_BG_OPACITY', 'Navigation bar area background color transparency');
define('_TF_NAV_BG_OPACITY_DESC', 'Please set a decimal value between 0 (transparent) to 1');
define('_TF_NAV_MARGIN', 'Set the spacing between the top and bottom of the navigation column');
define('_TF_NAV_MARGIN_DESC', 'Set the spacing for top-right-bottom-left, such as "15px", or blank if no spacing is needed');

define('_TF_SLIDE_MT', 'Top distance');
define('_TF_SLIDE_MT_DESC', 'How many pixels (px) above the slide image');
define('_TF_SLIDE_MB', 'Below distance');
define('_TF_SLIDE_MB_DESC', 'How many pixels (px) from below');

define('_TF_NAV_SUB_BG_COLOR', 'navbar submenu background color');
define('_TF_NAV_SUB_BG_COLOR_DESC', 'The background color of the navbar submenu');
define('_TF_NAV_SUB_FONT_COLOR', 'Navigation menu text color');
define('_TF_NAV_SUB_FONT_COLOR_DESC', 'Text color of the navigation menu');
define('_TF_NAV_SUB_Y_PADDING', 'Spacing on the submenu options');
define('_TF_NAV_SUB_Y_PADDING_DESC', 'Distance in pixels (px) between submenu options, recommended value is 12.');

define('_TF_SHADOW', 'Shadow direction');
define('_TF_SHADOW_DESC', 'Shading will appear only if the direction is checked');
define('_TF_PAGE_SHADOW_DESC', '(Only effective when the Display Mode value of all areas is "Content Base Color is Centered" shaded)');
define('_TF_TOP', 'TOP');
define('_TF_RIGHT', 'RIGHT');
define('_TF_BOTTOM', 'DOWN');
define('_TF_LEFT', 'LEFT');

define('_TF_BORDER_RADIUS', 'Border-radius set');
define('_TF_BORDER_RADIUS_DESC', 'Only works if \"' . _TF_DISPLAY_TYPE_NOT_FULL . '\"');

define('_TF_LOGO_FULL', 'Whether the logo will be full automatically');
define('_TF_LOGO_FULL_DESC', 'Set the width of logo to 100% automatically');

define('_TF_NAV_LINE', 'Option Grid Line');
define('_TF_NAV_LINE_DESC', 'Whether to add grid lines to options');

define('_TF_SLIDE_KIND', 'Slide Kit');
define('_TF_SLIDE_KIND_DESC', 'Optional different slide kits');
define('_TF_SLIDE_KIND1', 'Self-adapting slide map (unlimited number, unlimited height)');
define('_TF_SLIDE_KIND2', 'CarouSlide (limited to five images, description required, height 300)');
define('_TF_SLIDE_KIND3', 'templatemo slider');

define('_TF_LOGO_TEXT', 'Whether to use text instead of logo image');
define('_TF_LOGO_TEXT_DESC', 'Whether to use website name instead of logo image');

define('_TF_PADDING_MARGIN', 'Component inside and outside distance setting');
define('_TF_PADDING_MARGIN_DESC', 'Upper and lower is the distance from the upper and lower components (excluding the bg color), while the inner is the distance of the content from the edge of the components (including the bg color)');
define('_TF_PADDING', 'Component inner distance setting');
define('_TF_PADDING_DESC', 'The inner distance is the distance of the content from the edge of the component (including the bottom color)');

define('_TF_DISPLAY_TYPE', 'Display mode of this area');
define('_TF_DISPLAY_TYPE_DESC', 'Mode to present this area');

define('_TF_BG_IMG', 'Background image');
define('_TF_BG_IMG_DESC', 'Background image related setting items');

define('_TF_COLOR', 'Text color');
define('_TF_COLOR_DESC', 'Text color of content');
define('_TF_HEIGHT', 'minimum height');
define('_TF_HEIGHT_DESC', 'Minimum render height when no content');

define('_TF_ZINDEX', 'Upper and lower layer order');
define('_TF_ZINDEX_DESC', 'Set the upper and lower order of this area');
define('_TF_PIN', 'Whether to pin this area');
define('_TF_PIN_DESC', 'If yes, the area will be pinned when it reaches the top (if the preferences have "Pinning of Navigation Columns" set or if the Navigation Column is set to "Locked from Above", then the Navigation Column position will be prioritized for pinning and this value will be ignored)');

define('_TF_BACK_TO_TOP', '"Back to Top" Tool Background Color');
define('_TF_BACK_TO_TOP_DESC', 'An empty value indicates it is not used. If a color is set, a "Back to Top" button will appear in the bottom-right corner.');
define('_TF_BACK_TO_TOP_TXT', '"Back to Top" icon color');
define('_TF_BACK_TO_TOP_TXT_DESC', 'An empty value indicates it is not used. If a color is set, a "Back to Top" button will appear in the bottom-right corner.');

define('_TF_CONTENT_BGCOLOR', 'Content area background color');
define('_TF_CONTENT_BGCOLOR_DESC', 'The center has the base color of the area where the content is placed');

define('_TF_SIDE_BGCOLOR', 'Both sides of the base color');
define('_TF_SIDE_BGCOLOR_DESC', 'Background color of the part without content (both sides)');
define('_TF_STYLE', 'Custom Style Setting');
define('_TF_STYLE_DESC', 'You can use CSS syntax to define your own external view of the region');

define('_TF_TOP_LEFT', 'Top left side');
define('_TF_TOP_CENTER', 'Top center');
define('_TF_TOP_RIGHT', 'Top right side');
define('_TF_MIDDLE_LEFT', 'Middle left');
define('_TF_MIDDLE_CENTER', 'Middle Center');
define('_TF_MIDDLE_RIGHT', 'Middle right side');
define('_TF_BOTTOM_LEFT', 'Bottom center');
define('_TF_BOTTOM_CENTER', 'Bottom right side');
define('_TF_BOTTOM_RIGHT', 'Bottom left side');

define('_TF_SELECT_CONTENT', 'Select the content you want to appear<ol style="list-style-type: decimal;"><li>You can select more than one option, but "Custom Content" and "Link Options" cannot be selected at the same time.</li><li>Block does not need to be enabled</li><li>Advanced block modules can be used to <a href="' . XOOPS_URL . '/modules/tad_blocks/index.php?op=block_form">generate custom content</a></li></ol>');
define('_TF_CONTENT', 'Custom Content');
define('_TF_CONTENT_DESC', 'Customize the content according to the type of selection.');
define('_TF_HTML_CONTENT_DESC', '<ol style="list-style-type: decimal;"><li>Any content can be added, including HTML, CSS, JavaScript, etc.</li><li><a href="https://campus-xoops.tn.edu.tw/modules/tad_book3/page.php?tbsn=18&tbdsn=1979" target="_blank" rel="noopener noreferrer">Click here to get the pre-set content and see the full description.</a></li></ol>');
define('_TF_FA_CONTENT_DESC', '<ol style="list-style-type: decimal;"><li>"Font Awesome icon links" one icon line: "Link|Icons|Shade|New Window|Tips"</li><li><a href="https://campus-xoops.tn.edu.tw/modules/tad_book3/page.php?tbsn=18&tbdsn=1980" target="_blank" rel="noopener noreferrer">Click here to get the pre-set content and see the full description.</a></li></ol>');
define('_TF_MENU_CONTENT_DESC', '<ol style="list-style-type: decimal;"><li>"Link Options" one option line: "Text|Links|Background Color|Text Color|New Window".</li><li><a href="https://campus-xoops.tn.edu.tw/modules/tad_book3/page.php?tbsn=18&tbdsn=1981" target="_blank" rel="noopener noreferrer">Click here to get the pre-set content and see the full description.</a></li></ol>');
define('_TF_NONE', 'None');
defined('_TF_LOGIN') || define('_TF_LOGIN', 'Login Box');
defined('_TF_NAVBAR') || define('_TF_NAVBAR', 'Navbar');
defined('_TF_MENU') || define('_TF_MENU', 'Link options ');
defined('_TF_FA_ICON') || define('_TF_FA_ICON', 'Font Awesome Iconic Links');
defined('_TF_HTML') || define('_TF_HTML', 'Custom Content (please fill in below)');
defined('_TF_BLOCK') || define('_TF_BLOCK', 'Placement of blocks: ');
defined('_TF_GOOGLE_TRANSLATE') || define('_TF_GOOGLE_TRANSLATE', 'Google Translation');
define('_TF_3COLS', 'Set the width of the left-center-right presentation bar');
define('_TF_3COLS_DESC', 'Fill in three numbers, separated by -, no blanks, the sum should be 12, for example: 4-4-4 or 3-6-3');

define('_TF_LOGO_RIGHT', 'Logo right side');
define('_TF_LOGO_RIGHT_DESC', 'Only valid for "Place on page", customizable content');
define('_TF_LOGO_COLS', 'Set the width of the presentation bar around Logo');
define('_TF_LOGO_COLS_DESC', 'Only valid for "Place on page", fill in two numbers separated by -, no blank, the sum should be 12, e.g. 6-6 or 4-8');

define('_TF_TOP_ZONE', 'Top Custom Zone');
define('_TF_LOGO_ZONE', 'Logo Zone');
define('_TF_NAV_ZONE', 'Navigation column zone');
define('_TF_SLIDE_ZONE', 'Slide Zone');
define('_TF_MIDDEL_ZONE', 'Middle Custom Zone');

define('_TF_NAV_NO_MOUSE_OVER', 'Click to show submenu or not');
define('_TF_NAV_NO_MOUSE_OVER_DESC', 'Default is to appear when mouse hover, if yes, you must click to appear');
define('_TF_NAV_MENU_ICON', 'Main Menu Icons');
define('_TF_NAV_MENU_ICON_DESC', '<a href="https://fontawesome.com/v4/icons/" target="_blank" rel="noopener noreferrer">Icons can be found here</a>, e.g., fa-bars, blank means no');
define('_TF_NAV_MENU_MOBILE_THEME', 'Color Scheme for the Navigation Bar');
define('_TF_NAV_MENU_MOBILE_THEME_DESC', 'If the background color is dark, we recommend selecting "Dark"; otherwise, select "Light." This will affect the color of the navigation bar on the mobile version, but will not affect the desktop version.');
define('_TF_NAV_MENU_MOBILE_THEME_DARK', 'Dark');
define('_TF_NAV_MENU_MOBILE_THEME_LIGHT', 'Light');

define('_TF_SLIDE_AUTO', 'Whether to use auto-match');
define('_TF_SLIDE_AUTO_DESC', 'Let the system automatically detect a variable in the URL to switch the slide automatically');
define('_TF_SLIDE_PATH', 'Icon placement path');
define('_TF_SLIDE_PATH_DESC', 'both before and after /, such as: /uploads/slide/');
define('_TF_SLIDE_VAR', 'Auto-match variable name');
define('_TF_SLIDE_VAR_DESC', 'Name of the URL variable to be detected, e.g.: nsn');
define('_TF_SLIDE_EXT', 'the subfile name of the slide map');
define('_TF_SLIDE_EXT_DESC', 'e.g. jpg or png');

define('_TF_ENABLE', 'Whether to use this area');
define('_TF_ENABLE_DESC', 'Select to hide this area');

define('_TF_HERO_ENABLE', 'Use the Hero area');
define('_TF_HERO_ENABLE_DESC', 'When enabled, the Hero slogan and main visual appear between the navbar and the slide area. Disabled by default, so existing layouts are unchanged');
define('_TF_HERO_LAYOUT', 'Hero layout');
define('_TF_HERO_LAYOUT_DESC', 'Stacked centers the slogan above the image; split places the slogan on the left and the image on the right (stacked on small screens)');
define('_TF_HERO_LAYOUT_STACK', 'Centered stack');
define('_TF_HERO_LAYOUT_SPLIT', 'Split left/right');
define('_TF_HERO_LAYOUT_TEXT', 'Slogan only');
define('_TF_HERO_LAYOUT_IMAGE', 'Image only');
define('_TF_HERO_EYEBROW', 'Hero eyebrow');
define('_TF_HERO_EYEBROW_DESC', 'Small text above the main slogan, such as the school name in English. Plain text only, no HTML; leave empty to hide');
define('_TF_HERO_TITLE', 'Hero main slogan');
define('_TF_HERO_TITLE_DESC', 'For example, a school motto. Plain text only, no HTML; leave empty to hide');
define('_TF_HERO_SUBTITLE', 'Hero subtitle');
define('_TF_HERO_SUBTITLE_DESC', 'Small text below the main slogan. Plain text only, no HTML; leave empty to hide');
define('_TF_HERO_TITLE_COLOR', 'Hero slogan color');
define('_TF_HERO_TITLE_COLOR_DESC', 'Color of the main slogan and subtitle. The contrast hint is paired with the Hero background color; AAA (7:1) is recommended');
define('_TF_HERO_ACCENT_COLOR', 'Hero eyebrow and accent color');
define('_TF_HERO_ACCENT_COLOR_DESC', 'Eyebrow color. The contrast hint is paired with the Hero background color; AAA (7:1) is recommended');
define('_TF_HERO_TITLE_SIZE', 'Hero slogan font size');
define('_TF_HERO_TITLE_SIZE_DESC', 'Automatically reduced on small screens so the slogan does not overflow');
define('_TF_HERO_TITLE_FONT', 'Hero slogan font');
define('_TF_HERO_TITLE_FONT_DESC', 'Serif and handwriting styles need Noto Serif TC / Iansui loaded on the site; otherwise a system font is used');
define('_TF_HERO_FONT_SANS', 'Sans-serif');
define('_TF_HERO_FONT_SERIF', 'Serif');
define('_TF_HERO_FONT_HAND', 'Handwriting');
define('_TF_HERO_BG_COLOR', 'Hero background color');
define('_TF_HERO_BG_COLOR_DESC', 'Background color when no background image is used. Use transparent for none, and check slogan contrast against the actual background');
define('_TF_HERO_BG_IMG', 'Hero background illustration');
define('_TF_HERO_BG_IMG_DESC', 'Keep the center of the illustration clear so it does not interfere with the slogan. Only png, jpg, gif and webp are accepted; svg is not');
define('_TF_HERO_IMG_SOURCE', 'Hero image source');
define('_TF_HERO_IMG_SOURCE_DESC', 'Choose "Slide carousel" to display an animated slide carousel in the Hero area. Uploaded images accept png, jpg, gif and webp only; svg is not accepted');
define('_TF_HERO_IMG_NONE', 'None');
define('_TF_HERO_IMG_UPLOAD', 'Uploaded image');
define('_TF_HERO_IMG_SLIDE', 'Slide carousel');
define('_TF_HERO_IMG', 'Hero uploaded image');
define('_TF_HERO_IMG_DESC', 'Used when the image source is set to uploaded image');
define('_TF_HERO_IMG_ALT', 'Hero image alt text');
define('_TF_HERO_IMG_ALT_DESC', 'Describe the image for screen reader users; leave empty only for purely decorative images');
define('_TF_HERO_IMG_ALT_DEFAULT', 'Campus main visual');
define('_TF_HERO_IMG_WIDTH', 'Hero image maximum width');
define('_TF_HERO_IMG_WIDTH_DESC', 'The actual width never exceeds 94% of the viewport width');
define('_TF_HERO_IMG_WIDTH_FULL', 'Full width');
define('_TF_HERO_IMG_RADIUS', 'Hero image corner radius');
define('_TF_HERO_IMG_RADIUS_DESC', '0 means square corners');
define('_TF_HERO_IMG_SHADOW', 'Hero image shadow');
define('_TF_HERO_IMG_SHADOW_DESC', 'Adds a soft shadow to the Hero image');
define('_TF_HERO_PADDING', 'Hero vertical padding');
define('_TF_HERO_PADDING_DESC', 'The middle field is padding; the side fields are top and bottom margins, for example padding "2rem 0px"');
define('_TF_HERO_HIDE_SLIDE', 'Hide the slide area when using a slide image');
define('_TF_HERO_HIDE_SLIDE_DESC', 'When the image source is set to Slide carousel, the slide area below is hidden automatically to avoid duplicating the slider');
