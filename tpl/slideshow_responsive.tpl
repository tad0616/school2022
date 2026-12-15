<{if $slide_kind==''}>
    <{assign var="slide_kind" value="responsive_slide"}>
<{/if}>

<{if $use_slide and $slider_var }>
    <{if $logo_position=="slide" &&  $logo_img}>
        <{if $logo_zindex <= $slide_zindex}>
            <{assign var="logo_zindex" value=($slide_zindex|string_format:"%d")+1}>
        <{/if}>
        <{if $logo_var|default:false}>
            <{assign var="logo_var_val" value=$smarty.get.$logo_var|default:''|regex_replace:"/[^a-zA-Z0-9_-]/":""}>
            <{assign var="mylogofile" value="$xoops_rootpath$logo_path$logo_var_val.$logo_ext"}>
            <{assign var="mytarget" value="$logo_var=$logo_var_val"}>
        <{/if}>
        <div style="position:relative; width:100%;">
            <{if $logo_auto==1 and $logo_var_val|default:''!='' and $smarty.server.REQUEST_URI|strstr:$mytarget!==false and $mylogofile|file_exists}>
                <a href="<{$xoops_url}>/index.php?<{$logo_var|default:''|escape:'url'}>=<{$logo_var_val|escape:'url'}>"><img id="website_logo" src="<{$xoops_url}><{$logo_path|default:''}><{$logo_var_val|escape:'url'}>.<{$logo_ext|default:''|escape:'url'}>" style="max-width: 100%;<{if $logo_position=="slide"}>position: absolute; z-index: <{$logo_zindex|default:''}>; <{$logo_place|default:''}><{else}>position: relative; z-index:<{$logo_zindex|default:''}>;<{/if}>" alt="<{$xoops_sitename|default:''|escape:'html'}>" title="點擊可回首頁" class="img-fluid"></a>
            <{else}>
                <{include file="$xoops_rootpath/modules/tadtools/themes5_tpl/logo.tpl"}>
            <{/if}>
            <{include file="$xoops_rootpath/modules/tadtools/themes_common/slider/`$slide_kind`.tpl"}>
        </div>
    <{else}>
        <{include file="$xoops_rootpath/modules/tadtools/themes_common/slider/`$slide_kind`.tpl"}>
    <{/if}>
<{/if}>