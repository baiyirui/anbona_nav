<?php
/*
 * 安博纳导航Nav主题 v1.8.6 —— 提交好站（前台独立入口）
 * 访问：zb_users/theme/anbona_nav/submit-form.php
 * 表单提交到本文件自身；「获取 TKD」为同页 AJAX，服务端抓取目标站标题/关键词/描述。
 */
require_once dirname(__FILE__) . '/../../../zb_system/function/c_system_base.php';
$zbp->Load();
require_once dirname(__FILE__) . '/function.php';

if (!$zbp->CheckPlugin(anbona_id())) {
    http_response_code(404);
    exit('Theme not active.');
}
if (!anbona_submit_on()) {
    exit('本站暂未开放提交好站。');
}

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

/* 「获取 TKD」：与表单同一入口，带同一个 session token，避免额外接口 */
if (isset($_POST['anbona_tkd'])) {
    header('Content-Type: application/json; charset=utf-8');
    if (!$anbona_token_ok(isset($_POST['token']) ? $_POST['token'] : '')) {
        echo json_encode(array('ok' => false, 'msg' => '校验失败，请刷新页面后重试。'));
        exit;
    }
    // 简单限流：同一会话 60 秒内最多 15 次抓取，避免接口被反复调用探测任意网址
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

$anbona_msg = '';
$anbona_ok = false;
if (isset($_POST['anbona_submit'], $_POST['token'])) {
    if ($anbona_token_ok($_POST['token'])) {
        $anbona_result = anbona_submit_add($_POST);
        $anbona_msg = $anbona_result['msg'];
        $anbona_ok = $anbona_result['ok'];
        if ($anbona_ok) {
            unset($_SESSION['anbona_submit_token']);
            $anbona_token = '';
        }
    } else {
        $anbona_msg = '表单校验失败，请刷新页面后重试。';
    }
}

$anbona_cats = array();
foreach ((array) $zbp->categories as $anbona_c) {
    if ((int) $anbona_c->ParentID === 0) { $anbona_cats[] = $anbona_c; }
}
$anbona_nav_cats = array_slice(anbona_get_cats(), 0, anbona_num('topnav_num', 6, 0, 12));
$anbona_logo = anbona_logo_url();
$anbona_logo_night = anbona_darklogo_url();
$anbona_base = anbona_theme_url();
$anbona_e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };

/*
 * 页面渲染（规范第 23 条）：先把转义值、循环项各自组装成字符串变量，
 * 最后用一个 Heredoc 一次性组装整页并单次输出，不再零散 echo / 点号拼接。
 */
$anbona_v = array(
    'h_class'    => $anbona_e(anbona_html_class()),
    'night'      => $anbona_e(anbona_night_mode()),
    'site'       => $anbona_e($zbp->name),
    'favicon'    => $anbona_e(anbona_favicon_url()),
    'css_main'   => $anbona_e($anbona_base . 'style/style.css?ver=1.8.6'),
    'css_submit' => $anbona_e($anbona_base . 'style/submit.css?ver=1.8.6'),
    'body'       => $anbona_e(anbona_body_class() . ' anbona-submit-page'),
    'brand'      => $anbona_e(anbona_brand_url()),
    'home'       => $anbona_e($zbp->host),
    'js_main'    => $anbona_e($anbona_base . 'script/main.js?ver=1.8.6'),
    'js_submit'  => $anbona_e($anbona_base . 'script/submit.js?ver=1.8.6'),
);

/* 顶栏 LOGO：统一走 SVG 矢量品牌，颜色随顶栏自动适配 */
$anbona_logo_html = anbona_brand_svg('安博纳导航');
$anbona_submit_url = $anbona_e($anbona_base . 'submit-form.php');
$anbona_btn_txt = $anbona_e(anbona_submit_btn_text());

/* 顶栏一级分类链接 */
$anbona_nav_parts = array();
foreach ($anbona_nav_cats as $anbona_n) {
    $anbona_n_url  = $anbona_e($anbona_n->Url);
    $anbona_n_name = $anbona_e($anbona_n->Name);
    $anbona_nav_parts[] = <<<HTML
<a href="{$anbona_n_url}">{$anbona_n_name}</a>
HTML;
}
$anbona_nav_html = str_replace(array("\r", "\n"), '', implode('', $anbona_nav_parts));

