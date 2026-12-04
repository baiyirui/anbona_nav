<?php
/*
 * 安博纳导航Nav主题 v1.8.0 —— 提交好站（前台独立入口）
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
echo '<link rel="stylesheet" href="' . $anbona_e($anbona_base . 'style/style.css?ver=1.8.0') . '">';
echo '<style>
.anbona-submit-page{padding-top:68px;background:var(--anbona-bg,#F7F9FC);}
.anbona-submit-wrap{max-width:1120px;margin:34px auto 20px;padding:0 26px;}
.anbona-submit-tipbar{max-width:460px;margin:0 0 14px;padding:13px 16px;border:1px solid #F0E3B4;border-radius:8px;background:#FFFBEF;color:#8A732F;font-size:12px;line-height:1.6;}
.anbona-submit-card{width:100%;max-width:460px;background:#fff;border:1px solid rgba(210,226,252,.9);border-radius:10px;box-shadow:0 4px 20px rgba(40,80,160,.08);padding:24px 26px 26px;}
.anbona-submit-card h1{font-size:21px;color:#1F2D44;margin:0 0 4px;}
.anbona-submit-card .anbona-sub-desc{color:#7A8699;font-size:12px;margin:0 0 20px;}
.anbona-submit-row{margin-bottom:15px;}
.anbona-submit-row label{display:block;font-size:13px;font-weight:600;color:#1F2D44;margin-bottom:6px;}
.anbona-submit-row label span{color:#E5484D;margin-left:3px;}
.anbona-submit-row input,.anbona-submit-row select,.anbona-submit-row textarea{width:100%;padding:9px 11px;border:1px solid #D9E3F4;border-radius:5px;font-size:13px;color:#1F2D44;background:#fff;outline:none;box-sizing:border-box;}
.anbona-submit-row input:focus,.anbona-submit-row select:focus,.anbona-submit-row textarea:focus{border-color:#528BFA;box-shadow:0 0 0 3px rgba(82,139,250,.10);}
.anbona-submit-row input::placeholder,.anbona-submit-row textarea::placeholder{color:#AEB7C6;}
.anbona-submit-url{display:flex;gap:8px;}
.anbona-submit-url input{flex:1;min-width:0;}
.anbona-tkd-btn{flex:0 0 96px;border:0;border-radius:5px;background:#2E6FE8;color:#fff;font-size:13px;font-weight:600;cursor:pointer;}
.anbona-tkd-btn:hover{filter:brightness(.94);}
.anbona-tkd-btn:disabled{opacity:.6;cursor:wait;}
.anbona-ico-picks{display:flex;gap:6px;flex-wrap:wrap;margin-top:7px;}
.anbona-ico-picks button{padding:4px 9px;border:1px solid #D9E3F4;border-radius:5px;background:#F7FAFF;color:#2E6FE8;font-size:12px;cursor:pointer;}
.anbona-ico-picks button:hover{border-color:#528BFA;background:#EEF4FF;}
.anbona-editor{border:1px solid #D9E3F4;border-radius:5px;overflow:hidden;}
.anbona-editor-bar{display:flex;align-items:center;justify-content:space-between;height:30px;padding:0 10px;background:#F7F9FC;border-bottom:1px solid #E4EAF4;color:#8895A8;font-size:11px;}
.anbona-editor textarea{display:block;min-height:130px;border:0;border-radius:0;resize:vertical;line-height:1.7;}
.anbona-editor textarea:focus{box-shadow:none;}
.anbona-submit-btn{width:100%;padding:11px;border:0;border-radius:6px;background:#2E6FE8;color:#fff;font-size:14px;font-weight:600;cursor:pointer;margin-top:4px;}
.anbona-submit-btn:hover{filter:brightness(.94);}
.anbona-submit-msg{padding:11px 14px;border-radius:6px;margin-bottom:16px;font-size:12px;}
.anbona-submit-msg.ok{background:#EAF7F0;color:#1E7A4E;border:1px solid #BFE6D2;}
.anbona-submit-msg.err{background:#FFF0F0;color:#C1323A;border:1px solid #F5C7C9;}
.anbona-submit-back{display:inline-block;margin-top:14px;color:#2E6FE8;font-size:12px;}
.anbona-submit-note{margin-top:7px;font-size:11px;color:#8995A8;line-height:1.6;}
@media(max-width:640px){.anbona-submit-wrap{padding:0 14px;}.anbona-submit-tipbar{max-width:none;}.anbona-submit-card{max-width:none;padding:20px 18px;}.anbona-tkd-btn{flex-basis:80px;}}
html.anbona-night .anbona-submit-page{background:#1f2430;}
html.anbona-night .anbona-submit-card{background:#262c38;border-color:#3a4150;}
html.anbona-night .anbona-submit-card h1,html.anbona-night .anbona-submit-row label{color:#e7ecf5;}
html.anbona-night .anbona-submit-row input,html.anbona-night .anbona-submit-row select,html.anbona-night .anbona-submit-row textarea{background:#1f2430;border-color:#3a4150;color:#e7ecf5;}
html.anbona-night .anbona-editor-bar{background:#202633;border-color:#3a4150;}
</style></head><body class="' . $anbona_e(anbona_body_class() . ' anbona-submit-page') . '">';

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
        echo '<button type="button" onclick="document.getElementById(\'anbona-sub-icon\').value=\'' . $anbona_e($anbona_k) . '\'">' . $anbona_e($anbona_label) . '</button>';
    }
    echo '</div><div class="anbona-submit-note">只收内置图标名或 Emoji；留空时自动抓取目标站 favicon 并缓存到本站，不引用外站图片。</div></div>';
    echo '<div class="anbona-submit-row"><label>网站地址（带 http:// 或 https://）<span>*</span></label>';
    echo '<div class="anbona-submit-url"><input type="text" name="url" id="anbona-sub-url" maxlength="255" required placeholder="https://example.com">';
    echo '<button type="button" class="anbona-tkd-btn" id="anbona-tkd-btn" onclick="anbonaFetchTkd()">获取TKD</button></div>';
    echo '<div class="anbona-submit-note" id="anbona-tkd-msg">自动读取目标站标题、关键词与描述，填入上方字段；可手动修改。</div></div>';
    echo '<div class="anbona-submit-row"><label>所属分类<span>*</span></label><select name="cateid" required>';
    echo '<option value="0">-- 请选择分类 --</option>';
    foreach ($anbona_cats as $anbona_c) {
        echo '<option value="' . (int) $anbona_c->ID . '">' . $anbona_e($anbona_c->Name) . '</option>';
    }
    echo '</select></div>';
    echo '<div class="anbona-submit-row"><label>网站简介</label><div class="anbona-editor">';
    echo '<div class="anbona-editor-bar"><span>纯文本 · 支持换行</span><span id="anbona-intro-count">0 / 300</span></div>';
    echo '<textarea name="intro" id="anbona-intro" maxlength="300" placeholder="简单介绍站点特色，不超过 300 字" oninput="document.getElementById(\'anbona-intro-count\').textContent=this.value.length+\' / 300\'"></textarea>';
    echo '</div></div>';
    echo '<button type="submit" class="anbona-submit-btn">提交审核</button>';
    echo '</form>';
}

echo '<a class="anbona-submit-back" href="' . $anbona_e($zbp->host) . '">← 返回首页</a>';
echo '</div></div>';
echo anbona_footer_render();
echo '<button id="anbona-backtop" class="anbona-backtop" type="button" aria-label="回到顶部">&#8593;</button>';
echo '<script src="' . $anbona_e($anbona_base . 'script/main.js?ver=1.8.0') . '"></script>';
echo '<script>
function anbonaSetVal(id, val){const el=document.getElementById(id);if(el&&val){el.value=val;}}
function anbonaFetchTkd(){
  const btn=document.getElementById("anbona-tkd-btn");
  const msg=document.getElementById("anbona-tkd-msg");
  const urlEl=document.getElementById("anbona-sub-url");
  if(!btn||!urlEl){return;}
  const url=urlEl.value.trim();
  if(!/^https?:\/\//i.test(url)){msg.textContent="请先填写带 http:// 或 https:// 的网址。";return;}
  btn.disabled=true;const old=btn.textContent;btn.textContent="获取中…";msg.textContent="正在读取目标站信息…";
  const fd=new FormData();fd.append("anbona_tkd","1");fd.append("url",url);
  const t=document.querySelector("#anbona-submit-form input[name=token]");if(t){fd.append("token",t.value);}
  fetch(window.location.href,{method:"POST",body:fd,credentials:"same-origin"})
    .then(function(r){return r.json();})
    .then(function(d){
      if(!d.ok){msg.textContent=d.msg||"读取失败，请手动填写。";return;}
      anbonaSetVal("anbona-sub-title",d.title);
      anbonaSetVal("anbona-sub-subtitle",d.keywords);
      anbonaSetVal("anbona-intro",d.description);
      const c=document.getElementById("anbona-intro-count");if(c){c.textContent=(d.description||"").length+" / 300";}
      msg.textContent=(d.msg||"已自动填入。")+(d.icon?" 站点图标已缓存到本站。":" 图标可在上方手动选择。");
    })
    .catch(function(){msg.textContent="读取失败，请稍后重试或手动填写。";})
    .then(function(){btn.disabled=false;btn.textContent=old;});
}
</script>';
echo anbona_footer_code();
echo '</body></html>';
