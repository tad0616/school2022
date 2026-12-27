<?php
require_once __DIR__ . "/language/{$GLOBALS['xoopsConfig']['language']}/main.php";
$bg_file['repeat'] = [
    'repeat' => _TF_BG_REPEAT_NORMAL,
    'repeat-x' => _TF_BG_REPEAT_X, 'repeat-y' => _TF_BG_REPEAT_Y,
    'no-repeat' => _TF_BG_NO_REPEAT,
];
$bg_file['position'] = [
    'left top' => _TF_BG_POSITION_LT,
    'left center' => _TF_BG_POSITION_LC,
    'left bottom' => _TF_BG_POSITION_LB,
    'right top' => _TF_BG_POSITION_RT,
    'right center' => _TF_BG_POSITION_RC,
    'right bottom' => _TF_BG_POSITION_RB,
    'center top' => _TF_BG_POSITION_CT,
    'center center' => _TF_BG_POSITION_CC,
    'center bottom' => _TF_BG_POSITION_CB,
];
$bg_file['size'] = [
    'auto' => _TF_BG_SIZE_NONE,
    'cover' => _TF_BG_SIZE_COVER,
    'contain' => _TF_BG_SIZE_CONTAIN,
    '100%' => _TF_BG_SIZE_FULL,
];