/* 内置图标快捷按钮 */
$anbona_ico_parts = array();
foreach (array('star' => '精选', 'palette' => '设计', 'code' => '开发', 'book' => '学习', 'tool' => '工具', 'cloud' => '云服务', 'shop' => '电商', 'globe' => '全球', '🚀' => '🚀', '💡' => '💡', '🎨' => '🎨') as $anbona_k => $anbona_label) {
    $anbona_k_e = $anbona_e($anbona_k);
    $anbona_l_e = $anbona_e($anbona_label);
    $anbona_ico_parts[] = <<<HTML
<button type="button" data-icon="{$anbona_k_e}">{$anbona_l_e}</button>
HTML;
}
$anbona_ico_html = str_replace(array("\r", "\n"), '', implode('', $anbona_ico_parts));

/* 分类下拉项 */
$anbona_cat_parts = array();
foreach ($anbona_cats as $anbona_c) {
    $anbona_cid   = (int) $anbona_c->ID;
    $anbona_cname = $anbona_e($anbona_c->Name);
    $anbona_cat_parts[] = <<<HTML
<option value="{$anbona_cid}">{$anbona_cname}</option>
HTML;
}
$anbona_cats_html = str_replace(array("\r", "\n"), '', implode('', $anbona_cat_parts));

/* 左侧分类栏：与详情页同款结构，分类链接指向各自分类页 */
$anbona_side_parts = array();
$anbona_side_parts[] = <<<HTML
<div class="anbona-side-title"><span class="dot"></span>全部网址导航<span class="arrow">&#9662;</span></div>
HTML;
$anbona_side_first = isset($anbona_cats[0]) ? (int) $anbona_cats[0]->ID : 0;
foreach ($anbona_cats as $anbona_s) {
    $anbona_sid   = (int) $anbona_s->ID;
    $anbona_surl  = $anbona_e($anbona_s->Url);
    $anbona_sname = $anbona_e($anbona_s->Name);
    $anbona_sico  = anbona_cat_icon_html($anbona_sid);
    $anbona_sico  = $anbona_sico !== '' ? $anbona_sico : '<span class="anbona-side-bullet"></span>';
    $anbona_scls  = $anbona_sid === $anbona_side_first ? 'anbona-side-item on' : 'anbona-side-item';
    $anbona_side_parts[] = <<<HTML
<a class="{$anbona_scls}" href="{$anbona_surl}">{$anbona_sico}{$anbona_sname}</a>
HTML;
}
$anbona_side_html = str_replace(array("\r", "\n"), '', implode('', $anbona_side_parts));

/* 提示条 */
$anbona_msg_html = '';
if ($anbona_msg !== '') {
    $anbona_msg_cls = $anbona_ok ? 'ok' : 'err';
    $anbona_msg_txt = $anbona_e($anbona_msg);
    $anbona_msg_html = <<<HTML
<div class="anbona-submit-msg {$anbona_msg_cls}">{$anbona_msg_txt}</div>
HTML;
}

