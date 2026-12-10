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


/* ---------------- 配置页签分发：各页签在 main-tab/ 下 ---------------- */
if ($act === 'base_set') { require dirname(__FILE__) . '/main-tab/base_set.php'; }
if ($act === 'color_set') { require dirname(__FILE__) . '/main-tab/color_set.php'; }
if ($act === 'nav_set') { require dirname(__FILE__) . '/main-tab/nav_set.php'; }
if ($act === 'seo_set') { require dirname(__FILE__) . '/main-tab/seo_set.php'; }
if ($act === 'css_set') { require dirname(__FILE__) . '/main-tab/css_set.php'; }
if ($act === 'submit_review') { require dirname(__FILE__) . '/main-tab/submit_review.php'; }
if ($act === 'about') { require dirname(__FILE__) . '/main-tab/about.php'; }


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
