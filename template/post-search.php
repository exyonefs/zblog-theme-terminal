{* Template Name:搜索结果条目 *}
<article class="post on-list{if $article.TerminalCover != ''} on-list--with-cover{/if}">
  <div class="post-list-main">
    <header>
      <h2 class="post-title">
        <a data-pjax href="{$article.Url}">{$article.Title}</a>
      </h2>
      <div class="post-meta">
        <time class="post-date">{$article.Time()}</time>
        <span class="post-author">{$article.Author.StaticName}</span>
        {if $GLOBALS['terminal']['show_tags'] && count($article.Tags) > 0}
        <span class="post-tags">
          {foreach $article.Tags as $tag}
          <span class="post-tag"><a data-pjax href="{$tag.Url}" title="{$tag.Name}">#{$tag.Name}</a></span>
          {/foreach}
        </span>
        {/if}
      </div>
    </header>
    {if $article.TerminalExcerpt != ''}
    <div class="post-excerpt">
      <span>{$article.TerminalExcerpt}</span>
    </div>
    {/if}
    <div>
      <a data-pjax class="read-more button inline" href="{$article.Url}">READ MORE &gt;</a>
    </div>
  </div>
  {if $article.TerminalCover != ''}
  <a data-pjax class="post-list-cover" href="{$article.Url}" aria-label="{$article.TerminalCoverAlt}">
    <img src="{$article.TerminalCover}" alt="{$article.TerminalCoverAlt}" loading="lazy" />
  </a>
  {/if}
</article>
