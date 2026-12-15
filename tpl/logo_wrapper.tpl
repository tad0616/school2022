<{if $logo_position!="slide" && $logo_cols!='' && $logo_enable|default:'1'=='1'}>
    <div id="logo-wrapper">
        <{if $logo_auto|default:false && $logo_var|default:false}>
            <{assign var="logo_var_val" value=$smarty.get.$logo_var|default:''|regex_replace:"/[^a-zA-Z0-9_-]/":""}>
            <{assign var="mylogofile" value="$xoops_rootpath$logo_path$logo_var_val.$logo_ext"}>
            <{assign var="mytarget" value="$logo_var=$logo_var_val"}>
        <{/if}>
        <div id="logo-display" class="container-fluid <{if $logo_align|default:false}>d-flex <{$logo_align|default:''}><{/if}>">
            <div class="row g-0">

            <{if $logo_cols|strstr:":"}>
                <{assign var="logo_col" value=':'|explode:$logo_cols}>
            <{elseif $logo_cols|strstr:"-"}>
                <{assign var="logo_col" value='-'|explode:$logo_cols}>
            <{else}>
                <{assign var="logo_col" value=[12,0]}>
            <{/if}>
            <div class="col-xl-<{if $logo_col.0|default:false}><{$logo_col.0}><{else}>auto<{/if}> text-start">
                <{if $logo_text=='1'}>
                    <h1>
                    <a href="<{$xoops_url}>/index.php<{if $logo_var|default:false && $logo_var_val|default:''!=''}><{'?'|cat:($logo_var|escape:'url')|cat:'='|cat:($logo_var_val|escape:'url')}><{/if}>"><{$xoops_sitename|default:''|escape:'html'}></a>
                    </h1>
                    <div class="mt-1 opacity-75"><{$xoops_slogan|default:''|escape:'html'}></div>
                <{elseif $logo_position=="page"}>
                    <{if $logo_auto==1 and $logo_var_val|default:''!='' and $smarty.server.REQUEST_URI|strstr:$mytarget!==false and $mylogofile|file_exists}>
                        <a href="<{$xoops_url}>/index.php?<{$logo_var|default:''|escape:'url'}>=<{$logo_var_val|escape:'url'}>">
                            <img id="website_logo" src="<{$xoops_url}><{$logo_path|default:''}><{$logo_var_val|escape:'url'}>.<{$logo_ext|default:''|escape:'url'}>" style="<{if $logo_full!='1'}>max-<{/if}>width: 100%;position: relative; z-index:10;" alt="<{$xoops_sitename|default:''|escape:'html'}>" title="點擊可回首頁" class="img-fluid">
                        </a>
                    <{else}>
                        <{include file="$xoops_rootpath/modules/tadtools/themes5_tpl/logo.tpl"}>
                    <{/if}>
                <{/if}>
            </div>
            <{if $logo_col.1}>
                <div class="col-xl-<{if $logo_col.1}><{$logo_col.1}><{else}>auto<{/if}> text-end">

                    <{assign var="item_content" value=$logo_right_zone|default:''}>
                    <{assign var="item_html_content" value=$logo_right_zone_html_content|default:''}>
                    <{assign var="item_fa_content" value=$logo_right_zone_fa_content|default:''}>
                    <{assign var="item_menu_content" value=$logo_right_zone_menu_content|default:''}>
                    <{assign var="item_block" value=$logo_right_zone_block_arr|default:[]}>

                    <{include file="$xoops_rootpath/themes/school2022/tpl/custom_content.tpl"}>
                </div>
            <{/if}>
            </div>
        </div>
    </div>
<{/if}>