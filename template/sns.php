{* Template Name:社交链接 *}
{if isset($GLOBALS['socials'])}
{if count($GLOBALS['socials']) > 0 || $GLOBALS['terminal']['rss'] == '1'}
<div class="sns-container">
  {foreach $GLOBALS['socials'] as $social}
  <a class="sns-icon" target="_blank" rel="noopener noreferrer" href="{$social['url']}" aria-label="{$social['name']}" title="{$social['name']}">{$social['icon']}</a>
  {/foreach}
  {if count($GLOBALS['socials']) > 0 && $GLOBALS['terminal']['rss'] == '1'}
  <span class="divider">|</span>
  {/if}
  {if $GLOBALS['terminal']['rss'] == '1'}
  <a class="sns-icon" target="_blank" rel="noopener noreferrer" href="{$feedurl}" aria-label="RSS" title="RSS">{$GLOBALS['terminal']['rss_icon']}</a>
  {/if}
</div>
{/if}
{/if}
