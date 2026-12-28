<?php
use XoopsModules\Tadtools\Tools;
use XoopsModules\Tadtools\Utility;

global $xoopsTpl, $xoopsConfig;

if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}

// 無論開站或關站，只要 preload 尚未載入佈景設定（theme_kind 為空），就由這裡自動補載或重建 *_setup.json
$has_theme_vars = is_object($xoopsTpl) && method_exists($xoopsTpl, 'getTemplateVars') && !empty($xoopsTpl->getTemplateVars('theme_kind'));

if (!$has_theme_vars) {
    $raw_theme_name = !empty($_SESSION['xoopsUserTheme']) ? (string) $_SESSION['xoopsUserTheme'] : (string) ($xoopsConfig['theme_set'] ?? '');
    $theme_name     = preg_replace('/[^a-zA-Z0-9_-]/', '', basename($raw_theme_name));
    $theme_config   = [];

    if ($theme_name !== '') {
        $theme_json_file = XOOPS_VAR_PATH . "/data/{$theme_name}_setup.json";

        if (is_file($theme_json_file)) {
            $raw     = @file_get_contents($theme_json_file);
            $decoded = (is_string($raw) && '' !== $raw) ? json_decode($raw, true) : null;
            if (is_array($decoded) && !empty($decoded)) {
                $theme_config = $decoded;
            }
        }

        if (empty($theme_config)) {
            $imported = Tools::import_theme_json($theme_name);
            if (is_array($imported)) {
                $theme_config = $imported;
            }
        }
    }

    if (is_object($xoopsTpl) && !empty($theme_config)) {
        foreach ($theme_config as $key => $value) {
            $xoopsTpl->assign($key, $value);
        }
    }
}

Utility::get_jquery(true);
if (file_exists(XOOPS_ROOT_PATH . '/class/xoopsform/renderer/XoopsFormRendererBootstrap5.php')) {
    xoops_load('XoopsFormRendererBootstrap5');
    XoopsFormRenderer::getInstance()->set(new XoopsFormRendererBootstrap5());
} else {
    xoops_load('XoopsFormRenderer');
    XoopsFormRenderer::getInstance()->set(new XoopsFormRenderer());
    $xoopsTpl->assign('errorMsg', '<a href="' . XOOPS_URL . '/modules/tad_adm/admin/xoops.php">請安裝 Bootstrap 5 補丁</a>，畫面才會正常。');
}

// menu fallback
if (is_object($xoopsTpl) && method_exists($xoopsTpl,'getTemplateVars') && empty($xoopsTpl->getTemplateVars('menu_var'))) { $k=$theme_config['menu_var_kind'] ?? 'my_menu'; if (class_exists('XoopsModules\Tadtools\Tools')) { $m=\XoopsModules\Tadtools\Tools::get_theme_menu_items(0,$k,true); if (empty($m)==false) { $xoopsTpl->assign('menu_var',$m); $xoopsTpl->assign('my_menu',$m); } } }

// login menu fallback：preload 未載入時，補上登入選單的 OpenID 連結（舊版 tadtools 沒有 get_login_links()）
if (is_object($xoopsTpl) && empty($GLOBALS['xoopsUser']) && !class_exists('TadtoolsCorePreload', false) && in_array((string) $xoopsTpl->getTemplateVars('openid_login'), ['1', '2'], true) && method_exists('XoopsModules\Tadtools\Tools', 'get_login_links')) {
    $xoopsTpl->assign('tlogin', Tools::get_login_links());
}

// FontAwesome fallback
if (isset($GLOBALS['xoTheme']) && is_object($GLOBALS['xoTheme']) && method_exists($GLOBALS['xoTheme'],'addStylesheet')) { $GLOBALS['xoTheme']->addStylesheet('modules/tadtools/css/fontawesome6/css/all.min.css'); }

// user menu fallback
if (is_object($xoopsTpl) && empty($xoopsTpl->getTemplateVars('user_menu_var')) && isset($GLOBALS['xoopsUser']) && is_object($GLOBALS['xoopsUser'])) { $um=[['title'=>defined('_TAD_TF_USER_MSG')?_TAD_TF_USER_MSG:'訊息','url'=>XOOPS_URL.'/viewpmsg.php','icon'=>'fa-envelope','target'=>'_self'],['title'=>defined('_TAD_TF_USER_NOTICE')?_TAD_TF_USER_NOTICE:'通知','url'=>XOOPS_URL.'/notifications.php','icon'=>'fa-bell','target'=>'_self'],['title'=>defined('_TAD_TF_USER_PROFILE')?_TAD_TF_USER_PROFILE:'個人資料','url'=>XOOPS_URL.'/user.php','icon'=>'fa-user','target'=>'_self'],['title'=>defined('_TAD_TF_USER_EXIT')?_TAD_TF_USER_EXIT:'登出','url'=>XOOPS_URL.'/user.php?op=logout','icon'=>'fa-share','target'=>'_self']]; $xoopsTpl->assign('user_menu_var',$um); }

// admin menu fallback
if (is_object($xoopsTpl) && isset($GLOBALS['xoopsUser']) && is_object($GLOBALS['xoopsUser']) && method_exists($GLOBALS['xoopsUser'],'isAdmin') && $GLOBALS['xoopsUser']->isAdmin()) { $xoopsTpl->assign('xoops_isadmin',true); if (empty($xoopsTpl->getTemplateVars('admin_menu_var'))) { $am=[['title'=>'管理首頁','url'=>XOOPS_URL.'/admin.php','icon'=>'fa-lock','target'=>'_blank'],['title'=>'系統設定','url'=>XOOPS_URL.'/modules/system/admin.php?fct=preferences','icon'=>'fa-cog','target'=>'_blank'],['title'=>'佈景管理','url'=>XOOPS_URL.'/modules/tad_themes/admin/main.php','icon'=>'fa-list-alt','target'=>'_blank'],['title'=>'區塊管理','url'=>XOOPS_URL.'/modules/system/admin.php?fct=blocksadmin','icon'=>'fa-cubes','target'=>'_blank'],['title'=>'使用者區塊','url'=>XOOPS_URL.'/modules/system/admin.php?fct=blocksadmin&filter=1&selvis=1','icon'=>'fa-th','target'=>'_blank']];
    // 有安裝並啟用 tad_blocks 時，補上進階區塊管理
    $tad_blocks_module = xoops_getHandler('module')->getByDirname('tad_blocks');
    if (is_object($tad_blocks_module) && $tad_blocks_module->getVar('isactive') == 1) {
        $am[] = ['title' => '進階區塊管理', 'url' => XOOPS_URL . '/modules/tad_blocks/blocks.php', 'icon' => 'fa-cubes', 'target' => '_blank'];
    }
    $xoopsTpl->assign('admin_menu_var',$am); } }
