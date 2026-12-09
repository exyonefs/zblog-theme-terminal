{* Template Name:列表页单条置顶文章 *}
<article class="post on-list istop-post">
  <div class="post-list-main">
    <header>
      <h2 class="post-title">
        {if $GLOBALS['terminal']['show_pin']}
        <span class="pin {$GLOBALS['terminal']['pin_pos']}">
          <svg class="icon-regular" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path fill="currentColor" d="M5 2h14a1 1 0 0 1 1 1v19.143a.5.5 0 0 1-.766.424L12 18.03l-7.234 4.536A.5.5 0 0 1 4 22.143V3a1 1 0 0 1 1-1m13 2H6v15.432l6-3.761l6 3.761z" />
          </svg>
          <svg class="icon-pixel" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path fill="currentColor" d="M18 2H6v2h12v16h-2v-2h-2v-2h-4v2H8v2H6V2H4v20h4v-2h2v-2h4v2h2v2h4V2z" />
          </svg>
        </span>
        {/if}
        <a data-pjax href="{$article.Url}">{$article.Title}</a>
      </h2>
    </header>
  </div>
</article>
