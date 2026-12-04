{* Template Name: 文章页及单页 * Template Type: single *}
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
        {if $article.Type==0}
        {template:post-single}
        {else}
        {template:post-page}
        {/if}
    </main>
</div>
{template:footer}
</body>
</html>
