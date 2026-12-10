<?php
/*
 * 安博纳导航Nav主题 v1.8.6 —— 函数模块：display
 * 从 include.php 拆分，由 function.php 统一加载；不得直接访问。
 */

/** favicon 地址：主题内存在则用主题内，否则回退站点根目录 */
function anbona_favicon_url()
{
    global $zbp;
    $dir = $zbp->usersdir . 'theme/' . anbona_id() . '/image/favicon.ico';
    if (is_file($dir)) { return anbona_theme_url() . 'image/favicon.ico'; }
    return $zbp->host . 'favicon.ico';
}

/** 顶栏 LOGO 地址：默认深亮蓝顶栏使用深色版 logo.png（CSS 加白色底块保证可读），白色版用于暗夜模式 */
function anbona_logo_url()
{
    global $zbp;
    $dir = $zbp->usersdir . 'theme/' . anbona_id() . '/image/';
    $file = 'logo.png';
    if (!is_file($dir . $file)) { $file = 'darklogo.png'; }
    if (!is_file($dir . $file)) { return ''; }
    return anbona_theme_url() . 'image/' . $file;
}

/** body class：顶栏明暗风格 */
function anbona_body_class()
{
    return 'anbona-body' . (anbona_opt('header_style', 'dark') === 'light' ? ' anbona-light' : '');
}

/** 暗夜模式：auto（22:00-06:00 自动）/ day（强制白天）/ night（强制暗夜） */
function anbona_night_mode()
{
    $m = (string) anbona_opt('night_mode', 'auto');
    return in_array($m, array('auto', 'day', 'night'), true) ? $m : 'auto';
}

/** <html> 初始 class：强制暗夜时服务端直接输出，避免脚本未执行时闪白 */
function anbona_html_class()
{
    return anbona_night_mode() === 'night' ? 'anbona-night' : '';
}

/** 暗夜顶栏 LOGO：darklogo.png（白色版），缺图回退 logo.png */
function anbona_darklogo_url()
{
    global $zbp;
    $dir = $zbp->usersdir . 'theme/' . anbona_id() . '/image/';
    $file = 'darklogo.png';
    if (!is_file($dir . $file)) { $file = 'logo.png'; }
    if (!is_file($dir . $file)) { return ''; }
    return anbona_theme_url() . 'image/' . $file;
}

/** LOGO 点击跳转：导航站首页 / 主站 */
function anbona_brand_url()
{
    global $zbp;
    if (anbona_opt('logo_link', 'site') === 'home') {
        return anbona_home_url();
    }
    return $zbp->host;
}

/** 主站地址：留空时使用当前站点首页，避免写死开发者站点 */
function anbona_home_url()
{
    $u = trim((string) anbona_opt('home_url', ''));
    if ($u === '') { return anbona_home_default(); }
    return $u;
}

/** 网址卡片跳转方式 */
function anbona_target()
{
    return anbona_opt('link_target', '_blank') === '_self' ? '_self' : '_blank';
}

/** 是否首页（用请求路径判断，兼容子目录安装与 ?page=N 分页） */
function anbona_is_home()
{
    global $zbp;
    $uri  = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '/';
    $path = parse_url($uri, PHP_URL_PATH);
    if (!is_string($path) || $path === '') { $path = '/'; }
    $base = parse_url(rtrim((string) $zbp->host, '/') . '/', PHP_URL_PATH);
    if (!is_string($base) || $base === '') { $base = '/'; }
    $path = '/' . ltrim($path, '/');
    $base = '/' . ltrim($base, '/');
    return ($path === $base || $path === $base . 'index.php');
}

/** 页面标题：SEO 开启且为首页时用自定义首页标题，否则沿用默认 */
function anbona_title_tag($title, $name)
{
    $t = $title . '-' . $name;
    if (anbona_on('seo_on', 0) && anbona_is_home()) {
        $s = trim((string) anbona_opt('seo_title', ''));
        if ($s !== '') { $t = $s; }
    }
    return '<title>' . htmlspecialchars($t, ENT_QUOTES, 'UTF-8') . '</title>';
}

