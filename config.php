<?php
defined('XOOPS_ROOT_PATH') || exit('Restricted access');
require_once __DIR__ . '/config_json_shim.php';

$_school2022_cfg  = school2022_load_config_json(__DIR__ . '/config.json');
$theme_change      = $_school2022_cfg['theme_change'];
$theme_kind        = $_school2022_cfg['theme_kind'];
$theme_kind_arr    = $_school2022_cfg['theme_kind_arr'];
$menu_var_kind     = $_school2022_cfg['menu_var_kind'];
$theme_color       = $_school2022_cfg['theme_color'];
$theme_set_allowed = $_school2022_cfg['theme_set_allowed'];
$config_tabs       = $_school2022_cfg['config_tabs'];
$config_enable     = $_school2022_cfg['config_enable'];
unset($_school2022_cfg);
