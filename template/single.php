{* Template Name:文章页与独立页面 *}
<!DOCTYPE html>
<html lang="{$lang['lang_bcp47']}">

<head>
  {template:header}
</head>

<body class="single {$type}" data-layout-mode="{$GLOBALS['terminal']['layout_mode']}" data-table-full-width="{$GLOBALS['terminal']['table_full_width']}">
  <div class="wrapper">
    <div class="container"{if $GLOBALS['terminal']['max_width'] != ''} style="max-width:{$GLOBALS['terminal']['max_width']}"{/if}>
      <header class="header">
        {template:header-bar}
      </header>
      <main class="content">
        {if $article.Type == ZC_POST_TYPE_ARTICLE}
        {template:post-single}
        {else}
        {template:post-page}
        {/if}
      {template:footer}
