<?php
/*
 * 安博纳导航Nav主题 —— 提交好站数据层（v1.5.0）
 * 投稿存自建表，后台审核通过后自动发布为导航文章。
 * 只使用 Z-BlogPHP 标准接口：db->Query / Config / Post / Metas / GetGuestIP。
 * 无外站资源、无加密、无动态执行函数。
 */

/** 投稿表名：规范要求 theme_appID_表名，表前缀由 Z-Blog 自动附加 */
function anbona_submit_table()
{
    global $zbp;
    $postTable = isset($zbp->table['Post']) ? (string) $zbp->table['Post'] : 'zbp_post';
    $prefix = preg_replace('/post$/i', '', $postTable);
    return $prefix . 'theme_anbona_submit';
}

/** 首次启用时建表，之后靠 Config 标记跳过，避免每次请求都执行 DDL */
function anbona_submit_ensure_table()
{
    global $zbp;
    $c = $zbp->Config('anbona_nav');
    if ($c->HasKey('submit_table_ok') && $c->submit_table_ok === '1') {
        return true;
    }
    $t = anbona_submit_table();
    $dbcls = strtolower(get_class($zbp->db));
    $pk = (strpos($dbcls, 'sqlite') !== false)
        ? 'INTEGER PRIMARY KEY AUTOINCREMENT'
        : 'INT AUTO_INCREMENT PRIMARY KEY';
    $sql = 'CREATE TABLE IF NOT EXISTS `' . $t . '` ('
         . '`id` ' . $pk . ','
         . '`title` VARCHAR(120) NOT NULL DEFAULT "",'
         . '`subtitle` VARCHAR(120) NOT NULL DEFAULT "",'
         . '`icon` VARCHAR(64) NOT NULL DEFAULT "",'
         . '`url` VARCHAR(255) NOT NULL DEFAULT "",'
         . '`cateid` INT NOT NULL DEFAULT 0,'
         . '`intro` VARCHAR(500) NOT NULL DEFAULT "",'
         . '`ip` VARCHAR(64) NOT NULL DEFAULT "",'
         . '`status` TINYINT NOT NULL DEFAULT 0,'
         . '`postid` INT NOT NULL DEFAULT 0,'
         . '`addtime` INT NOT NULL DEFAULT 0'
         . ')';
    $zbp->db->Query($sql);
    $c->submit_table_ok = '1';
    $zbp->SaveConfig('anbona_nav');
    return true;
}

/** SQL 字面量转义 */
function anbona_submit_esc($s)
{
    return addslashes(strip_tags(trim((string) $s)));
}

/** 提交功能开关（默认开启） */
function anbona_submit_on()
{
    global $zbp;
    $c = $zbp->Config('anbona_nav');
    if (!$c->HasKey('submit_on')) { return true; }
    return (string) $c->submit_on === '1';
}

/**
 * 图标值白名单：内置图标名、1~4 个 Emoji，或安全的 http(s) 图标网址。
 * 网址仅允许 http/https 协议，拒绝 javascript/data/file 等危险协议与标签，避免 XSS。
 */
function anbona_submit_valid_icon($icon)
{
    $icon = trim((string) $icon);
    if ($icon === '') { return ''; }
    $all = anbona_icon_paths();
    if (isset($all[$icon])) { return $icon; }
    if (preg_match('/^[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}\x{2B00}-\x{2BFF}]{1,4}$/u', $icon)) {
        return $icon;
    }
    if (preg_match('#^https?://[^\s<>"\']{4,500}$#i', $icon)) {
        return $icon;
    }
    return null;
}

/**
 * 网址标准化：去协议、去 www.、去尾斜杠、host 小写，用于重复提交比对。
 * 例：https://www.cms.abn.cn/ 与 http://cms.abn.cn 归一为 cms.abn.cn。
 * path 保留原样（大小写敏感），仅对 host 做小写归一。
 */
