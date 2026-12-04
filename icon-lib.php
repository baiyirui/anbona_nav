<?php
/*
 * 安博纳导航Nav主题 —— 内置分类图标库
 * 纯数据文件，前台 include.php 与后台 main.php 共用，重复 require 安全。
 * 图标为原创线条路径，24×24 视窗，stroke=currentColor，随文字颜色变化。
 */
function anbona_icon_paths()
{
    return array(
        'star'   => array('精选',   'M12 3l2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z'),
        'fire'   => array('热门',   'M12 3c3 3 1 5 2 7 1-1 1-2 1-3 3 3 4 5 4 8a7 7 0 01-14 0c0-3 2-5 3-7 1 2 2 2 2 3 1-3 0-5 2-8z'),
        'ai'     => array('AI',     'M5 8h14v10H5z M9 8V5h6v3 M12 3v2 M9.5 13h.01 M14.5 13h.01 M9 16h6'),
        'palette'=> array('设计',   'M12 3a9 9 0 100 18h1.5a2 2 0 001.6-3.2 2 2 0 011.6-3.2H18a3 3 0 003-3A8.5 8.5 0 0012 3z M7.5 11h.01 M10 7.5h.01 M15 8h.01'),
        'image'  => array('图片',   'M4 5h16v14H4z M4 16l4-4 3 3 4-5 5 6 M8.5 9.5h.01'),
        'video'  => array('视频',   'M3 6h12v12H3z M15 10l6-3v10l-6-3 M7 10l4 2-4 2z'),
        'music'  => array('音频',   'M9 18V6l10-2v12 M9 18a3 3 0 11-6 0 3 3 0 016 0z M19 16a3 3 0 11-6 0 3 3 0 016 0z'),
        'code'   => array('开发',   'M9 7l-5 5 5 5 M15 7l5 5-5 5 M13 4l-2 16'),
        'book'   => array('学习',   'M4 5c3-1 5-1 8 1 3-2 5-2 8-1v13c-3-1-5-1-8 1-3-2-5-2-8-1z M12 6v13'),
        'tool'   => array('工具',   'M14 6a4 4 0 00-5 5L4 16v4h4l5-5a4 4 0 005-5l-3 3-3-1-1-3z'),
        'chart'  => array('数据',   'M4 20V10 M10 20V4 M16 20v-7 M2 20h20'),
        'cloud'  => array('云服务', 'M6 18a4 4 0 010-8 6 6 0 0111.5-1.5A3.5 3.5 0 0118 18z'),
        'search' => array('搜索',   'M11 4a7 7 0 100 14 7 7 0 000-14z M16 16l5 5'),
        'shop'   => array('电商',   'M4 9h16l-1 11H5z M8 9V6a4 4 0 018 0v3'),
        'game'   => array('游戏',   'M7 8h10a4 4 0 014 4l-1 5a3 3 0 01-5 1l-3-2-3 2a3 3 0 01-5-1L3 12a4 4 0 014-4z M7 12h2 M8 11v2 M16 12h.01 M18 14h.01'),
        'globe'  => array('全球',   'M12 3a9 9 0 100 18 9 9 0 000-18z M3 12h18 M12 3c3 3 3 15 0 18 M12 3c-3 3-3 15 0 18'),
        'bolt'   => array('效率',   'M13 3L5 14h6l-1 7 8-11h-6z'),
        'heart'  => array('收藏',   'M12 20s-7-4.5-7-9a4 4 0 017-2.5A4 4 0 0119 11c0 4.5-7 9-7 9z'),
        'grid'   => array('全部',   'M4 4h7v7H4z M13 4h7v7h-7z M4 13h7v7H4z M13 13h7v7h-7z'),

        /* v1.5.0 新增 31 款，累计 50 款 */
        'brush'    => array('画笔',   'M14 4l6 6-8 8-6-6z M6 12l-2 6 6-2 M13 5l6 6'),
        'camera'   => array('相机',   'M4 7h4l2-2h4l2 2h4v12H4z M12 17a4 4 0 100-8 4 4 0 000 8z'),
        'pen'      => array('编辑',   'M4 20h4l11-11-4-4L4 16z M14 6l4 4'),
        'layers'   => array('图层',   'M12 3l9 5-9 5-9-5z M3 12l9 5 9-5 M3 16l9 5 9-5'),
        'cube'     => array('立方',   'M12 2l9 5v10l-9 5-9-5V7z M3 7l9 5 9-5 M12 12v10'),
        'link'     => array('链接',   'M10 13a4 4 0 005.7 0l3-3a4 4 0 10-5.7-5.7l-1.7 1.7 M14 11a4 4 0 00-5.7 0l-3 3a4 4 0 105.7 5.7l1.7-1.7'),
        'share'    => array('分享',   'M18 8a3 3 0 100-6 3 3 0 000 6z M6 15a3 3 0 100-6 3 3 0 000 6z M18 22a3 3 0 100-6 3 3 0 000 6z M8.6 13.5l6.8 4 M15.4 6.5l-6.8 4'),
        'download' => array('下载',   'M12 3v12 M7 11l5 5 5-5 M4 20h16'),
        'upload'   => array('上传',   'M12 17V5 M7 9l5-5 5 5 M4 20h16'),
        'lock'     => array('安全',   'M5 11h14v10H5z M8 11V7a4 4 0 018 0v4 M12 15v2'),
        'key'      => array('密钥',   'M14 3a6 6 0 00-5 9l-6 6v3h3l6-6a6 6 0 002-12z M15 8h.01'),
        'gear'     => array('设置',   'M12 9a3 3 0 100 6 3 3 0 000-6z M19 12l2-2-2-4-3 1-2-1-1-3h-4l-1 3-2 1-3-1-2 4 2 2-2 2 2 4 3-1 2 1 1 3h4l1-3 2-1 3 1 2-4z'),
        'bell'     => array('通知',   'M18 16H6l2-3V9a4 4 0 018 0v4z M10 19a2 2 0 004 0'),
        'mail'     => array('邮件',   'M3 6h18v12H3z M3 7l9 6 9-6'),
        'phone'    => array('手机',   'M7 3h10v18H7z M10 6h4 M11 18h2'),
        'calendar' => array('日历',   'M4 6h16v15H4z M4 10h16 M8 3v5 M16 3v5'),
        'clock'    => array('时间',   'M12 3a9 9 0 100 18 9 9 0 000-18z M12 7v5l4 2'),
        'map'      => array('地图',   'M3 6l6-3 6 3 6-3v15l-6 3-6-3-6 3z M9 3v15 M15 6v15'),
        'pin'      => array('定位',   'M12 22s7-7 7-12a7 7 0 10-14 0c0 5 7 12 7 12z M12 12a2 2 0 100-4 2 2 0 000 4z'),
        'flag'     => array('旗帜',   'M5 3v18 M5 4h12l-2 4 2 4H5'),
        'tag'      => array('标签',   'M3 12l9-9 9 9-9 9z M8 8h.01'),
        'gift'     => array('礼物',   'M3 10h18v11H3z M3 7h18v3H3z M12 7v14 M12 7C9 7 7 6 7 4.5S9 3 12 7z M12 7c3 0 5-1 5-2.5S15 3 12 7z'),
        'cup'      => array('咖啡',   'M4 8h13v7a5 5 0 01-5 5H9a5 5 0 01-5-5z M17 9h2a2 2 0 010 4h-2 M6 3v3 M10 3v3 M14 3v3'),
        'lightbulb'=> array('灵感',   'M9 18h6 M10 21h4 M12 3a6 6 0 00-4 10c1 1 1 2 1 3h6c0-1 0-2 1-3a6 6 0 00-4-10z'),
        'eye'      => array('浏览',   'M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7z M12 15a3 3 0 100-6 3 3 0 000 6z'),
        'shield'   => array('防护',   'M12 2l8 3v6c0 5-3.5 9-8 11-4.5-2-8-6-8-11V5z M9 12l2 2 4-4'),
        'trophy'   => array('排行',   'M7 4h10v5a5 5 0 01-10 0z M7 6H4v2a3 3 0 003 3 M17 6h3v2a3 3 0 01-3 3 M12 14v4 M8 20h8 M9 18h6'),
        'rocket'   => array('发布',   'M12 2c4 2 6 6 6 10l-3 3H9l-3-3c0-4 2-8 6-10z M9 15l-2 5 5-2 M15 15l2 5-5-2 M12 9a1.5 1.5 0 100-3 1.5 1.5 0 000 3z'),
        'users'    => array('团队',   'M9 12a4 4 0 100-8 4 4 0 000 8z M2 20c0-4 3-6 7-6s7 2 7 6 M17 5a3 3 0 010 6 M19 14c2 1 3 3 3 6'),
        'comment'  => array('评论',   'M4 4h16v12H9l-5 4z M8 9h8 M8 12h5'),
        'file'     => array('文档',   'M6 3h8l5 5v13H6z M14 3v6h5 M9 13h7 M9 17h5'),
    );
}

/** 输出单个内置图标的 SVG 标签（$class 可附加额外类名） */
function anbona_icon_svg($name, $class = '')
{
    $all = anbona_icon_paths();
    if (!isset($all[$name])) { return ''; }
    $cls = 'anbona-ico-svg' . ($class !== '' ? ' ' . $class : '');
    return '<svg class="' . $cls . '" viewBox="0 0 24 24" aria-hidden="true"><path d="' . $all[$name][1] . '"></path></svg>';
}
