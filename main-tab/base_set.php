<?php
/*
 * 安博纳导航Nav主题 v1.8.6 —— 后台配置页签：base_set
 * 由 main.php 按 act require 引入，共享其局部变量作用域（$zbp/$c/$act 等）。
 */
?>

<h3>LOGO 与图标（建议 PNG 透明底，LOGO 尺寸 1000×220）</h3>
<table class="tableBorder">
<tr><th width="18%">名称</th><th width="47%">设置</th><th width="35%">当前图片 / 说明</th></tr>
<?php
anbona_admin_upload_row('顶栏 LOGO（默认亮色顶栏）', 'logo', 'logo.png', '对应 logo.png，默认顶栏使用深色文字版');
anbona_admin_upload_row('暗夜模式 LOGO（白色版）', 'darklogo', 'darklogo.png', '对应 darklogo.png，暗夜模式下自动切换');
anbona_admin_upload_row('favicon 图标（32×32）', 'favicon', 'favicon.ico', '留空则使用站点根目录 favicon.ico');
?>
</table>

<h3>基础设置</h3>
<form method="post" action="">
<?php anbona_admin_csrf(); ?>
<input type="hidden" name="anbona_form" value="base" />
<table class="tableBorder">
<tr><th width="18%">名称</th><th width="47%">设置</th><th width="35%">说明</th></tr>
<tr>
  <td align="center"><b>顶栏风格</b></td>
  <td><select name="header_style">
    <option value="dark"<?php echo anbona_admin_sel('header_style','dark','dark'); ?>>纯亮蓝顶栏（默认，白色文字与白底 LOGO）</option>
    <option value="light"<?php echo anbona_admin_sel('header_style','light','dark'); ?>>浅色半透明顶栏（用 logo.png）</option>
  </select></td>
  <td class="anbona-tip">默认顶栏为纯亮蓝、白色文字；顶栏固定在页面顶部，不随页面滚动</td>
</tr>
<tr>
  <td align="center"><b>提交好站</b></td>
  <td><label><input type="checkbox" name="submit_on" value="1"<?php echo anbona_submit_on() ? ' checked="checked"' : ''; ?> /> 允许访客提交站点</label>
  <div style="margin-top:6px"><label>顶栏按钮文字：<input type="text" name="submit_btn_text" value="<?php echo anbona_admin_e(anbona_submit_btn_text()); ?>" /></label></div>
  <div style="margin-top:6px"><label>收录页面地址：<input type="text" name="submit_page_url" value="<?php echo anbona_admin_e((string) anbona_opt('submit_page_url', '')); ?>" placeholder="留空默认 /3.html" /></label></div></td>
  <td class="anbona-tip">开启后顶栏右侧显示申请收录按钮。收录页用后台「页面管理」新建页面、模板选「申请收录页」，把该页地址填到左侧（留空默认 /3.html）。提交后到「文章管理 → 审核中」处理</td>
</tr>
<tr>
  <td align="center"><b>自动站点图标</b></td>
  <td><label><input type="checkbox" name="favicon_on" value="1"<?php echo anbona_favicon_on() ? ' checked="checked"' : ''; ?> /> 自动抓取并缓存网址 favicon</label>
<?php if (anbona_favicon_on()) { ?>
    <div class="anbona-fav-ops">
      <button type="button" class="button" id="anbona-fav-scan-btn" onclick="anbonaFavScanStart()">扫描并抓取图标（分批自动进行）</button>
      <button type="submit" form="anbona-fav-clear-form" class="button">清空图标缓存</button>
    </div>
    <div id="anbona-fav-progress" class="anbona-fav-progress" style="display:none">
      <div class="anbona-fav-bar"><span id="anbona-fav-bar-inner"></span></div>
      <p id="anbona-fav-progress-text">准备中…</p>
    </div>
    <noscript><button type="submit" form="anbona-fav-scan-form" class="button">扫描并抓取图标（无脚本降级，每批 10 篇）</button></noscript>
<?php } ?>
  </td>
  <td class="anbona-tip">手动填写的站点图标字段优先；留空时按域名缓存到 <code>zb_users/theme/<?php echo anbona_admin_e($anbona_theme_id); ?>/cache/favicon/</code>。缓存未命中时，前台自动回退目标站 <code>/favicon.ico</code>（外站兜底，可在下方关闭）。</td>
</tr>
<tr>
  <td align="center"><b>图标外站兜底</b></td>
  <td><label><input type="checkbox" name="favicon_remote" value="1"<?php echo anbona_on('favicon_remote', 1) ? ' checked="checked"' : ''; ?> /> 缓存失败时前台调用目标站 favicon</label></td>
  <td class="anbona-tip">开启后，即使本地没缓存到图标，前台也会显示对应网站的图标（会请求目标站 /favicon.ico）。关闭则显示首字色块，前台零外链。</td>
</tr>
<tr>
  <td align="center"><b>暗夜模式选项</b></td>
  <td>
    <?php $anbona_nm = anbona_admin_cfg('night_mode','auto'); ?>
    <label style="margin-right:12px;white-space:nowrap"><input type="radio" name="night_mode" value="auto"<?php echo $anbona_nm === 'auto' ? ' checked="checked"' : ''; ?> /> 自动切换（22点到6点换成暗夜模式）</label>
    <label style="margin-right:12px;white-space:nowrap"><input type="radio" name="night_mode" value="day"<?php echo $anbona_nm === 'day' ? ' checked="checked"' : ''; ?> /> 强制为白天模式</label>
    <label style="white-space:nowrap"><input type="radio" name="night_mode" value="night"<?php echo $anbona_nm === 'night' ? ' checked="checked"' : ''; ?> /> 强制为暗夜模式</label>
  </td>
  <td class="anbona-tip">暗夜模式可关闭，可强制设置白天或黑夜模式；暗夜下顶栏自动切换为白色版 LOGO（darklogo.png）</td>
