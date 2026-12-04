{* Template Name: 404 页面 * Template Type: 404 *}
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
        <section class="anbona-section">
            <div class="anbona-empty" style="padding:78px 20px">
                <div style="font-size:72px;font-weight:800;color:#C9D8F5;line-height:1">404</div>
                <p style="margin-top:12px">这个页面走丢了，回首页继续逛逛吧。</p>
                <p style="margin-top:22px"><a class="anbona-btn anbona-btn-ghost" href="{$host}">返回首页</a></p>
            </div>
        </section>
    </main>
</div>
{template:footer}
</body>
</html>
