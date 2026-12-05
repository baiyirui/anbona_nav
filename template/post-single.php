{php}
$anbona_link = htmlspecialchars(anbona_url($article), ENT_QUOTES, 'UTF-8');
$anbona_ico  = anbona_icon($article);
$anbona_ch   = anbona_initial($article);
$anbona_bg   = anbona_color($article);
$anbona_desc = anbona_intro($article, 300);
$anbona_has_media = (strpos((string) $article->Content, '<img') !== false);
$anbona_open_txt = (anbona_target() === '_self') ? '当前窗口打开' : '新窗口直达';
{/php}
{template:breadcrumb}
<article class="anbona-detail">
    <div class="anbona-detail-bar">
        <h1>{$article.Title}</h1>
        <div class="anbona-detail-meta">
            <span>{$article.Time('Y-m-d')}</span>
            <span>{$article.ViewNums} 次浏览</span>
            <span><a href="{$article.Category.Url}">{$article.Category.Name}</a></span>
        </div>
    </div>

    <section class="anbona-site-card">
        <div class="anbona-site-visual">
            {if $anbona_ico}
            <img src="{$anbona_ico}" alt="{$article.Title}" onerror="this.style.display='none';if(this.nextElementSibling)this.nextElementSibling.style.display='flex';">
            <span style="background:{$anbona_bg};display:none">{$anbona_ch}</span>
            {else}
            <span style="background:{$anbona_bg}">{$anbona_ch}</span>
            {/if}
        </div>
        <div class="anbona-site-info">
            <dl>
                <div><dt>站点名称</dt><dd>{$article.Title}</dd></div>
                <div><dt>所属分类</dt><dd><a href="{$article.Category.Url}">{$article.Category.Name}</a></dd></div>
                <div><dt>官方网址</dt><dd><a href="{$anbona_link}" target="_blank" rel="nofollow noopener">{$anbona_link}</a></dd></div>
                <div><dt>收录时间</dt><dd>{$article.Time('Y-m-d')}</dd></div>
            </dl>
            <div class="anbona-site-actions">
                <a class="anbona-btn" href="{$anbona_link}" target="{php}echo anbona_target();{/php}" rel="nofollow noopener">进入网站 &rarr;</a>
                <a class="anbona-btn anbona-btn-ghost" href="{$article.Category.Url}">同类站点</a>
            </div>
        </div>
    </section>

    <section class="anbona-detail-block">
        <h2 class="anbona-block-title">站点介绍</h2>
        <div class="anbona-detail-text">{$anbona_desc}</div>
        {if $anbona_has_media}<div class="anbona-content">{$article.Content}</div>{/if}
    </section>

    <section class="anbona-detail-block">
        <h2 class="anbona-block-title">站点信息</h2>
        <div class="anbona-info-grid">
            <div><span>站点名称</span><strong>{$article.Title}</strong></div>
            <div><span>所属分类</span><strong>{$article.Category.Name}</strong></div>
            <div><span>收录时间</span><strong>{$article.Time('Y-m-d')}</strong></div>
            <div><span>累计浏览</span><strong>{$article.ViewNums} 次</strong></div>
            <div><span>官方网址</span><strong>{$anbona_link}</strong></div>
            <div><span>打开方式</span><strong>{$anbona_open_txt}</strong></div>
        </div>
    </section>
</article>
{php}$anbona_rel_cid = $article->Category->ID;{/php}
<section class="anbona-section anbona-related">
    <div class="anbona-section-head"><h2>相似站点</h2><a class="more" href="{$article.Category.Url}">更多 &gt;</a></div>
    <div class="anbona-grid anbona-related-grid">
        {foreach GetList(8, $anbona_rel_cid, null, null, null, null, array('has_subcate'=>true)) as $article}
        {template:post-multi}
        {/foreach}
    </div>
</section>
