<?php
/*
 * 安博纳导航Nav主题 —— 站点 favicon 抓取与本地缓存
 * 只使用 Z-BlogPHP 内置 API 与 PHP 标准函数。
 * 流程：首次抓取站点 favicon.ico / 页面 link icon -> 按域名哈希存到主题 cache/favicon/
 *      前台只输出本地文件 URL，不再请求外站，符合应用中心零外链要求。
 */

/** 自动 favicon 是否开启 */
function anbona_favicon_on()
{
    return anbona_on('favicon_on', 1);
}

/** 缓存目录（主题目录内，随站点走，zbignore 默认排除） */
function anbona_favicon_dir()
{
    return dirname(__FILE__) . '/cache/favicon/';
}

/** 缓存目录对外 URL */
function anbona_favicon_cache_url()
{
    return anbona_theme_url() . 'cache/favicon/';
}

/** 从网址解析出用于抓取与缓存的主机信息 */
function anbona_favicon_parse($url)
{
    $url = trim((string) $url);
    if ($url === '') { return null; }
    if (strpos($url, 'http://') !== 0 && strpos($url, 'https://') !== 0) {
        if (strpos($url, '//') === 0) { $url = 'https:' . $url; }
        else { return null; }
    }
    $p = parse_url($url);
    if (!is_array($p) || empty($p['host'])) { return null; }
    $host = strtolower($p['host']);
    if (!preg_match('/^[a-z0-9.\-]+$/i', $host)) { return null; }
    if (!anbona_favicon_host_ok($host)) { return null; }
    $scheme = (isset($p['scheme']) && strtolower($p['scheme']) === 'http') ? 'http' : 'https';
    $port = isset($p['port']) ? (int) $p['port'] : 0;
    $auth = $scheme . '://' . $host . ($port > 0 ? ':' . $port : '');
    return array('scheme' => $scheme, 'host' => $host, 'port' => $port, 'auth' => $auth);
}

/** 阻止把内网 / 回环地址当目标，降低 SSRF 风险 */
function anbona_favicon_host_ok($host)
{
    if (strpos($host, ':') !== false) {
        if ($host === '::1' || strpos($host, 'fc') === 0 || strpos($host, 'fd') === 0 || strpos($host, 'fe80') === 0) {
            return false;
        }
        return true;
    }
    $ip = gethostbyname($host);
    if ($ip === $host && !filter_var($host, FILTER_VALIDATE_IP)) { return false; }
    if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) { return false; }
    $n = explode('.', $ip);
    $a = isset($n[0]) ? (int) $n[0] : 0;
    $b = isset($n[1]) ? (int) $n[1] : 0;
    if ($a === 0 || $a === 10 || $a === 127) { return false; }
    if ($a === 172 && $b >= 16 && $b <= 31) { return false; }
    if ($a === 192 && $b === 168) { return false; }
    if ($a === 169 && $b === 254) { return false; }
    return true;
}

/** 缓存文件名主键：同一域名复用同一个图标 */
function anbona_favicon_key($u)
{
    return md5($u['host'] . ($u['port'] > 0 ? ':' . $u['port'] : ''));
}

/** 从 Network 组件响应头取指定值；兼容 1.7.0（不依赖 1.7.2 才有的 getResponseHeader） */
function anbona_http_header($http, $name)
{
    if (function_exists('method_exists') && method_exists($http, 'getResponseHeader')) {
        $v = $http->getResponseHeader($name);
        if ($v !== '') { return $v; }
    }
    $all = (function_exists('method_exists') && method_exists($http, 'getAllResponseHeaders'))
        ? (string) $http->getAllResponseHeaders() : '';
    foreach (explode("\n", str_replace("\r", "\n", $all)) as $line) {
        $line = trim($line);
        if (stripos($line, $name . ':') === 0) { return trim(substr($line, strlen($name) + 1)); }
    }
    return '';
}

/** 把 Location 头解析为绝对 URL（仅 http/https），失败返回空串 */
function anbona_http_abs_url($base, $loc)
{
    $loc = trim((string) $loc);
    if ($loc === '') { return ''; }
    $p = parse_url($base);
    if (!is_array($p) || empty($p['scheme']) || empty($p['host'])) { return ''; }
    $scheme = strtolower($p['scheme']);
    $auth = $scheme . '://' . $p['host'] . (isset($p['port']) ? ':' . (int) $p['port'] : '');
    if (strpos($loc, '#') !== false) { $loc = substr($loc, 0, strpos($loc, '#')); }
    if (strpos($loc, '//') === 0) { return $scheme . ':' . $loc; }
    if (preg_match('/^https?:\/\//i', $loc)) { return $loc; }
    if ($loc[0] === '/') { return $auth . $loc; }
    $path = isset($p['path']) ? $p['path'] : '/';
    $dir = substr($path, 0, strrpos($path, '/') + 1);
    $parts = explode('/', $dir . $loc);
    $out = array();
    foreach ($parts as $s) {
        if ($s === '' || $s === '.') { continue; }
        if ($s === '..') { array_pop($out); continue; }
        $out[] = $s;
    }
    return $auth . '/' . implode('/', $out);
}