function anbona_submit_normalize_url($url)
{
    $url = trim((string) $url);
    if ($url === '') { return ''; }
    // 去协议（不限定 http/https，兼容历史数据中的其它写法）
    $url = preg_replace('#^[a-z][a-z0-9+.-]*://#i', '', $url);
    if ($url === '') { return ''; }
    // 拆分 host 与 path/query/fragment
    $pos = strcspn($url, '/?#');
    $host = strtolower(substr($url, 0, $pos));
    $rest = substr($url, $pos);
    // 去 www. 前缀与默认端口
    if (strpos($host, 'www.') === 0) { $host = substr($host, 4); }
    $host = preg_replace('#:(80|443)$#', '', $host);
    // 去 path 末尾斜杠
    $rest = rtrim($rest, '/');
    return $host . $rest;
}

/**
 * 网址是否已存在：已发布 / 待审核 / 草稿文章 + 自建表历史投稿，全部比对。
 * 网址统一使用新字段 anbona_url（全新主题，不兼容旧字段）。
 */
function anbona_submit_url_exists($url)
{
    $key = anbona_submit_normalize_url($url);
    if ($key === '') { return false; }
    global $zbp;

    // 1) 原生文章：用 LIKE 粗筛再 unserialize 精确比对，避免全表反序列化
    $postTable = isset($zbp->table['Post']) ? (string) $zbp->table['Post'] : 'zbp_post';
    $rows = $zbp->db->Query('SELECT `log_Meta` FROM `' . $postTable
        . '` WHERE `log_Meta` LIKE \'%anbona_url%\'');
    foreach ((array) $rows as $row) {
        $meta = @unserialize((string) (isset($row['log_Meta']) ? $row['log_Meta'] : ''));
        if (!is_array($meta)) { continue; }
        if (isset($meta['anbona_url']) && is_string($meta['anbona_url']) && $meta['anbona_url'] !== ''
            && anbona_submit_normalize_url($meta['anbona_url']) === $key) {
            return true;
        }
    }

    // 2) 自建投稿表：历史投稿（含被拒绝记录）全部纳入比对
    anbona_submit_ensure_table();
    $rows = $zbp->db->Query('SELECT `url` FROM `' . anbona_submit_table() . '`');
    foreach ((array) $rows as $row) {
        if (anbona_submit_normalize_url(isset($row['url']) ? $row['url'] : '') === $key) {
            return true;
        }
    }
    return false;
}

/**
 * 提交页「获取 TKD」：抓取目标站首页的 Title / Keywords / Description。
 * 复用 favicon 层的 URL 校验与 SSRF 防护，只取 http(s) 公网地址；失败返回空值。
 */
function anbona_submit_tkd($url)
{
    $empty = array('title' => '', 'keywords' => '', 'description' => '');
    $u = anbona_favicon_parse($url);
    if (!$u) { return $empty; }
    $r = anbona_favicon_http($u['auth'] . '/');
    $html = isset($r[0]) ? (string) $r[0] : '';
    $code = isset($r[2]) ? (int) $r[2] : 0;
    if ($code < 200 || $code >= 400 || $html === '') { return $empty; }
    if (strlen($html) > 300000) { $html = substr($html, 0, 300000); }

    // 目标站可能是 GBK 系列编码；无 mbstring 时保持原样，避免误转
    if (function_exists('mb_convert_encoding') && preg_match('/charset\s*=\s*["\']?\s*(gb2312|gbk|gb18030)/i', $html, $cm)) {
        $html = mb_convert_encoding($html, 'UTF-8', strtoupper($cm[1]));
    } elseif (function_exists('mb_convert_encoding') && !mb_check_encoding($html, 'UTF-8')) {
        $html = mb_convert_encoding($html, 'UTF-8', 'auto');
    }

    $out = $empty;
    if (preg_match('/<title\b[^>]*>([^<]*)<\/title>/is', $html, $m)) {
        $out['title'] = anbona_submit_tkd_clean($m[1]);
    }
    if (preg_match_all('/<meta\b[^>]*>/i', $html, $ms)) {
        foreach ($ms[0] as $tag) {
            if (!preg_match('/\bname\s*=\s*["\']?(keywords|description)["\']?/i', $tag, $nm)) { continue; }
            if (!preg_match('/\bcontent\s*=\s*(["\'])([^"\']*)\1/is', $tag, $cm)) { continue; }
            $key = strtolower($nm[1]);
            $out[$key === 'keywords' ? 'keywords' : 'description'] = anbona_submit_tkd_clean($cm[2]);
        }
    }
    return $out;
}

