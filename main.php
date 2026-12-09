<?php
/*
 * 安博纳导航Nav主题 —— 后台主题配置
 * 入口：后台顶部菜单「安博纳导航Nav主题配置」或 theme.xml 的 <path>
 */
require '../../../zb_system/function/c_system_base.php';
require '../../../zb_system/function/c_system_admin.php';
$zbp->Load();
require_once dirname(__FILE__) . '/icon-lib.php';
require_once dirname(__FILE__) . '/favicon-lib.php';
require_once dirname(__FILE__) . '/submit-lib.php';

$anbona_theme_id = basename(str_replace('\\', '/', dirname(__FILE__)));
$action = 'root';
if (!$zbp->CheckRights($action)) { $zbp->ShowError(6); die(); }
if (!$zbp->CheckPlugin($anbona_theme_id)) { $zbp->ShowError(48); die(); }

$blogtitle = '安博纳导航Nav主题配置';
$act = GetVars('act', 'GET');
if ($act === '' || $act === null) { $act = 'base_set'; }

/* ---------------- 保存设置（必须在任何输出之前） ---------------- */
if (isset($_POST['anbona_form'])) {
    if (function_exists('CheckIsRefererValid')) { CheckIsRefererValid(); }
    $c = $zbp->Config('anbona_nav');
    $form = (string) $_POST['anbona_form'];
    if ($form === 'base') {
        $act = 'base_set';
        $c->header_style  = anbona_admin_p('header_style', 'dark');
        $anbona_nm = anbona_admin_p('night_mode', 'auto');
        $c->night_mode    = in_array($anbona_nm, array('auto', 'day', 'night'), true) ? $anbona_nm : 'auto';
        $c->logo_link     = anbona_admin_p('logo_link', 'site');
        $c->home_url      = anbona_admin_p('home_url', '');
        $c->hero_title    = anbona_admin_p('hero_title', '发现好用的网站');
        $c->hero_sub      = anbona_admin_p('hero_sub', '一站收录工具、素材与灵感，打开就能用');
        $c->footer_note   = anbona_admin_p('footer_note', '发现好用的网站，让效率更高一点');
        $anbona_fstyle = anbona_admin_p('footer_style', 'simple');
        $c->footer_style  = $anbona_fstyle === 'full' ? 'full' : 'simple';
        $c->footer_intro  = anbona_admin_p('footer_intro', '');
        $c->footer_links  = anbona_admin_p('footer_links', '');
        $c->footer_qr1       = anbona_admin_p('footer_qr1', '');
        $c->footer_qr1_label = anbona_admin_p('footer_qr1_label', '扫码关注');
        $c->footer_qr2       = anbona_admin_p('footer_qr2', '');
        $c->footer_qr2_label = anbona_admin_p('footer_qr2_label', '扫码联系');
        $c->submit_on      = isset($_POST['submit_on']) ? '1' : '0';
        $c->submit_btn_text = anbona_admin_p('submit_btn_text', '申请收录');
        $c->submit_page_url = anbona_admin_p('submit_page_url', '');
        $c->favicon_on    = isset($_POST['favicon_on']) ? '1' : '0';
        $c->favicon_remote = isset($_POST['favicon_remote']) ? '1' : '0';
    } elseif ($form === 'color') {
        $act = 'color_set';
        $c->color_scheme    = anbona_admin_p('color_scheme', 'blue');
        $c->custom_primary  = anbona_admin_hex('custom_primary');
        $c->custom_accent   = anbona_admin_hex('custom_accent');
        $c->font_size       = (string) max(12, min(18, (int) anbona_admin_p('font_size', '14')));
    } elseif ($form === 'nav') {
        $act = 'nav_set';
        $c->cate_ids        = preg_replace('/[^0-9,]/', '', anbona_admin_p('cate_ids', ''));
        $c->per_cat_num     = (string) max(1, min(60, (int) anbona_admin_p('per_cat_num', '12')));
        $c->topnav_num      = (string) max(0, min(12, (int) anbona_admin_p('topnav_num', '6')));
        $c->grid_cols       = (string) max(0, min(12, (int) anbona_admin_p('grid_cols', '0')));
        $c->icon_lib_css    = anbona_admin_p('icon_lib_css', '');
        $c->cat_icons       = anbona_admin_cat_map_from_post('anbona_icon_');
        $c->cat_nums        = anbona_admin_cat_map_from_post('anbona_num_');
        $c->hotwords        = anbona_admin_p('hotwords', '0');
        $c->side_hot        = anbona_admin_p('side_hot', '0');
        $c->highlight_scroll= anbona_admin_p('highlight_scroll', '1');
        $c->link_target     = anbona_admin_p('link_target', '_blank');
    } elseif ($form === 'seo') {
        $act = 'seo_set';
        $c->seo_on          = isset($_POST['seo_on']) ? '1' : '0';
        $c->seo_title       = anbona_admin_p('seo_title', '');
        $c->seo_keywords    = anbona_admin_p('seo_keywords', '');
        $c->seo_description = anbona_admin_p('seo_description', '');
    } elseif ($form === 'css') {
        $act = 'css_set';
        $c->custom_css  = isset($_POST['custom_css']) ? (string) $_POST['custom_css'] : '';
        $c->footer_code = isset($_POST['footer_code']) ? (string) $_POST['footer_code'] : '';
    } elseif ($form === 'favicon_scan_ajax') {
        // 分批扫描：每批 10 篇，返回 JSON 供后台进度条实时显示，避免单次请求超时
        $anbona_offset = isset($_POST['offset']) ? max(0, (int) $_POST['offset']) : 0;
        $anbona_scan = anbona_favicon_scan(10, $anbona_offset);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($anbona_scan);
        exit;
    } elseif ($form === 'favicon_scan') {
        // 无 JS 降级：保持原同步扫描（可能耗时较长）
        $act = 'base_set';
        $anbona_scan = anbona_favicon_scan(10);
        $zbp->SetHint('good', '本批图标扫描完成：成功 ' . $anbona_scan['ok'] . ' 个，失败/跳过 ' . $anbona_scan['fail'] . ' 个；如需继续请再次点击');
        Redirect('main.php?act=base_set');
        exit;
    } elseif ($form === 'favicon_clear') {
        $act = 'base_set';
        $anbona_cleared = anbona_favicon_clear();
        $zbp->SetHint('good', '已清空 ' . $anbona_cleared . ' 个图标缓存文件');
        Redirect('main.php?act=base_set');
        exit;
    } elseif ($form === 'submit') {
        // 审核动作不写配置，直接处理结果后跳回审核页
        $anbona_rid = (int) anbona_admin_p('review_id', 0);
        $anbona_approve = anbona_admin_p('review_action', '') === 'approve';
        $anbona_review = anbona_submit_review($anbona_rid, $anbona_approve);
        $zbp->SetHint($anbona_review['ok'] ? 'good' : 'bad', $anbona_review['msg']);
        Redirect('main.php?act=submit_review');
        exit;
    }
    $zbp->SaveConfig('anbona_nav');
    $zbp->BuildTemplate();
    $zbp->SetHint('good', '设置已保存');
    Redirect('main.php?act=' . $act);
}