/**
 * HTTP GET：使用 Z-BlogPHP Network 组件，禁用自动跟随重定向；
 * 每次 3xx 都由调用方手动解析 Location，并在下一跳开头重新执行 anbona_favicon_parse()
 * 的 SSRF 校验（内网 / 回环 / 链路本地地址全部拒绝），最多 3 跳且用已访问集合防循环。
 * 返回 array(body, content-type, http-code)，失败返回 array('', '', 0)。
 */
function anbona_favicon_http($url)
{
    if (!class_exists('Network')) { return array('', '', 0); }
    $ua = 'Mozilla/5.0 (compatible; AnbonaNav/1.8)';
    $seen = array();
    $current = (string) $url;

    for ($hop = 0; $hop <= 3; $hop++) {
        // 每一跳都做 SSRF 校验：重定向目标也走这里，不能只校验首个 host
        $u = anbona_favicon_parse($current);
        if (!$u) { return array('', '', 0); }
        $mark = strtolower($current);
        if (isset($seen[$mark])) { return array('', '', 0); }
        $seen[$mark] = 1;

        $http = Network::Create();
        if (!is_object($http)) { return array('', '', 0); }
        $http->open('GET', $current);
        if (method_exists($http, 'setMaxRedirs')) { $http->setMaxRedirs(0); }
        if (method_exists($http, 'setTimeOuts')) { $http->setTimeOuts(3, 3, 3, 8); }
        if (method_exists($http, 'setRequestHeader')) { $http->setRequestHeader('User-Agent', $ua); }
        $http->send();

        $code = (int) $http->status;
        $body = (string) $http->responseText;
        $type = anbona_http_header($http, 'Content-Type');

        if ($code >= 300 && $code < 400) {
            $next = anbona_http_abs_url($current, anbona_http_header($http, 'Location'));
            if ($next === '') { return array('', '', $code); }
            $current = $next;
            continue;
        }
        if ($body === '') { return array('', '', $code); }
        if (strlen($body) > 512000) { $body = substr($body, 0, 512000); }
        return array($body, strtolower($type), $code);
    }
    return array('', '', 0);
}

/** 从首页 HTML 里找所有 link rel=icon 地址（返回去重后的候选数组） */
function anbona_favicon_from_html($html, $root, $u)
{
    $out = array();
    if ($html === '' || !preg_match_all('/<link\b[^>]*>/i', $html, $ms)) { return $out; }
    foreach ($ms[0] as $tag) {
        if (!preg_match('/\brel\s*=\s*(["\']?)([^"\'>]*)\1(?:\s|>|$)/i', $tag, $rm)) { continue; }
        $rel = strtolower(trim($rm[2]));
        if (!preg_match('/(^|[\s])(?:shortcut\s+)?icon([\s]|$)/i', $rel)) { continue; }
        if (!preg_match('/\bhref\s*=\s*(["\']?)([^"\'>]*)\1(?:\s|>|$)/i', $tag, $hm)) { continue; }
        $href = html_entity_decode(trim($hm[2]), ENT_QUOTES, 'UTF-8');
        if ($href === '') { continue; }
        // 跳过 data: / javascript: 等伪协议（部分站点用空的 data:;base64 占位）
        if (preg_match('/^(?:data|javascript|mailto|about):/i', $href)) { continue; }
        if (strpos($href, '//') === 0) { $abs = $u['scheme'] . ':' . $href; }
        elseif (preg_match('/^https?:\/\//i', $href)) { $abs = $href; }
        elseif ($href[0] === '/') { $abs = $u['auth'] . $href; }
        else { $abs = rtrim($root, '/') . '/' . ltrim($href, './'); }
        if (!in_array($abs, $out, true)) { $out[] = $abs; }
    }
    return $out;
}

/** 根据文件头判断图标类型，避免保存 HTML 错误页 */
function anbona_favicon_ext($body, $type)
{
    if (substr($body, 0, 8) === "\x89PNG\r\n\x1a\n") { return '.png'; }
    if (substr($body, 0, 6) === 'GIF87a' || substr($body, 0, 6) === 'GIF89a') { return '.gif'; }
    if (substr($body, 0, 3) === "\xFF\xD8\xFF") { return '.jpg'; }
    if (substr($body, 0, 4) === "\x00\x00\x01\x00") { return '.ico'; }
    if (strpos($type, 'image/png') !== false) { return '.png'; }
    if (strpos($type, 'image/gif') !== false) { return '.gif'; }
    if (strpos($type, 'image/jpeg') !== false) { return '.jpg'; }
    if (strpos($type, 'image/x-icon') !== false || strpos($type, 'image/vnd.microsoft.icon') !== false) { return '.ico'; }
    return '';
}