</tr>
<tr>
  <td align="center"><b>LOGO 点击跳转</b></td>
  <td><select name="logo_link">
    <option value="site"<?php echo anbona_admin_sel('logo_link','site','site'); ?>>导航站首页</option>
    <option value="home"<?php echo anbona_admin_sel('logo_link','home','site'); ?>>主站（当前站点首页或自填地址）</option>
  </select></td>
  <td class="anbona-tip">建议保留「导航站首页」，否则导航站无法一键回首页</td>
</tr>
<tr>
  <td align="center"><b>主站地址 / 主题主页</b></td>
  <td><input type="text" name="home_url" value="<?php echo anbona_admin_e(anbona_admin_cfg('home_url','')); ?>" placeholder="留空则使用当前站点首页" /></td>
  <td class="anbona-tip">顶栏「主站」按钮与页脚「返回主站」；留空时指向当前站点首页，不写死开发者站点</td>
</tr>
<tr>
  <td align="center"><b>首页大标题</b></td>
  <td><input type="text" name="hero_title" value="<?php echo anbona_admin_e(anbona_admin_cfg('hero_title','发现好用的网站')); ?>" /></td>
  <td class="anbona-tip">搜索横幅主标题</td>
</tr>
<tr>
  <td align="center"><b>首页副标题</b></td>
  <td><input type="text" name="hero_sub" value="<?php echo anbona_admin_e(anbona_admin_cfg('hero_sub','一站收录工具、素材与灵感，打开就能用')); ?>" /></td>
  <td class="anbona-tip">搜索横幅副标题</td>
</tr>
<tr>
  <td align="center"><b>页脚说明</b></td>
  <td><input type="text" name="footer_note" value="<?php echo anbona_admin_e(anbona_admin_cfg('footer_note','发现好用的网站，让效率更高一点')); ?>" /></td>
  <td class="anbona-tip">显示在版权行</td>
</tr>
<tr>
  <td align="center"><b>页脚样式</b></td>
  <td><select name="footer_style">
    <option value="simple"<?php echo anbona_admin_sel('footer_style','simple','simple'); ?>>简介款（默认，版权两行）</option>
    <option value="full"<?php echo anbona_admin_sel('footer_style','full','simple'); ?>>完整款（站点介绍 + 友情链接 + 二维码）</option>
  </select></td>
  <td class="anbona-tip">全站页脚与「提交好站」页同步生效；默认简介款，内容由下方配置项填写</td>
</tr>
<tr>
  <td align="center"><b>完整款 · 站点介绍</b></td>
  <td><textarea name="footer_intro" rows="3" style="width:98%;box-sizing:border-box;padding:6px;font-size:13px;" placeholder="一句话介绍你的站点，留空则不显示"><?php echo anbona_admin_e(anbona_admin_cfg('footer_intro','')); ?></textarea></td>
  <td class="anbona-tip">显示在完整款页脚左侧 LOGO 下方</td>
</tr>
<tr>
  <td align="center"><b>完整款 · 友情链接</b></td>
  <td><textarea name="footer_links" rows="6" style="width:98%;box-sizing:border-box;padding:6px;font-size:13px;" placeholder="每行一条：名称|https://网址"><?php echo anbona_admin_e(anbona_admin_cfg('footer_links','')); ?></textarea></td>
  <td class="anbona-tip">格式：名称|网址，一行一条；只收 http(s) 地址，最多 40 条，留空则不显示链接区</td>
</tr>
<tr>
  <td align="center"><b>完整款 · 二维码</b></td>
  <td>
    <div style="margin-bottom:6px"><input type="text" name="footer_qr1" value="<?php echo anbona_admin_e(anbona_admin_cfg('footer_qr1','')); ?>" placeholder="二维码图片地址 1（本站附件）" style="width:98%" /></div>
    <div style="margin-bottom:6px"><input type="text" name="footer_qr1_label" value="<?php echo anbona_admin_e(anbona_admin_cfg('footer_qr1_label','扫码关注')); ?>" placeholder="二维码文字 1" style="width:98%" /></div>
    <div style="margin-bottom:6px"><input type="text" name="footer_qr2" value="<?php echo anbona_admin_e(anbona_admin_cfg('footer_qr2','')); ?>" placeholder="二维码图片地址 2（本站附件）" style="width:98%" /></div>
    <input type="text" name="footer_qr2_label" value="<?php echo anbona_admin_e(anbona_admin_cfg('footer_qr2_label','扫码联系')); ?>" placeholder="二维码文字 2" style="width:98%" />
  </td>
  <td class="anbona-tip">只接受本站路径或本站域名下的图片地址；先把二维码上传到本站附件再填地址，留空则不显示</td>
</tr>
</table>
<input type="submit" class="button anbona-save" value="保存基础设置" />
</form>
<?php if (anbona_favicon_on()) { ?>
<!-- 按钮已移至「自动站点图标」行内，此处仅保留提交用表单（form 属性关联），避免 form 嵌套 -->
<form method="post" action="" id="anbona-fav-scan-form" style="display:none">
  <?php anbona_admin_csrf(); ?>
  <input type="hidden" name="anbona_form" value="favicon_scan" />
</form>
<form method="post" action="" id="anbona-fav-clear-form" style="display:none">
  <?php anbona_admin_csrf(); ?>
  <input type="hidden" name="anbona_form" value="favicon_clear" />
</form>
<?php } ?>
