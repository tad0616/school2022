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

// FontAwesome fallback
if (isset($GLOBALS['xoTheme']) && is_object($GLOBALS['xoTheme']) && method_exists($GLOBALS['xoTheme'],'addStylesheet')) { $GLOBALS['xoTheme']->addStylesheet('modules/tadtools/css/fontawesome6/css/all.min.css'); }
