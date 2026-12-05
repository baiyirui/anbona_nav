<?php
/*
 * 安博纳导航Nav主题 v1.8.2 —— 提交好站（前台独立入口）
 * 访问：zb_users/theme/anbona_nav/submit-form.php
 * 表单提交到本文件自身；「获取 TKD」为同页 AJAX，服务端抓取目标站标题/关键词/描述。
 */
require_once dirname(__FILE__) . '/../../../zb_system/function/c_system_base.php';
$zbp->Load();
require_once dirname(__FILE__) . '/include.php';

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
    $anbona_tkd_icon = anbona_favicon_fetch($anbona_tkd_url);
    echo json_encode(array(
        'ok'          => true,
        'title'       => $anbona_tkd['title'],
        'keywords'    => $anbona_tkd['keywords'],
        'description' => $anbona_tkd['description'],
        'icon'        => $anbona_tkd_icon,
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

echo '<!DOCTYPE html><html lang="zh-CN" class="' . $anbona_e(anbona_html_class())
    . '" data-night-mode="' . $anbona_e(anbona_night_mode()) . '"><head><meta charset="UTF-8">';
echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
echo '<title>申请收录 - ' . $anbona_e($zbp->name) . '</title>';
echo '<link rel="icon" href="' . $anbona_e(anbona_favicon_url()) . '">';
echo '<link rel="stylesheet" href="' . $anbona_e($anbona_base . 'style/style.css?ver=1.8.2e') . '">';
echo '<link rel="stylesheet" href="' . $anbona_e($anbona_base . 'style/submit.css?ver=1.8.2e') . '">';
echo '</head><body class="' . $anbona_e(anbona_body_class() . ' anbona-submit-page') . '">';

/* 顶栏与首页共用同一套结构：LOGO + 一级分类菜单 */
echo '<header class="anbona-header"><div class="container anbona-header-inner">';
echo '<button id="anbona-menu-btn" class="anbona-menu-btn" type="button" aria-label="展开菜单">&#9776;</button>';
echo '<a class="anbona-brand" href="' . $anbona_e(anbona_brand_url()) . '" title="' . $anbona_e($zbp->name) . '">';
if ($anbona_logo) {
    echo '<img class="anbona-logo anbona-logo-day" src="' . $anbona_e($anbona_logo) . '" alt="' . $anbona_e($zbp->name) . '">';
    if ($anbona_logo_night) {
        echo '<img class="anbona-logo anbona-logo-night" src="' . $anbona_e($anbona_logo_night) . '" alt="' . $anbona_e($zbp->name) . '">';
    }
} else {
    echo '<span class="anbona-brand-mark">N</span><span class="anbona-brand-txt"><strong>'
        . $anbona_e(anbona_shortname($zbp->name)) . '</strong><small>NAV DIRECTORY</small></span>';
}
echo '</a><nav class="anbona-topnav" id="anbona-topnav"><a href="' . $anbona_e($zbp->host) . '">首页</a>';
foreach ($anbona_nav_cats as $anbona_n) {
    echo '<a href="' . $anbona_e($anbona_n->Url) . '">' . $anbona_e($anbona_n->Name) . '</a>';
}
echo '</nav></div></header>';

echo '<div class="anbona-submit-wrap">';
echo '<p class="anbona-submit-tipbar">小提示：认真填写和优质的提交内容，我们会加快审核～</p>';
echo '<div class="anbona-submit-card"><h1>申请收录</h1><p class="anbona-sub-desc">推荐优质站点，审核通过后即可展示在导航中。</p>';

if ($anbona_msg !== '') {
    echo '<div class="anbona-submit-msg ' . ($anbona_ok ? 'ok' : 'err') . '">' . $anbona_e($anbona_msg) . '</div>';
}

if (!$anbona_ok) {
    echo '<form method="post" action="" id="anbona-submit-form">';
    echo '<input type="hidden" name="token" value="' . $anbona_e($anbona_token) . '">';
    echo '<input type="hidden" name="anbona_submit" value="1">';
    echo '<div class="anbona-submit-row"><label>网站标题<span>*</span></label><input type="text" name="title" id="anbona-sub-title" maxlength="60" required placeholder="例如：站酷"></div>';
    echo '<div class="anbona-submit-row"><label>网站副标题</label><input type="text" name="subtitle" id="anbona-sub-subtitle" maxlength="80" placeholder="一句话介绍，例如：设计师互动平台"></div>';
    echo '<div class="anbona-submit-row"><label>网站图标</label><input type="text" name="icon" id="anbona-sub-icon" maxlength="64" placeholder="内置图标名或 Emoji，留空则自动获取站点图标">';
    echo '<div class="anbona-ico-picks">';
    foreach (array('star' => '精选', 'palette' => '设计', 'code' => '开发', 'book' => '学习', 'tool' => '工具', 'cloud' => '云服务', 'shop' => '电商', 'globe' => '全球', '🚀' => '🚀', '💡' => '💡', '🎨' => '🎨') as $anbona_k => $anbona_label) {
        echo '<button type="button" data-icon="' . $anbona_e($anbona_k) . '">' . $anbona_e($anbona_label) . '</button>';
    }
    echo '</div><div class="anbona-submit-note">只收内置图标名或 Emoji；留空时自动抓取目标站 favicon 并缓存到本站，不引用外站图片。</div></div>';
    echo '<div class="anbona-submit-row"><label>网站地址（带 http:// 或 https://）<span>*</span></label>';
    echo '<div class="anbona-submit-url"><input type="text" name="url" id="anbona-sub-url" maxlength="255" required placeholder="https://example.com">';
    echo '<button type="button" class="anbona-tkd-btn" id="anbona-tkd-btn">获取TKD</button></div>';
    echo '<div class="anbona-submit-note" id="anbona-tkd-msg">自动读取目标站标题、关键词与描述，填入上方字段；可手动修改。</div></div>';
    echo '<div class="anbona-submit-row"><label>所属分类<span>*</span></label><select name="cateid" required>';
    echo '<option value="0">-- 请选择分类 --</option>';
    foreach ($anbona_cats as $anbona_c) {
        echo '<option value="' . (int) $anbona_c->ID . '">' . $anbona_e($anbona_c->Name) . '</option>';
    }
    echo '</select></div>';
    echo '<div class="anbona-submit-row"><label>网站简介</label><div class="anbona-editor">';
    echo '<div class="anbona-editor-bar"><span>纯文本 · 支持换行</span><span id="anbona-intro-count">0 / 300</span></div>';
    echo '<textarea name="intro" id="anbona-intro" maxlength="300" placeholder="简单介绍站点特色，不超过 300 字"></textarea>';
    echo '</div></div>';
    echo '<button type="submit" class="anbona-submit-btn">提交审核</button>';
    echo '</form>';
}

echo '<a class="anbona-submit-back" href="' . $anbona_e($zbp->host) . '">← 返回首页</a>';
echo '</div></div>';
echo anbona_footer_render();
echo '<button id="anbona-backtop" class="anbona-backtop" type="button" aria-label="回到顶部">&#8593;</button>';
echo '<script src="' . $anbona_e($anbona_base . 'script/main.js?ver=1.8.2e') . '"></script>';
echo '<script src="' . $anbona_e($anbona_base . 'script/submit.js?ver=1.8.2e') . '"></script>';
echo anbona_footer_code();
echo '</body></html>';
