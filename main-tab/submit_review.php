<?php
/*
 * 安博纳导航Nav主题 v1.8.6 —— 后台配置页签：submit_review
 * 由 main.php 按 act require 引入，共享其局部变量作用域（$zbp/$c/$act 等）。
 */
?>

<?php
anbona_submit_ensure_table();
$anbona_pending = anbona_submit_list(0, 100);
$anbona_handled = array_merge(anbona_submit_list(1, 50), anbona_submit_list(2, 50));
$anbona_catname = array();
foreach ((array) $zbp->categories as $anbona_c) {
    $anbona_catname[(int) $anbona_c->ID] = $anbona_c->Name;
}
?>
<h3>站点审核（旧版投稿记录）</h3>
<div class="anbona-tip" style="margin-bottom:10px">
  现在的申请收录页已改为 Z-Blog 原生流程：访客提交后生成一篇「审核中」文章，请到 <b>文章管理 → 审核中</b> 审核，通过后点发布即可上网，网址与图标存在 <code>anbona_url</code> / <code>anbona_icon</code> 字段。
  本页仅显示旧版主题自建表的历史投稿记录（提交入口原为 <code><?php echo anbona_admin_e($zbp->host . 'zb_users/theme/' . $anbona_theme_id . '/submit-form.php'); ?></code>，现已弃用）。
</div>
<table class="tableBorder">
<tr><th width="6%">ID</th><th width="24%">站点</th><th width="10%">分类</th><th width="22%">网址</th><th width="8%">图标</th><th width="12%">提交时间</th><th width="18%">操作</th></tr>
<?php if (count($anbona_pending) === 0) { ?>
<tr><td colspan="7" class="anbona-tip">暂无待审核投稿。</td></tr>
<?php } ?>
<?php foreach ($anbona_pending as $anbona_row) { ?>
<tr>
  <td align="center"><?php echo (int) $anbona_row['id']; ?></td>
  <td><b><?php echo anbona_admin_e($anbona_row['title']); ?></b><br/><span class="anbona-tip"><?php echo anbona_admin_e($anbona_row['subtitle']); ?></span><br/><span class="anbona-tip"><?php echo anbona_admin_e($anbona_row['intro']); ?></span></td>
  <td><?php echo anbona_admin_e(isset($anbona_catname[(int) $anbona_row['cateid']]) ? $anbona_catname[(int) $anbona_row['cateid']] : ('ID ' . (int) $anbona_row['cateid'])); ?></td>
  <td><a href="<?php echo anbona_admin_e($anbona_row['url']); ?>" target="_blank" rel="noopener noreferrer"><?php echo anbona_admin_e($anbona_row['url']); ?></a></td>
  <td><?php echo anbona_admin_e($anbona_row['icon'] !== '' ? $anbona_row['icon'] : '—'); ?></td>
  <td><?php echo date('Y-m-d H:i', (int) $anbona_row['addtime']); ?></td>
  <td>
    <form method="post" action="" style="display:inline">
      <?php anbona_admin_csrf(); ?>
      <input type="hidden" name="anbona_form" value="submit" />
      <input type="hidden" name="review_id" value="<?php echo (int) $anbona_row['id']; ?>" />
      <input type="hidden" name="review_action" value="approve" />
      <input type="submit" class="button" value="通过" />
    </form>
    <form method="post" action="" style="display:inline">
      <?php anbona_admin_csrf(); ?>
      <input type="hidden" name="anbona_form" value="submit" />
      <input type="hidden" name="review_id" value="<?php echo (int) $anbona_row['id']; ?>" />
      <input type="hidden" name="review_action" value="reject" />
      <input type="submit" class="button" value="拒绝" />
    </form>
  </td>
</tr>
<?php } ?>
</table>

<h3 style="margin-top:22px">已处理记录</h3>
<table class="tableBorder">
<tr><th width="8%">ID</th><th width="34%">站点</th><th width="14%">状态</th><th width="14%">文章 ID</th><th width="30%">提交时间</th></tr>
<?php if (count($anbona_handled) === 0) { ?>
<tr><td colspan="5" class="anbona-tip">暂无已处理记录。</td></tr>
<?php } ?>
<?php foreach ($anbona_handled as $anbona_row) { ?>
<tr>
  <td align="center"><?php echo (int) $anbona_row['id']; ?></td>
  <td><?php echo anbona_admin_e($anbona_row['title']); ?></td>
  <td><?php echo (int) $anbona_row['status'] === 1 ? '已通过' : '已拒绝'; ?></td>
  <td><?php echo (int) $anbona_row['postid'] > 0 ? (int) $anbona_row['postid'] : '—'; ?></td>
  <td><?php echo date('Y-m-d H:i', (int) $anbona_row['addtime']); ?></td>
</tr>
<?php } ?>
</table>
