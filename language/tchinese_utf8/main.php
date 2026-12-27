<?php
include_once XOOPS_ROOT_PATH . '/modules/tadtools/language/' . $GLOBALS['xoopsConfig']['language'] . '/theme_common.php';
/**自訂設定之語系**/
define('_TF_SHOW_VAR', '顯示佈景變數資訊');
define('_TF_SHOW_VAR_DESC', '佈景開發時，會顯示所有 tad_themes 提供的控制變數及設定值');
define('_TF_FONT_FAMILY', '主要字型設定');
define('_TF_FONT_FAMILY_DEFAULT', 'Iansui, jf-openhuninn, Mamelon, mnyylti, HanWangWeBe, HanWangMingBlack, JasonHandwriting1-Regular, JasonHandwriting2-Regular, JasonHandwriting3-Regular');
define('_TF_FONT_FAMILY_DESC', '輸入字型名稱，有空白的部份需要用""包起來。完整可用字型請參考：<a href="' . XOOPS_URL . '/modules/tadtools/fonts.php" target="_blank" rel="noopener noreferrer">' . XOOPS_URL . '/modules/tadtools/fonts.php</a>');
define('_TF_LEFT_SPARATE', '左區域分隔線');
define('_TF_LEFT_SPARATE_DESC', '左區域和主內容間是否加上分隔線');
define('_TF_RIGHT_SPARATE', '右區域分隔線');
define('_TF_RIGHT_SPARATE_DESC', '右區域和主內容間是否加上分隔線');
define('_TF_SPARATE_STYLE', '左右區域分隔線的樣式');
define('_TF_SPARATE_STYLE_DESC', '左右區域分隔線的樣式');
define('_TF_MY_CODE', '欲加入頁尾的CSS或JS語法');
define('_TF_MY_CODE_DESC', '可自行載入CSS或JS，例如：&lt;link href="https://fonts.googleapis.com/css?family=Noto+Sans+TC|Noto+Serif+TC&display=swap" rel="stylesheet" media="all"&gt;');
define('_TF_OG_FILE', '網站縮圖');
define('_TF_OG_FILE_DESC', '在fb或line分享網址時，會顯示的縮圖（寬高至少 200px）');

define('_TF_LOGO_BG1', 'logo區域的底圖1');
define('_TF_LOGO_BG1_DESC', '若「是」會在logo區域加上底圖1');
define('_TF_LOGO_BG1_REPEAT', 'logo底圖1重複方式');
define('_TF_LOGO_BG1_REPEAT_DESC', 'logo底圖1重複的方式');
define('_TF_LOGO_BG1_POSITION', 'logo底圖1位置');
define('_TF_LOGO_BG1_POSITION_DESC', 'logo底圖1起始的位置');
define('_TF_LOGO_BG1_SIZE', 'logo底圖1縮放');
define('_TF_LOGO_BG1_SIZE_DESC', 'logo底圖1縮放方式');

define('_TF_LOGO_BG2', 'logo區域的底圖2');
define('_TF_LOGO_BG2_DESC', '若「是」會在logo區域加上底圖2');
define('_TF_LOGO_BG2_REPEAT', 'logo底圖2重複方式');
define('_TF_LOGO_BG2_REPEAT_DESC', 'logo底圖2重複的方式');
define('_TF_LOGO_BG2_POSITION', 'logo底圖2位置');
define('_TF_LOGO_BG2_POSITION_DESC', 'logo底圖2起始的位置');
define('_TF_LOGO_BG2_SIZE', 'logo底圖2縮放');
define('_TF_LOGO_BG2_SIZE_DESC', 'logo底圖2縮放方式');

define('_TF_SLIDE_TIMEOUT', '滑動圖顯示時間');
define('_TF_SLIDE_TIMEOUT_DESC', '單位為毫秒');
define('_TF_SLIDE_NAV', '是否顯示控制項目');
define('_TF_SLIDE_NAV_DESC', '若「否」左右滑動的圖示或控制器會消失');

define('_TF_DISPLAY_TYPE_NOT_FULL', '內容底色皆置中');
define('_TF_DISPLAY_TYPE_BG_FULL', '內容置中，底色滿版');
define('_TF_DISPLAY_TYPE_ALL_FULL', '內容底色皆滿版');

