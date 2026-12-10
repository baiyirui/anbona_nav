<?php
/*
 * 安博纳导航Nav主题 v1.8.6 —— 后台配置页签：nav_set
 * 由 main.php 按 act require 引入，共享其局部变量作用域（$zbp/$c/$act 等）。
 */
?>

<h3>导航与首页调用</h3>
<form method="post" action="">
<?php anbona_admin_csrf(); ?>
<input type="hidden" name="anbona_form" value="nav" />
<table class="tableBorder">
<tr><th width="18%">名称</th><th width="82%">设置</th></tr>
<tr>
  <td align="center"><b>首页分类调用</b></td>
  <td><input type="text" name="cate_ids" value="<?php echo anbona_admin_e(anbona_admin_cfg('cate_ids','')); ?>" placeholder="例如 1,2,3,10,14" />
  <div class="anbona-tip">填分类 ID，用英文逗号分隔，按填写顺序显示；<b>留空 = 自动调用全部一级分类</b>。
  <?php
  $anbona_ids = array();
  if (isset($zbp->categories) && is_array($zbp->categories)) {
      foreach ($zbp->categories as $anbona_c) {
          if ((int) $anbona_c->ParentID === 0) { $anbona_ids[] = (int) $anbona_c->ID . ':' . htmlspecialchars($anbona_c->Name); }
      }
  }
  if (count($anbona_ids)) {
      $anbona_ids_html = implode('　', $anbona_ids);
      echo <<<HTML
<br/>本站一级分类：{$anbona_ids_html}
HTML;
  }
  ?>
  </div></td>
</tr>
<tr>
  <td align="center"><b>每分类内容数量</b></td>
  <td><input type="text" name="per_cat_num" value="<?php echo anbona_admin_e(anbona_admin_cfg('per_cat_num','12')); ?>" style="width:80px;min-width:80px" />
  <span class="anbona-tip">全局默认值：首页每个分类分区显示的网址／文章条数，1–60；下方表格可按分类单独覆盖</span></td>
</tr>
<tr>
  <td align="center"><b>网址块列数</b></td>
  <td><select name="grid_cols">
    <?php
    $anbona_cols = array('0' => '自适应（按屏宽自动排布，默认）', '2' => '2 列', '3' => '3 列', '4' => '4 列', '5' => '5 列', '6' => '6 列', '8' => '8 列', '10' => '10 列');
    $anbona_cols_html = array();
    foreach ($anbona_cols as $k => $v) {
        $anbona_c_sel = anbona_admin_sel('grid_cols', $k, '0');
        $anbona_cols_html[] = <<<HTML
<option value="{$k}"{$anbona_c_sel}>{$v}</option>
HTML;
    }
    echo str_replace(array("\r", "\n"), '', implode('', $anbona_cols_html));
    ?>
  </select>
  <div class="anbona-tip">网址块列表一行显示的个数；手机端固定 2 列、平板最多 3 列，避免挤成一团</div></td>
</tr>
<tr>
  <td align="center"><b>通用图标库 CSS</b></td>
  <td><input type="text" name="icon_lib_css" value="<?php echo anbona_admin_e(anbona_admin_cfg('icon_lib_css','')); ?>" placeholder="style/iconfont.css" />
  <div class="anbona-tip">使用自托管图标库：先把 CSS 与字体文件放到主题目录，再填主题内相对路径（如 <code>style/iconfont.css</code>），并在下方分类图标里填对应 class（如 <code>iconfont icon-ai</code>）。<b>留空则零外链</b>，只用主题内置图标；请勿填写外站 CSS 地址。</div></td>
</tr>
<tr>
  <td align="center"><b>顶栏菜单分类数</b></td>
  <td><input type="text" name="topnav_num" value="<?php echo anbona_admin_e(anbona_admin_cfg('topnav_num','6')); ?>" style="width:80px;min-width:80px" />
  <span class="anbona-tip">0 = 顶栏只保留「首页」</span></td>
</tr>
<tr>
  <td align="center"><b>搜索区热词</b></td>
  <td><label><input type="checkbox" name="hotwords" value="1"<?php echo anbona_admin_ck('hotwords','1'); ?> /> 显示「快速直达」热词</label></td>
</tr>
<tr>
  <td align="center"><b>左侧热门推荐</b></td>
  <td><label><input type="checkbox" name="side_hot" value="1"<?php echo anbona_admin_ck('side_hot','1'); ?> /> 在分类栏顶部显示「热门推荐」</label></td>
</tr>
<tr>
  <td align="center"><b>分类高亮随滚动联动</b></td>
  <td><label><input type="checkbox" name="highlight_scroll" value="1"<?php echo anbona_admin_ck('highlight_scroll','1'); ?> /> 允许滚动时自动切换当前分类</label>
  <div class="anbona-tip">默认开启：滚动到哪个分类，左侧自动高亮对应菜单并把它滚动到可视区；高亮始终只有一个。</div></td>
