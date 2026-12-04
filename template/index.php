{* Template Name: 首页及列表页 * Template Type: index|list *}
<!DOCTYPE html>
<html lang="zh-CN" class="{php}echo anbona_html_class();{/php}" data-night-mode="{php}echo anbona_night_mode();{/php}">
<head>
{template:header}
</head>
<body class="{php}echo anbona_body_class();{/php}">
{template:topbar}
{if $type=='index'}
{template:index-content}
{else}
{template:post-cat}
{/if}
{template:footer}
</body>
</html>
