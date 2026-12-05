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

/** 旧表名（v1.8.0 及以前）：仅用于升级后读取历史投稿，新写入一律走新表 */
function anbona_submit_table_legacy()
{
    global $zbp;
    $postTable = isset($zbp->table['Post']) ? (string) $zbp->table['Post'] : 'zbp_post';
    $prefix = preg_replace('/post$/i', '', $postTable);
    return $prefix . 'anbona_submit';
}

/** 表是否存在（只读查询，不建表） */
function anbona_submit_table_exists($table)
{
    global $zbp;
    $rs = $zbp->db->Query('SHOW TABLES LIKE \'' . addslashes($table) . '\'');
    return is_array($rs) && count($rs) > 0;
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

/** 图标值白名单：内置图标名或 1~4 个 Emoji，拒绝 URL / 标签 / 路径 */
function anbona_submit_valid_icon($icon)
{
    $icon = trim((string) $icon);
    if ($icon === '') { return ''; }
    $all = anbona_icon_paths();
    if (isset($all[$icon])) { return $icon; }
    if (preg_match('/^[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}\x{2B00}-\x{2BFF}]{1,4}$/u', $icon)) {
        return $icon;
    }
    return null;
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
    $rows = is_array($rs) ? $rs : array();
    // 升级兼容：新表无数据时，从 v1.8.0 及以前的旧表补读历史投稿
    if (!$rows) {
        $old = anbona_submit_table_legacy();
        if ($old !== $t && anbona_submit_table_exists($old)) {
            $rs2 = $zbp->db->Query('SELECT * FROM `' . $old . '`' . $where
                . ' ORDER BY `id` DESC LIMIT ' . (int) $limit);
            $rows = is_array($rs2) ? $rs2 : array();
        }
    }
    return $rows;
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
    // 升级兼容：新表查不到时再查旧表，并记住实际所在表用于回写状态
    if (!isset($rs[0])) {
        $old = anbona_submit_table_legacy();
        if ($old !== $t && anbona_submit_table_exists($old)) {
            $rs = $zbp->db->Query('SELECT * FROM `' . $old . '` WHERE `id` = ' . $id . ' LIMIT 1');
            if (isset($rs[0])) { $t = $old; }
        }
    }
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
