<?php
/*
 * 安博纳导航Nav主题 v1.8.5 —— 主题辅助函数
 * 说明：只使用 Z-BlogPHP 内置 API 与 PHP 标准函数，不依赖其它主题或插件。
 * 网址与站点图标使用本主题自有字段体系 anbona_url / anbona_icon，
 * 字段名可在后台「基础设置」中按需修改，便于接入站点已有数据。
 */

require_once dirname(__FILE__) . '/icon-lib.php';
require_once dirname(__FILE__) . '/favicon-lib.php';
require_once dirname(__FILE__) . '/submit-lib.php';

/** 当前主题目录名（等于主题 ID，兼容上架后被改名的情况） */
function anbona_id()
{
    return basename(str_replace('\\', '/', dirname(__FILE__)));
}

/** 主题资源根 URL */
function anbona_theme_url()
{
    global $zbp;
    return $zbp->host . 'zb_users/theme/' . anbona_id() . '/';
}

/** 读取主题配置，未设置时返回默认值 */
function anbona_opt($key, $default = '')
{
    global $zbp;
    $c = $zbp->Config('anbona_nav');
    if (is_object($c) && isset($c->$key) && $c->$key !== '') {
        return $c->$key;
    }
    return $default;
}

/** 读取开关型配置（1/0） */
function anbona_on($key, $default = 1)
{
    return anbona_opt($key, (string) $default) === '1';
}

/** 读取整数配置并限幅 */
function anbona_num($key, $default, $min, $max)
{
    $v = (int) anbona_opt($key, (string) $default);
    if ($v < $min) { $v = $min; }
    if ($v > $max) { $v = $max; }
    return $v;
}

/** 校验 HEX 色值 */
function anbona_hex($v, $fallback)
{
    $v = trim((string) $v);
    if ($v !== '' && $v[0] !== '#') { $v = '#' . $v; }
    return preg_match('/^#[0-9a-fA-F]{6}$/', $v) ? strtoupper($v) : $fallback;
}

/** 内置 6 套配色方案 */
function anbona_palettes()
{
    return array(
        'blue' => array('name' => '经典蓝（默认）', 'primary' => '#528BFA', 'deep' => '#4A7FF0', 'hero_a' => '#E9F1FF', 'hero_b' => '#F0F5FF', 'hero_c' => '#FFFFFF', 'accent' => '#12B8A6'),
        'teal' => array('name' => '孔雀蓝',       'primary' => '#00A3AD', 'deep' => '#00878F', 'hero_a' => '#00A3AD', 'hero_b' => '#33C2C2', 'hero_c' => '#5A8DEE', 'accent' => '#7C5CE7'),
        'violet'=> array('name' => '星云紫',       'primary' => '#7C5CE7', 'deep' => '#6A4AD0', 'hero_a' => '#7C5CE7', 'hero_b' => '#9B7BF0', 'hero_c' => '#E06BB0', 'accent' => '#12B8A6'),
        'green' => array('name' => '青竹绿',       'primary' => '#10A37F', 'deep' => '#0C8A6B', 'hero_a' => '#10A37F', 'hero_b' => '#3CC79A', 'hero_c' => '#4FA9E8', 'accent' => '#6C8AE4'),
        'coral' => array('name' => '珊瑚红',       'primary' => '#E5546B', 'deep' => '#C93F57', 'hero_a' => '#E5546B', 'hero_b' => '#F07C8C', 'hero_c' => '#EE6A8A', 'accent' => '#12B8A6'),
        'ink'   => array('name' => '石墨黑',       'primary' => '#3B4453', 'deep' => '#2C3440', 'hero_a' => '#3B4453', 'hero_b' => '#5A657A', 'hero_c' => '#7C6FB0', 'accent' => '#12B8A6'),
    );
}

/** 当前生效配色（自定义色覆盖方案色） */
function anbona_palette()
{
    $all = anbona_palettes();
    $k = (string) anbona_opt('color_scheme', 'blue');
    $p = isset($all[$k]) ? $all[$k] : $all['blue'];
    $c1 = anbona_hex(anbona_opt('custom_primary', ''), '');
    if ($c1 !== '') {
        $p['primary'] = $c1;
        $p['deep']    = $c1;
        $p['hero_a']  = $c1;
    }
    $c2 = anbona_hex(anbona_opt('custom_accent', ''), '');
    if ($c2 !== '') { $p['accent'] = $c2; }
    return $p;
}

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