define('_TF_USE_CONTAINER_WIDTH', '整體頁面顯示寬度');
define('_TF_USE_CONTAINER_WIDTH_DESC', '如： 1430px 或 85%');

define('_TF_LOGO_AUTO', '是否使用自動配對');
define('_TF_LOGO_AUTO_DESC', '讓系統自動偵測網址某變數來自動切換 logo');
define('_TF_LOGO_PATH', '圖示放置路徑');
define('_TF_LOGO_PATH_DESC', '前後都要有 /，如：/uploads/logo/');
define('_TF_LOGO_VAR', '自動配對變數名稱');
define('_TF_LOGO_VAR_DESC', '欲偵測的網址變數名稱，如：nsn');
define('_TF_LOGO_EXT', 'logo圖的副檔名');
define('_TF_LOGO_EXT_DESC', '例如 jpg 或 png');
define('_TF_LOGO_ALIGN', 'logo圖的位置');
define('_TF_LOGO_ALIGN_DESC', '僅適用於「置於頁面上」模式');
define('_TF_LOGO_ALIGN_L', '靠左');
define('_TF_LOGO_ALIGN_C', '置中');
define('_TF_LOGO_ALIGN_R', '靠右');

define('_TF_BG_COLOR', '背景顏色');
define('_TF_BG_REPEAT', '背景重複');
define('_TF_BG_REPEAT_NORMAL', '一般重複');
define('_TF_BG_REPEAT_X', '僅橫向重複');
define('_TF_BG_REPEAT_Y', '僅垂直重複');
define('_TF_BG_NO_REPEAT', '不重複');
define('_TF_BG_NO_REPEAT_COVER', '不重複，並放大圖片填滿畫面');
define('_TF_BG_NO_REPEAT_CONTAIN', '不重複，並縮放以呈現完整圖片');
define('_TF_BG_ATTACHMENT', '背景模式');
define('_TF_BG_ATTACHMENT_SCROLL', '隨畫面捲動');
define('_TF_BG_ATTACHMENT_FIXED', '固定不捲動');
define('_TF_BG_POSITION', '背景位置');
define('_TF_BG_POSITION_LT', '左上');
define('_TF_BG_POSITION_LC', '左中');
define('_TF_BG_POSITION_LB', '左下');
define('_TF_BG_POSITION_RT', '右上');
define('_TF_BG_POSITION_RC', '右中');
define('_TF_BG_POSITION_RB', '右下');
define('_TF_BG_POSITION_CC', '正中');
define('_TF_BG_POSITION_CT', '上中');
define('_TF_BG_POSITION_CB', '下中');
define('_TF_BG_BG2', '背景底圖2');
define('_TF_BG_BG2_DESC', '背景加上底圖2');
define('_TF_BG_BG2_REPEAT', '背景底圖2重複方式');
define('_TF_BG_BG2_REPEAT_DESC', '背景底圖2重複的方式');
define('_TF_BG_BG2_POSITION', '背景底圖2位置');
define('_TF_BG_BG2_POSITION_DESC', '背景底圖2起始的位置');
define('_TF_BG_BG2_SIZE', '背景底圖2尺寸');
define('_TF_BG_BG2_SIZE_DESC', '背景底圖2尺寸');
define('_TF_BG_BG3', '背景底圖3');
define('_TF_BG_BG3_DESC', '背景加上底圖3');
define('_TF_BG_BG3_REPEAT', '背景底圖3重複方式');
define('_TF_BG_BG3_REPEAT_DESC', '背景底圖2重複的方式');
define('_TF_BG_BG3_POSITION', '背景底圖3位置');
define('_TF_BG_BG3_POSITION_DESC', '背景底圖3起始的位置');
define('_TF_BG_BG3_SIZE', '背景底圖3尺寸');
define('_TF_BG_BG3_SIZE_DESC', '背景底圖3尺寸');

define('_TF_BG_SIZE_NONE', '無');
define('_TF_BG_SIZE_COVER', '放大圖片填滿畫面');
define('_TF_BG_SIZE_CONTAIN', '縮放以呈現完整圖片');
define('_TF_BG_SIZE_FULL', '滿版');

