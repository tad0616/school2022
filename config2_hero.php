<?php
require XOOPS_ROOT_PATH . '/themes/school2022/bg_config.php';
$i = 0;

//是否使用 Hero 區（預設停用，既有站台升級後版面不變）
$i++;
$theme_config[$i]['name']    = "hero_enable";
$theme_config[$i]['text']    = TF_HERO_ENABLE;
$theme_config[$i]['desc']    = TF_HERO_ENABLE_DESC;
$theme_config[$i]['type']    = "yesno";
$theme_config[$i]['default'] = "0";

//版型
$i++;
$theme_config[$i]['name']    = "hero_layout";
$theme_config[$i]['text']    = TF_HERO_LAYOUT;
$theme_config[$i]['desc']    = TF_HERO_LAYOUT_DESC;
$theme_config[$i]['type']    = "radio";
$theme_config[$i]['options'] = ['stack' => TF_HERO_LAYOUT_STACK, 'split' => TF_HERO_LAYOUT_SPLIT, 'text' => TF_HERO_LAYOUT_TEXT, 'image' => TF_HERO_LAYOUT_IMAGE];
$theme_config[$i]['default'] = "stack";

//小標
$i++;
$theme_config[$i]['name']    = "hero_eyebrow";
$theme_config[$i]['text']    = TF_HERO_EYEBROW;
$theme_config[$i]['desc']    = TF_HERO_EYEBROW_DESC;
$theme_config[$i]['type']    = "text";
$theme_config[$i]['default'] = "";

//主標語
$i++;
$theme_config[$i]['name']    = "hero_title";
$theme_config[$i]['text']    = TF_HERO_TITLE;
$theme_config[$i]['desc']    = TF_HERO_TITLE_DESC;
$theme_config[$i]['type']    = "text";
$theme_config[$i]['default'] = "";

//副標語
$i++;
$theme_config[$i]['name']    = "hero_subtitle";
$theme_config[$i]['text']    = TF_HERO_SUBTITLE;
$theme_config[$i]['desc']    = TF_HERO_SUBTITLE_DESC;
$theme_config[$i]['type']    = "text";
$theme_config[$i]['default'] = "";

//標語顏色（對比度配對 Hero 背景色）
$i++;
$theme_config[$i]['name']     = "hero_title_color";
$theme_config[$i]['text']     = TF_HERO_TITLE_COLOR;
$theme_config[$i]['desc']     = TF_HERO_TITLE_COLOR_DESC;
$theme_config[$i]['type']     = "color";
$theme_config[$i]['contrast'] = "hero_bg_color";
$theme_config[$i]['default']  = "#1f2937";

//小標與強調色（對比度配對 Hero 背景色）
$i++;
$theme_config[$i]['name']     = "hero_accent_color";
$theme_config[$i]['text']     = TF_HERO_ACCENT_COLOR;
$theme_config[$i]['desc']     = TF_HERO_ACCENT_COLOR_DESC;
$theme_config[$i]['type']     = "color";
$theme_config[$i]['contrast'] = "hero_bg_color";
$theme_config[$i]['default']  = "#991b1b";

//主標語字級
$i++;
$theme_config[$i]['name']    = "hero_title_size";
$theme_config[$i]['text']    = TF_HERO_TITLE_SIZE;
$theme_config[$i]['desc']    = TF_HERO_TITLE_SIZE_DESC;
$theme_config[$i]['type']    = "select";
$theme_config[$i]['options'] = ['2.2rem' => '2.2rem', '2.7rem' => '2.7rem', '3.2rem' => '3.2rem'];
$theme_config[$i]['default'] = "2.7rem";

//標語字型
$i++;
$theme_config[$i]['name']    = "hero_title_font";
$theme_config[$i]['text']    = TF_HERO_TITLE_FONT;
$theme_config[$i]['desc']    = TF_HERO_TITLE_FONT_DESC;
$theme_config[$i]['type']    = "radio";
$theme_config[$i]['options'] = ['sans' => TF_HERO_FONT_SANS, 'serif' => TF_HERO_FONT_SERIF, 'hand' => TF_HERO_FONT_HAND];
$theme_config[$i]['default'] = "sans";

