{* Template Name:单条评论 *}
<div class="comment-item" id="cmt{$comment.ID}">
  <img class="comment-avatar" src="{$comment.Author.Avatar}" alt="{$comment.Author.StaticName}" width="28" height="28" loading="lazy" />
  <div class="comment-main">
    <div class="comment-meta">
      <span class="comment-author"><a href="{$comment.Author.HomePage}" rel="nofollow noopener" target="_blank">{$comment.Author.StaticName}</a></span>
      <time class="comment-time" datetime="{$comment.Time('c')}" data-relative title="{$comment.Time()}">{$comment.Time()}</time>
    </div>
    <div class="comment-content">{$comment.Content}</div>
    <div class="comment-actions">
      <a class="comment-reply" href="#comment" onclick="zbp.comment.reply('{$comment.ID}')">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 17 4 12 9 7" /><path d="M20 18v-2a4 4 0 0 0-4-4H4" /></svg>
        <span>{$GLOBALS['terminal']['i18n']['reply']}</span>
      </a>
    </div>
    <div class="comment-children">
      <label id="AjaxComment{$comment.ID}"></label>
      {foreach $comment.Comments as $comment}
      {template:comment}
      {/foreach}
    </div>
  </div>
</div>
