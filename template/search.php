{* Template Name: 搜索结果页 * Template Type: search *}
<!DOCTYPE html>
<html lang="zh-CN" class="{php}echo anbona_html_class();{/php}" data-night-mode="{php}echo anbona_night_mode();{/php}">
<head>
{template:header}
</head>
<body class="{php}echo anbona_body_class();{/php}">
{template:topbar}
<div class="container anbona-layout">
    {template:sidebar}
    <main class="anbona-main">
        {template:breadcrumb}
        <section class="anbona-section anbona-section-first">
            <div class="anbona-section-head"><h2>搜索：{$title}</h2><a class="more" href="{$host}">返回首页</a></div>
            <div class="anbona-grid">
                {foreach $articles as $article}
                {template:post-multi}
                {/foreach}
            </div>
            {if empty($articles)}<div class="anbona-empty">没有找到相关网址，换个关键词试试。</div>{/if}
        </section>
        {template:pagebar}
    </main>
</div>
{template:footer}
</body>
</html>
