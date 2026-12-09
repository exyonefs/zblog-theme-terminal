<?php
/**
 * Terminal-EZ for Z-BlogPHP
 * 主题可视化设置页。
 */

require '../../../zb_system/function/c_system_base.php';
require '../../../zb_system/function/c_system_admin.php';

$zbp->Load();

$action = 'root';
if (!$zbp->CheckRights($action)) {
    $zbp->ShowError(6);
    die();
}

if (!$zbp->CheckPlugin('terminal')) {
    $zbp->ShowError(48);
    die();
}

if (function_exists('InstallPlugin_terminal')) {
    InstallPlugin_terminal();
}

/**
 * 只接受白名单内的提交项。
 */
function terminal_admin_save()
{
    global $zbp;

    $textKeys = array(
        'logo', 'default_appearance', 'light_scheme', 'dark_scheme', 'font_family',
        'font_size', 'line_height', 'media_max_width', 'content_padding', 'max_width',
        'post_meta_divider', 'prefer_ttl', 'notice_title', 'notice_content', 'pin_pos',
        'toc_default_open', 'social_links', 'icp_text', 'icp_link', 'filing_text',
        'filing_link', 'custom_css'
    );
    $checkKeys = array(
        'fullscreen_layout', 'table_full_width', 'pjax_enable', 'pixel_style',
        'show_sns', 'show_tags', 'show_pin', 'post_show_tags', 'post_show_toc',
        'rss', 'show_widgets'
    );

    $config = $zbp->Config('terminal');

    foreach ($textKeys as $key) {
        if (isset($_POST[$key])) {
            $config->$key = trim((string) $_POST[$key]);
        }
    }

    foreach ($checkKeys as $key) {
        $config->$key = (isset($_POST[$key]) && (string) $_POST[$key] === '1') ? '1' : '0';
    }

    $zbp->SaveConfig('terminal');
}

$act = GetVars('act', 'GET');

if ($act === 'save') {
    CheckIsRefererValid();
    terminal_admin_save();
    $zbp->BuildTemplate();
    $zbp->SetHint('good');
    Redirect('main.php');
}

$blogtitle = 'Terminal-EZ 主题设置';

require $blogpath . 'zb_system/admin/admin_header.php';
require $blogpath . 'zb_system/admin/admin_top.php';

$defaults = function_exists('terminal_default_config') ? terminal_default_config() : array();
$config = $zbp->Config('terminal');
$v = array();

foreach ($defaults as $key => $value) {
    $current = isset($config->$key) ? $config->$key : null;
    $v[$key] = $current === null ? $value : $current;
}

$schemes = array(
    'day' => 'day（浅灰）',
    'night' => 'night（深夜）',
    'blood' => 'blood（暗红）',
    'niello' => 'niello（黑金）',
    'matrix' => 'matrix（黑客绿）',
    'ink' => 'ink（墨白）',
    'paper' => 'paper（纸白）',
    'hopbush' => 'hopbush（粉紫）',
    'pistachio' => 'pistachio（开心果）',
    'blue' => 'blue（海蓝）',
    'studio' => 'studio（淡紫）',
    'vanilla' => 'vanilla（香草）'
);

$fonts = array(
    'JetBrains Mono' => 'JetBrains Mono（推荐）',
    'Hack' => 'Hack',
    'Fira Code' => 'Fira Code',
    'system-ui' => '访客系统默认字体'
);

$appearances = array(
    'system' => '跟随系统',
    'light' => '浅色',
    'dark' => '深色'
);

$tocStates = array(
    'auto' => '自动（宽屏展开 / 窄屏收起）',
    'open' => '默认展开',
    'closed' => '默认收起'
);

$pinPositions = array(
    'left' => '标题左侧',
    'above' => '标题上方'
);

/**
 * 支持的社交平台与可填写的图标名（仅供设置页说明使用）。
 */
$socialIconDocs = array(
    'GitHub' => 'github、git',
    'Facebook' => 'facebook、fb',
    'Instagram' => 'instagram、ins、ig',
    'X（原 Twitter）' => 'x、twitter',
    'Telegram' => 'telegram、tg',
    'Discord' => 'discord',
    'LinkedIn' => 'linkedin、领英',
    'Reddit' => 'reddit',
    'Mastodon' => 'mastodon、长毛象',
    'Threads' => 'threads',
    'YouTube' => 'youtube、yt',
    'Bluesky' => 'bluesky、bsky',
    'Pixiv' => 'pixiv',
    'Gmail' => 'gmail、google',
    '微博' => 'weibo、sinaweibo、微博',
    '腾讯 QQ' => 'qq、tencentqq',
    '微信' => 'wechat、weixin、微信、公众号',
    '哔哩哔哩' => 'bilibili、b站',
    '知乎' => 'zhihu、知乎',
    '小红书' => 'xiaohongshu、xhs、小红书',
    'TikTok（含抖音）' => 'tiktok、douyin、抖音',
    '邮箱' => 'mail、email、邮箱',
    'RSS 订阅' => 'rss、feed、订阅',
    '其他网站' => 'link、链接、网站、博客'
);

