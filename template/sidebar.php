{php}
$anbona_hot_on  = anbona_on('side_hot', 1);
$anbona_first   = isset($anbona_cats[0]) ? (int) $anbona_cats[0]->ID : 0;
$anbona_sync_on = anbona_on('highlight_scroll', 1);
{/php}
<aside class="anbona-sidebar" data-sync="{php}echo $anbona_sync_on ? '1' : '0';{/php}">
    <div class="anbona-side-title"><span class="dot"></span>全部网址导航<span class="arrow">&#9662;</span></div>
    {if $anbona_hot_on && $anbona_first}
    <a class="anbona-side-item anbona-side-hot" data-jump="cat{$anbona_first}" href="#cat{$anbona_first}"><span class="anbona-side-bullet"></span>热门推荐</a>
    {/if}
    {foreach $anbona_cats as $anbona_c}
    {php}
    $anbona_cls = ((int) $anbona_c->ID === $anbona_first) ? 'anbona-side-item on' : 'anbona-side-item';
    $anbona_ico = anbona_cat_icon_html($anbona_c->ID);
    {/php}
    <a class="{$anbona_cls}" data-target="cat{$anbona_c.ID}" href="#cat{$anbona_c.ID}">{php}echo $anbona_ico !== '' ? $anbona_ico : '<span class="anbona-side-bullet"></span>';{/php}{$anbona_c.Name}</a>
    {/foreach}
</aside>