/** 缓存目录里是否已有该域名的图标或失败标记；失败标记 24 小时后失效以便重试 */
function anbona_favicon_cached($key)
{
    $dir = anbona_favicon_dir();
    $exts = array('.ico', '.png', '.gif', '.jpg');
    foreach ($exts as $e) {
        if (file_exists($dir . $key . $e)) { return anbona_favicon_cache_url() . $key . $e; }
    }
    $mk = $dir . $key . '.missing';
    if (file_exists($mk)) {
        // 内容为写入时间；超过 24 小时则视为过期，允许重新抓取
        if (time() - (int) @file_get_contents($mk) < 86400 && @filemtime($mk) > time() - 86400) { return ''; }
        @unlink($mk);
    }
    return null;
}

/** 抓取并缓存；返回可直接在前台使用的本地 URL，失败返回空串 */
function anbona_favicon_fetch($url)
{
    if (!anbona_favicon_on()) { return ''; }
    $u = anbona_favicon_parse($url);
    if (!$u) { return ''; }
    $key = anbona_favicon_key($u);
    $hit = anbona_favicon_cached($key);
    if ($hit !== null) { return $hit; }

    $dir = anbona_favicon_dir();
    if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
    if (!is_dir($dir) || !is_writable($dir)) { return ''; }

    $root = $u['auth'] . '/';
    $home = anbona_favicon_http($root);
    $cands = anbona_favicon_from_html($home[0], $root, $u);
    $cands[] = $root . 'favicon.ico';

    foreach ($cands as $cu) {
        $r = anbona_favicon_http($cu);
        // 注意：anbona_favicon_http 返回 (body, content-type, http-code)，这里必须用 $r[2] 判断状态码
        if ($r[2] < 200 || $r[2] >= 300 || $r[0] === '') { continue; }
        $ext = anbona_favicon_ext($r[0], $r[1]);
        if ($ext === '') { continue; }
        @file_put_contents($dir . $key . $ext, $r[0], LOCK_EX);
        @chmod($dir . $key . $ext, 0644);
        return anbona_favicon_cache_url() . $key . $ext;
    }
    @file_put_contents($dir . $key . '.missing', (string) time(), LOCK_EX);
    return '';
}

/**
 * 目标站点 favicon 的外站兜底地址（缓存未命中时使用）。
 * 默认取目标站根部的 /favicon.ico；仅允许 http(s)，避免伪协议。
 */
function anbona_favicon_remote_url($url)
{
    $u = anbona_favicon_parse($url);
    if (!$u) { return ''; }
    return $u['auth'] . '/favicon.ico';
}

/**
 * 前台解析：手动图标优先 → 本地缓存 favicon → 目标站 favicon 外站兜底。
 * 兜底开关由后台 favicon_remote 控制，默认开启；关闭时返回空串由模板显示首字色块。
 */
function anbona_favicon_for_post($post)
{
    if (!anbona_favicon_on()) { return ''; }
    $manual = anbona_meta($post, 'anbona_icon');
    if (strlen($manual) > 4) { return ''; }
    $url = anbona_meta($post, 'anbona_url');
    if ($url === '') { return ''; }
    $cached = anbona_favicon_fetch($url);
    if ($cached !== '') { return $cached; }
    if (!anbona_on('favicon_remote', 1)) { return ''; }
    return anbona_favicon_remote_url($url);
}

/** 文章保存钩子：后台新增/编辑文章时顺手抓一次 */
function anbona_favicon_hook_save($post)
{
    anbona_favicon_for_post($post);
}

/**
 * 分批扫描已有文章，返回 ok/fail/processed/next/total 统计。
 * $offset 为已处理篇数，$limit 为本批量；配合后台 JS 分批调用避免单次请求超时。
 */
function anbona_favicon_scan($limit = 10, $offset = 0)
{
    $limit = max(1, min(50, (int) $limit));
    $offset = max(0, (int) $offset);
    $ok = 0;
    $fail = 0;
    $processed = 0;
    $list = GetList(9999, null, null, null, null, null, array('has_subcate' => true));
    $total = is_array($list) ? count($list) : 0;
    if (is_array($list)) {
        $items = array_slice($list, $offset, $limit);
        foreach ($items as $post) {
            $processed++;
            $url = anbona_meta($post, 'anbona_url');
            if ($url === '') { continue; }
            $r = anbona_favicon_fetch($url);
            if ($r === '') { $fail++; } else { $ok++; }
        }
    }
    $next = $offset + $processed;
    return array(
        'ok' => $ok, 'fail' => $fail, 'processed' => $processed,
        'next' => $next, 'total' => $total, 'done' => ($next >= $total),
    );
}

/** 清空本地图标缓存 */
function anbona_favicon_clear()
{
    $dir = anbona_favicon_dir();
    $n = 0;
    if (!is_dir($dir)) { return 0; }
    $files = glob($dir . '*');
    if (!is_array($files)) { return 0; }
    foreach ($files as $f) {
        if (is_file($f) && @unlink($f)) { $n++; }
    }
    return $n;
}