/* 提交表单 */
$anbona_form_html = '';
if (!$anbona_ok) {
    $anbona_token_e = $anbona_e($anbona_token);
    $anbona_form_html = <<<HTML
<form method="post" action="" id="anbona-submit-form">
<input type="hidden" name="token" value="{$anbona_token_e}">
<input type="hidden" name="anbona_submit" value="1">
<div class="anbona-submit-row"><label>网站标题<span>*</span></label><input type="text" name="title" id="anbona-sub-title" maxlength="60" required placeholder="例如：站酷"></div>
<div class="anbona-submit-row"><label>网站副标题</label><input type="text" name="subtitle" id="anbona-sub-subtitle" maxlength="80" placeholder="一句话介绍，例如：设计师互动平台"></div>
<div class="anbona-submit-row"><label>网站图标</label><input type="text" name="icon" id="anbona-sub-icon" maxlength="500" placeholder="内置图标名 / Emoji / 图标网址，留空则自动获取"><div class="anbona-ico-picks">{$anbona_ico_html}</div><div class="anbona-submit-note">可填内置图标名、Emoji 或 http(s) 图标网址；点「获取TKD」会自动填入图标地址，也可手动修改或留空自动抓取。</div></div>
<div class="anbona-submit-row"><label>网站地址（带 http:// 或 https://）<span>*</span></label><div class="anbona-submit-url"><input type="text" name="url" id="anbona-sub-url" maxlength="255" required placeholder="https://example.com"><button type="button" class="anbona-tkd-btn" id="anbona-tkd-btn">获取TKD</button></div><div class="anbona-submit-note" id="anbona-tkd-msg">自动读取目标站标题、关键词与描述，填入上方字段；可手动修改。</div></div>
<div class="anbona-submit-row"><label>所属分类<span>*</span></label><select name="cateid" required><option value="0">-- 请选择分类 --</option>{$anbona_cats_html}</select></div>
<div class="anbona-submit-row"><label>网站简介</label><div class="anbona-editor"><div class="anbona-editor-bar"><span>纯文本 · 支持换行</span><span id="anbona-intro-count">0 / 300</span></div><textarea name="intro" id="anbona-intro" maxlength="300" placeholder="简单介绍站点特色，不超过 300 字"></textarea></div></div>
<button type="submit" class="anbona-submit-btn">提交审核</button>
</form>
HTML;
}

/* 页脚由公共渲染函数返回字符串，直接拼入页面 */
$anbona_footer_html = anbona_footer_render();
$anbona_footer_code_html = anbona_footer_code();

$anbona_page = <<<HTML
<!DOCTYPE html>
<html lang="zh-CN" class="{$anbona_v['h_class']}" data-night-mode="{$anbona_v['night']}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>申请收录 - {$anbona_v['site']}</title>
<link rel="icon" href="{$anbona_v['favicon']}">
<link rel="stylesheet" href="{$anbona_v['css_main']}">
<link rel="stylesheet" href="{$anbona_v['css_submit']}">
</head>
<body class="{$anbona_v['body']}">
<header class="anbona-header"><div class="container anbona-header-inner">
<button id="anbona-menu-btn" class="anbona-menu-btn" type="button" aria-label="展开菜单">&#9776;</button>
<a class="anbona-brand" href="{$anbona_v['brand']}" title="{$anbona_v['site']}">{$anbona_logo_html}</a>
<nav class="anbona-topnav" id="anbona-topnav"><a href="{$anbona_v['home']}" class="on">首页</a>{$anbona_nav_html}</nav>
<div class="anbona-header-right"><a class="anbona-header-btn anbona-btn-main" href="{$anbona_submit_url}">{$anbona_btn_txt}</a></div>
</div></header>
<div class="container anbona-layout">
<aside class="anbona-sidebar" data-sync="0">{$anbona_side_html}</aside>
<main class="anbona-main">
<div class="anbona-crumb"><a href="{$anbona_v['home']}">首页</a><span>&rsaquo;</span><span>申请收录</span></div>
<article class="anbona-detail">
<div class="anbona-detail-bar">
<h1>申请收录</h1>
<div class="anbona-detail-meta"><span>推荐优质站点</span><span>审核通过后展示</span></div>
</div>
<div class="anbona-detail-block">
<p class="anbona-submit-tipbar">小提示：认真填写和优质的提交内容，我们会加快审核～</p>
{$anbona_msg_html}
{$anbona_form_html}
<a class="anbona-submit-back" href="{$anbona_v['home']}">← 返回首页</a>
</div>
</article>
</main>
</div>
{$anbona_footer_html}
<button id="anbona-backtop" class="anbona-backtop" type="button" aria-label="回到顶部">&#8593;</button>
<script src="{$anbona_v['js_main']}"></script>
<script src="{$anbona_v['js_submit']}"></script>
{$anbona_footer_code_html}
</body>
</html>
HTML;
echo $anbona_page;
