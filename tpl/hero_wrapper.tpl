<{* Hero 區：標語與主視覺圖／滑動圖欄位化，hero_enable 為否時完全不輸出 *}>
<{if $hero_enable|default:'0'=='1'}>
<{assign var="hero_layout_val" value=$hero_layout|default:'stack'}>
<{assign var="hero_source_val" value=$hero_img_source|default:'slide'}>
<{assign var="hero_media_mode" value=''}>
<{assign var="hero_img_src" value=''}>
<{if $hero_source_val=='upload' && $hero_img|default:false}>
    <{assign var="hero_media_mode" value='img'}>
    <{assign var="hero_img_src" value=$hero_img}>
<{elseif $hero_source_val=='slide'}>
    <{if $slider_var|default:false}>
        <{assign var="hero_media_mode" value='slider_var'}>
    <{elseif $hero_slide_images_arr|default:false}>
        <{assign var="hero_media_mode" value='slide_images'}>
    <{elseif $hero_slide_img|default:false}>
        <{assign var="hero_media_mode" value='img'}>
        <{assign var="hero_img_src" value="`$xoops_url`/uploads/tad_themes/`$theme_name`/slide/`$hero_slide_img`"}>
    <{/if}>
<{/if}>
<{assign var="hero_show_text" value=0}>
<{if $hero_layout_val!='image' && ($hero_eyebrow|default:false || $hero_title|default:false || $hero_subtitle|default:false)}>
    <{assign var="hero_show_text" value=1}>
<{/if}>
<{assign var="hero_show_img" value=0}>
<{if $hero_layout_val!='text' && $hero_source_val!='none' && $hero_media_mode!=''}>
    <{assign var="hero_show_img" value=1}>
<{/if}>
<{if $hero_show_text || $hero_show_img}>
<{assign var="hero_slide_timeout_val" value=$slide_timeout|default:'5000'|regex_replace:'/[^0-9]/':''}>
<{assign var="hero_slide_nav_val" value='sides'}>
<{if $slide_nav|default:'1'=='0'}>
    <{assign var="hero_slide_nav_val" value='none'}>
<{/if}>
<{capture assign="hero_media_html"}>
    <{if $hero_media_mode=='slider_var' || $hero_media_mode=='slide_images'}>
        <link rel="stylesheet" type="text/css" href="<{$xoops_url|escape:'html'}>/modules/tadtools/tad_slide/tad-slide.css?t=20261126">
        <script type="text/javascript" src="<{$xoops_url|escape:'html'}>/modules/tadtools/tad_slide/tad-slide.js?t=20261126"></script>
        <div id="hero-slider" class="tad-slide hero-slider" data-hero-nav="<{$hero_slide_nav_val|escape:'html'}>" data-hero-timeout="<{$hero_slide_timeout_val|default:'5000'|escape:'html'}>" aria-label="<{$hero_img_alt|default:'圖片輪播'|escape:'html'}>">
            <ul class="tad-slide__list">
                <{if $hero_media_mode=='slider_var'}>
                    <{foreach from=$slider_var item=hslide}>
                        <li class="tad-slide__item">
                            <{if $hslide.slide_url|default:''}>
                                <a href="<{$hslide.slide_url|escape:'html'}>"<{if $hslide.slide_target|default:''|strstr:'_blank'}> target="_blank" rel="noopener noreferrer"<{/if}><{if $hslide.slide_title|default:''}> title="<{$hslide.slide_title|escape:'html'}>"<{/if}>>
                                    <img src="<{$hslide.file_url|escape:'html'}>" alt="<{$hslide.text_description|default:$hero_img_alt|default:''|escape:'html'}>">
                                </a>
                            <{else}>
                                <img src="<{$hslide.file_url|escape:'html'}>" alt="<{$hslide.text_description|default:$hero_img_alt|default:''|escape:'html'}>">
                            <{/if}>
                        </li>
                    <{/foreach}>
                <{else}>
                    <{foreach from=$hero_slide_images_arr item=himg}>
                        <li class="tad-slide__item">
                            <img src="<{$xoops_url|escape:'html'}>/uploads/tad_themes/<{$theme_name|escape:'html'}>/slide/<{$himg|escape:'html'}>" alt="<{$hero_img_alt|default:''|escape:'html'}>">
                        </li>
                    <{/foreach}>
                <{/if}>
            </ul>
        </div>
        <script>
        <{literal}>
        (function () {
            function initHeroSlider() {
                var el = document.getElementById('hero-slider');
                if (!el || el.dataset.tadSlideInit === '1' || typeof window.tadSlide !== 'function') {
                    return;
                }
                el.dataset.tadSlideInit = '1';
                var parsed = parseInt(el.getAttribute('data-hero-timeout') || '5000', 10);
                var timeout = (!isNaN(parsed) && parsed > 0) ? parsed : 5000;
                var navMode = el.getAttribute('data-hero-nav') || 'sides';
                var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                window.tadSlide('#hero-slider', {
                    auto: !reduceMotion,
                    navMode: navMode,
                    effect: 'fade',
                    timeout: timeout,
                    speed: 600
                });
            }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initHeroSlider);
            } else {
                initHeroSlider();
            }
        })();
        <{/literal}>
        </script>
    <{elseif $hero_media_mode=='img' && $hero_img_src!=''}>
        <img class="hero-img img-fluid" src="<{$hero_img_src|escape:'html'}>" alt="<{$hero_img_alt|default:''|escape:'html'}>">
    <{/if}>
<{/capture}>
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
                <{$hero_media_html}>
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
                <{$hero_media_html}>
            <{/if}>
        <{/if}>
    </div>
</section>
<{/if}>
<{/if}>