require $blogpath . 'zb_system/admin/admin_header.php';
require $blogpath . 'zb_system/admin/admin_top.php';

/* ---------------- 后台页辅助函数 ---------------- */
function anbona_admin_p($k, $d = '')
{
    return isset($_POST[$k]) ? trim((string) $_POST[$k]) : $d;
}
function anbona_admin_cfg($k, $d = '')
{
    global $zbp;
    $c = $zbp->Config('anbona_nav');
    return (is_object($c) && isset($c->$k) && $c->$k !== '') ? (string) $c->$k : $d;
}
function anbona_admin_e($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}
function anbona_admin_sel($k, $val, $def)
{
    return anbona_admin_cfg($k, $def) === (string) $val ? ' selected="selected"' : '';
}
function anbona_admin_ck($k, $def)
{
    return anbona_admin_cfg($k, $def) === '1' ? ' checked="checked"' : '';
}
function anbona_admin_hex($k)
{
    $v = trim((string) anbona_admin_p($k, ''));
    if ($v === '') { return ''; }
    if ($v[0] !== '#') { $v = '#' . $v; }
    return preg_match('/^#[0-9a-fA-F]{6}$/', $v) ? strtoupper($v) : '';
}
/** 自定义字段名校验：只允许字母开头的字母数字下划线 */
function anbona_admin_field($k, $def)
{
    $v = trim((string) anbona_admin_p($k, $def));
    return preg_match('/^[A-Za-z][A-Za-z0-9_]*$/', $v) ? $v : $def;
}
/** 读回「分类ID|值」多行配置，供后台表单回显 */
function anbona_admin_cat_map($key)
{
    $out = array();
    foreach (preg_split('/\r\n|\r|\n/', (string) anbona_admin_cfg($key, '')) as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '|') === false) { continue; }
        $p = explode('|', $line, 2);
        $id = (int) trim($p[0]);
        if ($id > 0) { $out[$id] = trim($p[1]); }
    }
    return $out;
}

