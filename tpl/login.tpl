<{if !$xoops_isuser}>
    <form action="<{$xoops_url}>/user.php" method="post" role="form">
        <div class="input-group input-group-sm">
            <label for="uname" class="input-group-text"><{$smarty.const._TF_USER_S_ID}></label>
            <input type="text" name="uname" id="uname" autocomplete="username" placeholder="<{$smarty.const._TF_USER_ID}>" title="<{$smarty.const._TF_USER_ID}>" class="form-control" aria-label="<{$smarty.const._TF_USER_ID}>">
            <label for="pass" class="input-group-text"><{$smarty.const._TF_USER_S_PASS}></label>
            <input type="password" name="pass" id="pass" autocomplete="current-password" placeholder="<{$smarty.const._TF_USER_PASS}>" title="<{$smarty.const._TF_USER_PASS}>" class="form-control" aria-label="<{$smarty.const._TF_USER_PASS}>">
            <input type="hidden" name="xoops_redirect" value="<{$xoops_requesturi|default:''|escape:'html'}>">
            <input type="hidden" name="rememberme" value="On">
            <input type="hidden" name="op" value="login">
            <input type="hidden" name="xoops_login" value="1">
            <button type="submit" class="btn btn-secondary"><{$smarty.const._TF_USER_ENTER}></button>
        </div>
    </form>
<{/if}>