/**
 * 输出下拉框选项。
 */
function terminal_admin_options($options, $current)
{
    foreach ($options as $value => $label) {
        echo '<option value="' . htmlspecialchars($value, ENT_QUOTES) . '"';
        if ((string) $current === (string) $value) {
            echo ' selected="selected"';
        }
        echo '>' . htmlspecialchars($label, ENT_QUOTES) . '</option>';
    }
}

/**
 * 输出开关。
 * Z-BlogPHP 后台的 .checkbox 由核心脚本替换为滑块，
 * 状态保存在 value 属性（1/0）中，必须使用 text 类型。
 */
function terminal_admin_checkbox($name, $current, $label)
{
    $value = (string) $current === '1' ? '1' : '0';
    echo '<input type="text" class="checkbox" id="terminal-' . htmlspecialchars($name, ENT_QUOTES) . '" name="' . htmlspecialchars($name, ENT_QUOTES) . '" value="' . $value . '" />';
    echo ' ' . htmlspecialchars($label, ENT_QUOTES);
}

function terminal_admin_text($name, $value, $placeholder, $width)
{
    echo '<input type="text" name="' . htmlspecialchars($name, ENT_QUOTES) . '" value="' . htmlspecialchars((string) $value, ENT_QUOTES) . '"';
    if ($placeholder !== '') {
        echo ' placeholder="' . htmlspecialchars($placeholder, ENT_QUOTES) . '"';
    }
    echo ' style="width:' . htmlspecialchars($width, ENT_QUOTES) . '" />';
}
?>
<div id="divMain">
  <div class="divHeader"><?php echo $blogtitle; ?></div>
  <div class="SubMenu">
    <a href="main.php" title="主题设置"><span class="m-left m-now">主题设置</span></a>
    <a href="../../../zb_system/admin/index.php?act=ThemeMng" title="主题管理"><span class="m-left">主题管理</span></a>
    <a href="https://github.com/Erzbir/halo-theme-terminal" target="_blank" rel="noopener noreferrer" title="原主题"><span class="m-left">原主题</span></a>
  </div>
  <div id="divMain2">
    <form action="<?php echo BuildSafeURL('main.php?act=save'); ?>" method="post">
      <table width="100%" class="tableBorder">
        <tr>
          <th width="12%">项目</th>
          <th>内容</th>
          <th width="42%">说明</th>
        </tr>

        <tr>
          <td>Logo 文字</td>
          <td><?php terminal_admin_text('logo', $v['logo'], '留空则使用站点标题', '70%'); ?></td>
          <td>显示在页头左上角，留空时使用 Z-BlogPHP 站点标题。</td>
        </tr>

        <tr>
          <td>默认外观</td>
          <td>
            <select name="default_appearance" style="width:260px;">
              <?php terminal_admin_options($appearances, $v['default_appearance']); ?>
            </select>
          </td>
          <td>访客首次打开站点时使用的外观，访客之后可自行切换（浏览器本地保存）。</td>
        </tr>

        <tr>
          <td>浅色配色</td>
          <td>
            <select name="light_scheme" style="width:260px;">
              <?php terminal_admin_options($schemes, $v['light_scheme']); ?>
            </select>
          </td>
          <td rowspan="2">配色方案会同时影响背景、文字、链接、边线与代码块。访客可通过页头按钮临时切换任意配色。</td>
        </tr>

        <tr>
          <td>深色配色</td>
          <td>
            <select name="dark_scheme" style="width:260px;">
              <?php terminal_admin_options($schemes, $v['dark_scheme']); ?>
            </select>
          </td>
        </tr>

        <tr>
          <td>默认字体</td>
          <td>
            <select name="font_family" style="width:260px;">
              <?php terminal_admin_options($fonts, $v['font_family']); ?>
            </select>
          </td>
          <td>主题内置 JetBrains Mono、Hack、Fira Code 三款等宽字体；选择系统字体可减少流量。</td>
        </tr>

        <tr>
          <td>字号 / 行高</td>
          <td>
            <?php terminal_admin_text('font_size', $v['font_size'], '例如 1rem、16px', '33%'); ?>
            <?php terminal_admin_text('line_height', $v['line_height'], '例如 1.75、28px', '33%'); ?>
          </td>
          <td>留空使用主题默认值（1rem / 1.75 倍）。</td>
        </tr>

        <tr>
          <td>布局</td>
          <td>
            <?php terminal_admin_checkbox('fullscreen_layout', $v['fullscreen_layout'], '全屏布局'); ?>
            <br />
            <?php terminal_admin_text('max_width', $v['max_width'], '例如 960px', '48%'); ?>
            <?php terminal_admin_text('content_padding', $v['content_padding'], '例如 2.5rem', '48%'); ?>
          </td>
          <td>全屏布局下正文不再限制最大宽度；最大宽度仅在非全屏时生效。</td>
        </tr>

        <tr>
          <td>图片最大宽度</td>
          <td><?php terminal_admin_text('media_max_width', $v['media_max_width'], '例如 60%', '70%'); ?></td>
          <td>全屏布局时限制正文图片、视频、图注的最大宽度，留空使用 60%。</td>
        </tr>

        <tr>
          <td>表格</td>
          <td><?php terminal_admin_checkbox('table_full_width', $v['table_full_width'], '表格宽度铺满正文'); ?></td>
          <td>开启后文章中的表格占满正文宽度。</td>
        </tr>

        <tr>
          <td>元信息分隔符</td>
          <td><?php terminal_admin_text('post_meta_divider', $v['post_meta_divider'], '例如 ::、|、·', '70%'); ?></td>
          <td>分隔文章时间、作者、标签等信息，留空使用默认 <code>::</code>。</td>
        </tr>

        <tr>
          <td>首页公告</td>
          <td>
            <?php terminal_admin_text('notice_title', $v['notice_title'], '公告标题', '70%'); ?>
            <br /><br />
            <textarea name="notice_content" rows="4" style="width:95%;"><?php echo htmlspecialchars((string) $v['notice_content'], ENT_QUOTES); ?></textarea>
          </td>
          <td>仅在首页第一页显示。公告内容支持 HTML，请只填写可信内容。</td>
        </tr>

        <tr>
          <td>首页列表</td>
          <td>
            <?php terminal_admin_checkbox('show_sns', $v['show_sns'], '展示社交链接'); ?><br />
            <?php terminal_admin_checkbox('show_tags', $v['show_tags'], '显示文章标签'); ?><br />
            <?php terminal_admin_checkbox('show_pin', $v['show_pin'], '置顶文章显示标记'); ?><br />
            <select name="pin_pos" style="width:200px;margin-top:6px;">
              <?php terminal_admin_options($pinPositions, $v['pin_pos']); ?>
            </select>
          </td>
          <td>社交链接来自下方「社交」设置；置顶标记位置可选标题左侧或上方。</td>
        </tr>

        <tr>
          <td>文章页</td>
          <td>
            <?php terminal_admin_checkbox('post_show_tags', $v['post_show_tags'], '显示文章标签'); ?><br />
            <?php terminal_admin_checkbox('post_show_toc', $v['post_show_toc'], '显示文章目录'); ?><br />
            <select name="toc_default_open" style="width:260px;margin-top:6px;">
              <?php terminal_admin_options($tocStates, $v['toc_default_open']); ?>
            </select>
          </td>
          <td>目录读取正文中的 h1–h4 标题并生成悬浮导航；无标题时自动隐藏。</td>
        </tr>

        <tr>
          <td>社交链接</td>
          <td>
            <textarea name="social_links" rows="5" style="width:95%;" placeholder="GitHub|https://github.com/yourname|github&#10;微博|https://weibo.com/yourname&#10;邮箱|mailto:you@example.com&#10;自定义|https://example.com|https://example.com/icon.svg"><?php echo htmlspecialchars((string) $v['social_links'], ENT_QUOTES); ?></textarea>
          </td>
          <td>每行一条，格式为「名称|链接」或「名称|链接|图标」。图标可填下方支持的图标名，也可填图片地址（http(s)://、// 或 / 开头），留空时按名称或链接自动识别；链接支持 http(s)、mailto、tel，名称为空或链接不合法时忽略该行。</td>
        </tr>

        <tr>
          <td colspan="3">
            <details>
              <summary style="cursor:pointer;">支持的社交平台与图标名（点击展开）</summary>
              <table width="100%" class="tableBorder" style="margin-top:8px;">
                <tr>
                  <th width="30%">平台</th>
                  <th>可填写的名称（不区分大小写）</th>
                </tr>
                <?php foreach ($socialIconDocs as $platform => $aliases) { ?>
                <tr>
                  <td><?php echo htmlspecialchars($platform, ENT_QUOTES); ?></td>
                  <td><?php echo htmlspecialchars($aliases, ENT_QUOTES); ?></td>
                </tr>
                <?php } ?>
              </table>
              <p style="margin:8px 0 0;">图标名填在「名称|链接|图标」的第三段，也可以直接填写图片地址。留空时按名称或链接自动识别，无法识别时显示 link 图标。</p>
            </details>
          </td>
        </tr>

        <tr>
          <td>社交图标</td>
          <td><?php terminal_admin_checkbox('rss', $v['rss'], '在社交区附带 RSS 订阅图标'); ?></td>
          <td>RSS 地址由 Z-BlogPHP 自动生成，无需填写。</td>
        </tr>

        <tr>
          <td>小工具区域</td>
          <td><?php terminal_admin_checkbox('show_widgets', $v['show_widgets'], '在页脚显示 Z-BlogPHP 小工具'); ?></td>
          <td>开启后在页面底部显示可折叠的小工具区域，内容取「模块管理」中分配到侧栏的模块。原主题为单栏布局，默认关闭。</td>
        </tr>

        <tr>
          <td>无刷新跳转</td>
          <td><?php terminal_admin_checkbox('pjax_enable', $v['pjax_enable'], '启用 PJAX'); ?></td>
          <td>点击站内链接只更新正文区域。个别插件可能不兼容，遇到异常请关闭。</td>
        </tr>

        <tr>
          <td>偏好记忆时长</td>
          <td><?php terminal_admin_text('prefer_ttl', $v['prefer_ttl'], '24', '160px'); ?> 小时</td>
          <td>访客手动切换的外观、配色、像素风格保留时长；填 0 表示永久记住。</td>
        </tr>

        <tr>
          <td>像素风格</td>
          <td><?php terminal_admin_checkbox('pixel_style', $v['pixel_style'], '默认开启像素风格'); ?></td>
          <td>开启后默认使用像素字体与像素图标；访客仍可通过页头按钮切换，切换结果会本地记住。</td>
        </tr>

        <tr>
          <td>ICP 备案</td>
          <td>
            <?php terminal_admin_text('icp_text', $v['icp_text'], '备案号', '48%'); ?>
            <?php terminal_admin_text('icp_link', $v['icp_link'], 'https://beian.miit.gov.cn/', '48%'); ?>
          </td>
          <td>显示在页脚，备案号留空则不显示。建议保留默认工信部链接。</td>
        </tr>

        <tr>
          <td>公安备案</td>
          <td>
            <?php terminal_admin_text('filing_text', $v['filing_text'], '公安备案号', '48%'); ?>
            <?php terminal_admin_text('filing_link', $v['filing_link'], 'https://www.beian.gov.cn/', '48%'); ?>
          </td>
          <td>显示在页脚，留空则不显示。</td>
        </tr>

        <tr>
          <td>自定义 CSS</td>
          <td>
            <textarea name="custom_css" rows="8" style="width:95%;font-family:monospace;" placeholder=".post-title { letter-spacing: 0; }"><?php echo htmlspecialchars((string) $v['custom_css'], ENT_QUOTES); ?></textarea>
          </td>
          <td>会在主题默认样式之后加载，可覆盖内置规则；仅建议熟悉 CSS 时使用。</td>
        </tr>

        <tr>
          <td><input type="submit" value="保存设置" /></td>
          <td colspan="2">保存后会重建模板缓存。</td>
        </tr>
      </table>
    </form>

    <table width="100%" class="tableBorder" style="margin-top:20px;">
      <tr>
        <th width="12%">说明</th>
        <th>迁移自 Halo 主题 Terminal-EZ 的对应关系</th>
      </tr>
      <tr>
        <td>页面</td>
        <td>首页 / 列表、文章、独立页面、搜索、404、评论、分页、导航均已提供模板；分类、标签、日期归档复用列表模板。</td>
      </tr>
      <tr>
        <td>配图</td>
        <td>自动抓取文章正文中的第一张图片作为列表配图，无需填写额外字段；正文没有图片时不显示配图。</td>
      </tr>
      <tr>
        <td>未迁移</td>
        <td>Halo 的独立归档页（按年份折叠）、分类/标签汇总页、友链、朋友圈、作品集依赖 Halo 专有路由或插件，Z-BlogPHP 下请使用独立页面、链接管理或对应插件实现。</td>
      </tr>
      <tr>
        <td>外观</td>
        <td>浅色 / 深色 / 跟随系统、12 套配色、像素字体与像素图标均由浏览器本地保存，不写入数据库。</td>
      </tr>
    </table>
  </div>
</div>
<?php
require $blogpath . 'zb_system/admin/admin_footer.php';
RunTime();
?>
