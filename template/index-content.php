{php}$anbona_hotwords = anbona_on('hotwords', 1);{/php}
<div class="container anbona-layout">
    {template:sidebar}
    <main class="anbona-main">
        <section class="anbona-hero">
            <div class="anbona-hero-art" aria-hidden="true">
                <svg class="anbona-art-wave" viewBox="0 0 1440 320" preserveAspectRatio="none">
                    <path d="M0,210 C160,120 250,290 430,215 C600,145 690,255 880,190 C1050,132 1200,235 1440,150 L1440,320 L0,320 Z" fill="rgba(82,139,250,.07)"></path>
                    <path d="M0,255 C180,180 300,300 500,240 C690,185 820,285 1010,225 C1190,170 1300,270 1440,205 L1440,320 L0,320 Z" fill="rgba(82,139,250,.13)"></path>
                    <path d="M0,290 C200,230 330,320 540,275 C760,228 900,310 1100,265 C1250,230 1350,300 1440,265 L1440,320 L0,320 Z" fill="rgba(46,111,232,.10)"></path>
                </svg>
                <span class="anbona-art-blob anbona-art-blob-mint"></span>
                <span class="anbona-art-blob anbona-art-blob-cyan"></span>
                <span class="anbona-art-glow"></span>
                <span class="anbona-art-cube"></span>
                <span class="anbona-art-chip anbona-art-chip-mint"></span>
                <span class="anbona-art-chip anbona-art-chip-orange"></span>
                <span class="anbona-art-ai">AI</span>
                <div class="anbona-art-player"><span class="anbona-art-play"></span><span class="anbona-art-play"></span><span class="anbona-art-bar"></span></div>
            </div>
            <h1>{anbona_opt('hero_title','发现好用的网站')}</h1>
            <p class="anbona-hero-sub">{anbona_opt('hero_sub','一站收录工具、素材与灵感，打开就能用')}</p>
            <div class="anbona-search-tabs">
                <span class="anbona-search-tab on" data-source="baidu">百度</span>
                <span class="anbona-search-tab" data-source="google">Google</span>
                <span class="anbona-search-tab" data-source="bing">Bing</span>
                <span class="anbona-search-tab" data-source="site">站内</span>
            </div>
            <form id="anbona-search-form" class="anbona-search" method="get" action="https://www.baidu.com/s" target="_blank" data-site-action="{$host}zb_system/cmd.php?act=search">
                <input id="anbona-search-input" type="text" name="wd" placeholder="搜索全网好工具…" autocomplete="off">
                <button id="anbona-search-btn" type="submit">百度一下</button>
            </form>
            {if $anbona_hotwords}
            <p class="anbona-hotwords">快速直达：
                {foreach $anbona_cats as $anbona_k=>$anbona_h}
                {if $anbona_k < 5}<a href="#cat{$anbona_h.ID}">{$anbona_h.Name}</a>{/if}
                {/foreach}
            </p>
            {/if}
        </section>

        {foreach $anbona_cats as $anbona_cate}
        {php}
        $anbona_cid = $anbona_cate->ID;
        $anbona_num = anbona_cat_num($anbona_cate->ID);
        $anbona_sec_ico = anbona_cat_icon_html($anbona_cate->ID, 'anbona-sec-icon');
        {/php}
        <section class="anbona-section" id="cat{$anbona_cate.ID}">
            <div class="anbona-section-head">
                <h2 class="{php}echo $anbona_sec_ico !== '' ? 'has-icon' : '';{/php}">{php}echo $anbona_sec_ico;{/php}{$anbona_cate.Name}</h2>
                <a class="more" href="{$anbona_cate.Url}">更多 &gt;</a>
            </div>
            <div class="anbona-grid">
                {foreach GetList($anbona_num, $anbona_cid, null, null, null, null, array('has_subcate'=>true)) as $article}
                {template:post-multi}
                {/foreach}
            </div>
        </section>
        {/foreach}
    </main>
</div>
