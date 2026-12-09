{* Template Name:搜索弹层 *}
<div class="terminal-search" id="terminal-search" hidden>
  <div class="search-backdrop" data-search-close></div>
  <form class="search-dialog" role="search" method="post" action="{$host}zb_system/cmd.php?act=search">
    <label class="search-label" for="terminal-search-input">SEARCH</label>
    <div class="search-field">
      <span class="search-prompt">&gt;</span>
      <input id="terminal-search-input" type="text" name="q" autocomplete="off" required="required" />
    </div>
    <div class="search-actions">
      <button type="submit">ENTER</button>
      <button type="button" data-search-close>ESC</button>
    </div>
  </form>
</div>