define('_TF_NAV_BG_OPACITY', '導覽列透明度');
define('_TF_NAV_BG_OPACITY_DESC', '請設定 0（透明）~1（不透明）之間的小數值');
define('_TF_NAV_MARGIN', '導覽列上下間距設定');
define('_TF_NAV_MARGIN_DESC', '可針對上右下左設定間距，如「15px」，不需間距的話空白即可');

define('_TF_SLIDE_MT', '上方距離');
define('_TF_SLIDE_MT_DESC', '滑動圖距離上方多少像素（px）');
define('_TF_SLIDE_MB', '下方距離');
define('_TF_SLIDE_MB_DESC', '下方距離下方多少像素（px）');

define('_TF_NAV_SUB_BG_COLOR', '導覽列子選單底色');
define('_TF_NAV_SUB_BG_COLOR_DESC', '導覽列子選單的背景色');
define('_TF_NAV_SUB_FONT_COLOR', '導覽列子選單文字顏色');
define('_TF_NAV_SUB_FONT_COLOR_DESC', '導覽列子選單的文字顏色');
define('_TF_NAV_SUB_Y_PADDING', '導覽列子選單上下間距');
define('_TF_NAV_SUB_Y_PADDING_DESC', '子選單選項之間的距離像素（px），建議值為 12');

define('_TF_SHADOW', '陰影方向');
define('_TF_SHADOW_DESC', '有勾選的方向才會出現陰影');
define('_TF_PAGE_SHADOW_DESC', '（當所有區域的「顯示模式」值均為「內容底色皆置中」陰影才會生效）');
define('_TF_TOP', '上');
define('_TF_RIGHT', '右');
define('_TF_BOTTOM', '下');
define('_TF_LEFT', '左');

define('_TF_BORDER_RADIUS', '圓角設定');
define('_TF_BORDER_RADIUS_DESC', '可針對四個角設定圓角，如「8px 8px 0px 0px」，僅「' . _TF_DISPLAY_TYPE_NOT_FULL . '」時有作用');

define('_TF_LOGO_FULL', 'logo 是否自動滿版');
define('_TF_LOGO_FULL_DESC', '會將 logo 寬度自動設為 100%');

define('_TF_NAV_LINE', '選項分格線');
define('_TF_NAV_LINE_DESC', '選項是否加上分格線');

define('_TF_SLIDE_KIND', '滑動圖套件');
define('_TF_SLIDE_KIND_DESC', '可選用不同滑動圖套件');
define('_TF_SLIDE_KIND1', '自適應滑動圖（不限數量、不限高度）');
define('_TF_SLIDE_KIND2', 'CarouSlide滑動圖（限五張圖，需有描述，高度 300）');
define('_TF_SLIDE_KIND3', 'templatemo_slider 滑動圖');

define('_TF_LOGO_TEXT', '是否使用文字取代 logo 圖片');
define('_TF_LOGO_TEXT_DESC', '是否使用網站名稱取代 logo 圖');

define('_TF_PADDING_MARGIN', '元件內外距設定');
define('_TF_PADDING_MARGIN_DESC', '上下是指離上下方元件距離（不含底色），內距則是內容離元件邊界的距離（含底色）');
define('_TF_PADDING', '元件內距設定');
define('_TF_PADDING_DESC', '內距則是內容離元件邊界的距離（含底色）');

define('_TF_DISPLAY_TYPE', '本區域顯示模式');
define('_TF_DISPLAY_TYPE_DESC', '以何種方式來呈現本區域（若所有區域都選擇「內容底色皆置中」，則會變成頁面模式，即 logo 也會被包含進主內容區）');

define('_TF_BG_IMG', '背景圖');
define('_TF_BG_IMG_DESC', '背景圖相關設定項目');

define('_TF_COLOR', '文字顏色');
define('_TF_COLOR_DESC', '內容的文字顏色');
define('_TF_HEIGHT', '最低高度');
define('_TF_HEIGHT_DESC', '沒內容時可設定最低呈現高度（空值就是不使用本區域）');

