<?php
/*
 * 安博纳导航Nav主题 v1.8.6 —— 函数模块：config
 * 从 include.php 拆分，由 function.php 统一加载；不得直接访问。
 */

/** 当前主题目录名（等于主题 ID，兼容上架后被改名的情况） */
function anbona_id()
{
    /* 本文件位于 functions/ 子目录，需上溯一级才是主题根目录 */
    return basename(str_replace('\\', '/', dirname(dirname(__FILE__))));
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

/** 当前站点首页：主站地址留空时的默认值 */
function anbona_home_default()
{
    global $zbp;
    return isset($zbp->host) ? (string) $zbp->host : '';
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

