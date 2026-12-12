{* Template Name:评论列表与表单 *}
{if $socialcomment}
<section class="comment">
  <h2 class="comment-heading">{$GLOBALS['terminal']['i18n']['comments']}</h2>
  {$socialcomment}
</section>
{else}
<section class="comment">
  <h2 class="comment-heading">{$GLOBALS['terminal']['i18n']['comments']}</h2>

  {template:commentpost}

  {if $article.CommNums > 0}
  <p class="comment-count">{$article.CommNums} {$GLOBALS['terminal']['i18n']['comment_count']}</p>
  {/if}

  <div class="comment-list">
    <label id="AjaxCommentBegin"></label>
    {foreach $comments as $key => $comment}
    {template:comment}
    {/foreach}
    <label id="AjaxCommentEnd"></label>
  </div>

  <div class="pagebar commentpagebar">{template:pagebar}</div>
</section>
{/if}
