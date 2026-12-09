{* Template Name: 申请收录页 * Template Type: page *}
<!DOCTYPE html>
<html lang="zh-CN" class="{php}echo anbona_html_class();{/php}" data-night-mode="{php}echo anbona_night_mode();{/php}">
<head>
{template:header}
<link rel="stylesheet" href="{$host}zb_users/theme/{$theme}/style/submit.css?ver=1.8.5">
</head>
<body class="{php}echo anbona_body_class();{/php}">
{template:topbar}
{php}
/* 申请收录页：表单 POST 到本页自身，由 Filter_Plugin_Index_Begin 的 anbona_nav_SubmitHandler 拦截处理。 */
$anbona_cats = anbona_get_cats();
$anbona_e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$anbona_side_parts = array();
$anbona_side_parts[] = '<div class="anbona-side-title"><span class="dot"></span>全部网址导航<span class="arrow">&#9662;</span></div>';
$anbona_first = isset($anbona_cats[0]) ? (int) $anbona_cats[0]->ID : 0;
foreach ($anbona_cats as $anbona_s) {
    $anbona_sid = (int) $anbona_s->ID;
    $anbona_sico = anbona_cat_icon_html($anbona_sid);
    $anbona_sico = $anbona_sico !== '' ? $anbona_sico : '<span class="anbona-side-bullet"></span>';
    $anbona_scls = $anbona_sid === $anbona_first ? 'anbona-side-item on' : 'anbona-side-item';
    $anbona_side_parts[] = '<a class="' . $anbona_scls . '" href="' . $anbona_e($anbona_s->Url)
        . '">' . $anbona_sico . $anbona_e($anbona_s->Name) . '</a>';
}
$anbona_side_html = implode('', $anbona_side_parts);

$anbona_ico_parts = array();
foreach (array('star' => '精选', 'palette' => '设计', 'code' => '开发', 'book' => '学习', 'tool' => '工具', 'cloud' => '云服务', 'shop' => '电商', 'globe' => '全球', '🚀' => '🚀', '💡' => '💡', '🎨' => '🎨') as $anbona_k => $anbona_label) {
    $anbona_ico_parts[] = '<button type="button" data-icon="' . $anbona_e($anbona_k) . '">' . $anbona_e($anbona_label) . '</button>';
}
$anbona_ico_html = implode('', $anbona_ico_parts);

$anbona_cat_parts = array();
foreach ($anbona_cats as $anbona_c) {
    $anbona_cat_parts[] = '<option value="' . (int) $anbona_c->ID . '">' . $anbona_e($anbona_c->Name) . '</option>';
}
$anbona_cats_html = implode('', $anbona_cat_parts);

if (!session_id()) { @session_start(); }
if (empty($_SESSION['anbona_submit_token'])) {
    $_SESSION['anbona_submit_token'] = bin2hex(
        function_exists('random_bytes') ? random_bytes(16) : openssl_random_pseudo_bytes(16)
    );
}
$anbona_token = $anbona_e((string) $_SESSION['anbona_submit_token']);
$anbona_action = $anbona_e($article->Url);

$anbona_msg_html = '';
if (isset($_GET['anbona_msg'], $_GET['anbona_text'])) {
    $anbona_msg_cls = $_GET['anbona_msg'] === 'ok' ? 'ok' : 'err';
    $anbona_msg_txt = isset($_GET['anbona_text'])
        ? $anbona_e(base64_decode(urldecode($_GET['anbona_text']))) : '';
    if ($anbona_msg_txt !== '') {
        $anbona_msg_html = '<div class="anbona-submit-msg ' . $anbona_msg_cls . '">' . $anbona_msg_txt . '</div>';
    }
}
{/php}
<div class="container anbona-layout">
<aside class="anbona-sidebar" data-sync="0">{$anbona_side_html}</aside>
<main class="anbona-main">
<div class="anbona-crumb"><a href="{$host}">首页</a><span>&rsaquo;</span><span>{$article.Title}</span></div>
<article class="anbona-detail">
<div class="anbona-detail-bar">
<h1>{$article.Title}</h1>
<div class="anbona-detail-meta"><span>推荐优质站点</span><span>审核通过后展示</span></div>
</div>
<div class="anbona-detail-block">
<p class="anbona-submit-tipbar">小提示：认真填写和优质的提交内容，我们会加快审核～</p>
{$anbona_msg_html}
<form method="post" action="{$anbona_action}" id="anbona-submit-form">
<input type="hidden" name="anbona_act" value="submit">
<input type="hidden" name="token" value="{$anbona_token}">
<div class="anbona-submit-row"><label>网站标题<span>*</span></label><input type="text" name="title" id="anbona-sub-title" maxlength="60" required placeholder="例如：站酷"></div>
<div class="anbona-submit-row"><label>网站副标题</label><input type="text" name="subtitle" id="anbona-sub-subtitle" maxlength="80" placeholder="一句话介绍，例如：设计师互动平台"></div>
<div class="anbona-submit-row"><label>网站图标</label><input type="text" name="icon" id="anbona-sub-icon" maxlength="500" placeholder="内置图标名 / Emoji / 图标网址，留空则自动获取"><div class="anbona-ico-picks">{$anbona_ico_html}</div><div class="anbona-submit-note">可填内置图标名、Emoji 或 http(s) 图标网址；点「获取TKD」会自动填入图标地址，也可手动修改或留空自动抓取。</div></div>
<div class="anbona-submit-row"><label>网站地址（带 http:// 或 https://）<span>*</span></label><div class="anbona-submit-url"><input type="text" name="url" id="anbona-sub-url" maxlength="255" required placeholder="https://example.com" autocomplete="off"><button type="button" class="anbona-tkd-btn" id="anbona-tkd-btn">获取TKD</button></div><div class="anbona-url-check" id="anbona-url-check" aria-live="polite"></div><div class="anbona-submit-note" id="anbona-tkd-msg">自动读取目标站标题、关键词与描述，填入上方字段；可手动修改。</div></div>
<div class="anbona-submit-row"><label>所属分类<span>*</span></label><select name="cateid" required><option value="0">-- 请选择分类 --</option>{$anbona_cats_html}</select></div>
<div class="anbona-submit-row"><label>网站简介</label><div class="anbona-editor"><div class="anbona-editor-bar"><span>纯文本 · 支持换行</span><span id="anbona-intro-count">0 / 300</span></div><textarea name="intro" id="anbona-intro" maxlength="300" placeholder="简单介绍站点特色，不超过 300 字"></textarea></div></div>
<button type="submit" class="anbona-submit-btn">提交审核</button>
</form>
</div>
</article>
</main>
</div>
<script src="{$host}zb_users/theme/{$theme}/script/submit.js?ver=1.8.5"></script>
{template:footer}
</body>
</html>
