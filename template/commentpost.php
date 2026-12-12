{* Template Name:评论发布框 *}
<div class="comment-form" id="divCommentPost">
  <span id="comment"></span>
  <form id="frmSumbit" target="_self" method="post" action="{$article.CommentPostUrl}">
    <input type="hidden" name="inpId" id="inpId" value="{$article.ID}" />
    <input type="hidden" name="inpRevID" id="inpRevID" value="0" />
    {if $user.ID > 0}
    <input type="hidden" name="inpName" id="inpName" value="{$user.StaticName}" />
    <input type="hidden" name="inpEmail" id="inpEmail" value="{$user.Email}" />
    <input type="hidden" name="inpHomePage" id="inpHomePage" value="{$user.HomePage}" />
    {/if}

    <div class="comment-editor">
      <textarea name="txaArticle" id="txaArticle" class="text" cols="50" rows="4" tabindex="5" placeholder="{$GLOBALS['terminal']['i18n']['write_comment']}"></textarea>
    </div>

    {if $user.ID == 0}
    <div class="comment-fields">
      <input type="text" name="inpName" id="inpName" class="text" value="{$user.StaticName}" tabindex="1" placeholder="{$GLOBALS['terminal']['i18n']['nickname']}(*)" autocomplete="nickname" />
      <input type="text" name="inpEmail" id="inpEmail" class="text" value="{$user.Email}" tabindex="2" placeholder="{$GLOBALS['terminal']['i18n']['email']}" autocomplete="email" />
      <input type="text" name="inpHomePage" id="inpHomePage" class="text" value="{$user.HomePage}" tabindex="3" placeholder="{$GLOBALS['terminal']['i18n']['website']}" autocomplete="url" />
    </div>
    {/if}

    <div class="comment-submit">
      {if $option['ZC_COMMENT_VERIFY_ENABLE'] && !$zbp.CheckRights('NoValidCode')}
      <img class="comment-captcha" style="width:{$option['ZC_VERIFYCODE_WIDTH']}px;height:{$option['ZC_VERIFYCODE_HEIGHT']}px;" src="{$article.ValidCodeUrl}" alt="" title="" onclick="javascript:this.src='{$article.ValidCodeUrl}&amp;tm='+Math.random();" />
      <input type="text" name="inpVerify" id="inpVerify" class="text" value="" tabindex="4" placeholder="{$GLOBALS['terminal']['i18n']['verification_code']}" autocomplete="off" />
      {/if}
      <a rel="nofollow" id="cancel-reply" href="#divCommentPost" style="display:none;">{$GLOBALS['terminal']['i18n']['cancel_reply']}</a>
      <button name="sumbit" type="submit" tabindex="6" value="{$GLOBALS['terminal']['i18n']['submit']}" onclick="return zbp.comment.post()" class="button">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 2 11 13" /><path d="m22 2-7 20-4-9-9-4Z" /></svg>
        <span>{$GLOBALS['terminal']['i18n']['submit']}</span>
      </button>
    </div>
  </form>
</div>