define('_TF_ZINDEX', '上下層順序');
define('_TF_ZINDEX_DESC', '設定此區域的上下層排序');
define('_TF_PIN', '是否釘選此區域');
define('_TF_PIN_DESC', '選是的話，當該區域到頂端時會固定住（若偏好設定有設定「導覽列的釘住」或導覽列設為「上方鎖定」則會找出導覽列位置優先釘選，並忽略此值）');

define('_TF_BACK_TO_TOP', '「回頂端」工具底色');
define('_TF_BACK_TO_TOP_DESC', '空值表示不使用，有設顏色的話，右下角會出現「回頂端」按鈕）');
define('_TF_BACK_TO_TOP_TXT', '「回頂端」符號顏色');
define('_TF_BACK_TO_TOP_TXT_DESC', '空值表示不使用，有設顏色的話，右下角會出現「回頂端」按鈕）');

define('_TF_CONTENT_BGCOLOR', '中間底色');
define('_TF_CONTENT_BGCOLOR_DESC', '中間有放內容的區域之底色（若有底圖，此處請設成透明）');

define('_TF_SIDE_BGCOLOR', '兩側底色');
define('_TF_SIDE_BGCOLOR_DESC', '無內容（兩側）部份的底色');
define('_TF_STYLE', '自訂樣式設定');
define('_TF_STYLE_DESC', '可使用CSS語法自行定義本區域外觀');

define('_TF_TOP_LEFT', '頂部左側');
define('_TF_TOP_CENTER', '頂部中間');
define('_TF_TOP_RIGHT', '頂部右側');
define('_TF_MIDDLE_LEFT', '中間左側');
define('_TF_MIDDLE_CENTER', '中間中間');
define('_TF_MIDDLE_RIGHT', '中間右側');
define('_TF_BOTTOM_LEFT', '底部左側');
define('_TF_BOTTOM_CENTER', '底部中間');
define('_TF_BOTTOM_RIGHT', '底部右側');

define('_TF_SELECT_CONTENT', '選擇欲出現的內容<ol style="list-style-type: decimal;"><li>可多選，但「自訂內容」、「連結選項」、「Font Awesome 圖示連結」不能同時選</li><li>區塊無須啟用</li><li>可用進階區塊模組來<a href="' . XOOPS_URL . '/modules/tad_blocks/index.php?op=block_form">產生自訂內容</a></li></ol>');
define('_TF_CONTENT', '自訂內容');
define('_TF_CONTENT_DESC', '依據選擇的種類設定自訂內容');
define('_TF_HTML_CONTENT_DESC', '<ol style="list-style-type: decimal;"><li>可以加入任何內容，包括 HTML、CSS、JavaScript 等</li><li><a href="https://campus-xoops.tn.edu.tw/modules/tad_book3/page.php?tbsn=18&tbdsn=1979" target="_blank" rel="noopener noreferrer">點此取得預設內容並觀看完整說明</a></li></ol>');
define('_TF_FA_CONTENT_DESC', '<ol style="list-style-type: decimal;"><li>「Font Awesome 圖示連結」一個圖示一行：「連結|圖示|深淺|新視窗|提示文字」</li><li><a href="https://campus-xoops.tn.edu.tw/modules/tad_book3/page.php?tbsn=18&tbdsn=1980" target="_blank" rel="noopener noreferrer">點此取得預設內容並觀看完整說明</a></li></ol>');
define('_TF_MENU_CONTENT_DESC', '<ol style="list-style-type: decimal;"><li>「連結選項」一個選項一行：「文字|連結|背景色|文字色|新視窗」</li><li><a href="https://campus-xoops.tn.edu.tw/modules/tad_book3/page.php?tbsn=18&tbdsn=1981" target="_blank" rel="noopener noreferrer">點此取得預設內容並觀看完整說明</a></li></ol>');
define('_TF_NONE', '無');
defined('_TF_LOGIN') || define('_TF_LOGIN', '登入框');
defined('_TF_NAVBAR') || define('_TF_NAVBAR', '導覽列');
defined('_TF_MENU') || define('_TF_MENU', '連結選項');
defined('_TF_FA_ICON') || define('_TF_FA_ICON', 'Font Awesome 圖示連結');
defined('_TF_HTML') || define('_TF_HTML', '自訂內容');
defined('_TF_BLOCK') || define('_TF_BLOCK', '置入區塊：');
defined('_TF_GOOGLE_TRANSLATE') || define('_TF_GOOGLE_TRANSLATE', '翻譯工具');
define('_TF_3COLS', '設定左中右的呈現欄寬');
define('_TF_3COLS_DESC', '填入三個數字，以-或:隔開，勿有空白，總和需為 12，如：4-4-4 或 3:6:3');

