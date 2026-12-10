<?php
/*
 * 安博纳导航Nav主题 v1.8.6 —— 主题入口（插件注册 + 接口回调）
 * 说明：只保留 Z-Blog 需按名查找的注册与回调；业务函数已拆到 functions/，
 *       由 function.php 统一加载。只使用 Z-BlogPHP 内置 API 与 PHP 标准函数。
 */

require_once dirname(__FILE__) . '/function.php';

/* ---------------- 插件注册与接口回调 ---------------- */

RegisterPlugin(anbona_id(), 'ActivePlugin_anbona_nav');

function ActivePlugin_anbona_nav()
{
    Add_Filter_Plugin('Filter_Plugin_Admin_TopMenu', 'anbona_nav_AddMenu');
    Add_Filter_Plugin('Filter_Plugin_Post_Save', 'anbona_favicon_hook_save');
    Add_Filter_Plugin('Filter_Plugin_Edit_Response5', 'anbona_nav_PostFields');
    Add_Filter_Plugin('Filter_Plugin_Index_Begin', 'anbona_nav_SubmitHandler');
}

/**
 * 申请收录页表单处理：表单 POST 到原生 Page（如 /3.html）自身，
 * 由本钩子在 ViewIndex 之前拦截。只响应带 anbona_act 标志的 POST，
 * 不影响正常页面访问。TKD 走 AJAX，提交走原生待审核文章入库。
 */
function anbona_nav_SubmitHandler()
{
    if (!isset($_POST['anbona_act'])) { return; }
    if (!anbona_submit_on()) { return; }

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
    $anbona_act = (string) $_POST['anbona_act'];

    /* 网址查重：同页 AJAX，带 session token，供输入失焦时提示 */
    if ($anbona_act === 'check_url') {
        header('Content-Type: application/json; charset=utf-8');
        if (!$anbona_token_ok(isset($_POST['token']) ? $_POST['token'] : '')) {
            echo json_encode(array('ok' => false, 'msg' => '校验失败，请刷新页面后重试。'));
            exit;
        }
        require_once dirname(__FILE__) . '/submit-lib.php';
        $anbona_check_url = trim((string) (isset($_POST['url']) ? $_POST['url'] : ''));
        if (!preg_match('#^https?://[^\s<>"\']{4,250}$#i', $anbona_check_url)) {
            echo json_encode(array('ok' => false, 'duplicate' => false, 'msg' => '请先填写正确的 http(s) 网址。'));
            exit;
        }
        $anbona_dup = anbona_submit_url_exists($anbona_check_url);
        echo json_encode(array(
            'ok'          => true,
            'duplicate'   => $anbona_dup,
            'msg'         => $anbona_dup
                ? '该网址已收录或正在审核中，请勿重复提交。'
                : '该网址可以提交。',
        ));
        exit;
    }

    /* TKD 抓取：同页 AJAX，带 session token */
    if ($anbona_act === 'tkd') {
        header('Content-Type: application/json; charset=utf-8');
        if (!$anbona_token_ok(isset($_POST['token']) ? $_POST['token'] : '')) {
            echo json_encode(array('ok' => false, 'msg' => '校验失败，请刷新页面后重试。'));
            exit;
        }
        $anbona_now = time();
        if (!isset($_SESSION['anbona_tkd_hits']) || !is_array($_SESSION['anbona_tkd_hits'])) {
            $_SESSION['anbona_tkd_hits'] = array();
        }
        $_SESSION['anbona_tkd_hits'] = array_values(array_filter(
            $_SESSION['anbona_tkd_hits'],
            function ($t) use ($anbona_now) { return ($anbona_now - (int) $t) < 60; }
        ));
        if (count($_SESSION['anbona_tkd_hits']) >= 15) {
            echo json_encode(array('ok' => false, 'msg' => '操作过于频繁，请稍后再试。'));
            exit;
        }
        $_SESSION['anbona_tkd_hits'][] = $anbona_now;
        require_once dirname(__FILE__) . '/submit-lib.php';
        $anbona_tkd_url = trim((string) (isset($_POST['url']) ? $_POST['url'] : ''));
        if (!anbona_favicon_parse($anbona_tkd_url)) {
            echo json_encode(array('ok' => false, 'msg' => '请先填写正确的 http(s) 网址。'));
            exit;
        }
        $anbona_tkd = anbona_submit_tkd($anbona_tkd_url);
        $anbona_icon_fill = anbona_submit_icon_for_fill($anbona_tkd_url);
        echo json_encode(array(
            'ok'          => true,
            'title'       => $anbona_tkd['title'],
            'keywords'    => $anbona_tkd['keywords'],
            'description' => $anbona_tkd['description'],
            'icon'        => $anbona_icon_fill['url'],
            'msg'         => $anbona_tkd['title'] === ''
                ? '未读取到站点信息，请手动填写。'
                : '已填入标题 / 关键词 / 描述，可手动修改。',
        ));
        exit;
    }

    /* 提交审核：创建原生待审核文章 */
    if ($anbona_act === 'submit') {
        require_once dirname(__FILE__) . '/submit-lib.php';
        $anbona_msg = '表单校验失败，请刷新页面后重试。';
        if ($anbona_token_ok(isset($_POST['token']) ? $_POST['token'] : '')) {
            $anbona_result = anbona_submit_add_native($_POST);
            $anbona_msg = $anbona_result['msg'];
            if (!empty($anbona_result['ok'])) {
                unset($_SESSION['anbona_submit_token']);
            }
        }
        // 回填提示到页面：用 URL 参数传递短消息标识，避免跨请求保留 POST 数据
        $anbona_ok = (strpos($anbona_msg, '成功') !== false);
        $anbona_q = $anbona_ok ? 'ok' : 'err';
        $anbona_msg_enc = urlencode(base64_encode($anbona_msg));
        $anbona_target = anbona_submit_page_url();
        $anbona_sep = (strpos($anbona_target, '?') === false) ? '?' : '&';
        header('Location: ' . $anbona_target . $anbona_sep . 'anbona_msg=' . $anbona_q
            . '&anbona_text=' . $anbona_msg_enc);
        exit;
    }
}

