<?php
/*
 * 安博纳导航Nav主题 v1.8.6 —— 函数模块：post
 * 从 include.php 拆分，由 function.php 统一加载；不得直接访问。
 */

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

