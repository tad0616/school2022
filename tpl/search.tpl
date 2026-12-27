<form role="search" action="<{$xoops_url}>/search.php" method="get">
    <div class="input-group input-group-sm">
        <label for="theme-search-query" class="visually-hidden"><{$smarty.const._THEME_SEARCH_TEXT}></label>
        <input class="form-control" type="text" id="theme-search-query" name="query" title="<{$smarty.const._THEME_SEARCH_TEXT}>" placeholder="<{$smarty.const._THEME_SEARCH_TEXT}>" aria-label="<{$smarty.const._THEME_SEARCH_TEXT}>">
        <input type="hidden" name="action" value="results">
        <button class="btn btn-secondary" type="submit" aria-label="<{$smarty.const._THEME_SEARCH_TEXT}>"><i class="fa fa-magnifying-glass" aria-hidden="true"></i><span class="visually-hidden"><{$smarty.const._THEME_SEARCH_TEXT}></span></button>
    </div>
</form>