/** TKD 文本清洗：去标签、解实体、压空白、限长 */
function anbona_submit_tkd_clean($s)
{
    $s = strip_tags((string) $s);
    $s = html_entity_decode($s, ENT_QUOTES, 'UTF-8');
    $s = preg_replace('/[\r\n\t]+/u', ' ', $s);
    $s = preg_replace('/\s{2,}/u', ' ', $s);
    $s = trim($s);
    if (function_exists('mb_substr')) {
        $s = mb_substr($s, 0, 200, 'UTF-8');
    } else {
        $s = substr($s, 0, 600);
    }
    return $s;
}

/** 投稿列表：$status 为 null 表示全部 */
function anbona_submit_list($status = null, $limit = 100)
{
    global $zbp;
    anbona_submit_ensure_table();
    $t = anbona_submit_table();
    $where = ($status === null) ? '' : ' WHERE `status` = ' . (int) $status;
    $sql = 'SELECT * FROM `' . $t . '`' . $where . ' ORDER BY `id` DESC LIMIT ' . (int) $limit;
    $rs = $zbp->db->Query($sql);
    return is_array($rs) ? $rs : array();
}

/** 新增投稿，返回 array('ok'=>bool,'msg'=>string) */
function anbona_submit_add($data)
{
    global $zbp;
    anbona_submit_ensure_table();
    if (!anbona_submit_on()) {
        return array('ok' => false, 'msg' => '本站暂未开放提交好站。');
    }

    $title    = trim(strip_tags((string) (isset($data['title']) ? $data['title'] : '')));
    $subtitle = trim(strip_tags((string) (isset($data['subtitle']) ? $data['subtitle'] : '')));
    $url      = trim((string) (isset($data['url']) ? $data['url'] : ''));
    $cateid   = (int) (isset($data['cateid']) ? $data['cateid'] : 0);
    $intro    = trim(strip_tags((string) (isset($data['intro']) ? $data['intro'] : '')));
    $rawIcon  = (string) (isset($data['icon']) ? $data['icon'] : '');

    if (function_exists('mb_substr')) {
        $title    = mb_substr($title, 0, 60, 'UTF-8');
        $subtitle = mb_substr($subtitle, 0, 80, 'UTF-8');
        $intro    = mb_substr($intro, 0, 300, 'UTF-8');
    } else {
        $title    = substr($title, 0, 180);
        $subtitle = substr($subtitle, 0, 240);
        $intro    = substr($intro, 0, 900);
    }
    if ($title === '') {
        return array('ok' => false, 'msg' => '请填写网站标题。');
    }
    if (!preg_match('#^https?://[^\s<>"\']{4,250}$#i', $url)) {
        return array('ok' => false, 'msg' => '请填写正确的网址，需带 http:// 或 https://。');
    }
    // 网址去重：已发布 / 待审核 / 历史投稿中存在相同网址则拦截
    if (anbona_submit_url_exists($url)) {
        return array('ok' => false, 'msg' => '该网址已收录或正在审核中，请勿重复提交。');
    }
    $icon = anbona_submit_valid_icon($rawIcon);
    if ($icon === null) {
        return array('ok' => false, 'msg' => '图标只能填内置图标名或 Emoji，不接受网址与图片路径。');
    }

    $validCate = false;
    foreach ((array) $zbp->categories as $cate) {
        if ((int) $cate->ID === $cateid && (int) $cate->ParentID === 0) {
            $validCate = true;
            break;
        }
    }
    if (!$validCate) {
        return array('ok' => false, 'msg' => '请选择有效的一级分类。');
    }

    // 防刷：同一 IP 每天最多 5 条
    $ip = function_exists('GetGuestIP') ? GetGuestIP() : '';
    $t = anbona_submit_table();
    $dayStart = strtotime(date('Y-m-d 00:00:00'));
    $cnt = $zbp->db->Query('SELECT COUNT(*) AS c FROM `' . $t . '` WHERE `ip` = \''
        . anbona_submit_esc($ip) . '\' AND `addtime` >= ' . (int) $dayStart);
    $used = isset($cnt[0]['c']) ? (int) $cnt[0]['c'] : 0;
    if ($used >= 5) {
        return array('ok' => false, 'msg' => '今日提交次数已达上限，请明天再试。');
    }

    $sql = 'INSERT INTO `' . $t . '` (`title`,`subtitle`,`icon`,`url`,`cateid`,`intro`,`ip`,`status`,`addtime`) VALUES ('
         . '\'' . anbona_submit_esc($title) . '\','
         . '\'' . anbona_submit_esc($subtitle) . '\','
         . '\'' . anbona_submit_esc($icon) . '\','
         . '\'' . anbona_submit_esc($url) . '\','
         . $cateid . ','
         . '\'' . anbona_submit_esc($intro) . '\','
         . '\'' . anbona_submit_esc($ip) . '\',0,' . time() . ')';
    $zbp->db->Query($sql);
    return array('ok' => true, 'msg' => '提交成功，请等待站长审核。');
}

