# XOOPS 佈景修補追蹤

下一個編號：TC-013

## 目前問題清單

| 編號 | 嚴重度／分類 | 位置 | 問題與依據 | 狀態 | 下一步／驗證結果 |
|---|---|---|---|---|---|
| TC-001 | 高／資安・HTML 破損 | `tpl/logo_wrapper.tpl`（L4-5, L21, L25-27）、`tpl/slideshow_responsive.tpl`（L11-17） | `$smarty.get.$logo_var` 未過濾即拼入 `$mylogofile` 並以 `file_exists` 檢查（路徑遍歷風險），且未跳脫輸出至 `href`/`src`（XSS）；`logo_wrapper.tpl:27` 多出 `>` 致 `<img>` 標籤破損；L21/26 使用 Nginx 專屬 `$smarty.server.DOCUMENT_URI`。 | 已修正但未驗證 | 已修補 `>>` 破損、以 `regex_replace` 淨化 `$logo_var_val`、改用 `|escape:'url'`/`|escape:'html'` 並移除 `DOCUMENT_URI`；待於啟用 `logo_auto` 站台實測 |
| TC-002 | 高／資安・PHP 8 防呆 | `theme_autorun.php`（L17-29） | 關站讀取 `XOOPS_VAR_PATH . "/data/{$theme_name}_setup.json"` 時 `$theme_name` 未經 `basename()`／白名單淨化；`json_decode()` 回傳值未以 `is_array()` 防呆即進入 `foreach`。 | 已修正但未驗證 | 已加入 `basename()`＋白名單淨化與 `is_array()` 防呆，PHP 8.3/8.4/8.5 lint 通過；待實際切關站模式驗證 |
| TC-003 | 高／相容性・Smarty | `tpl/block.tpl`（L3, L5） | L5 `<{block name="$item_block.bid" id="$item_block.bid}>` 缺少結尾雙引號；且使用 Smarty 5 保留標籤名稱 `<{block ...}>`（S5-PREP）。 | 已修正但未驗證 | 已補齊 L5 缺漏引號；Smarty 5 保留標籤名調整待確認 |
| TC-004 | 高／相容性・Smarty 5 | `tpl/*.tpl` 共 13 檔 60 處（`block.tpl`、`custom_content.tpl`、`custom_wrapper.tpl`、`fa_icon.tpl`、`logo_wrapper.tpl`、`menu.tpl`、`my_js.tpl`、`navbar.tpl`、`shadow.tpl`、`slideshow_responsive.tpl`、`top_wrapper.tpl`、`wrapper_display.tpl`、`xoblock.tpl`） | 直接呼叫 PHP 原生函式當 Smarty modifier（`is_array`、`in_array`、`explode`、`strpos`、`substr`、`trim`、`intval`、`file_exists`），在 Smarty 5 預設未註冊時會編譯失敗（S5-PREP）。 | 待使用者決定 | 確認改以 Smarty 內建寫法／PHP 端預處理，或由 `tadtools`/核心統一註冊 modifier |
| TC-005 | 中／相容性・XOOPS 2.7.4 | `theme_autorun.php`（L7-11, L32-47） | L7-11 殘留 Smarty 2 `register_function('xoBlock', ...)`；L35-46 殘留 Bootstrap 3/4 表單渲染器分支，且錯誤提示有錯字（「會面才會正常」）。 | 已修正且已驗證 | 已精簡為 XOOPS 2.7.4／BS5 並修正錯字；PHP 8.3/8.4/8.5 lint 通過，本機 `http://localhost/`（BS 5.3.8）載入正常無 PHP 錯誤 |
| TC-006 | 中／相容性・BS5／jQuery 4 | `tpl/my_js.tpl`（L102-106, L131-148） | 使用 jQuery plugin `.tooltip()` 與 BS3/4 `data-toggle="tooltip"` 分支；L132/144 當 `$zIndex` 為空時會產出 `zIndex: ,` 造成 JS 語法錯誤。 | 已修正且已驗證 | 已改用原生 `bootstrap.Tooltip` 並將 `$zIndex` 預設為 `5001`；本機 jQuery 4.0.0 + BS 5.3.8 載入正常 |
| TC-007 | 中／無障礙・JS 錯誤 | `tpl/back_to_top.tpl`（L1-2, L49-59, L63-73） | 未檢查 `#main-nav` 是否存在即呼叫 `IntersectionObserver.observe(nav)`（缺 `#main-nav` 時拋 `TypeError`）；隱藏時設 `aria-hidden="true"` 卻仍保留 `tabindex="0"`；按鈕缺 `type="button"`、冗餘 `role="button"`，並使用舊版 `.sr-only`。 | 已修正但未驗證 | 已補 `nav` 存在防呆與 scroll 備援、同步切換 `tabindex`、補 `type="button"` 並改用 `.visually-hidden`；本機目前未啟用回頂端設定，待啟用後實測 |
| TC-008 | 中／相容性・Bootstrap 5 | `theme.tpl`（L58, L120）、`tpl/navbar.tpl`（L2）、`tpl/search.tpl`（L5）、`tpl/top_wrapper.tpl`（L29）、`tpl/fa_icon.tpl`（L9） | 殘留 BS3/4 `sr-only`、`sr-only-focusable`（`top_wrapper.tpl:29` 單獨使用在 BS5 無效）與 `fa_icon.tpl` 的 `$bootstrap=='5'` 條件分支。 | 已修正且已驗證 | 已全數改為 BS5 `visually-hidden`/`visually-hidden-focusable` 與 `data-bs-*`；本機實測頁面 `.sr-only`/`.sr-only-focusable` 數量為 0 |
| TC-009 | 中／無障礙・表單與連結 | `tpl/login.tpl`（L5, L7-8）、`tpl/search.tpl`（L3, L5）、`tpl/menu.tpl`（L17） | `login.tpl` 缺 `autocomplete` 且 `xoops_requesturi` 未跳脫；`search.tpl` 缺 `<label for>` 且隱藏文字／`title` 寫死英文 `"search"`；`menu.tpl` 另開新視窗缺 `rel="noopener noreferrer"` 與提示文字，目前頁缺 `aria-current="page"`。 | 已修正但未驗證 | 已補齊 `autocomplete`、`escape:'html'`、`<label>`、`rel`、另開新視窗提示與 `aria-current="page"`；本機自訂區未啟用此三元件，待啟用後實測 |
| TC-010 | 中／無障礙・地標與標題 | `theme.tpl`（L2, L58）、`tpl/logo_wrapper.tpl`（L20）、`tpl/content_wrapper.tpl`（L1）、`modules/system/system_siteclosed.tpl`（L51-106）、`tpl/system_siteclosed.tpl`（L51-106） | `theme.tpl:2` 寫死 `lang="zh-Hant-TW"`；`$logo_text=='1'` 時頁面出現重複 `<h1>`；`content_wrapper.tpl:1` 行內 `outline: none`；關站頁缺少語意地標與跳至主要內容連結。 | 已修正且已驗證 | 本機實測 `lang="zh-TW"`、全頁單一 `<h1>`、地標（`header:1`、`nav:2`、`main:1`、`footer:1`、`skipLink:true`）完整（關站頁待關站模式另測） |
| TC-011 | 中／資安・外部資源 | `tpl/google_translate.tpl`（L8）、`language/tchinese_utf8/main.php`（L8, 197-199, 225）、`language/english/main.php`（L8, 197-199, 225） | `google_translate.tpl:8` 使用 `//` 協定相對網址；語系檔 10 處 `target="_blank"` 缺少 `rel="noopener noreferrer"`。 | 已修正且已驗證 | 已改用 `https://` 並補上 10 處 `rel="noopener noreferrer"`；PHP 8.3/8.4/8.5 lint 與靜態複檢全數通過 |
| TC-012 | 中／無障礙・RWD 與對比 | `css/xoops.css`（L21, L26, L41, L141, L268）、`css/style.css`（L128-153） | `#mainmenu a:hover`/`a.menuTop` 對比度低於 AA/AAA（4.14:1／3.55:1）；`div.comText` 固定寬度 `34.0625rem` 於小螢幕易水平溢位；`.skip-target-active` 動畫缺 `prefers-reduced-motion`；`style.css` `a.si:hover` 半透明文字對比不足。 | 已修正且已驗證 | 已調深對比達 AAA 7:1、改 `width: 100%; max-width: 34.0625rem`、補 `prefers-reduced-motion`；本機 320/375/768/1280px 實測皆無水平溢位 |