/** 当前站点首页：主站地址留空时的默认值 */
function anbona_home_default()
{
    global $zbp;
    return isset($zbp->host) ? (string) $zbp->host : '';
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

/** 自托管图标库样式表：仅接受主题目录内相对 CSS 路径，默认零外链 */
function anbona_icon_lib_css()
{
    $u = trim((string) anbona_opt('icon_lib_css', ''));
    if ($u === '' || strpos($u, '..') !== false || preg_match('#^(?:[a-z]+:)?//#i', $u)) { return ''; }
    if (!preg_match('#^[A-Za-z0-9_\-/]+\.css$#i', $u)) { return ''; }
    $href = anbona_theme_url() . $u;
    return '<link rel="stylesheet" href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '">' . "\n";
}

/** 把后台的「分类ID|值」多行配置解析为数组 */
function anbona_cat_map($key)
{
    $out = array();
    foreach (preg_split('/\r\n|\r|\n/', (string) anbona_opt($key, '')) as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '|') === false) { continue; }
        $parts = explode('|', $line, 2);
        $id = (int) trim($parts[0]);
        if ($id > 0) { $out[$id] = trim($parts[1]); }
    }
    return $out;
}

/** 某分类配置的图标值（内置名 / class / 图片地址 / Emoji） */
function anbona_cat_icon_value($id)
{
    $m = anbona_cat_map('cat_icons');
    $id = (int) $id;
    return isset($m[$id]) ? $m[$id] : '';
}

/** 渲染分类图标；未配置时返回空串，由模板回退到原小圆点 */
function anbona_cat_icon_html($id, $class = 'anbona-side-icon')
{
    $v = anbona_cat_icon_value($id);
    if ($v === '') { return ''; }
    $svg = anbona_icon_svg($v);
    if ($svg !== '') { return '<span class="' . $class . '">' . $svg . '</span>'; }
    if (stripos($v, 'data:image/') === 0) {
        return '<img class="' . $class . ' anbona-ico-img" src="' . htmlspecialchars($v, ENT_QUOTES, 'UTF-8') . '" alt="">';
    }
    if (strpos($v, '..') === false && preg_match('#^[A-Za-z0-9_\-/]+\.(png|jpg|jpeg|gif|webp|svg)$#i', $v)) {
        $src = anbona_theme_url() . $v;
        return '<img class="' . $class . ' anbona-ico-img" src="' . htmlspecialchars($src, ENT_QUOTES, 'UTF-8') . '" alt="">';
    }
    if (preg_match('/^[A-Za-z][A-Za-z0-9_\- ]*$/', $v)) {
        return '<i class="' . $class . ' anbona-ico-font ' . htmlspecialchars($v, ENT_QUOTES, 'UTF-8') . '"></i>';
    }
    return '<span class="' . $class . ' anbona-ico-text">' . htmlspecialchars($v, ENT_QUOTES, 'UTF-8') . '</span>';
}

/** 某分类首页显示条数：后台逐分类覆盖 > 全局每分类网址数量 */
function anbona_cat_num($id)
{
    $def = anbona_num('per_cat_num', 12, 1, 60);
    $m = anbona_cat_map('cat_nums');
    $id = (int) $id;
    if (isset($m[$id]) && (int) $m[$id] > 0) {
        return max(1, min(60, (int) $m[$id]));
    }
    return $def;
}