/** 审核：通过则自动发布为导航文章；拒绝仅改状态 */
function anbona_submit_review($id, $approve)
{
    global $zbp;
    anbona_submit_ensure_table();
    $id = (int) $id;
    if ($id <= 0) { return array('ok' => false, 'msg' => '记录 ID 无效。'); }
    $t = anbona_submit_table();
    $rs = $zbp->db->Query('SELECT * FROM `' . $t . '` WHERE `id` = ' . $id . ' LIMIT 1');
    if (!isset($rs[0])) { return array('ok' => false, 'msg' => '未找到该投稿。'); }
    $row = $rs[0];
    if ((int) $row['status'] !== 0) { return array('ok' => false, 'msg' => '该投稿已处理。'); }

    if (!$approve) {
        $zbp->db->Query('UPDATE `' . $t . '` SET `status` = 2 WHERE `id` = ' . $id);
        return array('ok' => true, 'msg' => '已拒绝该投稿。');
    }

    $post = new Post();
    $post->CateID    = (int) $row['cateid'];
    $post->AuthorID  = (int) $zbp->user->ID;
    $post->Status    = 0;
    $post->Type      = ZC_POST_TYPE_ARTICLE;
    $post->Title     = (string) $row['title'];
    $post->Intro     = (string) $row['intro'];
    $post->Content   = '<p>' . htmlspecialchars((string) $row['intro'], ENT_QUOTES, 'UTF-8') . '</p>';
    $post->IP        = (string) $row['ip'];
    $post->PostTime  = time();
    $post->Tag       = '';
    $post->Alias     = '';
    $post->Metas->anbona_url  = (string) $row['url'];
    $post->Metas->anbona_icon = (string) $row['icon'];
    $post->Save();
    anbona_favicon_for_post($post);

    $zbp->db->Query('UPDATE `' . $t . '` SET `status` = 1, `postid` = ' . (int) $post->ID
        . ' WHERE `id` = ' . $id);
    return array('ok' => true, 'msg' => '已通过并发布为文章。');
}

/**
 * 原生待审核投稿：直接创建一篇 Status=审核中 的文章，写入主题自有字段。
 * 后台「文章管理 → 审核中」可见，管理员点发布即可上网；GetList 默认只取公开文章，
 * 因此待审核期间不会出现在前台。这是当前申请收录页的入库方式。
 * 校验逻辑与 anbona_submit_add 保持一致（标题/网址/图标白名单/分类/IP 限流）。
 */
