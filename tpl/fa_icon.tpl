<{foreach from=$icon_arr item=icon}>
    <{if $icon!="<br>"}>
        <{assign var="link" value="|"|explode:$icon}>
        <a href="<{$link.0}>"
        <{if $link.3}>target="<{$link.3}>"<{/if}>
        rel="noopener noreferrer"
        class="si<{$link.2}>"
        aria-label="<{$link.4}><{if $link.3}>（另開新視窗）<{/if}>">
        <i class="<{if $link.1|truncate:3:'':true=='fa-'}>fa <{/if}><{$link.1|escape:'html'}>" <{if $link.4}>data-bs-toggle="tooltip" data-bs-title="<{$link.4|escape:'html'}>"<{/if}> aria-hidden="true"></i></a>
    <{/if}>
<{/foreach}>