{php}
/* 一级分类：首页分区、左侧航道、顶栏共用；支持后台指定分类 ID */
$anbona_cats = anbona_get_cats();
$anbona_nav_cats = array_slice($anbona_cats, 0, anbona_num('topnav_num', 6, 0, 12));
$anbona_logo = anbona_logo_url();
$anbona_logo_night = anbona_darklogo_url();
{/php}
<header class="anbona-header">
    <div class="container anbona-header-inner">
        <button id="anbona-menu-btn" class="anbona-menu-btn" type="button" aria-label="展开菜单">&#9776;</button>
        <a class="anbona-brand" href="{php}echo anbona_brand_url();{/php}" title="{$name}">
            {if $anbona_logo}
            <img class="anbona-logo anbona-logo-day" src="{$anbona_logo}" alt="{$name}">
            {if $anbona_logo_night}<img class="anbona-logo anbona-logo-night" src="{$anbona_logo_night}" alt="{$name}">{/if}
            {else}
            <span class="anbona-brand-mark">N</span>
            <span class="anbona-brand-txt"><strong>{anbona_shortname($name)}</strong><small>NAV DIRECTORY</small></span>
            {/if}
        </a>
        <nav class="anbona-topnav" id="anbona-topnav">
            <a href="{$host}" class="on">首页</a>
            {foreach $anbona_nav_cats as $anbona_n}
            <a href="{$anbona_n.Url}">{$anbona_n.Name}</a>
            {/foreach}
        </nav>
    </div>
</header>
