<?php
defined('XOOPS_ROOT_PATH') || exit('Restricted access');

/*
 * school2022 JSON Schema 相容墊片
 * 供尚未升級的舊版 tadtools / tad_themes 或外部模組 require config*.php 時，
 * 直接從同目錄下的 *.json 讀取並還原成相同 PHP 變數結構。
 */

if (!function_exists('school2022_load_theme_lang')) {
    function school2022_load_theme_lang(): void
    {
        $lang = (string) ($GLOBALS['xoopsConfig']['language'] ?? 'english');
        if ('' === $lang || '.' === $lang[0] || false !== strpos($lang, '..') || preg_match('/[\/\\\\:*?"<>|\x00-\x1F\x7F]/u', $lang)) {
            $lang = 'english';
        }
        foreach (array_unique([$lang, 'english', 'tchinese_utf8']) as $candidate) {
            $lang_file = __DIR__ . "/language/{$candidate}/main.php";
            if (is_file($lang_file)) {
                require_once $lang_file;

                return;
            }
        }
    }
}

if (!function_exists('school2022_resolve_text')) {
    function school2022_resolve_text($val): string
    {
        if (is_array($val)) {
            $parts = [];
            foreach ($val as $part) {
                $parts[] = school2022_resolve_text($part);
            }

            return implode('', $parts);
        }
        if (is_string($val)) {
            if (preg_match('/^(_TF_|_THEME_|TF_|THEME_|_MA_|_MD_|_MI_|_TAD_)[A-Z0-9_]+$/', $val) && defined($val)) {
                return (string) constant($val);
            }

            return $val;
        }

        return is_scalar($val) ? (string) $val : '';
    }
}

if (!function_exists('school2022_load_config_json')) {
    function school2022_load_config_json(string $json_file): array
    {
        $raw     = is_file($json_file) ? file_get_contents($json_file) : false;
        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        if (!is_array($decoded)) {
            return [
                'theme_change'      => 0,
                'theme_kind'        => 'bootstrap5',
                'theme_kind_arr'    => 'bootstrap5',
                'menu_var_kind'     => 'my_menu',
                'theme_color'       => 'bootstrap5',
                'theme_set_allowed' => 1,
                'config_tabs'       => [],
                'config_enable'     => [],
            ];
        }

        $tabs = [];
        foreach ((array) ($decoded['config_tabs'] ?? []) as $k => $v) {
            $tabs[is_numeric($k) ? (int) $k : $k] = (int) $v;
        }

        $enable = [];
        foreach ((array) ($decoded['config_enable'] ?? []) as $field => $cfg) {
            if (!is_string($field) || !is_array($cfg)) {
                continue;
            }
            $positions = null;
            if (isset($cfg['positions']) && is_array($cfg['positions'])) {
                $positions = $cfg['positions'];
                unset($cfg['positions']);
            }
            $enable[$field] = $cfg;
            if (null !== $positions) {
                foreach ($positions as $pos => $pos_cfg) {
                    if (is_string($pos) && is_array($pos_cfg)) {
                        $enable[$field][$pos] = $pos_cfg;
                    }
                }
            }
        }

        return [
            'theme_change'      => (int) ($decoded['theme_change'] ?? 0),
            'theme_kind'        => (string) ($decoded['theme_kind'] ?? 'bootstrap5'),
            'theme_kind_arr'    => (string) ($decoded['theme_kind_arr'] ?? 'bootstrap5'),
            'menu_var_kind'     => (string) ($decoded['menu_var_kind'] ?? 'my_menu'),
            'theme_color'       => (string) ($decoded['theme_color'] ?? 'bootstrap5'),
            'theme_set_allowed' => (int) ($decoded['theme_set_allowed'] ?? 1),
            'config_tabs'       => $tabs,
            'config_enable'     => $enable,
        ];
    }
}

if (!function_exists('school2022_load_config2_json')) {
    function school2022_load_config2_json(string $json_file): array
    {
        school2022_load_theme_lang();
        $raw     = is_file($json_file) ? file_get_contents($json_file) : false;
        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        if (!is_array($decoded)) {
            return [];
        }
        $fields = isset($decoded['fields']) && is_array($decoded['fields']) ? $decoded['fields'] : $decoded;

        $const_or = static function (string $name, string $fallback): string {
            return defined($name) ? (string) constant($name) : $fallback;
        };
        $bg_options = [
            'repeat'   => [
                'repeat'    => $const_or('_TF_BG_REPEAT_NORMAL', 'repeat'),
                'repeat-x'  => $const_or('_TF_BG_REPEAT_X', 'repeat-x'),
                'repeat-y'  => $const_or('_TF_BG_REPEAT_Y', 'repeat-y'),
                'no-repeat' => $const_or('_TF_BG_NO_REPEAT', 'no-repeat'),
            ],
            'position' => [
                'left top'      => $const_or('_TF_BG_POSITION_LT', 'left top'),
                'left center'   => $const_or('_TF_BG_POSITION_LC', 'left center'),
                'left bottom'   => $const_or('_TF_BG_POSITION_LB', 'left bottom'),
                'right top'     => $const_or('_TF_BG_POSITION_RT', 'right top'),
                'right center'  => $const_or('_TF_BG_POSITION_RC', 'right center'),
                'right bottom'  => $const_or('_TF_BG_POSITION_RB', 'right bottom'),
                'center top'    => $const_or('_TF_BG_POSITION_CT', 'center top'),
                'center center' => $const_or('_TF_BG_POSITION_CC', 'center center'),
                'center bottom' => $const_or('_TF_BG_POSITION_CB', 'center bottom'),
            ],
            'size'     => [
                'auto'    => $const_or('_TF_BG_SIZE_NONE', 'auto'),
                'cover'   => $const_or('_TF_BG_SIZE_COVER', 'cover'),
                'contain' => $const_or('_TF_BG_SIZE_CONTAIN', 'contain'),
                '100%'    => $const_or('_TF_BG_SIZE_FULL', '100%'),
            ],
        ];

        $result = [];
        foreach ($fields as $item) {
            if (!is_array($item) || empty($item['name']) || empty($item['type'])) {
                continue;
            }
            foreach (['text', 'desc', 'default', 'html_content_desc', 'fa_content_desc', 'menu_content_desc'] as $text_key) {
                if (array_key_exists($text_key, $item)) {
                    if ('default' === $text_key && !is_string($item[$text_key])) {
                        continue;
                    }
                    $item[$text_key] = school2022_resolve_text($item[$text_key]);
                }
            }
            $preset = (string) ($item['options_preset'] ?? '');
            unset($item['options_preset']);
            if ('bg_file' === $preset || ('bg_file' === ($item['type'] ?? '') && !isset($item['options']))) {
                $item['options'] = $bg_options;
            } elseif (isset($item['options']) && is_array($item['options'])) {
                $resolved_opts = [];
                foreach ($item['options'] as $opt_key => $opt_val) {
                    $resolved_opts[$opt_key] = is_array($opt_val)
                        ? array_map('school2022_resolve_text', $opt_val)
                        : school2022_resolve_text($opt_val);
                }
                $item['options'] = $resolved_opts;
            }
            if (isset($item['images']) && is_array($item['images'])) {
                $resolved_imgs = [];
                foreach ($item['images'] as $img_key => $img_val) {
                    $resolved_imgs[$img_key] = is_string($img_val) && defined('XOOPS_URL')
                        ? str_replace('{XOOPS_URL}', XOOPS_URL, $img_val)
                        : $img_val;
                }
                $item['images'] = $resolved_imgs;
            }
            $result[] = $item;
        }

        return $result;
    }
}