/**
 * 文章编辑页注入主题自有字段（Z-Blog 原生 FilterMeta 会把所有 meta_ 开头的
 * POST 自动存入文章 Metas，空值自动删除，因此这里只负责输出输入框）。
 * 字段名与主题前台读取链一致：anbona_url / anbona_icon / anbona_subtitle / SEO 三件套。
 */
function anbona_nav_PostFields()
{
    global $article;
    if (!is_object($article) || $article->Type != 0) { return; }

    $fields = array(
        array('anbona_url', '网址（需带 http:// 或 https://）', '例如：https://www.baidu.com'),
        array('anbona_icon', '站点图标', '留空自动抓取 favicon，或填内置图标名 / Emoji'),
        array('anbona_subtitle', '副标题', '显示在标题下方，留空则不显示'),
        array('anbona_seo_title', 'SEO 标题', '留空则调用文章标题'),
        array('anbona_seo_keywords', 'SEO 关键词', '留空则调用文章标签'),
        array('anbona_seo_description', 'SEO 描述', '留空则调用文章摘要'),
    );
    $css = 'margin:5px 3px 0 3px;padding:5px 8px;line-height:1.6;font-size:13px;width:99%;color:#333;border:1px solid #ccd6e4;border-radius:3px;box-sizing:border-box;';
    $items = array();
    foreach ($fields as $f) {
        $name  = $f[0];
        $id    = 'meta_' . $name;
        $label = htmlspecialchars($f[1], ENT_QUOTES, 'UTF-8');
        $ph    = htmlspecialchars($f[2], ENT_QUOTES, 'UTF-8');
        $val   = isset($article->Metas->$name) ? (string) $article->Metas->$name : '';
        $val   = htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
        if ($name === 'anbona_seo_description') {
            $items[] = <<<HTML
<div class="editmod" style="margin:4px 0;"><label for="{$id}" class="editinputname">{$label}：</label><textarea name="{$id}" id="{$id}" placeholder="{$ph}" style="{$css}height:5em;">{$val}</textarea></div>
HTML;
        } else {
            $items[] = <<<HTML
<div class="editmod" style="margin:4px 0;"><label for="{$id}" class="editinputname">{$label}：</label><input type="text" name="{$id}" id="{$id}" placeholder="{$ph}" value="{$val}" style="{$css}" /></div>
HTML;
        }
    }
    $fields_html = str_replace(array("\r", "\n"), '', implode('', $items));
    echo <<<HTML
<div class="editmod anbona-post-fields" style="margin:8px 0;padding:8px 10px;border:1px solid #e3e8f0;border-radius:4px;">
<div style="font-weight:600;color:#2f5fa8;margin-bottom:4px;">安博纳导航 · 站点字段</div>
{$fields_html}
</div>
HTML;
}

/** 后台顶部菜单加入主题配置入口 */
function anbona_nav_AddMenu(&$m)
{
    global $zbp;
    array_unshift($m, MakeTopMenu(
        'root',
        '安博纳导航Nav主题配置',
        $zbp->host . 'zb_users/theme/' . anbona_id() . '/main.php?act=base_set',
        '',
        'topmenu_anbona_nav'
    ));
}

/** 配置页标签 */
function anbona_nav_SubMenu($id)
{
    $tabs = array(
        array('基础设置', 'base_set'),
        array('主题配色', 'color_set'),
        array('导航设置', 'nav_set'),
        array('SEO设置', 'seo_set'),
        array('自定义代码', 'css_set'),
        array('站点审核', 'submit_review'),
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

