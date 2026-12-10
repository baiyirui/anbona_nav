<?php
/*
 * 安博纳导航Nav主题 v1.8.6 —— 函数模块：category
 * 从 include.php 拆分，由 function.php 统一加载；不得直接访问。
 */

/** 把后台的「分类ID|值」多行配置解析为数组 */
function anbona_cat_map($key)
{
    $out = array();
    foreach (preg_split('/\r\n|\r|\n/', (string) anbona_opt($key, '')) as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '|') === false) { continue; }
        $parts = explode('|', $line, 2);
        $id = (int) trim($parts[0]);
        if ($id > 0) { $out[$id] = trim($parts[1]); }
    }
    return $out;
}

/** 某分类配置的图标值（内置名 / class / 图片地址 / Emoji） */
function anbona_cat_icon_value($id)
{
    $m = anbona_cat_map('cat_icons');
    $id = (int) $id;
    return isset($m[$id]) ? $m[$id] : '';
}

/** 渲染分类图标；未配置时返回空串，由模板回退到原小圆点 */
function anbona_cat_icon_html($id, $class = 'anbona-side-icon')
{
    $v = anbona_cat_icon_value($id);
    if ($v === '') { return ''; }
    $svg = anbona_icon_svg($v);
    if ($svg !== '') { return '<span class="' . $class . '">' . $svg . '</span>'; }
    if (stripos($v, 'data:image/') === 0) {
        return '<img class="' . $class . ' anbona-ico-img" src="' . htmlspecialchars($v, ENT_QUOTES, 'UTF-8') . '" alt="">';
    }
    if (strpos($v, '..') === false && preg_match('#^[A-Za-z0-9_\-/]+\.(png|jpg|jpeg|gif|webp|svg)$#i', $v)) {
        $src = anbona_theme_url() . $v;
        return '<img class="' . $class . ' anbona-ico-img" src="' . htmlspecialchars($src, ENT_QUOTES, 'UTF-8') . '" alt="">';
    }
    if (preg_match('/^[A-Za-z][A-Za-z0-9_\- ]*$/', $v)) {
        return '<i class="' . $class . ' anbona-ico-font ' . htmlspecialchars($v, ENT_QUOTES, 'UTF-8') . '"></i>';
    }
    return '<span class="' . $class . ' anbona-ico-text">' . htmlspecialchars($v, ENT_QUOTES, 'UTF-8') . '</span>';
}

/** 某分类首页显示条数：后台逐分类覆盖 > 全局每分类网址数量 */
function anbona_cat_num($id)
{
    $def = anbona_num('per_cat_num', 12, 1, 60);
    $m = anbona_cat_map('cat_nums');
    $id = (int) $id;
    if (isset($m[$id]) && (int) $m[$id] > 0) {
        return max(1, min(60, (int) $m[$id]));
    }
    return $def;
}

/** 网址卡片列数：0 = 自适应（主题原行为），其余按后台指定列数 */
function anbona_grid_css()
{
    $n = anbona_num('grid_cols', 0, 0, 12);
    if ($n < 1) { return ''; }
    // 屏幕自适应：浏览器变窄时逐级减少列数，避免卡片被压得过小。
    // 视口由宽到窄对应目标列数依次收窄，且不超过后台设置列数。
    $steps = array(
        array(1300, 5),
        array(1100, 4),
        array(960, 3),
    );
    $s = 'body .anbona-grid{grid-template-columns:repeat(' . $n . ',minmax(0,1fr));}' . "\n";
    for ($i = 0; $i < count($steps); $i++) {
        $w = $steps[$i][0];
        $cols = max(2, min($n, $steps[$i][1]));
        if ($cols < $n) {
            $s .= '@media (max-width:' . $w . 'px){body .anbona-grid{grid-template-columns:repeat(' . $cols . ',minmax(0,1fr));}}' . "\n";
        }
    }
    $s .= '@media (max-width:640px){body .anbona-grid{grid-template-columns:repeat(2,minmax(0,1fr));}}' . "\n";
    return $s;
}

/** 自托管图标库样式表：仅接受主题目录内相对 CSS 路径，默认零外链 */
function anbona_icon_lib_css()
{
    $u = trim((string) anbona_opt('icon_lib_css', ''));
    if ($u === '' || strpos($u, '..') !== false || preg_match('#^(?:[a-z]+:)?//#i', $u)) { return ''; }
    if (!preg_match('#^[A-Za-z0-9_\-/]+\.css$#i', $u)) { return ''; }
    $href = anbona_theme_url() . $u;
    return '<link rel="stylesheet" href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '">' . "\n";
}

/** 首页分区分类：后台可指定 ID 顺序，留空则按一级分类自动取 */
function anbona_get_cats($limit = 24)
{
    global $zbp, $categorys;
    $src = array();
    if (isset($categorys) && is_array($categorys)) {
        $src = $categorys;
    } elseif (isset($zbp->categories) && is_array($zbp->categories)) {
        $src = $zbp->categories;
    }
    $all = array();
    foreach ($src as $c) { $all[(int) $c->ID] = $c; }

    $ids = trim((string) anbona_opt('cate_ids', ''));
    $out = array();
    if ($ids !== '') {
        foreach (explode(',', $ids) as $id) {
            $id = (int) trim($id);
            if ($id > 0 && isset($all[$id])) { $out[] = $all[$id]; }
            if (count($out) >= $limit) { break; }
        }
    }
    if (count($out) === 0) {
        foreach ($all as $c) {
            if ((int) $c->ParentID === 0 && (!isset($c->Count) || (int) $c->Count > 0)) {
                $out[] = $c;
            }
            if (count($out) >= $limit) { break; }
        }
    }
    return $out;
}