</tr>
<tr>
  <td align="center"><b>网址打开方式</b></td>
  <td><select name="link_target">
    <option value="_blank"<?php echo anbona_admin_sel('link_target','_blank','_blank'); ?>>新窗口打开（默认）</option>
    <option value="_self"<?php echo anbona_admin_sel('link_target','_self','_blank'); ?>>当前窗口打开</option>
  </select></td>
</tr>
</table>

<h3>分类图标与显示数量</h3>
<div class="anbona-tip" style="margin-bottom:8px">图标可填：内置图标名（点「选内置图标」）、自托管图标库 class、站内图片路径或 Emoji；显示条数留空则用上面的全局默认值。均按分类 ID 保存。</div>
<?php
$anbona_icon_map   = anbona_admin_cat_map('cat_icons');
$anbona_num_map    = anbona_admin_cat_map('cat_nums');
$anbona_admin_cats = array();
if (isset($zbp->categories) && is_array($zbp->categories)) {
    foreach ($zbp->categories as $anbona_c) {
        if ((int) $anbona_c->ParentID === 0) { $anbona_admin_cats[] = $anbona_c; }
    }
}
$anbona_default_num = anbona_admin_e(anbona_admin_cfg('per_cat_num', '12'));
?>
<table class="tableBorder">
<tr><th width="18%">分类</th><th width="57%">图标</th><th width="25%">显示条数</th></tr>
<?php if (count($anbona_admin_cats) === 0) { ?>
<tr><td colspan="3" class="anbona-tip">暂无一级分类，请先在后台「分类管理」创建。</td></tr>
<?php } ?>
<?php foreach ($anbona_admin_cats as $anbona_c) {
    $cid = (int) $anbona_c->ID;
    $iv  = isset($anbona_icon_map[$cid]) ? $anbona_icon_map[$cid] : '';
    $nv  = isset($anbona_num_map[$cid]) ? $anbona_num_map[$cid] : '';
    $svg = $iv !== '' ? anbona_icon_svg($iv) : '';
    $prev = $svg !== '' ? $svg : ($iv !== '' ? anbona_admin_e($iv) : '—');
    $cname = anbona_admin_e($anbona_c->Name);
    $iv_e  = anbona_admin_e($iv);
    $nv_e  = anbona_admin_e($nv);
    echo <<<HTML
<tr>
<td align="center"><b>{$cname}</b><br/><span class="anbona-tip">ID {$cid}</span></td>
<td><div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap"><span class="anbona-icon-preview" id="anbona_prev_{$cid}">{$prev}</span><input type="text" name="anbona_icon_{$cid}" id="anbona_icon_{$cid}" value="{$iv_e}" placeholder="内置名 / class / 站内图片路径 / Emoji" oninput="anbonaIconInput({$cid},this.value)" style="flex:1;min-width:200px" /><button type="button" class="button" onclick="anbonaOpenIcons({$cid})">选内置图标</button></div></td>
<td><input type="number" name="anbona_num_{$cid}" value="{$nv_e}" min="1" max="60" placeholder="留空用全局 {$anbona_default_num}" style="width:120px" /> <span class="anbona-tip">条</span></td>
</tr>
HTML;
} ?>
</table>

<div id="anbona-icon-panel">
  <div class="anbona-panel-box">
    <div class="anbona-panel-head">
      <span>选择内置图标（点击填入当前分类）</span>
      <input type="text" id="anbona-icon-search" placeholder="搜索图标名称..." oninput="anbonaFilterIcons(this.value)" />
      <button type="button" class="button" onclick="anbonaCloseIcons()">关闭</button>
    </div>
    <div class="anbona-icon-grid" id="anbona-icon-grid">
      <?php foreach (anbona_icon_paths() as $anbona_ik => $anbona_iv) { ?>
      <button type="button" class="anbona-icon-item" data-icon="<?php echo anbona_admin_e($anbona_ik); ?>" onclick="anbonaSetIcon('<?php echo anbona_admin_e($anbona_ik); ?>')">
        <?php echo anbona_icon_svg($anbona_ik); ?><span><?php echo anbona_admin_e($anbona_iv[0]); ?></span>
      </button>
      <?php } ?>
      <div class="anbona-icon-empty" id="anbona-icon-empty" style="display:none">没有匹配的图标</div>
    </div>
    <div class="anbona-tip anbona-icon-foot">内置 50 款原创线条图标，随文字颜色变化、零外链；也可直接填自托管图标库 class、站内图片路径或 Emoji。</div>
  </div>
</div>

<input type="submit" class="button anbona-save" value="保存导航设置" />
</form>
