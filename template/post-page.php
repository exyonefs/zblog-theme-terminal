{* Template Name:独立页面内容 *}
<article class="post page">
  <header>
    <h1 class="post-title">{$article.Title}</h1>
  </header>

  <section class="post-content">
    <div id="content" class="post-body">{$article.Content}</div>
  </section>
</article>

{if !$article.IsLock}
{template:comments}
{/if}
