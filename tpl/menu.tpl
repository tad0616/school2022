<style>
<{foreach from=$line_arr key=i item=line}>
  <{assign var="link" value="|"|explode:$line}>
  ul#head_menu li.head-menu-item-<{$i|default:''}> a:hover ,
  ul#head_menu li.head-menu-item-<{$i|default:''}> a.active {
    <{if $link.2}>background-color: <{$link.2}>;<{/if}>
    <{if $link.3}>color: <{$link.3}>;<{/if}>
  }
<{/foreach}>
</style>
<ul id="head_menu">
<{assign var="current_url" value="`$smarty.server.HTTP_HOST``$smarty.server.REQUEST_URI`"}>
<{foreach from=$line_arr key=i item=line}>
  <{assign var="link" value="|"|explode:$line}>

  <li class="head-menu-item-<{$i|default:''}>">
    <{assign var="link_target" value=$link.4|default:''|trim}>
    <a href="<{$link.1|escape:'html'}>"<{if $link_target}> target="<{$link_target|escape:'html'}>" rel="noopener noreferrer"<{/if}><{if $link.1 && $current_url|strstr:$link.1}> class="active" aria-current="page"<{/if}>><{$link.0|escape:'html'}><{if $link_target=='_blank'}><span class="visually-hidden">（另開新視窗）</span><{/if}></a>
  </li>
<{/foreach}>
</ul>