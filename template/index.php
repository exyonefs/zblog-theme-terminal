{* Template Name:首页及列表页 *}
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
        {if $type == 'index' && $page == '1'}
        {if $GLOBALS['terminal']['notice_title'] != ''}
        <section class="index-content framed">
          <h1 class="typed-text">{$GLOBALS['terminal']['notice_title']}</h1>
          <div>{$GLOBALS['terminal']['notice_content']}</div>
        </section>
        {/if}
        {if $GLOBALS['terminal']['show_sns']}
        <section id="sns">
          {template:sns}
        </section>
        {/if}
        {else}
        <article class="post">
          <header>
            <h1 class="post-title">{$title}</h1>
          </header>
        </article>
        {/if}

        <section class="posts">
          {foreach $articles as $article}
          {if $article.TopType}
          {template:post-istop}
          {else}
          {template:post-multi}
          {/if}
          {/foreach}
        </section>

        {if count($articles) == 0}
        <p class="terminal-empty">没有找到内容。</p>
        {/if}

        <div class="pagebar">{template:pagebar}</div>
      {template:footer}