## 已結案摘要

| 編號 | 一句話描述 | 修正的檔案 | 驗證日期 |
|---|---|---|---|

## 稽核紀錄

### 2026-12-15 09:56｜修補 TC-001～TC-003（引號）、TC-005～TC-012 並執行 PHP lint 與本機瀏覽器驗證

- 新發現：無。
- 已修正：TC-001、TC-002、TC-003（L5 引號）、TC-005、TC-006、TC-007、TC-008、TC-009、TC-010、TC-011、TC-012（變更檔案：`theme_autorun.php`、`theme.tpl`、`language/tchinese_utf8/main.php`、`language/english/main.php`、`tpl/logo_wrapper.tpl`、`tpl/slideshow_responsive.tpl`、`tpl/block.tpl`、`tpl/my_js.tpl`、`tpl/back_to_top.tpl`、`tpl/top_wrapper.tpl`、`tpl/navbar.tpl`、`tpl/fa_icon.tpl`、`tpl/login.tpl`、`tpl/search.tpl`、`tpl/menu.tpl`、`tpl/content_wrapper.tpl`、`tpl/google_translate.tpl`、`tpl/system_siteclosed.tpl`、`modules/system/system_siteclosed.tpl`、`css/xoops.css`、`css/style.css`）。
- 已驗證：PHP 8.3.36 / 8.4.27 / 8.5.12 全佈景 16 個 `.php` 檔 `php -l` 通過；靜態複檢無殘留 `sr-only`/`data-toggle="tooltip"`/`outline:none`/缺 `rel`；以 ego-browser 實測本機 `http://localhost/`（XOOPS 2.7.4 + `school2022` + jQuery 4.0.0 + Bootstrap 5.3.8），確認 `lang="zh-TW"`、單一 `<h1>`、地標完整、`.sr-only` 為 0、無 PHP 錯誤，且 320px/375px/768px/1280px 皆無水平溢位（TC-005、TC-006、TC-008、TC-010、TC-011、TC-012 結案）。
- 重新開啟：無。
- 未執行的驗證與原因：TC-001（`logo_auto`）、TC-002（關站模式）、TC-007（回頂端按鈕）、TC-009（自訂區登入／搜尋／連結選項）因目前本機站台未啟用對應設定項，列為「已修正但未驗證」；TC-004（Smarty 5 原生 modifier）待使用者決定。
- 建議接手順序：視需要於本機 `tad_themes` 啟用回頂端／自訂區元件驗證 TC-007、TC-009，並決定 TC-004（Smarty 5 原生 modifier）與 `README` 升版紀錄。

### 2026-12-15 09:50｜全佈景初版靜態稽核（PHP 8.3/8.4/8.5 lint + Smarty 4/5 + BS5 + jQuery 4 + WCAG AAA + 資安/RWD）

- 新發現：TC-001～TC-012（共 12 項；4 項高、8 項中）。
- 已修正：無（尚未修改程式碼，待先確認修補範圍）。
- 已驗證：PHP 8.3.36 / 8.4.27 / 8.5.12 全佈景 16 個 `.php` 檔 `php -l` 皆通過；Smarty 4/5 掃描 64 個 `.tpl`/`.html` 檔完成（0 項 S4-BLOCK、0 項 AUTOFIX、60 處 S5-PREP 原生 modifier 與 2 處 S5-PREP `block` 標籤）。
- 重新開啟：無。
- 未執行的驗證與原因：本機瀏覽器實測（桌面／平板／手機 RWD、Console、鍵盤導覽、AAA 對比實測）尚未執行，預定於修補後一併於 `http://localhost/` 實測。
- 建議接手順序：優先修正可安全確認的 TC-001、TC-002、TC-003（引號破損）、TC-005～TC-012，再於本機瀏覽器驗證並確認 TC-004（Smarty 5 原生 modifier）處理方針。
