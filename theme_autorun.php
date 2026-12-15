<?php
use XoopsModules\Tadtools\Tools;
use XoopsModules\Tadtools\Utility;

global $xoopsTpl, $xoopsConfig;

if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}

if (!empty($xoopsConfig['closesite']) && (int) $xoopsConfig['closesite'] === 1) {
    $raw_theme_name = !empty($_SESSION['xoopsUserTheme']) ? (string) $_SESSION['xoopsUserTheme'] : (string) ($xoopsConfig['theme_set'] ?? '');
    $theme_name     = preg_replace('/[^a-zA-Z0-9_-]/', '', basename($raw_theme_name));
    $theme_config   = [];

    if ($theme_name !== '') {
        $theme_json_file = XOOPS_VAR_PATH . "/data/{$theme_name}_setup.json";

        if (file_exists($theme_json_file)) {
            $decoded = json_decode((string) file_get_contents($theme_json_file), true);
            if (is_array($decoded)) {
                $theme_config = $decoded;
            }
        } else {
            $imported = Tools::import_theme_json($theme_name);
            if (is_array($imported)) {
                $theme_config = $imported;
            }
        }
    }

    if (is_array($theme_config)) {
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
