{* Template Name:404 错误页 *}
<!DOCTYPE html>
<html lang="{$lang['lang_bcp47']}">

<head>
  {template:header}
</head>

<body class="single 404" data-layout-mode="{$GLOBALS['terminal']['layout_mode']}" data-table-full-width="{$GLOBALS['terminal']['table_full_width']}">
  <div class="wrapper">
    <div class="container"{if $GLOBALS['terminal']['max_width'] != ''} style="max-width:{$GLOBALS['terminal']['max_width']}"{/if}>
      <header class="header">
        {template:header-bar}
      </header>
      <main class="content">
        <article class="post">
          <header>
            <h1 class="post-title">404 NOT FOUND</h1>
          </header>
          <section class="post-content">
            <div id="content" class="post-body">
              <pre><code>&gt; request
&lt; 404 NOT FOUND</code></pre>
              <p>请求的页面不存在，可能已被移动或删除。</p>
              <p>
                <a class="button inline" href="{$host}">返回首页</a>
                <button class="button inline" type="button" data-search-open>站内搜索</button>
              </p>
            </div>
          </section>
        </article>
      {template:footer}