//背景色
$i++;
$theme_config[$i]['name']     = "hero_bg_color";
$theme_config[$i]['text']     = TF_HERO_BG_COLOR;
$theme_config[$i]['desc']     = TF_HERO_BG_COLOR_DESC;
$theme_config[$i]['type']     = "color";
$theme_config[$i]['contrast'] = "";
$theme_config[$i]['default']  = "transparent";

//背景插圖
$i++;
$theme_config[$i]['name']     = "hero_bg_img";
$theme_config[$i]['text']     = TF_HERO_BG_IMG;
$theme_config[$i]['desc']     = TF_HERO_BG_IMG_DESC;
$theme_config[$i]['type']     = "bg_file";
$theme_config[$i]['default']  = "";
$theme_config[$i]['options']  = $bg_file;
$theme_config[$i]['repeat']   = "no-repeat";
$theme_config[$i]['position'] = "center center";
$theme_config[$i]['size']     = "cover";

//中間圖片來源（slider 輪播為第二階段）
$i++;
$theme_config[$i]['name']    = "hero_img_source";
$theme_config[$i]['text']    = TF_HERO_IMG_SOURCE;
$theme_config[$i]['desc']    = TF_HERO_IMG_SOURCE_DESC;
$theme_config[$i]['type']    = "radio";
$theme_config[$i]['options'] = ['none' => TF_HERO_IMG_NONE, 'upload' => TF_HERO_IMG_UPLOAD, 'slide' => TF_HERO_IMG_SLIDE];
$theme_config[$i]['default'] = "slide";

//上傳的中間圖片
$i++;
$theme_config[$i]['name']    = "hero_img";
$theme_config[$i]['text']    = TF_HERO_IMG;
$theme_config[$i]['desc']    = TF_HERO_IMG_DESC;
$theme_config[$i]['type']    = "file";
$theme_config[$i]['default'] = "";

//中間圖片替代文字
$i++;
$theme_config[$i]['name']    = "hero_img_alt";
$theme_config[$i]['text']    = TF_HERO_IMG_ALT;
$theme_config[$i]['desc']    = TF_HERO_IMG_ALT_DESC;
$theme_config[$i]['type']    = "text";
$theme_config[$i]['default'] = TF_HERO_IMG_ALT_DEFAULT;

//中間圖片最大寬度
$i++;
$theme_config[$i]['name']    = "hero_img_width";
$theme_config[$i]['text']    = TF_HERO_IMG_WIDTH;
$theme_config[$i]['desc']    = TF_HERO_IMG_WIDTH_DESC;
$theme_config[$i]['type']    = "select";
$theme_config[$i]['options'] = ['900px' => '900px', '1150px' => '1150px', '100%' => TF_HERO_IMG_WIDTH_FULL];
$theme_config[$i]['default'] = "1150px";

//中間圖片圓角
$i++;
$theme_config[$i]['name']    = "hero_img_radius";
$theme_config[$i]['text']    = TF_HERO_IMG_RADIUS;
$theme_config[$i]['desc']    = TF_HERO_IMG_RADIUS_DESC;
$theme_config[$i]['type']    = "select";
$theme_config[$i]['options'] = ['0px' => '0px', '8px' => '8px', '16px' => '16px', '24px' => '24px'];
$theme_config[$i]['default'] = "16px";

//中間圖片陰影
$i++;
$theme_config[$i]['name']    = "hero_img_shadow";
$theme_config[$i]['text']    = TF_HERO_IMG_SHADOW;
$theme_config[$i]['desc']    = TF_HERO_IMG_SHADOW_DESC;
$theme_config[$i]['type']    = "yesno";
$theme_config[$i]['default'] = "1";

//上下內距
$i++;
$theme_config[$i]['name']    = "hero_padding";
$theme_config[$i]['text']    = TF_HERO_PADDING;
$theme_config[$i]['desc']    = TF_HERO_PADDING_DESC;
$theme_config[$i]['type']    = "padding_margin";
$theme_config[$i]['default'] = "2rem 0px";
$theme_config[$i]['mt']      = "0px";
$theme_config[$i]['mb']      = "0px";

//使用滑動圖時自動隱藏滑動圖片區
$i++;
$theme_config[$i]['name']    = "hero_hide_slide";
$theme_config[$i]['text']    = TF_HERO_HIDE_SLIDE;
$theme_config[$i]['desc']    = TF_HERO_HIDE_SLIDE_DESC;
$theme_config[$i]['type']    = "yesno";
$theme_config[$i]['default'] = "1";
