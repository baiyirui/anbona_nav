<div class="container anbona-layout">
    {template:sidebar}
    <main class="anbona-main">
        {template:breadcrumb}
        <section class="anbona-section anbona-section-first">
            <div class="anbona-section-head">
                <h2>{$title}</h2>
                <a class="more" href="{$host}">返回首页</a>
            </div>
            <div class="anbona-grid">
                {foreach $articles as $article}
                {template:post-multi}
                {/foreach}
            </div>
            {if empty($articles)}<div class="anbona-empty">这个分类暂时还没有收录网址。</div>{/if}
        </section>
        {template:pagebar}
    </main>
</div>
