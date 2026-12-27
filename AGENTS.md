# School 2022（school2022）佈景開發指引

## 概述

- 用途：XOOPS 校園版專用 Bootstrap 5 全自訂自適應佈景，搭配 `tad_themes` 與 `tadtools` 提供線上版面、色系、各區域自訂設定與無障礙 AAA 支援。
- 重要入口與目錄：
  - `theme.ini`：佈景中繼資料與版本宣告。
  - `theme.tpl`：主版型入口，組裝頂部／Logo／導覽列／滑動圖／中間／主內容／頁尾／底部／回頂端區域，並載入 `modules/tadtools/themes_common/` 與 `modules/tadtools/themes5_tpl/` 共用樣板。
  - `theme_autorun.php`：佈景自動執行檔，載入 Tadtools autoloader、jQuery、Bootstrap 5 表單渲染器，以及網站關閉時補讀 `{theme_name}_setup.json`。
  - `config.php`、`bg_config.php`：`tad_themes` 基本設定與背景圖設定。
  - `config2.php` 與 `config2_*.php`（`base`、`bg`、`top`、`logo`、`nav`、`slide`、`middle`、`content`、`footer`、`bottom`）：各區域進階自訂設定，供 `tad_themes` 讀取。
  - `tpl/`：各區域與元件 Smarty 樣板（含 `theme_css.tpl`、`wrapper_css.tpl`、`my_js.tpl`、`navbar.tpl`、`login.tpl`、`search.tpl`、`system_siteclosed.tpl` 等）。
  - `css/`：佈景樣式表（`style.css`、`xoops.css`、`block.css`）。
  - `modules/`：核心模組樣板覆寫（`system/`、`pm/`、`profile/`）。
  - `language/`：`tchinese_utf8/` 與 `english/` 語系檔（`main.php`、`script.js`）。
  - `README`：版本更新紀錄。

## 上層 XOOPS 開發指引

- 網站層共用規範：`../../CLAUDE.md`（相對於本檔）。已在 context 中就不重讀；否則在修改程式／樣板或安排測試前先讀。
- 讀不到時明確回報；與本檔規則衝突時先指出，不自行取捨。

## 開工前讀什麼

| 任務主題 | 先讀文件 |
|---|---|
| 主版面結構、區域排列與共用樣板載入 | `theme.tpl`、`theme_autorun.php` |
| `tad_themes` 基本與進階設定項 | `config.php`、`config2.php`、對應之 `config2_*.php` |
| 各區域畫面、動態 CSS／JS 與無障礙標記 | `tpl/` 內對應 `.tpl`、`css/style.css`、`css/xoops.css` |
| 覆寫系統／訊息／會員模組樣板 | `modules/system/`、`modules/pm/`、`modules/profile/` |
| 語系文字與設定標籤 | `language/tchinese_utf8/main.php`、`language/english/main.php` |
| 近期版本與變更脈絡 | `README`、`theme.ini` |

## 編碼慣例

- Smarty 樣板使用 `<{ ... }>` 定界符，並依賴 `tadtools` 的 `themes_common/` 與 `themes5_tpl/` 共用樣板；修改樣板時保持與 `tad_themes` 變數命名一致，並維持 WCAG 2.1 AAA 無障礙標記及 `config2_*.php` 的 `contrast` 對比色配對。
- `config2*.php` 保留語系常數守衛與 `$theme_config` 陣列結構；新增設定常數須同步補齊 `language/tchinese_utf8/main.php` 與 `language/english/main.php`。
- **無障礙修正 API**：程式中凡有呼叫 `Wcag::amend()` 者，一律改用 `AccessibilityFixer::of()`；新增程式也不得再使用 `Wcag::amend()`。改寫時一併確認 `use` 匯入與命名空間正確，並核對參數與回傳值的用法與原呼叫相符。

## 驗證

- PHP 語法檢查：修改 `theme_autorun.php`、`config*.php` 或 `language/*/main.php` 後，依 `../../CLAUDE.md` 以 PHP 8.3 與 8.5 執行 `php -l`，確認無語法錯誤。
- 前後台實測：在本機 XOOPS（`http://localhost/`）啟用 `school2022`，於 `tad_themes` 儲存設定並檢查前台各區域版面、導覽列、登入／搜尋表單、關站頁與瀏覽器主控台無錯誤。

## 瀏覽網站

需要瀏覽或操作網頁時使用 ego-browser skill。需要登入時記下 TaskSpace ID，呼叫 `handOff()` 後停下（不呼叫 `finish()`），等我回覆「已登入」或「登入完成」再接回同一個 TaskSpace。

## 修補追蹤與交接

若根目錄有 `THEME-CHECK.md`，接手稽核或修補前先讀問題清單與最近一筆紀錄（最新在最上方），再依問題編號核對原始碼及驗證結果。「已修正但未驗證」不等於結案。追蹤檔不是開發指引，也不構成修改授權。
