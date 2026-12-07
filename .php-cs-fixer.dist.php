<?php

/*
 * 本仓库的 PHP-CS-Fixer 配置。
 *
 * CI 由 wdssmq/zbp-app-lint 调用；该 Action 的规则是「仓库内存在本文件则优先使用」，
 * 所以这里放的是与本主题、以及 Z-BlogPHP 官方代码风格一致的一份配置。
 *
 * 取舍说明（为什么没有直接吃 Action 内置的 @PhpCsFixer 全套）：
 *   1) 内置全套会把全仓库的 array() 改写成 []、把单行 if 展开成多行、把 die() 改成 exit，
 *      而 Z-BlogPHP 核心代码与官方示例统一使用 array() 与紧凑单行 if，跟着改会与平台风格、
 *      插件生态脱节，也会让主题代码与 Z-Blog API 示例对照阅读变困难；
 *   2) 因此这里只保留低风险、纯卫生类的规则：缩进类型、行尾空白、文件末尾空行、
 *      注释格式、. 连接空格、多余空行、空语句、未使用的 use；不启用任何会改变代码结构的规则；
 *   3) 换行统一交给 .gitattributes（eol=lf）在 Git 层解决，不在此处强制 line_ending，
 *      避免 Windows 本地工作区因 CRLF 反复报错。
 */

$finder = (new PhpCsFixer\Finder())
    ->in(__DIR__)
    ->exclude(['.git', '.github', 'cache', 'docs', 'image', 'node_modules', 'vendor']);

return (new PhpCsFixer\Config())
    ->setRiskyAllowed(false)
    ->setRules([
        '@PSR1' => true,
        'indentation_type' => true,
        'no_trailing_whitespace' => true,
        'no_trailing_whitespace_in_comment' => true,
        'single_blank_line_at_eof' => true,
        'single_line_comment_spacing' => true,
        'single_line_comment_style' => ['comment_types' => ['hash']],
        'no_empty_statement' => true,
        'no_unused_imports' => true,
        'no_extra_blank_lines' => true,
        'concat_space' => ['spacing' => 'one'],
        'array_syntax' => ['syntax' => 'long'],
    ])
    ->setFinder($finder);