/** 网址卡片列数：0 = 自适应（主题原行为），其余按后台指定列数 */
function anbona_grid_css()
{
    $n = anbona_num('grid_cols', 0, 0, 12);
    if ($n < 1) { return ''; }
    // 屏幕自适应：浏览器变窄时逐级减少列数，避免卡片被压得过小。
    // 视口由宽到窄对应目标列数依次收窄，且不超过后台设置列数。
    $steps = array(
        array(1300, 5),
        array(1100, 4),
        array(960, 3),
    );
    $s = 'body .anbona-grid{grid-template-columns:repeat(' . $n . ',minmax(0,1fr));}' . "\n";
    for ($i = 0; $i < count($steps); $i++) {
        $w = $steps[$i][0];
        $cols = max(2, min($n, $steps[$i][1]));
        if ($cols < $n) {
            $s .= '@media (max-width:' . $w . 'px){body .anbona-grid{grid-template-columns:repeat(' . $cols . ',minmax(0,1fr));}}' . "\n";
        }
    }
    $s .= '@media (max-width:640px){body .anbona-grid{grid-template-columns:repeat(2,minmax(0,1fr));}}' . "\n";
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

/** 首页分区分类：后台可指定 ID 顺序，留空则按一级分类自动取 */
function anbona_get_cats($limit = 24)
{
    global $zbp, $categorys;
    $src = array();
    if (isset($categorys) && is_array($categorys)) {
        $src = $categorys;
    } elseif (isset($zbp->categories) && is_array($zbp->categories)) {
        $src = $zbp->categories;
    }
    $all = array();
    foreach ($src as $c) { $all[(int) $c->ID] = $c; }

    $ids = trim((string) anbona_opt('cate_ids', ''));
    $out = array();
    if ($ids !== '') {
        foreach (explode(',', $ids) as $id) {
            $id = (int) trim($id);
            if ($id > 0 && isset($all[$id])) { $out[] = $all[$id]; }
            if (count($out) >= $limit) { break; }
        }
    }
    if (count($out) === 0) {
        foreach ($all as $c) {
            if ((int) $c->ParentID === 0 && (!isset($c->Count) || (int) $c->Count > 0)) {
                $out[] = $c;
            }
            if (count($out) >= $limit) { break; }
        }
    }
    return $out;
}

/** 自定义字段名：后台可改，仅允许字母开头的字母数字下划线，防非法属性名 */
function anbona_field($key, $default)
{
    $v = (string) anbona_opt($key, $default);
    return preg_match('/^[A-Za-z][A-Za-z0-9_]*$/', $v) ? $v : $default;
}

/** 读取文章自定义字段（主题固定使用 anbona_* 自有字段） */
function anbona_meta($a, $name)
{
    if (isset($a->Metas->$name)) {
        return trim((string) $a->Metas->$name);
    }
    return '';
}

/** 网址跳转地址：优先自有字段，没有时退回文章页 */
function anbona_url($a)
{
    $u = anbona_meta($a, 'anbona_url');
    if ($u === '') { $u = $a->Url; }
    return $u;
}

/**
 * 图标地址规范化：若图片地址写成 http://localhost/... ，
 * 直接在访客浏览器输出会指向访客自己的机器导致裂图，这里换成本站 host。
 */
function anbona_icon_url($src)
{
    $src = trim((string) $src);
    if ($src === '') { return ''; }
    global $zbp;
    $host = isset($zbp->host) ? rtrim((string) $zbp->host, '/') : '';
    if ($host !== '') {
        $src = preg_replace('#^https?://localhost(?=/|:)#i', $host, $src);
        $src = preg_replace('#^https?://127\.0\.0\.1(?=/|:)#i', $host, $src);
    }
    return $src;
}

/** 站点图标：手动字段优先 → 本地缓存 favicon → 外站兜底；再没有由模板显示首字色块 */
function anbona_icon($a)
{
    $i = anbona_meta($a, 'anbona_icon');
    if (strlen($i) > 4) { return anbona_icon_url($i); }
    return anbona_favicon_for_post($a);
}

/** 简介：摘要优先，其次正文；去标签、压空白、截断 */
function anbona_intro($a, $len = 46)
{
    $s = (string) $a->Intro;
    if (strlen($s) < 2) { $s = (string) $a->Content; }
    $s = trim(preg_replace('/\s+/', ' ', strip_tags($s)));
    if (function_exists('SubStrUTF8')) {
        $s = SubStrUTF8($s, $len);
    } elseif (function_exists('mb_substr')) {
        $s = mb_substr($s, 0, $len, 'UTF-8');
    } else {
        $s = substr($s, 0, $len);
    }
    return $s;
}

/** 标题首字符，用于生成无图时的色块图标 */
function anbona_initial($a)
{
    $t = trim((string) $a->Title);
    if (function_exists('mb_substr')) { return mb_substr($t, 0, 1, 'UTF-8'); }
    return substr($t, 0, 1);
}

/** 由标题生成稳定的柔和色，作为色块图标底色 */
function anbona_color($a)
{
    $h = abs(crc32((string) $a->Title)) % 360;
    return 'hsl(' . $h . ',62%,58%)';
}

/** 站点短名（无 LOGO 时顶栏文字用） */
function anbona_shortname($name)
{
    if (function_exists('mb_substr')) { return mb_substr((string) $name, 0, 3, 'UTF-8'); }
    return substr((string) $name, 0, 3);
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

/** 顶栏「申请收录」按钮文字 */
function anbona_submit_btn_text()
{
    $t = trim((string) anbona_opt('submit_btn_text', ''));
    return $t !== '' ? $t : '申请收录';
}

/* ---------------- 后台 ---------------- */

RegisterPlugin(anbona_id(), 'ActivePlugin_anbona_nav');

function ActivePlugin_anbona_nav()
{
    Add_Filter_Plugin('Filter_Plugin_Admin_TopMenu', 'anbona_nav_AddMenu');
    Add_Filter_Plugin('Filter_Plugin_Post_Save', 'anbona_favicon_hook_save');
    Add_Filter_Plugin('Filter_Plugin_Edit_Response5', 'anbona_nav_PostFields');
    Add_Filter_Plugin('Filter_Plugin_Index_Begin', 'anbona_nav_SubmitHandler');
}

/**
 * 申请收录页表单处理：表单 POST 到原生 Page（如 /3.html）自身，
 * 由本钩子在 ViewIndex 之前拦截。只响应带 anbona_act 标志的 POST，
 * 不影响正常页面访问。TKD 走 AJAX，提交走原生待审核文章入库。
 */
function anbona_nav_SubmitHandler()
{
    if (!isset($_POST['anbona_act'])) { return; }
    if (!anbona_submit_on()) { return; }

    if (!session_id()) { @session_start(); }
    if (empty($_SESSION['anbona_submit_token'])) {
        $_SESSION['anbona_submit_token'] = bin2hex(
            function_exists('random_bytes') ? random_bytes(16) : openssl_random_pseudo_bytes(16)
        );
    }
    $anbona_token = (string) $_SESSION['anbona_submit_token'];
    $anbona_token_ok = function ($t) use ($anbona_token) {
        return function_exists('hash_equals') && hash_equals($anbona_token, (string) $t);
    };
    $anbona_act = (string) $_POST['anbona_act'];

    /* 网址查重：同页 AJAX，带 session token，供输入失焦时提示 */
    if ($anbona_act === 'check_url') {
        header('Content-Type: application/json; charset=utf-8');
        if (!$anbona_token_ok(isset($_POST['token']) ? $_POST['token'] : '')) {
            echo json_encode(array('ok' => false, 'msg' => '校验失败，请刷新页面后重试。'));
            exit;
        }
        require_once dirname(__FILE__) . '/submit-lib.php';
        $anbona_check_url = trim((string) (isset($_POST['url']) ? $_POST['url'] : ''));
        if (!preg_match('#^https?://[^\s<>"\']{4,250}$#i', $anbona_check_url)) {
            echo json_encode(array('ok' => false, 'duplicate' => false, 'msg' => '请先填写正确的 http(s) 网址。'));
            exit;
        }
        $anbona_dup = anbona_submit_url_exists($anbona_check_url);
        echo json_encode(array(
            'ok'          => true,
            'duplicate'   => $anbona_dup,
            'msg'         => $anbona_dup
                ? '该网址已收录或正在审核中，请勿重复提交。'
                : '该网址可以提交。',
        ));
        exit;
    }

    /* TKD 抓取：同页 AJAX，带 session token */
    if ($anbona_act === 'tkd') {
        header('Content-Type: application/json; charset=utf-8');
        if (!$anbona_token_ok(isset($_POST['token']) ? $_POST['token'] : '')) {
            echo json_encode(array('ok' => false, 'msg' => '校验失败，请刷新页面后重试。'));
            exit;
        }
        $anbona_now = time();
        if (!isset($_SESSION['anbona_tkd_hits']) || !is_array($_SESSION['anbona_tkd_hits'])) {
            $_SESSION['anbona_tkd_hits'] = array();
        }
        $_SESSION['anbona_tkd_hits'] = array_values(array_filter(
            $_SESSION['anbona_tkd_hits'],
            function ($t) use ($anbona_now) { return ($anbona_now - (int) $t) < 60; }
        ));
        if (count($_SESSION['anbona_tkd_hits']) >= 15) {
            echo json_encode(array('ok' => false, 'msg' => '操作过于频繁，请稍后再试。'));
            exit;
        }
        $_SESSION['anbona_tkd_hits'][] = $anbona_now;
        require_once dirname(__FILE__) . '/submit-lib.php';
        $anbona_tkd_url = trim((string) (isset($_POST['url']) ? $_POST['url'] : ''));
        if (!anbona_favicon_parse($anbona_tkd_url)) {
            echo json_encode(array('ok' => false, 'msg' => '请先填写正确的 http(s) 网址。'));
            exit;
        }
        $anbona_tkd = anbona_submit_tkd($anbona_tkd_url);
        $anbona_icon_fill = anbona_submit_icon_for_fill($anbona_tkd_url);
        echo json_encode(array(
            'ok'          => true,
            'title'       => $anbona_tkd['title'],
            'keywords'    => $anbona_tkd['keywords'],
            'description' => $anbona_tkd['description'],
            'icon'        => $anbona_icon_fill['url'],
            'msg'         => $anbona_tkd['title'] === ''
                ? '未读取到站点信息，请手动填写。'
                : '已填入标题 / 关键词 / 描述，可手动修改。',
        ));
        exit;
    }

    /* 提交审核：创建原生待审核文章 */
    if ($anbona_act === 'submit') {
        require_once dirname(__FILE__) . '/submit-lib.php';
        $anbona_msg = '表单校验失败，请刷新页面后重试。';
        if ($anbona_token_ok(isset($_POST['token']) ? $_POST['token'] : '')) {
            $anbona_result = anbona_submit_add_native($_POST);
            $anbona_msg = $anbona_result['msg'];
            if (!empty($anbona_result['ok'])) {
                unset($_SESSION['anbona_submit_token']);
            }
        }
        // 回填提示到页面：用 URL 参数传递短消息标识，避免跨请求保留 POST 数据
        $anbona_ok = (strpos($anbona_msg, '成功') !== false);
        $anbona_q = $anbona_ok ? 'ok' : 'err';
        $anbona_msg_enc = urlencode(base64_encode($anbona_msg));
        $anbona_target = anbona_submit_page_url();
        $anbona_sep = (strpos($anbona_target, '?') === false) ? '?' : '&';
        header('Location: ' . $anbona_target . $anbona_sep . 'anbona_msg=' . $anbona_q
            . '&anbona_text=' . $anbona_msg_enc);
        exit;
    }
}

/** 申请收录页面 URL：后台可配置，留空回退 /3.html */
function anbona_submit_page_url()
{
    global $zbp;
    $url = trim((string) anbona_opt('submit_page_url', ''));
    if ($url !== '') { return $url; }
    return rtrim((string) $zbp->host, '/') . '/3.html';
}

/**
 * 获取 TKD 后回填到"网站图标"框的图标地址。
 * 若站点根目录存在 favicon/get.php 图标代理（如 /favicon/get.php?url=xxx），优先用它，
 * 保证图标框显示的是干净的代理网址；否则回退到主题自带的本地缓存图标 URL。
 * 返回 array('url'=>string, 'proxy'=>bool)。
 */
function anbona_submit_icon_for_fill($site_url)
{
    global $zbp;
    /* 优先用请求 Host，避免站点配置里 host=localhost 时代理 URL 生成错误 */
    $host = '';
    if (isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] !== '') {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $scheme . '://' . $_SERVER['HTTP_HOST'];
    } else {
        $host = rtrim((string) $zbp->host, '/');
    }
    $proxy_file = isset($zbp->path) ? rtrim((string) $zbp->path, '/') . '/favicon/get.php' : '';
    if ($proxy_file !== '' && is_file($proxy_file) && anbona_favicon_parse($site_url)) {
        /* 保持与 /favicon/get.php 既有数据一致的未编码形式（url=https://...）。
         * 仅转义会截断 query 的 & 与 #，其余字符（含 : / ? =）原样保留。 */
        $proxy_arg = str_replace(array('&', '#'), array('%26', '%23'), $site_url);
        return array(
            'url'   => $host . '/favicon/get.php?url=' . $proxy_arg,
            'proxy' => true,
        );
    }
    $local = anbona_favicon_fetch($site_url);
    return array('url' => $local, 'proxy' => false);
}

/**
 * 文章编辑页注入主题自有字段（Z-Blog 原生 FilterMeta 会把所有 meta_ 开头的
 * POST 自动存入文章 Metas，空值自动删除，因此这里只负责输出输入框）。
 * 字段名与主题前台读取链一致：anbona_url / anbona_icon / anbona_subtitle / SEO 三件套。
 */
function anbona_nav_PostFields()
{
    global $article;
    if (!is_object($article) || $article->Type != 0) { return; }

    $fields = array(
        array('anbona_url', '网址（需带 http:// 或 https://）', '例如：https://www.baidu.com'),
        array('anbona_icon', '站点图标', '留空自动抓取 favicon，或填内置图标名 / Emoji'),
        array('anbona_subtitle', '副标题', '显示在标题下方，留空则不显示'),
        array('anbona_seo_title', 'SEO 标题', '留空则调用文章标题'),
        array('anbona_seo_keywords', 'SEO 关键词', '留空则调用文章标签'),
        array('anbona_seo_description', 'SEO 描述', '留空则调用文章摘要'),
    );
    $css = 'margin:5px 3px 0 3px;padding:5px 8px;line-height:1.6;font-size:13px;width:99%;color:#333;border:1px solid #ccd6e4;border-radius:3px;box-sizing:border-box;';
    $items = array();
    foreach ($fields as $f) {
        $name  = $f[0];
        $id    = 'meta_' . $name;
        $label = htmlspecialchars($f[1], ENT_QUOTES, 'UTF-8');
        $ph    = htmlspecialchars($f[2], ENT_QUOTES, 'UTF-8');
        $val   = isset($article->Metas->$name) ? (string) $article->Metas->$name : '';
        $val   = htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
        if ($name === 'anbona_seo_description') {
            $items[] = <<<HTML
<div class="editmod" style="margin:4px 0;"><label for="{$id}" class="editinputname">{$label}：</label><textarea name="{$id}" id="{$id}" placeholder="{$ph}" style="{$css}height:5em;">{$val}</textarea></div>
HTML;
        } else {
            $items[] = <<<HTML
<div class="editmod" style="margin:4px 0;"><label for="{$id}" class="editinputname">{$label}：</label><input type="text" name="{$id}" id="{$id}" placeholder="{$ph}" value="{$val}" style="{$css}" /></div>
HTML;
        }
    }
    $fields_html = str_replace(array("\r", "\n"), '', implode('', $items));
    echo <<<HTML
<div class="editmod anbona-post-fields" style="margin:8px 0;padding:8px 10px;border:1px solid #e3e8f0;border-radius:4px;">
<div style="font-weight:600;color:#2f5fa8;margin-bottom:4px;">安博纳导航 · 站点字段</div>
{$fields_html}
</div>
HTML;
}

/** 后台顶部菜单加入主题配置入口 */
function anbona_nav_AddMenu(&$m)
{
    global $zbp;
    array_unshift($m, MakeTopMenu(
        'root',
        '安博纳导航Nav主题配置',
        $zbp->host . 'zb_users/theme/' . anbona_id() . '/main.php?act=base_set',
        '',
        'topmenu_anbona_nav'
    ));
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

/** 配置页标签 */
function anbona_nav_SubMenu($id)
{
    $tabs = array(
        array('基础设置', 'base_set'),
        array('主题配色', 'color_set'),
        array('导航设置', 'nav_set'),
        array('SEO设置', 'seo_set'),
        array('自定义代码', 'css_set'),
        array('站点审核', 'submit_review'),
        array('关于主题', 'about'),
    );
    $items = array();
    foreach ($tabs as $t) {
        $now  = $id === $t[1] ? 'm-now' : '';
        $act  = $t[1];
        $name = $t[0];
        $items[] = <<<HTML
<a href="?act={$act}"><span class="m-left {$now}">{$name}</span></a>
HTML;
    }
    echo str_replace(array("\r", "\n"), '', implode('', $items));
}
