{* Template Name:文章页文章内容 *}
<article class="post">
  <header>
    <h1 class="post-title">{$article.Title}</h1>
    <div class="post-meta">
      <time class="post-time">{$article.Time()}</time>
      <span class="post-author">{$article.Author.StaticName}</span>
      <span class="post-category"><a data-pjax href="{$article.Category.Url}">{$article.Category.Name}</a></span>
      <span class="post-views">{$GLOBALS['terminal']['i18n']['view']}: {$article.ViewNums}</span>
      {if $GLOBALS['terminal']['post_show_tags'] && count($article.Tags) > 0}
      <span class="post-tags">
        {foreach $article.Tags as $tag}
        <span class="post-tag"><a data-pjax href="{$tag.Url}" title="{$tag.Name}">#{$tag.Name}</a></span>
        {/foreach}
      </span>
      {/if}
    </div>
  </header>

  <section class="post-content">
    <div id="content" class="post-body">{$article.Content}</div>
  </section>
</article>

{if $GLOBALS['terminal']['post_show_toc']}
<nav id="toc" class="toc" data-default-open="{$GLOBALS['terminal']['toc_open']}">
  <button id="toc-toggle" class="toc-toggle" type="button" aria-label="目录"></button>
  <div id="toc-content" class="toc-content"></div>
</nav>
{/if}

{if !$article.IsLock}
{template:comments}
{/if}