define('_TF_LOGO_RIGHT', 'Logo 右側');
define('_TF_LOGO_RIGHT_DESC', '<ol style="list-style-type: decimal;"><li>僅於「logo圖位置」值為「置於頁面上」時有效，可多選</li><li>「自訂內容」及「連結選項」不可同時勾選</li></ol>');
define('_TF_LOGO_COLS', '設定 Logo 左右的呈現欄寬');
define('_TF_LOGO_COLS_DESC', '僅「置於頁面上」有效，填入兩個數字，以-或:隔開，總和需為 12，如：6-6 或 4:8（空白即關閉整個 logo 區域）');

define('_TF_TOP_ZONE', '頂部自訂區');
define('_TF_LOGO_ZONE', 'Logo區域');
define('_TF_NAV_ZONE', '導覽列區域');
define('_TF_SLIDE_ZONE', '滑動圖區域');
define('_TF_MIDDEL_ZONE', '中間自訂區');

define('_TF_NAV_NO_MOUSE_OVER', '是否點擊才出現子選單');
define('_TF_NAV_NO_MOUSE_OVER_DESC', '預設為滑鼠停留就出現，選是就必須點擊才會出現');
define('_TF_NAV_MENU_ICON', '主選單的圖示');
define('_TF_NAV_MENU_ICON_DESC', '<a href="https://fontawesome.com/v4/icons/" target="_blank" rel="noopener noreferrer">圖示可參考這裡</a>，如：fa-bars，空白表示不需要');
define('_TF_NAV_MENU_MOBILE_THEME', '導覽列使用色系');
define('_TF_NAV_MENU_MOBILE_THEME_DESC', '若底色為深色系，建議選「深色」，反之則選「淺色」；會影響手機版導覽列的顏色，電腦版則不受影響');
define('_TF_NAV_MENU_MOBILE_THEME_DARK', '深色');
define('_TF_NAV_MENU_MOBILE_THEME_LIGHT', '淺色');

define('_TF_SLIDE_AUTO', '是否使用自動配對');
define('_TF_SLIDE_AUTO_DESC', '讓系統自動偵測網址某變數來自動切換 slide');
define('_TF_SLIDE_PATH', '圖示放置路徑');
define('_TF_SLIDE_PATH_DESC', '前後都要有 /，如：/uploads/slide/');
define('_TF_SLIDE_VAR', '自動配對變數名稱');
define('_TF_SLIDE_VAR_DESC', '欲偵測的網址變數名稱，如：nsn');
define('_TF_SLIDE_EXT', 'slide圖的副檔名');
define('_TF_SLIDE_EXT_DESC', '例如 jpg 或 png');

define('_TF_ENABLE', '是否使用此區域');
define('_TF_ENABLE_DESC', '選否將隱藏此區域');