/** 首页 SEO：关键词 / 描述（总开关关闭或非首页时不输出） */
function anbona_seo_meta()
{
    if (!anbona_on('seo_on', 0) || !anbona_is_home()) { return ''; }
    $k = trim((string) anbona_opt('seo_keywords', ''));
    $d = trim((string) anbona_opt('seo_description', ''));
    $s = '';
    if ($k !== '') { $s .= '<meta name="keywords" content="' . htmlspecialchars($k, ENT_QUOTES, 'UTF-8') . '">' . "\n"; }
    if ($d !== '') { $s .= '<meta name="description" content="' . htmlspecialchars($d, ENT_QUOTES, 'UTF-8') . '">' . "\n"; }
    return $s;
}

/**
 * 输出 <head> 附加内容：图标库、SEO meta、favicon、动态 CSS 变量、列数、自定义 CSS。
 * 集中在这里输出，避免模板中混杂大段 PHP。
 */
function anbona_head_extra()
{
    $p  = anbona_palette();
    $fs = anbona_num('font_size', 14, 12, 18);
    $favicon = htmlspecialchars(anbona_favicon_url(), ENT_QUOTES, 'UTF-8');
    $grid    = anbona_grid_css();
    $custom  = '';
    $css = (string) anbona_opt('custom_css', '');
    if ($css !== '') {
        $custom = str_ireplace(array('</style', '<style'), '', $css) . "\n";
    }

    /* 动态 CSS / meta / 暗夜初始化脚本统一用一个 Heredoc 组装（规范第 23 条） */
    return anbona_icon_lib_css() . anbona_seo_meta() . <<<HTML
<link rel="shortcut icon" href="{$favicon}">
<style id="anbona-dynamic-css">
:root{--anbona-primary:{$p['primary']};--anbona-primary-deep:{$p['deep']};--anbona-hero-a:{$p['hero_a']};--anbona-hero-b:{$p['hero_b']};--anbona-hero-c:{$p['hero_c']};--anbona-accent:{$p['accent']};--anbona-fs:{$fs}px;}
{$grid}{$custom}</style>
<script id="anbona-night-init">(function(){const r=document.documentElement,m=r.getAttribute("data-night-mode"),h=new Date().getHours();if(m==="night"||(m==="auto"&&(h>=22||h<6))){r.classList.add("anbona-night");}else{r.classList.remove("anbona-night");}})();</script>
HTML;
}

/** 页脚统计 / 第三方代码 */
function anbona_footer_code()
{
    return (string) anbona_opt('footer_code', '');
}

/** 顶栏 SVG 品牌：圆润渐变图形 + 站点名 + 英文，颜色随顶栏 currentColor 自动反白 */
function anbona_brand_svg($name)
{
    $e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
    $cn = $e($name);
    return <<<HTML
<span class="anbona-brand-ico" aria-hidden="true"><svg viewBox="0 0 44 44" focusable="false"><defs><linearGradient id="anbonaMarkGrad" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#3FD9B0"/><stop offset="1" stop-color="#528BFA"/></linearGradient></defs><rect x="1" y="1" width="42" height="42" rx="13" fill="url(#anbonaMarkGrad)"/><path d="M13 32V12h3.6l10.8 13.5V12H31v20h-3.6L16.6 18.5V32z" fill="#fff"/><circle cx="34.5" cy="10.5" r="3.6" fill="#fff"/></svg></span><span class="anbona-brand-txt"><strong>{$cn}</strong><small>ANBONA NAV / URL DIRECTORY</small></span>
HTML;
}

/** 页脚样式：simple 简介款（默认）/ full 完整款 */
function anbona_footer_style()
{
    return anbona_opt('footer_style', 'simple') === 'full' ? 'full' : 'simple';
}

/** 完整款页脚友情链接：每行「名称|网址」，只收 http(s) 公网地址，最多 40 条 */
function anbona_footer_links()
{
    $raw = (string) anbona_opt('footer_links', '');
    $out = array();
    foreach (explode("\n", str_replace("\r", "\n", $raw)) as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '|') === false) { continue; }
        $p = explode('|', $line, 2);
        $name = trim($p[0]);
        $url = trim($p[1]);
        if ($name === '' || !preg_match('#^https?://[^\s<>"\']{4,250}$#i', $url)) { continue; }
        $out[] = array('name' => $name, 'url' => $url);
        if (count($out) >= 40) { break; }
    }
    return $out;
}

/** 二维码图片：只接受本站根相对路径或本站域名下的附件，避免主题包引用外站资源 */
function anbona_footer_qr($key)
{
    global $zbp;
    $s = trim((string) anbona_opt($key, ''));
    if ($s === '') { return ''; }
    if (strpos($s, '/') === 0 && strpos($s, '//') !== 0) { return $s; }
    $host = rtrim((string) $zbp->host, '/');
    if ($host !== '' && strpos($s, $host . '/') === 0) { return $s; }
    return '';
}

