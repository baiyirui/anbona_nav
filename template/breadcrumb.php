<div class="anbona-crumb">
    <a href="{$host}">首页</a><span>&rsaquo;</span>
    {if $type=='category'}<span>{$category.Name}</span>
    {elseif $type=='article'}<a href="{$article.Category.Url}">{$article.Category.Name}</a><span>&rsaquo;</span><span>详情</span>
    {else}<span>{$title}</span>{/if}
</div>
