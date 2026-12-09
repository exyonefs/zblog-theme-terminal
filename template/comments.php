{* Template Name:评论列表与表单 *}
{if $socialcomment}
<section class="comment">
  <h2 class="comment-title">{$GLOBALS['terminal']['i18n']['comment_list']}</h2>
  {$socialcomment}
</section>
{else}
<section class="comment">
  <h2 class="comment-title">{$GLOBALS['terminal']['i18n']['comment_list']}{if $article.CommNums > 0}<span class="comment-count">// {$article.CommNums}</span>{/if}</h2>

  <label id="AjaxCommentBegin"></label>
  {foreach $comments as $key => $comment}
  {template:comment}
  {/foreach}

  <div class="pagebar commentpagebar">{template:pagebar}</div>

  <label id="AjaxCommentEnd"></label>

  {template:commentpost}
</section>
{/if}