define('_TF_HERO_ENABLE', '是否使用 Hero 區');
define('_TF_HERO_ENABLE_DESC', '選是才會在導覽列與滑動圖片區之間顯示 Hero 標語與主視覺圖；預設為否，不影響既有版面');
define('_TF_HERO_LAYOUT', 'Hero 版型');
define('_TF_HERO_LAYOUT_DESC', '置中堆疊為標語在上、圖片在下；左右分割為標語在左、圖片在右（小螢幕自動堆疊）');
define('_TF_HERO_LAYOUT_STACK', '置中堆疊');
define('_TF_HERO_LAYOUT_SPLIT', '左右分割');
define('_TF_HERO_LAYOUT_TEXT', '純標語');
define('_TF_HERO_LAYOUT_IMAGE', '純圖片');
define('_TF_HERO_EYEBROW', 'Hero 小標');
define('_TF_HERO_EYEBROW_DESC', '主標語上方的小字，如學校英文名稱；純文字，不接受 HTML，留空不顯示');
define('_TF_HERO_TITLE', 'Hero 主標語');
define('_TF_HERO_TITLE_DESC', '如「嚴謹治學，卓越創新」；純文字，不接受 HTML，留空不顯示');
define('_TF_HERO_SUBTITLE', 'Hero 副標語');
define('_TF_HERO_SUBTITLE_DESC', '主標語下方的小字，如「品格 · 學識 · 視野」；純文字，不接受 HTML，留空不顯示');
define('_TF_HERO_TITLE_COLOR', 'Hero 標語顏色');
define('_TF_HERO_TITLE_COLOR_DESC', '主標語與副標語顏色；對比度提示以 Hero 背景色配對，建議符合 AAA（7:1）');
define('_TF_HERO_ACCENT_COLOR', 'Hero 小標與強調色');
define('_TF_HERO_ACCENT_COLOR_DESC', '小標顏色；對比度提示以 Hero 背景色配對，建議符合 AAA（7:1）');
define('_TF_HERO_TITLE_SIZE', 'Hero 主標語字級');
define('_TF_HERO_TITLE_SIZE_DESC', '小螢幕會自動縮小，避免標語溢出');
define('_TF_HERO_TITLE_FONT', 'Hero 標語字型');
define('_TF_HERO_TITLE_FONT_DESC', '襯線與手寫感字型需站台已載入 Noto Serif TC／Iansui，未載入時以系統字型顯示');
define('_TF_HERO_FONT_SANS', '無襯線');
define('_TF_HERO_FONT_SERIF', '襯線');
define('_TF_HERO_FONT_HAND', '手寫感');
define('_TF_HERO_BG_COLOR', 'Hero 背景色');
define('_TF_HERO_BG_COLOR_DESC', '無背景圖時的底色；transparent 為透明，標語對比度請另行確認底色');
define('_TF_HERO_BG_IMG', 'Hero 背景插圖');
define('_TF_HERO_BG_IMG_DESC', '背景插圖中央請留白，避免干擾標語閱讀；僅接受 png、jpg、gif、webp，不接受 svg');
define('_TF_HERO_IMG_SOURCE', 'Hero 中間圖片來源');
define('_TF_HERO_IMG_SOURCE_DESC', '選「滑動圖」會在 Hero 位置載入自動輪播的滑動圖（支援多張圖與連結）；上傳圖片僅接受 png、jpg、gif、webp，不接受 svg');
define('_TF_HERO_IMG_NONE', '無');
define('_TF_HERO_IMG_UPLOAD', '上傳圖片');
define('_TF_HERO_IMG_SLIDE', '滑動圖');
define('_TF_HERO_IMG', 'Hero 上傳圖片');
define('_TF_HERO_IMG_DESC', '圖片來源選「上傳圖片」時使用');
define('_TF_HERO_IMG_ALT', 'Hero 圖片替代文字');
define('_TF_HERO_IMG_ALT_DESC', '請改為描述圖片內容的文字，方便螢幕閱讀器使用者理解；純裝飾圖片可留空');
define('_TF_HERO_IMG_ALT_DEFAULT', '校園主視覺');
define('_TF_HERO_IMG_WIDTH', 'Hero 圖片最大寬度');
define('_TF_HERO_IMG_WIDTH_DESC', '實際寬度不超過畫面寬度的 94%');
define('_TF_HERO_IMG_WIDTH_FULL', '滿版');
define('_TF_HERO_IMG_RADIUS', 'Hero 圖片圓角');
define('_TF_HERO_IMG_RADIUS_DESC', '0 為直角');
define('_TF_HERO_IMG_SHADOW', 'Hero 圖片陰影');
define('_TF_HERO_IMG_SHADOW_DESC', '選是會在中間圖片加上柔和陰影');
define('_TF_HERO_PADDING', 'Hero 上下內距');
define('_TF_HERO_PADDING_DESC', '中間為內距，左右為上、下邊距，如內距填「2rem 0px」');
define('_TF_HERO_HIDE_SLIDE', '使用滑動圖時隱藏滑動圖片區');
define('_TF_HERO_HIDE_SLIDE_DESC', '圖片來源為滑動圖時，自動隱藏下方滑動圖片區，避免滑動圖重複出現');
