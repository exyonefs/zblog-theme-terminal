{* Template Name:单条评论 *}
<ul class="msg" id="cmt{$comment.ID}">
  <li class="msgname">
    <img class="avatar" src="{$comment.Author.Avatar}" alt="{$comment.Author.StaticName}" width="32" height="32" loading="lazy" />
    <span class="commentname"><a href="{$comment.Author.HomePage}" rel="nofollow noopener" target="_blank">{$comment.Author.StaticName}</a></span>
    <small>
      <span>{$comment.Time()}</span>
      <span class="revertcomment"><a href="#comment" onclick="zbp.comment.reply('{$comment.ID}')">{$GLOBALS['terminal']['i18n']['reply']}</a></span>
    </small>
  </li>
  <li class="msgarticle">{$comment.Content}
  {foreach $comment.Comments as $comment}
  {template:comment}
  {/foreach}
  </li>
</ul>
