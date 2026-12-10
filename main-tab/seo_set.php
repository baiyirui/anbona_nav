<?php
/*
 * 安博纳导航Nav主题 v1.8.6 —— 后台配置页签：seo_set
 * 由 main.php 按 act require 引入，共享其局部变量作用域（$zbp/$c/$act 等）。
 */
?>

<h3>SEO 设置</h3>
<form method="post" action="">
<?php anbona_admin_csrf(); ?>
<input type="hidden" name="anbona_form" value="seo" />
<table class="tableBorder">
<tr><th width="18%">名称</th><th width="47%">设置</th><th width="35%">说明</th></tr>
<tr>
  <td align="center"><b>SEO功能总开关</b></td>
  <td><label><input type="checkbox" name="seo_on" value="1"<?php echo anbona_admin_ck('seo_on','0'); ?> /> 开启 SEO 设置</label></td>
  <td class="anbona-tip">开启后以下功能才能生效；关闭时首页沿用系统默认标题与描述</td>
</tr>
<tr>
  <td align="center"><b>首页标题</b></td>
  <td><input type="text" name="seo_title" value="<?php echo anbona_admin_e(anbona_admin_cfg('seo_title','')); ?>" placeholder="留空则使用系统默认标题" /></td>
  <td class="anbona-tip">填写网站首页标题，仅替换首页 &lt;title&gt;</td>
</tr>
<tr>
  <td align="center"><b>首页关键词</b></td>
  <td><textarea name="seo_keywords" rows="3" placeholder="网址导航,AI工具,设计素材"><?php echo anbona_admin_e(anbona_admin_cfg('seo_keywords','')); ?></textarea></td>
  <td class="anbona-tip">填写网站首页关键词，多个用英文逗号隔开</td>
</tr>
<tr>
  <td align="center"><b>首页描述</b></td>
  <td><textarea name="seo_description" rows="4" placeholder="一站收录好用的网站、工具与灵感"><?php echo anbona_admin_e(anbona_admin_cfg('seo_description','')); ?></textarea></td>
  <td class="anbona-tip">填写网站首页描述，输出到 meta description</td>
</tr>
<tr>
  <td align="center"><b>其它SEO</b></td>
  <td colspan="2" class="anbona-tip">温馨提示：文章页、分类页、标签页、页面的 SEO 由 Z-BlogPHP 与主题模板共同处理，在对应的文章编辑、分类编辑、标签编辑、页面编辑里填写标题／关键词／描述即可。本页设置只对首页生效。</td>
</tr>
</table>
<input type="submit" class="button anbona-save" value="保存SEO设置" />
</form>
