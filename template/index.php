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
        {php}
        $terminalListTitle = isset($title) ? (string) $title : '';
        if ($terminalListTitle !== '') {
            // 去掉核心拼接的「第 N 页 / Page N」，页码交给底部分页条表达。
            $terminalListTitle = preg_replace('/\s*(?:第\s*\d+\s*[页頁]|Page\s*\d+)\s*$/iu', '', $terminalListTitle);
            $terminalListTitle = trim($terminalListTitle);
            $terminalListTitle = $terminalListTitle === '' ? '' : htmlspecialchars($terminalListTitle, ENT_QUOTES, 'UTF-8');
        }
        {/php}
        {if $type == 'index'}
        {if $page == '1'}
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
        {/if}
        {else}
        {if $terminalListTitle != ''}
        <article class="post">
          <header>
            <h1 class="post-title">{$terminalListTitle}</h1>
          </header>
        </article>
        {/if}
        {/if}

        <section class="posts">
          {foreach $articles as $article}
          {if $article.IsTop}
          {template:post-istop}
          {else}
          {template:post-multi}
          {/if}
          {/foreach}
        </section>

        {if count($articles) == 0}
        <p class="terminal-empty">{$GLOBALS['terminal']['i18n']['no_result']}</p>
        {/if}

        <div class="pagebar">{template:pagebar}</div>
      {template:footer}