function anbona_submit_add_native($data)
{
    global $zbp;
    if (!anbona_submit_on()) {
        return array('ok' => false, 'msg' => '本站暂未开放提交好站。');
    }

    $title    = trim(strip_tags((string) (isset($data['title']) ? $data['title'] : '')));
    $subtitle = trim(strip_tags((string) (isset($data['subtitle']) ? $data['subtitle'] : '')));
    $url      = trim((string) (isset($data['url']) ? $data['url'] : ''));
    $cateid   = (int) (isset($data['cateid']) ? $data['cateid'] : 0);
    $intro    = trim(strip_tags((string) (isset($data['intro']) ? $data['intro'] : '')));
    $rawIcon  = (string) (isset($data['icon']) ? $data['icon'] : '');

    if (function_exists('mb_substr')) {
        $title    = mb_substr($title, 0, 60, 'UTF-8');
        $subtitle = mb_substr($subtitle, 0, 80, 'UTF-8');
        $intro    = mb_substr($intro, 0, 300, 'UTF-8');
    } else {
        $title    = substr($title, 0, 180);
        $subtitle = substr($subtitle, 0, 240);
        $intro    = substr($intro, 0, 900);
    }
    if ($title === '') {
        return array('ok' => false, 'msg' => '请填写网站标题。');
    }
    if (!preg_match('#^https?://[^\s<>"\']{4,250}$#i', $url)) {
        return array('ok' => false, 'msg' => '请填写正确的网址，需带 http:// 或 https://。');
    }
    // 网址去重：已发布 / 待审核 / 历史投稿中存在相同网址则拦截
    if (anbona_submit_url_exists($url)) {
        return array('ok' => false, 'msg' => '该网址已收录或正在审核中，请勿重复提交。');
    }
    $icon = anbona_submit_valid_icon($rawIcon);
    if ($icon === null) {
        return array('ok' => false, 'msg' => '图标只能填内置图标名或 Emoji，不接受网址与图片路径。');
    }

    $validCate = false;
    foreach ((array) $zbp->categories as $cate) {
        if ((int) $cate->ID === $cateid && (int) $cate->ParentID === 0) {
            $validCate = true;
            break;
        }
    }
    if (!$validCate) {
        return array('ok' => false, 'msg' => '请选择有效的一级分类。');
    }

    // 防刷：同一 IP 每天最多 5 条，查自建表与原生文章表合计
    $ip = function_exists('GetGuestIP') ? GetGuestIP() : '';
    $dayStart = strtotime(date('Y-m-d 00:00:00'));
    $t = anbona_submit_table();
    $cnt = $zbp->db->Query('SELECT COUNT(*) AS c FROM `' . $t . '` WHERE `ip` = \''
        . anbona_submit_esc($ip) . '\' AND `addtime` >= ' . (int) $dayStart);
    $used = isset($cnt[0]['c']) ? (int) $cnt[0]['c'] : 0;
    if ($used >= 5) {
        return array('ok' => false, 'msg' => '今日提交次数已达上限，请明天再试。');
    }

    /* 作者取管理员（等级最高者），游客投稿统一归属管理员，避免 AuthorID=0 */
    $anbona_author = (int) $zbp->user->ID;
    if ($anbona_author <= 0) {
        $anbona_admin = $zbp->db->Query('SELECT mem_ID FROM `' . $zbp->table['Member']
            . '` ORDER BY mem_Level DESC LIMIT 1');
        if (isset($anbona_admin[0]['mem_ID'])) {
            $anbona_author = (int) $anbona_admin[0]['mem_ID'];
        }
    }

    $post = new Post();
    $post->CateID    = $cateid;
    $post->AuthorID  = $anbona_author;
    $post->Status    = ZC_POST_STATUS_AUDITING;
    $post->Type      = ZC_POST_TYPE_ARTICLE;
    $post->Title     = $title;
    $post->Intro     = $intro;
    $post->Content   = '<p>' . htmlspecialchars($intro, ENT_QUOTES, 'UTF-8') . '</p>';
    $post->IP        = $ip;
    $post->PostTime  = time();
    $post->Tag       = '';
    $post->Alias     = '';
    $post->Metas->anbona_url  = $url;
    $post->Metas->anbona_icon = $icon;
    if ($subtitle !== '') {
        $post->Metas->anbona_subtitle = $subtitle;
    }
    $post->Save();

    // 同步写一条自建表记录，沿用原限流/审计口径（status=3 表示已转为原生待审核文章）
    $sql = 'INSERT INTO `' . $t . '` (`title`,`subtitle`,`icon`,`url`,`cateid`,`intro`,`ip`,`status`,`postid`,`addtime`) VALUES ('
         . '\'' . anbona_submit_esc($title) . '\','
         . '\'' . anbona_submit_esc($subtitle) . '\','
         . '\'' . anbona_submit_esc($icon) . '\','
         . '\'' . anbona_submit_esc($url) . '\','
         . $cateid . ','
         . '\'' . anbona_submit_esc($intro) . '\','
         . '\'' . anbona_submit_esc($ip) . '\',3,' . (int) $post->ID . ',' . time() . ')';
    $zbp->db->Query($sql);

    return array('ok' => true, 'msg' => '提交成功，请等待站长审核。');
}
