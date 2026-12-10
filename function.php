<?php
/*
 * 安博纳导航Nav主题 v1.8.6 —— 函数统一加载入口
 * 职责：按依赖顺序加载所有业务函数模块与数据层库文件。
 * include.php（前台入口）、submit-form.php（独立投稿页）均通过本文件加载函数；
 * 本文件不含插件注册与钩子回调，那些留在 include.php。
 * 加载顺序：纯数据/底层库 -> config -> category -> post -> display -> submit（被依赖者先加载）。
 */

$_abn_root = dirname(__FILE__);

/* 1) 底层库：图标数据、favicon 网络层、投稿数据层（无主题内函数依赖） */
require_once $_abn_root . '/icon-lib.php';
require_once $_abn_root . '/favicon-lib.php';
require_once $_abn_root . '/submit-lib.php';

/* 2) 配置与工具（是其它模块的基础） */
require_once $_abn_root . '/functions/config.php';

/* 3) 分类与图标（依赖 config + icon-lib） */
require_once $_abn_root . '/functions/category.php';

/* 4) 文章字段渲染（依赖 config） */
require_once $_abn_root . '/functions/post.php';

/* 5) 前台显示（依赖 config + category + favicon-lib） */
require_once $_abn_root . '/functions/display.php';

/* 6) 投稿辅助（依赖 config + favicon-lib） */
require_once $_abn_root . '/functions/submit.php';

unset($_abn_root);
