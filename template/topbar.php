{php}
/* 一级分类：首页分区、左侧航道、顶栏共用；支持后台指定分类 ID */
$anbona_cats = anbona_get_cats();
$anbona_nav_cats = array_slice($anbona_cats, 0, anbona_num('topnav_num', 6, 0, 12));
$anbona_submit_url = anbona_submit_page_url();
{/php}
<header class="anbona-header">
    <div class="container anbona-header-inner">
        <button id="anbona-menu-btn" class="anbona-menu-btn" type="button" aria-label="展开菜单">&#9776;</button>
        <a class="anbona-brand" href="{php}echo anbona_brand_url();{/php}" title="{$name}">{php}echo anbona_brand_svg('安博纳导航');{/php}</a>
        <nav class="anbona-topnav" id="anbona-topnav">
            <a href="{$host}" class="on">首页</a>
            {foreach $anbona_nav_cats as $anbona_n}
            <a href="{$anbona_n.Url}">{$anbona_n.Name}</a>
            {/foreach}
        </nav>
        {if anbona_submit_on()}
        <div class="anbona-header-right"><a class="anbona-header-btn anbona-btn-main" href="{$anbona_submit_url}">{php}echo anbona_submit_btn_text();{/php}</a></div>
        {/if}
    </div>
</header>
