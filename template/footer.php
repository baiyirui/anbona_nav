<footer class="anbona-footer">
    <div class="container">
        <p>&copy; {php}echo date('Y');{/php} <a href="{$host}">{$name}</a> &nbsp;·&nbsp; {anbona_opt('footer_note','发现好用的网站，让效率更高一点')}</p>
        <p style="margin-top:6px"><a href="{php}echo anbona_home_url();{/php}" target="_blank" rel="noopener">返回主站</a><span class="anbona-sep">|</span><a href="{$host}zb_users/theme/{$theme}/submit-form.php">提交好站</a><span class="anbona-sep">|</span>Powered By {$zblogphphtml}<span class="anbona-sep">|</span>安博纳导航Nav主题</p>
    </div>
</footer>
<button id="anbona-backtop" class="anbona-backtop" type="button" aria-label="回到顶部">&#8593;</button>
<script src="{$host}zb_users/theme/{$theme}/script/main.js?ver=1.6.0"></script>
{php}echo anbona_footer_code();{/php}
{$footer}
