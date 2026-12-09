{* Template Name:公共底部 *}
    </main>
  </div>

  <footer class="footer">
    <div class="footer-inner">
      <div class="footer-copyright-engine">
        <span>Powered By&nbsp;</span>{$zblogphphtml}
        <span>&nbsp;::&nbsp;</span>
        <span>Theme&nbsp;</span>
        <a target="_blank" rel="noopener noreferrer" href="https://github.com/Erzbir/halo-theme-terminal">Terminal</a>
      </div>
      <div class="footer-copyright-site">
        <div class="footer-user">
          <span>©&nbsp;</span><span>{$GLOBALS['terminal']['year']}</span><span>&nbsp;</span><span>{$name}</span>
        </div>
        {if $GLOBALS['terminal']['icp_text'] != '' || $GLOBALS['terminal']['filing_text'] != ''}
        <div class="footer-icp">
          <p>
            {if $GLOBALS['terminal']['icp_text'] != ''}
            <a target="_blank" rel="noopener noreferrer" href="{$GLOBALS['terminal']['icp_link']}">{$GLOBALS['terminal']['icp_text']}</a>
            {/if}
            {if $GLOBALS['terminal']['filing_text'] != ''}
            <a target="_blank" rel="noopener noreferrer" href="{$GLOBALS['terminal']['filing_link']}">{$GLOBALS['terminal']['filing_text']}</a>
            {/if}
          </p>
        </div>
        {/if}
      </div>
    </div>

    {if $GLOBALS['terminal']['show_widgets'] && $type != 'single'}
    <details class="zbp-widgets">
      <summary>SITE :: WIDGETS</summary>
      <div class="zbp-widgets-body">
        {template:sidebar}
      </div>
    </details>
    {/if}
  </footer>
</div>
{$footer}
</body>
</html>
