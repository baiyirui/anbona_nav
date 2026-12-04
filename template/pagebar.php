{if isset($pagebar)}
{if $pagebar}
<div class="anbona-pagebar">
    {foreach $pagebar.buttons as $k=>$v}
    {if $pagebar.PageAll>1}
    {if $pagebar.PageNow==$k}<span class="current">{$k}</span>
    {else}<a href="{$v}">{$k}</a>{/if}
    {/if}
    {/foreach}
</div>
{/if}
{/if}