/** 收集表单里 anbona_icon_ID / anbona_num_ID，写成「分类ID|值」多行文本 */
function anbona_admin_cat_map_from_post($prefix)
{
    $out = array();
    foreach ($_POST as $k => $v) {
        if (strpos($k, $prefix) !== 0) { continue; }
        $id = (int) substr($k, strlen($prefix));
        $val = trim((string) $v);
        if ($id > 0 && $val !== '') {
            $out[] = $id . '|' . str_replace(array('|', "\r", "\n"), ' ', $val);
        }
    }
    return implode("\n", $out);
}
function anbona_admin_csrf_html()
{
    global $zbp;
    if (!function_exists('CheckIsRefererValid')) { return ''; }
    $token = $zbp->GetCSRFToken();
    return <<<HTML
<input type="hidden" name="csrfToken" value="{$token}">
HTML;
}
function anbona_admin_csrf()
{
    echo anbona_admin_csrf_html();
}
function anbona_admin_SubMenu($id)
{
    $tabs = array(
        array('基础设置', 'base_set'),
        array('主题配色', 'color_set'),
        array('导航设置', 'nav_set'),
        array('SEO设置', 'seo_set'),
        array('自定义代码', 'css_set'),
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
function anbona_admin_upload_row($label, $type, $file, $tip)
{
    global $zbp;
    $dir = $zbp->usersdir . 'theme/' . basename(str_replace('\\', '/', dirname(__FILE__))) . '/image/';
    $has = is_file($dir . $file);
    $src = 'image/' . $file . '?t=' . time();
    $csrf = trim(anbona_admin_csrf_html());
    if ($has) {
        $preview = <<<HTML
<img src="{$src}" height="38" style="max-width:220px;background:#f2f5fa;padding:3px 6px;border-radius:4px" />
HTML;
    } else {
        $preview = <<<HTML
<span style="color:#999">未上传</span>
HTML;
    }
    echo <<<HTML
<tr>
<td align="center"><b>{$label}</b></td>
<td><form method="post" enctype="multipart/form-data" action="save.php?type={$type}" style="margin:0;display:flex;align-items:center;gap:8px">{$csrf}<input type="file" name="anbona_file" size="28" /><input type="submit" class="button" value="上传并保存" /></form></td>
<td>{$preview}<br/><span style="color:#999">{$tip}</span></td>
</tr>
HTML;
}
?>
<style type="text/css">
.anbona-cfg {padding:12px 16px 30px;}
.anbona-cfg h3 {font-size:15px;margin:18px 0 8px;color:#2f5fa8;}
.anbona-cfg table.tableBorder {width:100%;border-collapse:collapse;background:#fff;}
.anbona-cfg table.tableBorder th,.anbona-cfg table.tableBorder td {border:1px solid #e3e8f0;padding:9px 10px;font-size:13px;line-height:1.7;}
.anbona-cfg table.tableBorder th {background:#f5f8fd;color:#45536b;font-weight:600;text-align:center;}
.anbona-cfg input[type=text],.anbona-cfg select,.anbona-cfg textarea {border:1px solid #ccd6e4;border-radius:3px;padding:5px 8px;font-size:13px;color:#333;background:#fff;}
.anbona-cfg input[type=text] {width:70%;min-width:220px;}
.anbona-cfg textarea {width:98%;font-family:Consolas,Monaco,monospace;}
.anbona-cfg .anbona-tip {color:#8a93a3;font-size:12px;}
.anbona-cfg .anbona-save {float:none;width:auto;height:auto;margin:16px 0 0;padding:8px 30px;text-align:center;line-height:1.5;white-space:nowrap;}
.anbona-cfg .anbona-fav-ops {margin-top:7px;display:flex;gap:8px;flex-wrap:wrap;}
.anbona-cfg .anbona-fav-ops .button {float:none;width:auto;height:auto;margin:0;padding:5px 14px;text-align:center;line-height:1.5;white-space:nowrap;}
.anbona-cfg .anbona-fav-progress {margin-top:10px;max-width:420px;}
.anbona-cfg .anbona-fav-bar {height:12px;background:#e8eef6;border-radius:6px;overflow:hidden;}
.anbona-cfg .anbona-fav-bar span {display:block;height:100%;width:0;background:linear-gradient(90deg,#2e6fe8,#29eac4);transition:width .2s;}
.anbona-cfg .anbona-fav-progress p {margin:5px 0 0;color:#5a6472;font-size:12px;}
.anbona-swatches {display:flex;flex-wrap:wrap;gap:10px;margin:6px 0 12px;}
.anbona-swatch {display:flex;align-items:center;gap:6px;padding:6px 12px 6px 6px;border:1px solid #e0e6ef;border-radius:5px;cursor:pointer;font-size:13px;background:#fff;}
.anbona-swatch i {display:block;width:26px;height:26px;border-radius:4px;}
.anbona-swatch input {margin:0 2px 0 0;}
.anbona-preview {height:44px;border-radius:6px;margin:10px 0 4px;background:linear-gradient(100deg,#528BFA,#7568EC);display:flex;align-items:center;justify-content:center;color:#fff;font-size:15px;letter-spacing:1px;}
.anbona-cfg .anbona-about {background:#fff;border:1px solid #e3e8f0;border-radius:5px;padding:18px 22px;font-size:13px;line-height:2;color:#4a5568;}
.anbona-cfg .anbona-about h2 {font-size:18px;color:#2f333a;margin:0 0 8px;}
.anbona-cfg .anbona-about a {color:#227fe1;}
.anbona-cfg input[type=number] {border:1px solid #ccd6e4;border-radius:3px;padding:5px 8px;font-size:13px;}
.anbona-icon-preview {width:28px;height:28px;flex:none;display:inline-flex;align-items:center;justify-content:center;border:1px solid #e3e8f0;border-radius:5px;background:#fafbfe;color:#2f5fa8;font-size:12px;overflow:hidden;}
.anbona-ico-svg {width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;}
#anbona-icon-panel {display:none;position:fixed;inset:0;z-index:9999;background:rgba(15,30,60,.45);padding:24px;align-items:center;justify-content:center;}
#anbona-icon-panel .anbona-panel-box {width:min(820px,100%);max-height:82vh;display:flex;flex-direction:column;background:#fff;border-radius:8px;box-shadow:0 20px 60px rgba(10,30,70,.30);overflow:hidden;}
#anbona-icon-panel .anbona-panel-head {flex:none;display:flex;align-items:center;gap:10px;padding:12px 16px;border-bottom:1px solid #e3e8f0;font-weight:600;color:#2f5fa8;font-size:13px;}
#anbona-icon-panel .anbona-panel-head span {flex:1;}
#anbona-icon-search {flex:none;width:190px;padding:6px 10px;border:1px solid #d5deea;border-radius:4px;font-size:12px;outline:none;}
#anbona-icon-search:focus {border-color:#528BFA;}
.anbona-icon-grid {display:grid;grid-template-columns:repeat(auto-fill,minmax(88px,1fr));gap:8px;padding:14px 16px;overflow-y:auto;align-content:start;}
.anbona-icon-item {display:flex;flex-direction:column;align-items:center;gap:4px;padding:8px 4px;border:1px solid #e0e6ef;border-radius:5px;background:#fff;color:#45536b;font-size:12px;cursor:pointer;}
.anbona-icon-item:hover {border-color:#528BFA;color:#2f5fa8;background:#f2f7ff;}
.anbona-icon-item .anbona-ico-svg {width:22px;height:22px;}
.anbona-icon-empty {grid-column:1/-1;padding:28px;text-align:center;color:#8995a8;font-size:12px;}
.anbona-icon-foot {flex:none;margin:0;padding:8px 16px;border-top:1px solid #e3e8f0;}
</style>
<div id="divMain2">
<div class="SubMenu">
<?php anbona_admin_SubMenu($act); ?>
<a href="https://www.abn.cn/" target="_blank" rel="noopener"><span class="m-left">主题主页</span></a>
<a href="https://cp.abn.cn/" target="_blank" rel="noopener"><span class="m-left" style="color:#e4393c">演示站</span></a>
<a href="<?php echo $zbp->host; ?>" target="_blank"><span class="m-left">前台首页</span></a>
</div>

<div class="anbona-cfg">

<?php if ($act === 'base_set') { ?>
<h3>LOGO 与图标（建议 PNG 透明底，LOGO 尺寸 1000×220）</h3>
<table class="tableBorder">
<tr><th width="18%">名称</th><th width="47%">设置</th><th width="35%">当前图片 / 说明</th></tr>
<?php
anbona_admin_upload_row('顶栏 LOGO（默认亮色顶栏）', 'logo', 'logo.png', '对应 logo.png，默认顶栏使用深色文字版');
anbona_admin_upload_row('暗夜模式 LOGO（白色版）', 'darklogo', 'darklogo.png', '对应 darklogo.png，暗夜模式下自动切换');
anbona_admin_upload_row('favicon 图标（32×32）', 'favicon', 'favicon.ico', '留空则使用站点根目录 favicon.ico');
?>
</table>

<h3>基础设置</h3>
<form method="post" action="">
<?php anbona_admin_csrf(); ?>
<input type="hidden" name="anbona_form" value="base" />
<table class="tableBorder">
<tr><th width="18%">名称</th><th width="47%">设置</th><th width="35%">说明</th></tr>
<tr>
  <td align="center"><b>顶栏风格</b></td>
  <td><select name="header_style">
    <option value="dark"<?php echo anbona_admin_sel('header_style','dark','dark'); ?>>纯亮蓝顶栏（默认，白色文字与白底 LOGO）</option>
    <option value="light"<?php echo anbona_admin_sel('header_style','light','dark'); ?>>浅色半透明顶栏（用 logo.png）</option>
  </select></td>
  <td class="anbona-tip">默认顶栏为纯亮蓝、白色文字；顶栏固定在页面顶部，不随页面滚动</td>
</tr>
<tr>
  <td align="center"><b>提交好站</b></td>
  <td><label><input type="checkbox" name="submit_on" value="1"<?php echo anbona_submit_on() ? ' checked="checked"' : ''; ?> /> 允许访客提交站点</label>
  <div style="margin-top:6px"><label>顶栏按钮文字：<input type="text" name="submit_btn_text" value="<?php echo anbona_admin_e(anbona_submit_btn_text()); ?>" /></label></div>
  <div style="margin-top:6px"><label>收录页面地址：<input type="text" name="submit_page_url" value="<?php echo anbona_admin_e((string) anbona_opt('submit_page_url', '')); ?>" placeholder="留空默认 /3.html" /></label></div></td>
  <td class="anbona-tip">开启后顶栏右侧显示申请收录按钮。收录页用后台「页面管理」新建页面、模板选「申请收录页」，把该页地址填到左侧（留空默认 /3.html）。提交后到「文章管理 → 审核中」处理</td>
</tr>
<tr>
  <td align="center"><b>自动站点图标</b></td>
  <td><label><input type="checkbox" name="favicon_on" value="1"<?php echo anbona_favicon_on() ? ' checked="checked"' : ''; ?> /> 自动抓取并缓存网址 favicon</label>
<?php if (anbona_favicon_on()) { ?>
    <div class="anbona-fav-ops">
      <button type="button" class="button" id="anbona-fav-scan-btn" onclick="anbonaFavScanStart()">扫描并抓取图标（分批自动进行）</button>
      <button type="submit" form="anbona-fav-clear-form" class="button">清空图标缓存</button>
    </div>
    <div id="anbona-fav-progress" class="anbona-fav-progress" style="display:none">
      <div class="anbona-fav-bar"><span id="anbona-fav-bar-inner"></span></div>
      <p id="anbona-fav-progress-text">准备中…</p>
    </div>
    <noscript><button type="submit" form="anbona-fav-scan-form" class="button">扫描并抓取图标（无脚本降级，每批 10 篇）</button></noscript>
<?php } ?>
  </td>
  <td class="anbona-tip">手动填写的站点图标字段优先；留空时按域名缓存到 <code>zb_users/theme/<?php echo anbona_admin_e($anbona_theme_id); ?>/cache/favicon/</code>。缓存未命中时，前台自动回退目标站 <code>/favicon.ico</code>（外站兜底，可在下方关闭）。</td>
</tr>
<tr>
  <td align="center"><b>图标外站兜底</b></td>
  <td><label><input type="checkbox" name="favicon_remote" value="1"<?php echo anbona_on('favicon_remote', 1) ? ' checked="checked"' : ''; ?> /> 缓存失败时前台调用目标站 favicon</label></td>
  <td class="anbona-tip">开启后，即使本地没缓存到图标，前台也会显示对应网站的图标（会请求目标站 /favicon.ico）。关闭则显示首字色块，前台零外链。</td>
</tr>
<tr>
  <td align="center"><b>暗夜模式选项</b></td>
  <td>
    <?php $anbona_nm = anbona_admin_cfg('night_mode','auto'); ?>
    <label style="margin-right:12px;white-space:nowrap"><input type="radio" name="night_mode" value="auto"<?php echo $anbona_nm === 'auto' ? ' checked="checked"' : ''; ?> /> 自动切换（22点到6点换成暗夜模式）</label>
    <label style="margin-right:12px;white-space:nowrap"><input type="radio" name="night_mode" value="day"<?php echo $anbona_nm === 'day' ? ' checked="checked"' : ''; ?> /> 强制为白天模式</label>
    <label style="white-space:nowrap"><input type="radio" name="night_mode" value="night"<?php echo $anbona_nm === 'night' ? ' checked="checked"' : ''; ?> /> 强制为暗夜模式</label>
  </td>
  <td class="anbona-tip">暗夜模式可关闭，可强制设置白天或黑夜模式；暗夜下顶栏自动切换为白色版 LOGO（darklogo.png）</td>
</tr>
<tr>
  <td align="center"><b>LOGO 点击跳转</b></td>
  <td><select name="logo_link">
    <option value="site"<?php echo anbona_admin_sel('logo_link','site','site'); ?>>导航站首页</option>
    <option value="home"<?php echo anbona_admin_sel('logo_link','home','site'); ?>>主站（当前站点首页或自填地址）</option>
  </select></td>
  <td class="anbona-tip">建议保留「导航站首页」，否则导航站无法一键回首页</td>
</tr>
<tr>
  <td align="center"><b>主站地址 / 主题主页</b></td>
  <td><input type="text" name="home_url" value="<?php echo anbona_admin_e(anbona_admin_cfg('home_url','')); ?>" placeholder="留空则使用当前站点首页" /></td>
  <td class="anbona-tip">顶栏「主站」按钮与页脚「返回主站」；留空时指向当前站点首页，不写死开发者站点</td>
</tr>
<tr>
  <td align="center"><b>首页大标题</b></td>
  <td><input type="text" name="hero_title" value="<?php echo anbona_admin_e(anbona_admin_cfg('hero_title','发现好用的网站')); ?>" /></td>
  <td class="anbona-tip">搜索横幅主标题</td>
</tr>
<tr>
  <td align="center"><b>首页副标题</b></td>
  <td><input type="text" name="hero_sub" value="<?php echo anbona_admin_e(anbona_admin_cfg('hero_sub','一站收录工具、素材与灵感，打开就能用')); ?>" /></td>
  <td class="anbona-tip">搜索横幅副标题</td>
</tr>
<tr>
  <td align="center"><b>页脚说明</b></td>
  <td><input type="text" name="footer_note" value="<?php echo anbona_admin_e(anbona_admin_cfg('footer_note','发现好用的网站，让效率更高一点')); ?>" /></td>
  <td class="anbona-tip">显示在版权行</td>
</tr>
<tr>
  <td align="center"><b>页脚样式</b></td>
  <td><select name="footer_style">
    <option value="simple"<?php echo anbona_admin_sel('footer_style','simple','simple'); ?>>简介款（默认，版权两行）</option>
    <option value="full"<?php echo anbona_admin_sel('footer_style','full','simple'); ?>>完整款（站点介绍 + 友情链接 + 二维码）</option>
  </select></td>
  <td class="anbona-tip">全站页脚与「提交好站」页同步生效；默认简介款，内容由下方配置项填写</td>
</tr>
<tr>
  <td align="center"><b>完整款 · 站点介绍</b></td>
  <td><textarea name="footer_intro" rows="3" style="width:98%;box-sizing:border-box;padding:6px;font-size:13px;" placeholder="一句话介绍你的站点，留空则不显示"><?php echo anbona_admin_e(anbona_admin_cfg('footer_intro','')); ?></textarea></td>
  <td class="anbona-tip">显示在完整款页脚左侧 LOGO 下方</td>
</tr>
<tr>
  <td align="center"><b>完整款 · 友情链接</b></td>
  <td><textarea name="footer_links" rows="6" style="width:98%;box-sizing:border-box;padding:6px;font-size:13px;" placeholder="每行一条：名称|https://网址"><?php echo anbona_admin_e(anbona_admin_cfg('footer_links','')); ?></textarea></td>
  <td class="anbona-tip">格式：名称|网址，一行一条；只收 http(s) 地址，最多 40 条，留空则不显示链接区</td>
</tr>
<tr>
  <td align="center"><b>完整款 · 二维码</b></td>
  <td>
    <div style="margin-bottom:6px"><input type="text" name="footer_qr1" value="<?php echo anbona_admin_e(anbona_admin_cfg('footer_qr1','')); ?>" placeholder="二维码图片地址 1（本站附件）" style="width:98%" /></div>
    <div style="margin-bottom:6px"><input type="text" name="footer_qr1_label" value="<?php echo anbona_admin_e(anbona_admin_cfg('footer_qr1_label','扫码关注')); ?>" placeholder="二维码文字 1" style="width:98%" /></div>
    <div style="margin-bottom:6px"><input type="text" name="footer_qr2" value="<?php echo anbona_admin_e(anbona_admin_cfg('footer_qr2','')); ?>" placeholder="二维码图片地址 2（本站附件）" style="width:98%" /></div>
    <input type="text" name="footer_qr2_label" value="<?php echo anbona_admin_e(anbona_admin_cfg('footer_qr2_label','扫码联系')); ?>" placeholder="二维码文字 2" style="width:98%" />
  </td>
  <td class="anbona-tip">只接受本站路径或本站域名下的图片地址；先把二维码上传到本站附件再填地址，留空则不显示</td>
</tr>
</table>
<input type="submit" class="button anbona-save" value="保存基础设置" />
</form>
<?php if (anbona_favicon_on()) { ?>
<!-- 按钮已移至「自动站点图标」行内，此处仅保留提交用表单（form 属性关联），避免 form 嵌套 -->
<form method="post" action="" id="anbona-fav-scan-form" style="display:none">
  <?php anbona_admin_csrf(); ?>
  <input type="hidden" name="anbona_form" value="favicon_scan" />
</form>
<form method="post" action="" id="anbona-fav-clear-form" style="display:none">
  <?php anbona_admin_csrf(); ?>
  <input type="hidden" name="anbona_form" value="favicon_clear" />
</form>
<?php } ?>
<?php } ?>

<?php if ($act === 'color_set') { ?>
<h3>主题配色</h3>
<form method="post" action="">
<?php anbona_admin_csrf(); ?>
<input type="hidden" name="anbona_form" value="color" />
<table class="tableBorder">
<tr><th width="18%">名称</th><th width="82%">设置</th></tr>
<tr>
  <td align="center"><b>配色方案</b></td>
  <td>
    <div class="anbona-swatches">
    <?php
    $anbona_pal = array(
      'blue'   => array('经典蓝（默认）','#528BFA'),
      'teal'   => array('孔雀蓝','#00A3AD'),
      'violet' => array('星云紫','#7C5CE7'),
      'green'  => array('青竹绿','#10A37F'),
      'coral'  => array('珊瑚红','#E5546B'),
      'ink'    => array('石墨黑','#3B4453'),
    );
    $anbona_cur = anbona_admin_cfg('color_scheme','blue');
    $anbona_swatches = array();
    foreach ($anbona_pal as $k => $v) {
      $anbona_ck = $anbona_cur === $k ? ' checked="checked"' : '';
      $anbona_c_label = $v[0];
      $anbona_c_color = $v[1];
      $anbona_swatches[] = <<<HTML
<label class="anbona-swatch"><input type="radio" name="color_scheme" value="{$k}"{$anbona_ck} /><i style="background:{$anbona_c_color}"></i>{$anbona_c_label}</label>
HTML;
    }
    echo str_replace(array("\r", "\n"), '', implode('', $anbona_swatches));
    ?>
    </div>
    <div class="anbona-tip">选择后，顶栏、分类高亮、卡片描边、按钮、横幅渐变会整体换色。</div>
  </td>
</tr>
<tr>
  <td align="center"><b>自定义主色</b></td>
  <td><input type="text" name="custom_primary" value="<?php echo anbona_admin_e(anbona_admin_cfg('custom_primary','')); ?>" placeholder="#528BFA" />
  <span class="anbona-tip">填 6 位 HEX（可不带 #）会覆盖上面方案的主色；留空则使用方案色</span></td>
</tr>
<tr>
  <td align="center"><b>自定义强调色</b></td>
  <td><input type="text" name="custom_accent" value="<?php echo anbona_admin_e(anbona_admin_cfg('custom_accent','')); ?>" placeholder="#12B8A6" />
  <span class="anbona-tip">用于搜索按钮、左侧当前分类高亮、推荐标签（默认松石青 #12B8A6）</span></td>
</tr>
<tr>
  <td align="center"><b>全局字号</b></td>
  <td><select name="font_size">
    <?php foreach (array('14','15','16') as $fz) { ?>
    <option value="<?php echo $fz; ?>"<?php echo anbona_admin_sel('font_size',$fz,'14'); ?>><?php echo $fz; ?> px<?php echo $fz === '14' ? '（推荐）' : ''; ?></option>
    <?php } ?>
  </select>
  <span class="anbona-tip">菜单、分类、卡片标题与描述会按此基准整体缩放</span></td>
</tr>
</table>
<input type="submit" class="button anbona-save" value="保存配色" />
</form>
<?php } ?>

<?php if ($act === 'nav_set') { ?>
<h3>导航与首页调用</h3>
<form method="post" action="">
<?php anbona_admin_csrf(); ?>
<input type="hidden" name="anbona_form" value="nav" />
<table class="tableBorder">
<tr><th width="18%">名称</th><th width="82%">设置</th></tr>
<tr>
  <td align="center"><b>首页分类调用</b></td>
  <td><input type="text" name="cate_ids" value="<?php echo anbona_admin_e(anbona_admin_cfg('cate_ids','')); ?>" placeholder="例如 1,2,3,10,14" />
  <div class="anbona-tip">填分类 ID，用英文逗号分隔，按填写顺序显示；<b>留空 = 自动调用全部一级分类</b>。
  <?php
  $anbona_ids = array();
  if (isset($zbp->categories) && is_array($zbp->categories)) {
      foreach ($zbp->categories as $anbona_c) {
          if ((int) $anbona_c->ParentID === 0) { $anbona_ids[] = (int) $anbona_c->ID . ':' . htmlspecialchars($anbona_c->Name); }
      }
  }
  if (count($anbona_ids)) {
      $anbona_ids_html = implode('　', $anbona_ids);
      echo <<<HTML
<br/>本站一级分类：{$anbona_ids_html}
HTML;
  }
  ?>
  </div></td>
</tr>
<tr>
  <td align="center"><b>每分类内容数量</b></td>
  <td><input type="text" name="per_cat_num" value="<?php echo anbona_admin_e(anbona_admin_cfg('per_cat_num','12')); ?>" style="width:80px;min-width:80px" />
  <span class="anbona-tip">全局默认值：首页每个分类分区显示的网址／文章条数，1–60；下方表格可按分类单独覆盖</span></td>
</tr>
<tr>
  <td align="center"><b>网址块列数</b></td>
  <td><select name="grid_cols">
    <?php
    $anbona_cols = array('0' => '自适应（按屏宽自动排布，默认）', '2' => '2 列', '3' => '3 列', '4' => '4 列', '5' => '5 列', '6' => '6 列', '8' => '8 列', '10' => '10 列');
    $anbona_cols_html = array();
    foreach ($anbona_cols as $k => $v) {
        $anbona_c_sel = anbona_admin_sel('grid_cols', $k, '0');
        $anbona_cols_html[] = <<<HTML
<option value="{$k}"{$anbona_c_sel}>{$v}</option>
HTML;
    }
    echo str_replace(array("\r", "\n"), '', implode('', $anbona_cols_html));
    ?>
  </select>
  <div class="anbona-tip">网址块列表一行显示的个数；手机端固定 2 列、平板最多 3 列，避免挤成一团</div></td>
</tr>
<tr>
  <td align="center"><b>通用图标库 CSS</b></td>
  <td><input type="text" name="icon_lib_css" value="<?php echo anbona_admin_e(anbona_admin_cfg('icon_lib_css','')); ?>" placeholder="style/iconfont.css" />
  <div class="anbona-tip">使用自托管图标库：先把 CSS 与字体文件放到主题目录，再填主题内相对路径（如 <code>style/iconfont.css</code>），并在下方分类图标里填对应 class（如 <code>iconfont icon-ai</code>）。<b>留空则零外链</b>，只用主题内置图标；请勿填写外站 CSS 地址。</div></td>
</tr>
<tr>
  <td align="center"><b>顶栏菜单分类数</b></td>
  <td><input type="text" name="topnav_num" value="<?php echo anbona_admin_e(anbona_admin_cfg('topnav_num','6')); ?>" style="width:80px;min-width:80px" />
  <span class="anbona-tip">0 = 顶栏只保留「首页」</span></td>
</tr>
<tr>
  <td align="center"><b>搜索区热词</b></td>
  <td><label><input type="checkbox" name="hotwords" value="1"<?php echo anbona_admin_ck('hotwords','1'); ?> /> 显示「快速直达」热词</label></td>
</tr>
<tr>
  <td align="center"><b>左侧热门推荐</b></td>
  <td><label><input type="checkbox" name="side_hot" value="1"<?php echo anbona_admin_ck('side_hot','1'); ?> /> 在分类栏顶部显示「热门推荐」</label></td>
</tr>
<tr>
  <td align="center"><b>分类高亮随滚动联动</b></td>
  <td><label><input type="checkbox" name="highlight_scroll" value="1"<?php echo anbona_admin_ck('highlight_scroll','1'); ?> /> 允许滚动时自动切换当前分类</label>
  <div class="anbona-tip">默认开启：滚动到哪个分类，左侧自动高亮对应菜单并把它滚动到可视区；高亮始终只有一个。</div></td>
</tr>
<tr>
  <td align="center"><b>网址打开方式</b></td>
  <td><select name="link_target">
    <option value="_blank"<?php echo anbona_admin_sel('link_target','_blank','_blank'); ?>>新窗口打开（默认）</option>
    <option value="_self"<?php echo anbona_admin_sel('link_target','_self','_blank'); ?>>当前窗口打开</option>
  </select></td>
</tr>
</table>

<h3>分类图标与显示数量</h3>
<div class="anbona-tip" style="margin-bottom:8px">图标可填：内置图标名（点「选内置图标」）、自托管图标库 class、站内图片路径或 Emoji；显示条数留空则用上面的全局默认值。均按分类 ID 保存。</div>
<?php
$anbona_icon_map   = anbona_admin_cat_map('cat_icons');
$anbona_num_map    = anbona_admin_cat_map('cat_nums');
$anbona_admin_cats = array();
if (isset($zbp->categories) && is_array($zbp->categories)) {
    foreach ($zbp->categories as $anbona_c) {
        if ((int) $anbona_c->ParentID === 0) { $anbona_admin_cats[] = $anbona_c; }
    }
}
$anbona_default_num = anbona_admin_e(anbona_admin_cfg('per_cat_num', '12'));
?>
<table class="tableBorder">
<tr><th width="18%">分类</th><th width="57%">图标</th><th width="25%">显示条数</th></tr>
<?php if (count($anbona_admin_cats) === 0) { ?>
<tr><td colspan="3" class="anbona-tip">暂无一级分类，请先在后台「分类管理」创建。</td></tr>
<?php } ?>
<?php foreach ($anbona_admin_cats as $anbona_c) {
    $cid = (int) $anbona_c->ID;
    $iv  = isset($anbona_icon_map[$cid]) ? $anbona_icon_map[$cid] : '';
    $nv  = isset($anbona_num_map[$cid]) ? $anbona_num_map[$cid] : '';
    $svg = $iv !== '' ? anbona_icon_svg($iv) : '';
    $prev = $svg !== '' ? $svg : ($iv !== '' ? anbona_admin_e($iv) : '—');
    $cname = anbona_admin_e($anbona_c->Name);
    $iv_e  = anbona_admin_e($iv);
    $nv_e  = anbona_admin_e($nv);
    echo <<<HTML
<tr>
<td align="center"><b>{$cname}</b><br/><span class="anbona-tip">ID {$cid}</span></td>
<td><div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap"><span class="anbona-icon-preview" id="anbona_prev_{$cid}">{$prev}</span><input type="text" name="anbona_icon_{$cid}" id="anbona_icon_{$cid}" value="{$iv_e}" placeholder="内置名 / class / 站内图片路径 / Emoji" oninput="anbonaIconInput({$cid},this.value)" style="flex:1;min-width:200px" /><button type="button" class="button" onclick="anbonaOpenIcons({$cid})">选内置图标</button></div></td>
<td><input type="number" name="anbona_num_{$cid}" value="{$nv_e}" min="1" max="60" placeholder="留空用全局 {$anbona_default_num}" style="width:120px" /> <span class="anbona-tip">条</span></td>
</tr>
HTML;
} ?>
</table>

<div id="anbona-icon-panel">
  <div class="anbona-panel-box">
    <div class="anbona-panel-head">
      <span>选择内置图标（点击填入当前分类）</span>
      <input type="text" id="anbona-icon-search" placeholder="搜索图标名称..." oninput="anbonaFilterIcons(this.value)" />
      <button type="button" class="button" onclick="anbonaCloseIcons()">关闭</button>
    </div>
    <div class="anbona-icon-grid" id="anbona-icon-grid">
      <?php foreach (anbona_icon_paths() as $anbona_ik => $anbona_iv) { ?>
      <button type="button" class="anbona-icon-item" data-icon="<?php echo anbona_admin_e($anbona_ik); ?>" onclick="anbonaSetIcon('<?php echo anbona_admin_e($anbona_ik); ?>')">
        <?php echo anbona_icon_svg($anbona_ik); ?><span><?php echo anbona_admin_e($anbona_iv[0]); ?></span>
      </button>
      <?php } ?>
      <div class="anbona-icon-empty" id="anbona-icon-empty" style="display:none">没有匹配的图标</div>
    </div>
    <div class="anbona-tip anbona-icon-foot">内置 50 款原创线条图标，随文字颜色变化、零外链；也可直接填自托管图标库 class、站内图片路径或 Emoji。</div>
  </div>
</div>

<input type="submit" class="button anbona-save" value="保存导航设置" />
</form>
<?php } ?>

<?php if ($act === 'seo_set') { ?>
<h3>SEO 设置</h3>
<form method="post" action="">
<?php anbona_admin_csrf(); ?>
<input type="hidden" name="anbona_form" value="seo" />
<table class="tableBorder">
<tr><th width="18%">名称</th><th width="47%">设置</th><th width="35%">说明</th></tr>
<tr>
  <td align="center"><b>SEO功能总开关</b></td>
  <td><label><input type="checkbox" name="seo_on" value="1"<?php echo anbona_admin_ck('seo_on','0'); ?> /> 开启 SEO 设置</label></td>
  <td class="anbona-tip">开启后以下功能才能生效；关闭时首页沿用系统默认标题与描述</td>
</tr>
<tr>
  <td align="center"><b>首页标题</b></td>
  <td><input type="text" name="seo_title" value="<?php echo anbona_admin_e(anbona_admin_cfg('seo_title','')); ?>" placeholder="留空则使用系统默认标题" /></td>
  <td class="anbona-tip">填写网站首页标题，仅替换首页 &lt;title&gt;</td>
</tr>
<tr>
  <td align="center"><b>首页关键词</b></td>
  <td><textarea name="seo_keywords" rows="3" placeholder="网址导航,AI工具,设计素材"><?php echo anbona_admin_e(anbona_admin_cfg('seo_keywords','')); ?></textarea></td>
  <td class="anbona-tip">填写网站首页关键词，多个用英文逗号隔开</td>
</tr>
<tr>
  <td align="center"><b>首页描述</b></td>
  <td><textarea name="seo_description" rows="4" placeholder="一站收录好用的网站、工具与灵感"><?php echo anbona_admin_e(anbona_admin_cfg('seo_description','')); ?></textarea></td>
  <td class="anbona-tip">填写网站首页描述，输出到 meta description</td>
</tr>
<tr>
  <td align="center"><b>其它SEO</b></td>
  <td colspan="2" class="anbona-tip">温馨提示：文章页、分类页、标签页、页面的 SEO 由 Z-BlogPHP 与主题模板共同处理，在对应的文章编辑、分类编辑、标签编辑、页面编辑里填写标题／关键词／描述即可。本页设置只对首页生效。</td>
</tr>
</table>
<input type="submit" class="button anbona-save" value="保存SEO设置" />
</form>
<?php } ?>

<?php if ($act === 'css_set') { ?>
<h3>自定义 CSS 与页脚代码</h3>
<form method="post" action="">
<?php anbona_admin_csrf(); ?>
<input type="hidden" name="anbona_form" value="css" />
<table class="tableBorder">
<tr><th width="18%">名称</th><th width="82%">设置</th></tr>
<tr>
  <td align="center"><b>自定义 CSS</b></td>
  <td><textarea name="custom_css" rows="10" placeholder=".anbona-hero h1{letter-spacing:2px;}"><?php echo anbona_admin_e(anbona_admin_cfg('custom_css','')); ?></textarea>
  <div class="anbona-tip">输出在主题 CSS 变量之后，可覆盖任意样式；请勿写入 &lt;style&gt; 标签</div></td>
</tr>
<tr>
  <td align="center"><b>页脚统计代码</b></td>
  <td><textarea name="footer_code" rows="6" placeholder="百度统计 / CNZZ 等代码"><?php echo anbona_admin_e(anbona_admin_cfg('footer_code','')); ?></textarea></td>
</tr>
</table>
<input type="submit" class="button anbona-save" value="保存代码" />
</form>
<?php } ?>

<?php if ($act === 'submit_review') { ?>
<?php
anbona_submit_ensure_table();
$anbona_pending = anbona_submit_list(0, 100);
$anbona_handled = array_merge(anbona_submit_list(1, 50), anbona_submit_list(2, 50));
$anbona_catname = array();
foreach ((array) $zbp->categories as $anbona_c) {
    $anbona_catname[(int) $anbona_c->ID] = $anbona_c->Name;
}
?>
<h3>站点审核（旧版投稿记录）</h3>
<div class="anbona-tip" style="margin-bottom:10px">
  现在的申请收录页已改为 Z-Blog 原生流程：访客提交后生成一篇「审核中」文章，请到 <b>文章管理 → 审核中</b> 审核，通过后点发布即可上网，网址与图标存在 <code>anbona_url</code> / <code>anbona_icon</code> 字段。
  本页仅显示旧版主题自建表的历史投稿记录（提交入口原为 <code><?php echo anbona_admin_e($zbp->host . 'zb_users/theme/' . $anbona_theme_id . '/submit-form.php'); ?></code>，现已弃用）。
</div>
<table class="tableBorder">
<tr><th width="6%">ID</th><th width="24%">站点</th><th width="10%">分类</th><th width="22%">网址</th><th width="8%">图标</th><th width="12%">提交时间</th><th width="18%">操作</th></tr>
<?php if (count($anbona_pending) === 0) { ?>
<tr><td colspan="7" class="anbona-tip">暂无待审核投稿。</td></tr>
<?php } ?>
<?php foreach ($anbona_pending as $anbona_row) { ?>
<tr>
  <td align="center"><?php echo (int) $anbona_row['id']; ?></td>
  <td><b><?php echo anbona_admin_e($anbona_row['title']); ?></b><br/><span class="anbona-tip"><?php echo anbona_admin_e($anbona_row['subtitle']); ?></span><br/><span class="anbona-tip"><?php echo anbona_admin_e($anbona_row['intro']); ?></span></td>
  <td><?php echo anbona_admin_e(isset($anbona_catname[(int) $anbona_row['cateid']]) ? $anbona_catname[(int) $anbona_row['cateid']] : ('ID ' . (int) $anbona_row['cateid'])); ?></td>
  <td><a href="<?php echo anbona_admin_e($anbona_row['url']); ?>" target="_blank" rel="noopener noreferrer"><?php echo anbona_admin_e($anbona_row['url']); ?></a></td>
  <td><?php echo anbona_admin_e($anbona_row['icon'] !== '' ? $anbona_row['icon'] : '—'); ?></td>
  <td><?php echo date('Y-m-d H:i', (int) $anbona_row['addtime']); ?></td>
  <td>
    <form method="post" action="" style="display:inline">
      <?php anbona_admin_csrf(); ?>
      <input type="hidden" name="anbona_form" value="submit" />
      <input type="hidden" name="review_id" value="<?php echo (int) $anbona_row['id']; ?>" />
      <input type="hidden" name="review_action" value="approve" />
      <input type="submit" class="button" value="通过" />
    </form>
    <form method="post" action="" style="display:inline">
      <?php anbona_admin_csrf(); ?>
      <input type="hidden" name="anbona_form" value="submit" />
      <input type="hidden" name="review_id" value="<?php echo (int) $anbona_row['id']; ?>" />
      <input type="hidden" name="review_action" value="reject" />
      <input type="submit" class="button" value="拒绝" />
    </form>
  </td>
</tr>
<?php } ?>
</table>

<h3 style="margin-top:22px">已处理记录</h3>
<table class="tableBorder">
<tr><th width="8%">ID</th><th width="34%">站点</th><th width="14%">状态</th><th width="14%">文章 ID</th><th width="30%">提交时间</th></tr>
<?php if (count($anbona_handled) === 0) { ?>
<tr><td colspan="5" class="anbona-tip">暂无已处理记录。</td></tr>
<?php } ?>
<?php foreach ($anbona_handled as $anbona_row) { ?>
<tr>
  <td align="center"><?php echo (int) $anbona_row['id']; ?></td>
  <td><?php echo anbona_admin_e($anbona_row['title']); ?></td>
  <td><?php echo (int) $anbona_row['status'] === 1 ? '已通过' : '已拒绝'; ?></td>
  <td><?php echo (int) $anbona_row['postid'] > 0 ? (int) $anbona_row['postid'] : '—'; ?></td>
  <td><?php echo date('Y-m-d H:i', (int) $anbona_row['addtime']); ?></td>
</tr>
<?php } ?>
</table>
<?php } ?>

<?php if ($act === 'about') { ?>
<div class="anbona-about">
<h2>安博纳导航Nav主题 v1.8.5</h2>
<p>一套完全原创、基于 Z-BlogPHP 的全屏自适应网址导航主题：纯亮蓝顶栏与极浅蓝白搜索横幅、固定左侧分类航道、原创几何插画与线条图标、自适应网址卡片网格，并内置完整的后台主题配置。</p>
<p><b>演示站：</b><a href="https://cp.abn.cn/" target="_blank" rel="noopener">https://cp.abn.cn/</a>　　<b>主题主页：</b><a href="https://www.abn.cn/" target="_blank" rel="noopener">https://www.abn.cn/</a></p>
<p><b>功能亮点</b></p>
<p>1. 全屏自适应，卡片按屏宽自动排布；桌面 / 平板 / 手机一套样式。<br/>
2. 顶栏与左侧分类栏滚动时保持可见，当前分类高亮随滚动自动跟随且始终只有一个，侧栏无可见滚动条。<br/>
3. LOGO / 暗黑 LOGO / favicon 后台上传；6 套主题配色 + 自定义主色、强调色；全局字号可调。<br/>
4. 首页分类调用、每分类网址数量、顶栏菜单数、热词、热门推荐、滚动高亮、打开方式均可配置。<br/>
5. 自有字段体系：网址 <code>anbona_url</code>、站点图标 <code>anbona_icon</code>，字段名可在「基础设置」中按需修改，方便接入站点既有数据。<br/>
6. 网址详情页（站点信息 / 站点介绍 / 相似站点），首页卡片点标题直达网址、点区块进入详情；搜索横幅为极浅蓝白纯 CSS 渐变，干净通透。<br/>
7. 样式、脚本、插画与 50 款分类图标全部原创 CSS/SVG，默认零外链，系统字体栈与 Noto Sans SC（SIL OFL）免费可商用。<br/>
8. 暗夜模式：基础设置可选「自动切换（22点到6点）/ 强制白天 / 强制暗夜」，暗夜下顶栏自动使用白色版 LOGO。<br/>
9. SEO 设置：首页标题 / 关键词 / 描述，带总开关，仅对首页生效。<br/>
10. 分类图标：内置图标弹窗选择器（支持名称搜索），也可填自托管图标库 class、站内图片路径或 Emoji。<br/>
11. 网址块列数（2–10 列或自适应）与每分类显示条数（全局默认 + 逐分类覆盖）均可后台配置。<br/>
12. 提交好站：访客通过主题内 <code>submit-form.php</code> 提交站点，后台「站点审核」通过后自动发布为导航文章。</p>
<p><b>数据字段说明</b>：网址跳转地址 = 文章自定义字段 <code>anbona_url</code>（留空跳文章页）；站点图标 = <code>anbona_icon</code>（留空自动取标题首字生成彩色图标）；两个字段名均可在「基础设置」中修改；一级分类自动作为首页分区与左侧航道。</p>
<p><b>提示</b>：站点开启 CDN / EdgeOne 时，建议把 <code>/zb_system/*</code> 设为不缓存；修改主题后如样式未更新，请刷新 CDN 缓存（样式链接已带 ?ver=1.8.5）。</p>
</div>
<?php } ?>

</div>
</div>
<script type="text/javascript">
ActiveTopMenu("topmenu_anbona_nav");
/* 分批抓取 favicon：每批 10 篇，实时进度，避免单次请求超时（HTTP 524） */
let anbonaFavRunning = false;
function anbonaFavScanStart(){
  if(anbonaFavRunning){return;}
  anbonaFavRunning = true;
  let btn = document.getElementById('anbona-fav-scan-btn');
  let box = document.getElementById('anbona-fav-progress');
  let bar = document.getElementById('anbona-fav-bar-inner');
  let txt = document.getElementById('anbona-fav-progress-text');
  if(btn){btn.disabled = true; btn.textContent = '扫描中，请稍候…';}
  if(box){box.style.display = 'block';}
  let offset = 0, ok = 0, fail = 0, total = 0;
  function step(){
    let fd = new FormData();
    fd.append('anbona_form','favicon_scan_ajax');
    fd.append('offset',String(offset));
    let ct = document.querySelector('input[name="csrfToken"]');
    if(ct){fd.append('csrfToken',ct.value);}
    fetch(window.location.href, {method:'POST', body:fd, credentials:'same-origin'})
      .then(function(r){return r.json();})
      .then(function(d){
        if(!d || typeof d.ok === 'undefined'){throw new Error('bad response');}
        ok += d.ok; fail += d.fail; total = d.total || total;
        offset = d.next;
        let pct = total ? Math.min(100, Math.round(offset/total*100)) : 0;
        if(bar){bar.style.width = pct + '%';}
        if(txt){txt.textContent = '进度 ' + offset + ' / ' + total + '（' + pct + '%）　成功 ' + ok + '，失败/跳过 ' + fail; }
        if(d.done){
          if(txt){txt.textContent = '完成：成功 ' + ok + ' 个，失败/跳过 ' + fail + ' 个，共 ' + total + ' 篇';}
          if(btn){btn.disabled = false; btn.textContent = '重新扫描并抓取图标（分批自动进行）';}
          anbonaFavRunning = false;
        } else { step(); }
      })
      .catch(function(e){
        if(txt){txt.textContent = '扫描中断：' + (e && e.message ? e.message : '请求失败') + '。已处理 ' + offset + ' 篇，可再次点击继续。';}
        if(btn){btn.disabled = false; btn.textContent = '继续扫描图标';}
        anbonaFavRunning = false;
      });
  }
  step();
}
let anbonaIconId = 0;
function anbonaOpenIcons(id){
  anbonaIconId=id;
  let p=document.getElementById('anbona-icon-panel'); if(p){p.style.display='flex';}
  let s=document.getElementById('anbona-icon-search'); if(s){s.value='';}
  anbonaFilterIcons('');
}
function anbonaCloseIcons(){ let p=document.getElementById('anbona-icon-panel'); if(p){p.style.display='none';} }
function anbonaFilterIcons(v){
  let key=String(v||'').toLowerCase(); let shown=0;
  document.querySelectorAll('#anbona-icon-grid .anbona-icon-item').forEach(function(b){
    let hit=b.getAttribute('data-icon').toLowerCase().indexOf(key)>=0 || b.textContent.toLowerCase().indexOf(key)>=0;
    b.style.display=hit?'':'none'; if(hit){shown++;}
  });
  let e=document.getElementById('anbona-icon-empty'); if(e){e.style.display=shown?'none':'block';}
}
document.addEventListener('click',function(e){ if(e.target && e.target.id==='anbona-icon-panel'){anbonaCloseIcons();} });
document.addEventListener('keydown',function(e){ if(e.key==='Escape'){anbonaCloseIcons();} });
function anbonaSetIcon(name){
  let i=document.getElementById('anbona_icon_'+anbonaIconId); if(i){i.value=name;}
  let p=document.getElementById('anbona_prev_'+anbonaIconId);
  let b=document.querySelector('.anbona-icon-item[data-icon="'+name+'"] .anbona-ico-svg');
  if(p&&b){p.innerHTML=b.outerHTML;}
  anbonaCloseIcons();
}
function anbonaIconInput(id,v){
  let p=document.getElementById('anbona_prev_'+id); if(!p){return;}
  let s=String(v).replace(/[<>&"]/g,'');
  p.innerHTML = s ? '<span style="font-size:11px">'+s+'</span>' : '—';
}
</script>
<?php
require $blogpath . 'zb_system/admin/admin_footer.php';
RunTime();
?>
