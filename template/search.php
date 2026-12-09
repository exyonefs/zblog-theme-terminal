{* Template Name:搜索页 *}
<!DOCTYPE html>
<html lang="{$lang['lang_bcp47']}">

<head>
  {template:header}
</head>

<body class="multi {$type}" data-layout-mode="{$GLOBALS['terminal']['layout_mode']}" data-table-full-width="{$GLOBALS['terminal']['table_full_width']}">
  <div class="wrapper">
    <div class="container"{if $GLOBALS['terminal']['max_width'] != ''} style="max-width:{$GLOBALS['terminal']['max_width']}"{/if}>
      <header class="header">
        {template:header-bar}
      </header>
      <main class="content">
        <article class="post">
          <header>
            <h1 class="post-title">{$title}</h1>
          </header>
        </article>

        <section class="posts">
          {foreach $articles as $article}
          {template:post-search}
          {/foreach}
        </section>

        {if count($articles) == 0}
        <p class="terminal-empty">{$GLOBALS['terminal']['i18n']['no_search_result']}</p>
        {/if}

        <div class="pagebar">{template:pagebar}</div>
      {template:footer}
