<?php
/*
 * 安博纳导航Nav主题 v1.8.6 —— 后台配置页签：css_set
 * 由 main.php 按 act require 引入，共享其局部变量作用域（$zbp/$c/$act 等）。
 */
?>

<h3>自定义 CSS 与页脚代码</h3>
<form method="post" action="">
<?php anbona_admin_csrf(); ?>
<input type="hidden" name="anbona_form" value="css" />
<table class="tableBorder">
<tr><th width="18%">名称</th><th width="82%">设置</th></tr>
<tr>
  <td align="center"><b>自定义 CSS</b></td>
  <td><textarea name="custom_css" rows="10" placeholder=".anbona-hero h1{letter-spacing:2px;}"><?php echo anbona_admin_e(anbona_admin_cfg('custom_css','')); ?></textarea>
  <div class="anbona-tip">输出在主题 CSS 变量之后，可覆盖任意样式；请勿写入 &lt;style&gt; 标签</div></td>
</tr>
<tr>
  <td align="center"><b>页脚统计代码</b></td>
  <td><textarea name="footer_code" rows="6" placeholder="百度统计 / CNZZ 等代码"><?php echo anbona_admin_e(anbona_admin_cfg('footer_code','')); ?></textarea></td>
</tr>
</table>
<input type="submit" class="button anbona-save" value="保存代码" />
</form>
