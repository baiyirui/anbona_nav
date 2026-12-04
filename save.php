<?php
/*
 * 安博纳导航Nav主题 —— LOGO / favicon 上传保存
 * 基于 Z-BlogPHP 标准接口实现，独立脚本处理 multipart 上传后跳回配置页。
 */
require '../../../zb_system/function/c_system_base.php';
require '../../../zb_system/function/c_system_admin.php';
$zbp->Load();

$anbona_theme_id = basename(str_replace('\\', '/', dirname(__FILE__)));
$action = 'root';
if (!$zbp->CheckRights($action)) { $zbp->ShowError(6); die(); }
if (!$zbp->CheckPlugin($anbona_theme_id)) { $zbp->ShowError(48); die(); }
if (function_exists('CheckIsRefererValid')) { CheckIsRefererValid(); }

$type = GetVars('type', 'GET');
$map = array(
    'logo'     => array('logo.png',                                  array('png', 'jpg', 'jpeg', 'webp', 'gif')),
    'darklogo' => array('darklogo.png',                              array('png', 'jpg', 'jpeg', 'webp', 'gif')),
    'favicon'  => array('favicon.ico',                               array('ico', 'png', 'jpg', 'gif')),
);
if (!is_string($type) || !isset($map[$type])) { $zbp->ShowError(5); die(); }

$dir = $zbp->usersdir . 'theme/' . $anbona_theme_id . '/image/';
if (!is_dir($dir)) { @mkdir($dir, 0755, true); }
$dest = $dir . $map[$type][0];
$ok = false;
foreach ($_FILES as $key => $f) {
    if (empty($f['tmp_name']) || !is_uploaded_file($f['tmp_name'])) { continue; }
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $map[$type][1])) { continue; }
    if (@move_uploaded_file($f['tmp_name'], $dest)) { $ok = true; break; }
}
if ($ok) {
    $zbp->SetHint('good', '图片已更新，如未生效请刷新 CDN / 浏览器缓存');
} else {
    $zbp->SetHint('bad', '未检测到有效图片，或格式不支持');
}
Redirect('main.php?act=base_set');
