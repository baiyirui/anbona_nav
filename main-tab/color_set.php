<?php
/*
 * 安博纳导航Nav主题 v1.8.6 —— 后台配置页签：color_set
 * 由 main.php 按 act require 引入，共享其局部变量作用域（$zbp/$c/$act 等）。
 */
?>

<h3>主题配色</h3>
<form method="post" action="">
<?php anbona_admin_csrf(); ?>
<input type="hidden" name="anbona_form" value="color" />
<table class="tableBorder">
<tr><th width="18%">名称</th><th width="82%">设置</th></tr>
<tr>
  <td align="center"><b>配色方案</b></td>
  <td>
    <div class="anbona-swatches">
    <?php
    $anbona_pal = array(
      'blue'   => array('经典蓝（默认）','#528BFA'),
      'teal'   => array('孔雀蓝','#00A3AD'),
      'violet' => array('星云紫','#7C5CE7'),
      'green'  => array('青竹绿','#10A37F'),
      'coral'  => array('珊瑚红','#E5546B'),
      'ink'    => array('石墨黑','#3B4453'),
    );
    $anbona_cur = anbona_admin_cfg('color_scheme','blue');
    $anbona_swatches = array();
    foreach ($anbona_pal as $k => $v) {
      $anbona_ck = $anbona_cur === $k ? ' checked="checked"' : '';
      $anbona_c_label = $v[0];
      $anbona_c_color = $v[1];
      $anbona_swatches[] = <<<HTML
<label class="anbona-swatch"><input type="radio" name="color_scheme" value="{$k}"{$anbona_ck} /><i style="background:{$anbona_c_color}"></i>{$anbona_c_label}</label>
HTML;
    }
    echo str_replace(array("\r", "\n"), '', implode('', $anbona_swatches));
    ?>
    </div>
    <div class="anbona-tip">选择后，顶栏、分类高亮、卡片描边、按钮、横幅渐变会整体换色。</div>
  </td>
</tr>
<tr>
  <td align="center"><b>自定义主色</b></td>
  <td><input type="text" name="custom_primary" value="<?php echo anbona_admin_e(anbona_admin_cfg('custom_primary','')); ?>" placeholder="#528BFA" />
  <span class="anbona-tip">填 6 位 HEX（可不带 #）会覆盖上面方案的主色；留空则使用方案色</span></td>
</tr>
<tr>
  <td align="center"><b>自定义强调色</b></td>
  <td><input type="text" name="custom_accent" value="<?php echo anbona_admin_e(anbona_admin_cfg('custom_accent','')); ?>" placeholder="#12B8A6" />
  <span class="anbona-tip">用于搜索按钮、左侧当前分类高亮、推荐标签（默认松石青 #12B8A6）</span></td>
</tr>
<tr>
  <td align="center"><b>全局字号</b></td>
  <td><select name="font_size">
    <?php foreach (array('14','15','16') as $fz) { ?>
    <option value="<?php echo $fz; ?>"<?php echo anbona_admin_sel('font_size',$fz,'14'); ?>><?php echo $fz; ?> px<?php echo $fz === '14' ? '（推荐）' : ''; ?></option>
    <?php } ?>
  </select>
  <span class="anbona-tip">菜单、分类、卡片标题与描述会按此基准整体缩放</span></td>
</tr>
</table>
<input type="submit" class="button anbona-save" value="保存配色" />
</form>
