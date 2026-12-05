{php}
$anbona_link = htmlspecialchars(anbona_url($article), ENT_QUOTES, 'UTF-8');
$anbona_ico  = anbona_icon($article);
$anbona_desc = anbona_intro($article, 46);
$anbona_ch   = anbona_initial($article);
$anbona_bg   = anbona_color($article);
{/php}
<div class="anbona-card">
    <a class="anbona-card-mask" href="{$article.Url}" title="查看 {$article.Title} 详情" aria-label="查看 {$article.Title} 详情"></a>
    <div class="anbona-card-top">
        {if $anbona_ico}
        <img class="anbona-favicon" src="{$anbona_ico}" alt="{$article.Title}" onerror="this.style.display='none';if(this.nextElementSibling)this.nextElementSibling.style.display='flex';">
        <span class="anbona-favicon anbona-favicon-text" style="background:{$anbona_bg};display:none">{$anbona_ch}</span>
        {else}
        <span class="anbona-favicon anbona-favicon-text" style="background:{$anbona_bg}">{$anbona_ch}</span>
        {/if}
        <h3><a class="anbona-card-title" href="{$anbona_link}" title="直达 {$article.Title}" target="{php}echo anbona_target();{/php}" rel="nofollow noopener">{$article.Title}</a>{if $article.IsTop}<span class="anbona-card-badge">推荐</span>{/if}</h3>
    </div>
    <p>{$anbona_desc}</p>
</div>
