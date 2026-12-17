<{* Hero 區：標語與主視覺圖欄位化，hero_enable 為否時完全不輸出 *}>
<{if $hero_enable|default:'0'=='1'}>
<{assign var="hero_layout_val" value=$hero_layout|default:'stack'}>
<{assign var="hero_source_val" value=$hero_img_source|default:'slide'}>
<{assign var="hero_img_src" value=''}>
<{if $hero_source_val=='upload' && $hero_img|default:false}>
    <{assign var="hero_img_src" value=$hero_img}>
<{elseif $hero_source_val=='slide' && $hero_slide_img|default:false}>
    <{assign var="hero_img_src" value="`$xoops_url`/uploads/tad_themes/`$theme_name`/slide/`$hero_slide_img`"}>
<{/if}>
<{assign var="hero_show_text" value=0}>
<{if $hero_layout_val!='image' && ($hero_eyebrow|default:false || $hero_title|default:false || $hero_subtitle|default:false)}>
    <{assign var="hero_show_text" value=1}>
<{/if}>
<{assign var="hero_show_img" value=0}>
<{if $hero_layout_val!='text' && $hero_source_val!='none' && $hero_img_src!=''}>
    <{assign var="hero_show_img" value=1}>
<{/if}>
<{if $hero_show_text || $hero_show_img}>
<section class="hero-wrapper hero-layout-<{$hero_layout_val|escape:'html'}>"<{if $hero_title|default:false && $hero_show_text}> aria-labelledby="hero-title"<{/if}>>
    <div class="hero-inner">
        <{if $hero_layout_val=='split' && $hero_show_text && $hero_show_img}>
        <div class="row align-items-center">
            <div class="col-md-5">
                <div class="hero-text text-center text-md-start">
                    <{if $hero_eyebrow|default:false}><p class="hero-eyebrow"><{$hero_eyebrow|escape:'html'}></p><{/if}>
                    <{if $hero_title|default:false}><h2 class="hero-title" id="hero-title"><{$hero_title|escape:'html'}></h2><{/if}>
                    <{if $hero_subtitle|default:false}><p class="hero-subtitle"><{$hero_subtitle|escape:'html'}></p><{/if}>
                </div>
            </div>
            <div class="col-md-7">
                <img class="hero-img img-fluid" src="<{$hero_img_src|escape:'html'}>" alt="<{$hero_img_alt|default:''|escape:'html'}>">
            </div>
        </div>
        <{else}>
            <{if $hero_show_text}>
            <div class="hero-text">
                <{if $hero_eyebrow|default:false}><p class="hero-eyebrow"><{$hero_eyebrow|escape:'html'}></p><{/if}>
                <{if $hero_title|default:false}><h2 class="hero-title" id="hero-title"><{$hero_title|escape:'html'}></h2><{/if}>
                <{if $hero_subtitle|default:false}><p class="hero-subtitle"><{$hero_subtitle|escape:'html'}></p><{/if}>
            </div>
            <{/if}>
            <{if $hero_show_img}>
            <img class="hero-img img-fluid" src="<{$hero_img_src|escape:'html'}>" alt="<{$hero_img_alt|default:''|escape:'html'}>">
            <{/if}>
        <{/if}>
    </div>
</section>
<{/if}>
<{/if}>
