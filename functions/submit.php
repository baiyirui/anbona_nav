<?php
/*
 * 安博纳导航Nav主题 v1.8.6 —— 函数模块：submit
 * 从 include.php 拆分，由 function.php 统一加载；不得直接访问。
 */

/** 顶栏「申请收录」按钮文字 */
function anbona_submit_btn_text()
{
    $t = trim((string) anbona_opt('submit_btn_text', ''));
    return $t !== '' ? $t : '申请收录';
}

/** 申请收录页面 URL：后台可配置，留空回退 /3.html */
function anbona_submit_page_url()
{
    global $zbp;
    $url = trim((string) anbona_opt('submit_page_url', ''));
    if ($url !== '') { return $url; }
    return rtrim((string) $zbp->host, '/') . '/3.html';
}

/**
 * 获取 TKD 后回填到"网站图标"框的图标地址。
 * 若站点根目录存在 favicon/get.php 图标代理（如 /favicon/get.php?url=xxx），优先用它，
 * 保证图标框显示的是干净的代理网址；否则回退到主题自带的本地缓存图标 URL。
 * 返回 array('url'=>string, 'proxy'=>bool)。
 */
function anbona_submit_icon_for_fill($site_url)
{
    global $zbp;
    /* 优先用请求 Host，避免站点配置里 host=localhost 时代理 URL 生成错误 */
    $host = '';
    if (isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] !== '') {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $scheme . '://' . $_SERVER['HTTP_HOST'];
    } else {
        $host = rtrim((string) $zbp->host, '/');
    }
    $proxy_file = isset($zbp->path) ? rtrim((string) $zbp->path, '/') . '/favicon/get.php' : '';
    if ($proxy_file !== '' && is_file($proxy_file) && anbona_favicon_parse($site_url)) {
        /* 保持与 /favicon/get.php 既有数据一致的未编码形式（url=https://...）。
         * 仅转义会截断 query 的 & 与 #，其余字符（含 : / ? =）原样保留。 */
        $proxy_arg = str_replace(array('&', '#'), array('%26', '%23'), $site_url);
        return array(
            'url'   => $host . '/favicon/get.php?url=' . $proxy_arg,
            'proxy' => true,
        );
    }
    $local = anbona_favicon_fetch($site_url);
    return array('url' => $local, 'proxy' => false);
}