/**
 * 统一页脚渲染：前台模板与「提交好站」独立页共用，保证两处样式一致。
 * 版权标识沿用 Z-Blog 官方「Powered By {$zblogphphtml}」写法；
 * $powered 由 Z-Blog 模板传入官方版权标签，独立页传空串则不显示该项。
 */
function anbona_footer_render($powered = '')
{
    global $zbp;
    $host = (string) $zbp->host;
    $name = (string) $zbp->name;
    $e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
    $v = array(
        'host'   => $e($host),
        'name'   => $e($name),
        'year'   => date('Y'),
        'note'   => $e(anbona_opt('footer_note', '发现好用的网站，让效率更高一点')),
        'home'   => $e(anbona_home_url()),
        'submit' => $e(anbona_submit_page_url()),
    );
    $v['powered'] = $powered !== '' ? '<span class="anbona-sep">|</span>' . $powered : '';
    $v['top']     = anbona_shortname($name);

    $copyright = <<<HTML
&copy; {$v['year']} <a href="{$v['host']}">{$v['name']}</a> &nbsp;·&nbsp; {$v['note']}
HTML;
    $nav = <<<HTML
<a href="{$v['home']}">返回主站</a><span class="anbona-sep">|</span><a href="{$v['submit']}">提交好站</a>{$v['powered']}<span class="anbona-sep">|</span>安博纳导航Nav主题
HTML;

    if (anbona_footer_style() !== 'full') {
        return <<<HTML
<footer class="anbona-footer"><div class="container"><p>{$copyright}</p><p style="margin-top:6px">{$nav}</p></div></footer>
HTML;
    }

    $intro = (string) anbona_opt('footer_intro', '');
    $intro_html = $intro !== '' ? '<p>' . nl2br($e($intro)) . '</p>' : '';
    $logo = anbona_logo_url();
    if ($logo !== '') {
        $logo_src = $e($logo);
        $brand = <<<HTML
<img class="anbona-foot-logo" src="{$logo_src}" alt="{$v['name']}">
HTML;
    } else {
        $brand = <<<HTML
<span class="anbona-foot-logo anbona-foot-logo-text">{$v['top']}</span>
HTML;
    }

    $links = anbona_footer_links();
    $links_html = '';
    if ($links) {
        $items = array();
        foreach ($links as $l) {
            $l_url  = $e($l['url']);
            $l_name = $e($l['name']);
            $items[] = <<<HTML
<a href="{$l_url}" target="_blank" rel="noopener">{$l_name}</a>
HTML;
        }
        $link_grid = str_replace(array("\r", "\n"), '', implode('', $items));
        $links_html = <<<HTML
<div class="anbona-foot-links"><h4>友情链接</h4><div class="anbona-foot-link-grid">{$link_grid}</div></div>
HTML;
    }

    $qr_html = '';
    $qr1 = anbona_footer_qr('footer_qr1');
    $qr2 = anbona_footer_qr('footer_qr2');
    if ($qr1 !== '' || $qr2 !== '') {
        $qr_items = array();
        if ($qr1 !== '') {
            $qr1_src   = $e($qr1);
            $qr1_label = $e(anbona_opt('footer_qr1_label', '扫码关注'));
            $qr_items[] = <<<HTML
<div class="anbona-foot-qr"><img src="{$qr1_src}" alt="二维码"><span>{$qr1_label}</span></div>
HTML;
        }
        if ($qr2 !== '') {
            $qr2_src   = $e($qr2);
            $qr2_label = $e(anbona_opt('footer_qr2_label', '扫码联系'));
            $qr_items[] = <<<HTML
<div class="anbona-foot-qr"><img src="{$qr2_src}" alt="二维码"><span>{$qr2_label}</span></div>
HTML;
        }
        $qr_html = '<div class="anbona-foot-qrs">' . trim(implode('', $qr_items)) . '</div>';
    }

    return <<<HTML
<footer class="anbona-footer anbona-footer-full"><div class="container">
<div class="anbona-foot-main">
<div class="anbona-foot-about">{$brand}{$intro_html}</div>
{$links_html}{$qr_html}
</div>
<div class="anbona-foot-bottom"><p>{$copyright}</p><p style="margin-top:6px">{$nav}</p></div>
</div></footer>
HTML;
}

