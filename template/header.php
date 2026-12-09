{* Template Name:公共头部 *}
<meta charset="utf-8" />
<meta http-equiv="X-UA-Compatible" content="ie=edge" />
<meta name="generator" content="{$zblogphp}" />
<meta name="renderer" content="webkit" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>{$name}{if $title != ''} - {$title}{/if}</title>
<link rel="stylesheet" href="{$host}zb_users/theme/{$theme}/style/terminal.css?{$themeinfo['modified']}" />
<link rel="stylesheet" href="{$host}zb_users/theme/{$theme}/assets/css/zbp.css?{$themeinfo['modified']}" />
{if $GLOBALS['terminal']['pixel_style'] == '1'}
<link rel="stylesheet" id="terminal-pixel-font" href="{$host}zb_users/theme/{$theme}/assets/css/pixel.css?{$themeinfo['modified']}" />
{/if}
{if $GLOBALS['terminal']['inline_css'] != ''}
<style id="terminal-inline-css">{$GLOBALS['terminal']['inline_css']}</style>
{/if}
<script src="{$host}zb_system/script/jquery-latest.min.js"></script>
<script src="{$host}zb_system/script/zblogphp.js"></script>
<script src="{$host}zb_system/script/c_html_js_add.php"></script>
<script>window.TerminalThemeConfig = {$GLOBALS['terminal']['js_config']};</script>
<script src="{$host}zb_users/theme/{$theme}/script/prefs.js?{$themeinfo['modified']}"></script>
<script defer src="{$host}zb_users/theme/{$theme}/script/terminal.js?{$themeinfo['modified']}"></script>
{if $GLOBALS['terminal']['pjax']}
<script defer src="{$host}zb_users/theme/{$theme}/script/pjax.js?{$themeinfo['modified']}"></script>
{/if}
{if $type == 'index' && $page == '1'}
<link rel="alternate" type="application/rss+xml" href="{$feedurl}" title="{$name}" />
{/if}
{$header}
