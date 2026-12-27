<{* Hero 區動態樣式（hero_enable 為否時不輸出） *}>
<{if $hero_enable|default:'0'=='1'}>
<{assign var="hero_padding_css" value=$hero_padding|default:'2rem 0px'|regex_replace:'/[^0-9a-zA-Z%.\s-]/':''}>
<{assign var="hero_mt_css" value=$hero_padding_mt|default:'0px'|regex_replace:'/[^0-9a-zA-Z%.\s-]/':''}>
<{assign var="hero_mb_css" value=$hero_padding_mb|default:'0px'|regex_replace:'/[^0-9a-zA-Z%.\s-]/':''}>
<{assign var="hero_bg_repeat_css" value=$hero_bg_img_repeat|default:'no-repeat'|regex_replace:'/[^a-z-]/':''}>
<{assign var="hero_bg_position_css" value=$hero_bg_img_position|default:'center center'|regex_replace:'/[^a-z\s%0-9.]/':''}>
<{assign var="hero_bg_size_css" value=$hero_bg_img_size|default:'cover'|regex_replace:'/[^a-z0-9%\s.]/':''}>
.hero-wrapper{
    background-color:<{$hero_bg_color|default:'transparent'|escape:'html'}>;
    <{if $hero_bg_img|default:false}>background-image:url('<{$hero_bg_img|escape:'html'}>');background-repeat:<{$hero_bg_repeat_css}>;background-position:<{$hero_bg_position_css}>;background-size:<{$hero_bg_size_css}>;<{/if}>
    padding:<{$hero_padding_css}>;
    margin-top:<{$hero_mt_css}>;
    margin-bottom:<{$hero_mb_css}>;
}
.hero-inner{max-width:1200px;margin:0 auto;padding:0 1rem;}
.hero-eyebrow{color:<{$hero_accent_color|default:'#991b1b'|escape:'html'}>;letter-spacing:.35em;font-weight:700;font-size:.95rem;margin-bottom:.75rem;}
.hero-title{color:<{$hero_title_color|default:'#1f2937'|escape:'html'}>;font-size:<{if $hero_title_size|default:'2.7rem'=='2.2rem'}>2.2rem<{elseif $hero_title_size|default:'2.7rem'=='3.2rem'}>3.2rem<{else}>2.7rem<{/if}>;line-height:1.35;font-weight:700;margin-bottom:.75rem;<{if $hero_title_font|default:'sans'=='serif'}>font-family:"Noto Serif TC","PMingLiU",serif;<{elseif $hero_title_font|default:'sans'=='hand'}>font-family:Iansui,"Noto Sans TC",sans-serif;<{else}>font-family:"Noto Sans TC","Microsoft JhengHei",sans-serif;<{/if}>}
.hero-subtitle{color:<{$hero_title_color|default:'#1f2937'|escape:'html'}>;font-size:1.15rem;letter-spacing:.12em;margin-bottom:0;}
.hero-img,.hero-slider{display:block;margin:0 auto;<{if $hero_img_width|default:'1150px'=='900px'}>width:min(900px,94%);<{elseif $hero_img_width|default:'1150px'=='100%'}>width:100%;max-width:100%;<{else}>width:min(1150px,94%);<{/if}>border-radius:<{if $hero_img_radius|default:'16px'=='0px'}>0<{elseif $hero_img_radius|default:'16px'=='8px'}>8px<{elseif $hero_img_radius|default:'16px'=='24px'}>24px<{else}>16px<{/if}>;<{if $hero_img_shadow|default:'1'=='1'}>box-shadow:0 12px 32px rgba(15,23,42,.22);<{/if}>}
.hero-img{height:auto;}
.hero-slider{overflow:hidden;}
.hero-slider .tad-slide__item img{width:100%;height:auto;display:block;}
.hero-layout-split .hero-img,.hero-layout-split .hero-slider{width:100%;max-width:100%;}
.hero-layout-stack .hero-text,.hero-layout-text .hero-text{text-align:center;}
.hero-layout-stack .hero-img,.hero-layout-stack .hero-slider{margin-top:1.75rem;}
@media (max-width:767.98px){
    .hero-title{font-size:1.9rem;}
    .hero-subtitle{font-size:1rem;}
    .hero-layout-split .hero-text{text-align:center;margin-bottom:1.5rem;}
}
<{/if}>
