<?php
/*
 * 安博纳导航Nav主题 —— 提交好站（前台独立入口）
 * 访问：zb_users/theme/anbona_nav/submit-form.php
 * 表单提交到本文件自身，校验通过后写入投稿表等待后台审核。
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

$anbona_msg = '';
$anbona_ok = false;
if (isset($_POST['anbona_submit'], $_POST['token'])) {
    if (function_exists('hash_equals') && hash_equals($anbona_token, (string) $_POST['token'])) {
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
$anbona_base = anbona_theme_url();
$anbona_e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };

echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="UTF-8">';
echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
echo '<title>提交好站 - ' . $anbona_e($zbp->name) . '</title>';
echo '<link rel="stylesheet" href="' . $anbona_e($anbona_base . 'style/style.css?ver=1.6.0') . '">';
echo '<style>
.anbona-submit-wrap{max-width:720px;margin:38px auto 60px;padding:0 18px;}
.anbona-submit-card{background:#fff;border:1px solid rgba(210,226,252,.9);border-radius:12px;box-shadow:0 4px 20px rgba(40,80,160,.10);padding:28px 30px;}
.anbona-submit-card h1{font-size:24px;color:#1F2D44;margin:0 0 6px;}
.anbona-submit-card .anbona-sub-desc{color:#5A6B87;font-size:13px;margin:0 0 22px;}
.anbona-submit-row{margin-bottom:15px;}
.anbona-submit-row label{display:block;font-size:13px;font-weight:600;color:#1F2D44;margin-bottom:6px;}
.anbona-submit-row label span{color:#E5484D;margin-left:3px;}
.anbona-submit-row input,.anbona-submit-row select,.anbona-submit-row textarea{width:100%;padding:10px 12px;border:1px solid #D9E3F4;border-radius:7px;font-size:14px;color:#1F2D44;background:#fff;outline:none;box-sizing:border-box;}
.anbona-submit-row input:focus,.anbona-submit-row select:focus,.anbona-submit-row textarea:focus{border-color:#528BFA;box-shadow:0 0 0 3px rgba(82,139,250,.12);}
.anbona-submit-row textarea{min-height:100px;resize:vertical;line-height:1.7;}
.anbona-submit-tip{font-size:12px;color:#8995A8;margin-top:5px;line-height:1.6;}
.anbona-ico-picks{display:flex;gap:6px;flex-wrap:wrap;margin-top:7px;}
.anbona-ico-picks button{padding:5px 10px;border:1px solid #D9E3F4;border-radius:6px;background:#F7FAFF;color:#2E6FE8;font-size:12px;cursor:pointer;}
.anbona-ico-picks button:hover{border-color:#528BFA;background:#EEF4FF;}
.anbona-submit-btn{width:100%;padding:12px;border:0;border-radius:8px;background:#2E6FE8;color:#fff;font-size:15px;font-weight:600;cursor:pointer;margin-top:8px;}
.anbona-submit-btn:hover{filter:brightness(.94);}
.anbona-submit-msg{padding:12px 16px;border-radius:7px;margin-bottom:18px;font-size:13px;}
.anbona-submit-msg.ok{background:#EAF7F0;color:#1E7A4E;border:1px solid #BFE6D2;}
.anbona-submit-msg.err{background:#FFF0F0;color:#C1323A;border:1px solid #F5C7C9;}
.anbona-submit-back{display:inline-block;margin-top:16px;color:#2E6FE8;font-size:13px;}
@media(max-width:640px){.anbona-submit-card{padding:20px 18px;}}
</style></head><body>';
echo '<div class="container" style="padding:0"><header class="anbona-header"><div class="container anbona-header-inner">';
echo '<a class="anbona-brand" href="' . $anbona_e($zbp->host) . '"><span class="anbona-brand-mark">N</span>';
echo '<span class="anbona-brand-txt"><strong>' . $anbona_e($zbp->name) . '</strong><small>URL DIRECTORY</small></span></a></div></header></div>';
echo '<div class="anbona-submit-wrap"><div class="anbona-submit-card">';
echo '<h1>提交好站</h1><p class="anbona-sub-desc">推荐优质站点，站长审核通过后即可展示在导航中。</p>';

if ($anbona_msg !== '') {
    echo '<div class="anbona-submit-msg ' . ($anbona_ok ? 'ok' : 'err') . '">' . $anbona_e($anbona_msg) . '</div>';
}

if (!$anbona_ok) {
    echo '<form method="post" action="">';
    echo '<input type="hidden" name="token" value="' . $anbona_e($anbona_token) . '">';
    echo '<input type="hidden" name="anbona_submit" value="1">';
    echo '<div class="anbona-submit-row"><label>网站标题<span>*</span></label><input type="text" name="title" maxlength="60" required placeholder="例如：站酷"></div>';
    echo '<div class="anbona-submit-row"><label>网站副标题</label><input type="text" name="subtitle" maxlength="80" placeholder="一句话介绍，例如：设计师互动平台"></div>';
    echo '<div class="anbona-submit-row"><label>网站图标</label><input type="text" name="icon" id="anbona-sub-icon" maxlength="64" placeholder="内置图标名或 Emoji，留空则用首字色块">';
    echo '<div class="anbona-ico-picks">';
    foreach (array('star' => '精选', 'palette' => '设计', 'code' => '开发', 'book' => '学习', 'tool' => '工具', 'cloud' => '云服务', 'shop' => '电商', 'globe' => '全球', '🚀' => '🚀', '💡' => '💡', '🎨' => '🎨') as $anbona_k => $anbona_label) {
        echo '<button type="button" onclick="document.getElementById(\'anbona-sub-icon\').value=\'' . $anbona_e($anbona_k) . '\'">' . $anbona_e($anbona_label) . '</button>';
    }
    echo '</div><div class="anbona-submit-tip">只接受内置图标名或 Emoji，不接受图片网址，站点默认零外链。</div></div>';
    echo '<div class="anbona-submit-row"><label>网站地址<span>*</span></label><input type="text" name="url" maxlength="255" required placeholder="https://example.com"></div>';
    echo '<div class="anbona-submit-row"><label>所属分类<span>*</span></label><select name="cateid" required>';
    echo '<option value="0">-- 请选择分类 --</option>';
    foreach ($anbona_cats as $anbona_c) {
        echo '<option value="' . (int) $anbona_c->ID . '">' . $anbona_e($anbona_c->Name) . '</option>';
    }
    echo '</select></div>';
    echo '<div class="anbona-submit-row"><label>网站简介</label><textarea name="intro" maxlength="300" placeholder="简单介绍站点特色，不超过 300 字"></textarea></div>';
    echo '<button type="submit" class="anbona-submit-btn">提交审核</button>';
    echo '</form>';
}

echo '<a class="anbona-submit-back" href="' . $anbona_e($zbp->host) . '">← 返回首页</a>';
echo '</div></div></body></html>';
