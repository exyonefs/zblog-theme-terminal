<?php
/**
 * Terminal-EZ for Z-BlogPHP
 * 主题注册、默认配置与模板变量注入。
 */

RegisterPlugin('terminal', 'ActivePlugin_terminal');

if (!defined('TERMINAL_THEME_VERSION')) {
    define('TERMINAL_THEME_VERSION', '1.0.0');
}

/**
 * 主题默认配置。
 * 所有值以字符串保存，与 Z-BlogPHP 配置存储方式保持一致。
 */
function terminal_default_config()
{
    return array(
        'terminal_version' => TERMINAL_THEME_VERSION,
        'logo' => '',
        'default_appearance' => 'system',
        'light_scheme' => 'day',
        'dark_scheme' => 'night',
        'font_family' => 'JetBrains Mono',
        'font_size' => '',
        'line_height' => '',
        'media_max_width' => '',
        'content_padding' => '',
        'fullscreen_layout' => '0',
        'max_width' => '',
        'table_full_width' => '0',
        'post_meta_divider' => '::',
        'pjax_enable' => '0',
        'prefer_ttl' => '24',
        'pixel_style' => '0',
        'notice_title' => 'Hello Terminal!',
        'notice_content' => '一款 Terminal 风格的 Z-BlogPHP 主题。',
        'show_sns' => '1',
        'show_tags' => '1',
        'show_pin' => '1',
        'pin_pos' => 'left',
        'post_show_tags' => '1',
        'post_show_toc' => '1',
        'toc_default_open' => 'auto',
        'rss' => '0',
        'social_links' => '',
        'show_widgets' => '0',
        'icp_text' => '',
        'icp_link' => 'https://beian.miit.gov.cn/',
        'filing_text' => '',
        'filing_link' => 'https://www.beian.gov.cn/',
        'custom_css' => ''
    );
}

/**
 * 首次启用时写入默认配置；后续只在缺失键时补齐。
 */
function InstallPlugin_terminal()
{
    global $zbp;

    $config = $zbp->Config('terminal');
    $defaults = terminal_default_config();
    $changed = false;

    foreach ($defaults as $key => $value) {
        if ($key === 'terminal_version') {
            continue;
        }

        if (!isset($config->$key)) {
            $config->$key = $value;
            $changed = true;
        }
    }

    if ((string) $config->terminal_version !== TERMINAL_THEME_VERSION) {
        $config->terminal_version = TERMINAL_THEME_VERSION;
        $changed = true;
    }

    if ($changed) {
        $zbp->SaveConfig('terminal');
    }
}

function ActivePlugin_terminal()
{
    InstallPlugin_terminal();
    terminal_load_language();

    $view = terminal_build_view();
    $GLOBALS['terminal'] = $view;
    $GLOBALS['socials'] = $view['social'];

    Add_Filter_Plugin('Filter_Plugin_ViewSearch_Begin', 'terminal_ViewSearch_Begin');
    Add_Filter_Plugin('Filter_Plugin_ViewList_Template', 'terminal_prepare_articles');
    Add_Filter_Plugin('Filter_Plugin_ViewSearch_Template', 'terminal_prepare_articles');
    Add_Filter_Plugin('Filter_Plugin_Admin_ThemeMng_SubMenu', 'terminal_admin_submenu');
}

/**
 * 在「主题管理」子菜单中添加入口，便于进入可视化设置页。
 */
function terminal_admin_submenu()
{
    global $zbp;

    $url = $zbp->host . 'zb_users/theme/' . terminal_theme_name() . '/main.php';

    echo '<a href="' . htmlspecialchars($url, ENT_QUOTES) . '"><span class="m-left">Terminal 主题设置</span></a>';
}

/**
 * 主题语言包：zb_users/theme/<id>/language/<语言>.php，由核心按当前语言挑选。
 */
function terminal_load_language()
{
    global $zbp;

    $themeId = terminal_theme_name();
    $languageDir = $zbp->usersdir . 'theme/' . $themeId . '/language/';

    if (!is_dir($languageDir) || !method_exists($zbp, 'LoadLanguage')) {
        return;
    }

    try {
        $zbp->LoadLanguage('theme', $themeId);
    } catch (Exception $e) {
        // 语言文件缺失时退回默认文案，不影响页面输出。
    }
}

/**
 * 主题文案默认值（简体中文），作为语言包缺失时的兜底。
 */
function terminal_default_lang()
{
    return array(
        'theme_name' => 'Terminal-EZ',
        'view' => '浏览',
        'comment_post_on' => '发布于',
        'reply' => '回复',
        'comments' => '评论',
        'comment_count' => '条评论',
        'write_comment' => '写下你的评论…',
        'nickname' => '昵称',
        'email' => '邮箱',
        'website' => '网站',
        'verification_code' => '验证码…',
        'submit' => '提交',
        'add_reply' => '发表评论',
        'cancel_reply' => '取消回复',
        'reply_notice' => '欢迎参与讨论，请在此发表你的看法。',
        'prev_page' => '上一页',
        'next_page' => '下一页',
        'first_page' => '首页',
        'last_page' => '尾页',
        'pagination' => '分页',
        'no_result' => '没有找到内容。',
        'no_search_result' => '没有找到匹配的内容。'
    );
}

/**
 * 搜索页使用列表模式，保证 search.php 的 {$articles} 可用。
 */
function terminal_ViewSearch_Begin()
{
    global $zbp;
    $zbp->option['ZC_SEARCH_TYPE'] = 'list';
}

/**
 * 当前主题目录名。
 */
function terminal_theme_name()
{
    global $zbp;

    if (isset($zbp->theme) && $zbp->theme !== '') {
        return $zbp->theme;
    }

    if (isset($zbp->option['ZC_BLOG_THEME']) && $zbp->option['ZC_BLOG_THEME'] !== '') {
        return $zbp->option['ZC_BLOG_THEME'];
    }

    return 'terminal';
}

/**
 * 清理要写入 CSS 的数值，避免破坏样式表。
 */
function terminal_css_value($value)
{
    $value = (string) $value;
    $value = preg_replace('/[^0-9a-zA-Z#%.,()\s\-\/\+\*]/', '', $value);

    return trim($value);
}

/**
 * 清理要写入 CSS 字符串的文本（允许中文与常见符号）。
 */
function terminal_css_text($value)
{
    $value = (string) $value;
    $value = str_replace(array('"', "'", '\\', '{', '}', '<', '>', ';', "\r", "\n"), '', $value);

    return trim($value);
}

/**
 * 站点标题，作为 Logo 文字的兜底。
 */
function terminal_site_name()
{
    global $zbp;

    if (isset($zbp->option['ZC_BLOG_TITLE']) && $zbp->option['ZC_BLOG_TITLE'] !== '') {
        return $zbp->option['ZC_BLOG_TITLE'];
    }

    if (isset($zbp->name)) {
        return $zbp->name;
    }

    return 'Terminal';
}

/**
 * 社交链接解析：每行“名称|链接|图标”，图标可省略，支持 http(s)、mailto、tel。
 */
function terminal_parse_social($text)
{
    $items = array();
    $lines = preg_split('/\r\n|\r|\n/', (string) $text);

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }

        $parts = explode('|', $line, 3);
        if (count($parts) < 2) {
            continue;
        }

        $name = trim($parts[0]);
        $url = trim($parts[1]);
        $icon = isset($parts[2]) ? trim($parts[2]) : '';

        if ($name === '' || $url === '') {
            continue;
        }

        if (!preg_match('/^(https?:\/\/|mailto:|tel:)/i', $url)) {
            continue;
        }

        $items[] = array(
            'name' => htmlspecialchars($name, ENT_QUOTES),
            'url' => htmlspecialchars($url, ENT_QUOTES),
            'icon' => terminal_social_icon($name, $url, $icon)
        );
    }

    return $items;
}

/**
 * 社交图标名与 assets/icons 下文件的对应关系。
 * 键为可输入的名称或别名（小写），值为文件名（不含扩展名）。
 */
function terminal_social_icon_files()
{
    return array(
        'github' => 'github', 'git' => 'github',
        'facebook' => 'facebook', 'fb' => 'facebook',
        'instagram' => 'instagram', 'ins' => 'instagram', 'ig' => 'instagram',
        'qq' => 'tencentqq', 'tencentqq' => 'tencentqq', '腾讯qq' => 'tencentqq',
        'weibo' => 'sinaweibo', 'sinaweibo' => 'sinaweibo', '微博' => 'sinaweibo',
        'bluesky' => 'bluesky', 'bsky' => 'bluesky', '蓝sky' => 'bluesky',
        'x' => 'x', 'twitter' => 'x', '推特' => 'x',
        'telegram' => 'telegram', 'tg' => 'telegram', '电报' => 'telegram',
        'wechat' => 'wechat', 'weixin' => 'wechat', '微信' => 'wechat', '公众号' => 'wechat',
        'bilibili' => 'bilibili', '哔哩哔哩' => 'bilibili', 'b站' => 'bilibili',
        'zhihu' => 'zhihu', '知乎' => 'zhihu',
        'youtube' => 'youtube', 'yt' => 'youtube', '油管' => 'youtube',
        'discord' => 'discord',
        'linkedin' => 'linkedin', '领英' => 'linkedin',
        'reddit' => 'reddit',
        'mastodon' => 'mastodon', '长毛象' => 'mastodon',
        'tiktok' => 'tiktok', 'douyin' => 'tiktok', '抖音' => 'tiktok',
        'xiaohongshu' => 'xiaohongshu', 'xhs' => 'xiaohongshu', '小红书' => 'xiaohongshu', 'rednote' => 'xiaohongshu',
        'threads' => 'threads',
        'pixiv' => 'pixiv',
        'gmail' => 'gmail', 'google' => 'gmail',
        'mail' => 'mail', 'email' => 'mail', '邮箱' => 'mail', '邮件' => 'mail',
        'rss' => 'rss', 'feed' => 'rss', '订阅' => 'rss',
        'link' => 'link', '链接' => 'link', '网站' => 'link', '博客' => 'link'
    );
}

/**
 * 社交图标：支持自定义图标地址、图标名与按名称/链接自动识别。
 *
 * 图标字段可为图片地址（http(s)://、// 或 / 开头），
 * 也可为内置图标名（见 terminal_social_icon_files()），
 * 留空则按名称与链接自动识别，无法识别时使用 link。
 */
function terminal_social_icon($name, $url, $custom = '')
{
    $custom = trim((string) $custom);

    if ($custom !== '') {
        if (preg_match('#^(?:https?:)?//#i', $custom) || substr($custom, 0, 1) === '/') {
            return '<img src="' . htmlspecialchars($custom, ENT_QUOTES) . '" alt="" style="width:1.2em;height:1.2em;object-fit:contain" />';
        }

        $file = terminal_social_icon_match($custom);
        if ($file !== '') {
            return terminal_social_svg($file);
        }
    }

    $file = terminal_social_icon_match($name);
    if ($file === '') {
        $file = terminal_social_icon_url($url);
    }

    return terminal_social_svg($file === '' ? 'link' : $file);
}

/**
 * 按名称匹配图标文件，支持完整名称与包含别名（如「我的微博」）。
 */
function terminal_social_icon_match($text)
{
    $text = strtolower(trim((string) $text));

    if ($text === '') {
        return '';
    }

    $files = terminal_social_icon_files();

    if (isset($files[$text])) {
        return $files[$text];
    }

    foreach ($files as $alias => $file) {
        // 单字符别名（如 x）只在完整匹配时生效。
        if (strlen($alias) < 2) {
            continue;
        }

        if (strpos($text, $alias) !== false) {
            return $file;
        }
    }

    return '';
}

/**
 * 按链接域名识别图标文件。
 */
function terminal_social_icon_url($url)
{
    $url = strtolower(trim((string) $url));

    if ($url === '') {
        return '';
    }

    if (strpos($url, 'mailto:') === 0) {
        return 'mail';
    }

    if (strpos($url, 'rss') !== false || strpos($url, 'feed') !== false) {
        return 'rss';
    }

    $domains = array(
        'mail.google.com' => 'gmail',
        'weixin.qq.com' => 'wechat',
        'github.com' => 'github',
        'facebook.com' => 'facebook',
        'fb.com' => 'facebook',
        'instagram.com' => 'instagram',
        'qq.com' => 'tencentqq',
        'weibo.com' => 'sinaweibo',
        'weibo.cn' => 'sinaweibo',
        'bsky.app' => 'bluesky',
        'x.com' => 'x',
        'twitter.com' => 'x',
        't.me' => 'telegram',
        'telegram.org' => 'telegram',
        'bilibili.com' => 'bilibili',
        'b23.tv' => 'bilibili',
        'zhihu.com' => 'zhihu',
        'youtube.com' => 'youtube',
        'youtu.be' => 'youtube',
        'discord.gg' => 'discord',
        'discord.com' => 'discord',
        'linkedin.com' => 'linkedin',
        'reddit.com' => 'reddit',
        'mastodon' => 'mastodon',
        'tiktok.com' => 'tiktok',
        'douyin.com' => 'tiktok',
        'xiaohongshu.com' => 'xiaohongshu',
        'xhslink.com' => 'xiaohongshu',
        'threads.net' => 'threads',
        'pixiv.net' => 'pixiv',
        'gmail.com' => 'gmail'
    );

    foreach ($domains as $domain => $file) {
        if (strpos($url, $domain) !== false) {
            return $file;
        }
    }

    return '';
}

/**
 * 读取 assets/icons 下的 SVG 并内联输出，使图标继承文字颜色。
 * 文件名只允许字母、数字、下划线与连字符，避免路径穿越。
 */
function terminal_social_svg($file)
{
    static $cache = array();

    $file = strtolower(preg_replace('/[^a-z0-9_-]/i', '', (string) $file));

    if ($file === '') {
        $file = 'link';
    }

    if (isset($cache[$file])) {
        return $cache[$file];
    }

    $svg = '';

    foreach (array($file, 'link') as $name) {
        $path = __DIR__ . '/assets/icons/' . $name . '.svg';

        if (!is_readable($path)) {
            continue;
        }

        $svg = trim((string) file_get_contents($path));
        $svg = preg_replace('/<\?xml.*?\?>/s', '', $svg);
        $svg = preg_replace('#<title>.*?</title>#s', '', $svg);
        $svg = preg_replace('/\srole="img"/', '', $svg);
        $svg = trim((string) $svg);

        if ($svg !== '') {
            break;
        }
    }

    $cache[$file] = $svg;

    return $svg;
}

/**
 * 组装模板可直接使用的变量。
 */
function terminal_build_view()
{
    global $zbp;

    $config = $zbp->Config('terminal');
    $data = array();

    foreach (terminal_default_config() as $key => $default) {
        $value = isset($config->$key) ? $config->$key : null;
        $data[$key] = $value === null ? $default : $value;
    }

    $data['logo_text'] = $data['logo'] === '' ? terminal_site_name() : $data['logo'];
    $data['logo_text'] = htmlspecialchars($data['logo_text'], ENT_QUOTES);

    $data['notice_title'] = htmlspecialchars($data['notice_title'], ENT_QUOTES);
    $data['icp_text'] = htmlspecialchars($data['icp_text'], ENT_QUOTES);
    $data['filing_text'] = htmlspecialchars($data['filing_text'], ENT_QUOTES);
    $data['icp_link'] = htmlspecialchars($data['icp_link'], ENT_QUOTES);
    $data['filing_link'] = htmlspecialchars($data['filing_link'], ENT_QUOTES);
    $data['max_width'] = htmlspecialchars($data['max_width'], ENT_QUOTES);

    $data['layout_mode'] = $data['fullscreen_layout'] === '1' ? 'fullscreen' : 'normal';
    $data['table_full_width'] = $data['table_full_width'] === '1' ? 'true' : 'false';
    $data['show_sns'] = $data['show_sns'] === '1';
    $data['show_tags'] = $data['show_tags'] === '1';
    $data['show_pin'] = $data['show_pin'] === '1';
    $data['post_show_tags'] = $data['post_show_tags'] === '1';
    $data['post_show_toc'] = $data['post_show_toc'] === '1';
    $data['show_widgets'] = $data['show_widgets'] === '1';
    $data['pjax'] = $data['pjax_enable'] === '1';
    $data['social'] = terminal_parse_social($data['social_links']);
    $data['rss_icon'] = terminal_social_svg('rss');

    $css = array();

    if ($data['font_size'] !== '') {
        $css[] = '--size-theme-font:' . terminal_css_value($data['font_size']);
    }
    if ($data['line_height'] !== '') {
        $css[] = '--height-theme-line:' . terminal_css_value($data['line_height']);
    }
    if ($data['media_max_width'] !== '') {
        $css[] = '--width-theme-media-max:' . terminal_css_value($data['media_max_width']);
    }
    if ($data['content_padding'] !== '') {
        $padding = terminal_css_value($data['content_padding']);
        $css[] = '--spacing-theme-container-padding:' . $padding;
        $css[] = '--spacing-theme-container-padding-mobile:' . $padding;
    }
    if ($data['post_meta_divider'] !== '') {
        $css[] = '--content-theme-post-meta-divider:"' . terminal_css_text($data['post_meta_divider']) . '"';
    }

    $fonts = array(
        'system-ui' => 'system-ui',
        'JetBrains Mono' => '"JetBrains Mono"',
        'Hack' => '"Hack"',
        'Fira Code' => '"Fira Code"'
    );
    if (isset($fonts[$data['font_family']])) {
        $css[] = '--family-theme-font:' . $fonts[$data['font_family']];
    }

    $data['inline_css'] = $css ? ':root{' . implode(';', $css) . '}' : '';
    $data['year'] = date('Y');

    if ($data['toc_default_open'] === 'auto') {
        $data['toc_open'] = $data['fullscreen_layout'] === '1' ? 'false' : 'true';
    } else {
        $data['toc_open'] = $data['toc_default_open'] === 'open' ? 'true' : 'false';
    }

    $themeUrl = $zbp->host . 'zb_users/theme/' . terminal_theme_name() . '/';
    $data['theme_url'] = htmlspecialchars($themeUrl, ENT_QUOTES);

    $data['js_config'] = json_encode(array(
        'darkTheme' => $data['dark_scheme'],
        'lightTheme' => $data['light_scheme'],
        'defaultAppearance' => $data['default_appearance'],
        'preferTTL' => (int) $data['prefer_ttl'],
        'pixelStyle' => (string) $data['pixel_style'] === '1',
        'pixelCssHref' => $themeUrl . 'assets/css/pixel.css',
        'customCss' => $data['custom_css'],
        'messages' => array(
            'currentColorScheme' => '当前配色',
            'currentAppearance' => '当前外观',
            'appearanceLight' => '浅色',
            'appearanceDark' => '深色',
            'appearanceSystem' => '跟随系统',
            'showToc' => '展开目录',
            'hideToc' => '收起目录',
            'networkError' => '网络异常，请稍后重试。'
        )
    ));

    // 转义 < > &，避免自定义 CSS 中的标签提前结束内联脚本。
    if ($data['js_config'] === false) {
        $data['js_config'] = '{}';
    } else {
        $data['js_config'] = str_replace(
            array('<', '>', '&'),
            array('\u003C', '\u003E', '\u0026'),
            $data['js_config']
        );
    }

    // 主题文案：默认中文兜底 + 语言包覆盖。
    $themeId = terminal_theme_name();
    $i18n = terminal_default_lang();
    if (isset($zbp->lang[$themeId]) && is_array($zbp->lang[$themeId])) {
        $i18n = array_merge($i18n, $zbp->lang[$themeId]);
    }
    foreach ($i18n as $i18nKey => $i18nValue) {
        $i18n[$i18nKey] = htmlspecialchars((string) $i18nValue, ENT_QUOTES);
    }
    $data['i18n'] = $i18n;

    return $data;
}

/**
 * 列表/搜索结果渲染前：补全封面与纯文本摘要。
 */
function terminal_prepare_articles($template)
{
    if (!is_object($template) || !method_exists($template, 'GetTags')) {
        return;
    }

    $articles = $template->GetTags('articles');

    if (!is_array($articles)) {
        return;
    }

    foreach ($articles as $article) {
        if (!is_object($article)) {
            continue;
        }

        if (!isset($article->TerminalCover)) {
            $cover = terminal_extract_cover($article->Content);
            $article->TerminalCover = $cover === '' ? '' : htmlspecialchars($cover, ENT_QUOTES);
        }

        if (!isset($article->TerminalCoverAlt)) {
            $article->TerminalCoverAlt = htmlspecialchars(strip_tags((string) $article->Title), ENT_QUOTES, 'UTF-8');
        }

        if (!isset($article->TerminalExcerpt)) {
            $article->TerminalExcerpt = terminal_make_excerpt($article);
        }
    }
}

/**
 * 取正文中第一张图片作为封面，兼容常见懒加载属性。
 */
function terminal_extract_cover($content)
{
    $content = (string) $content;

    if ($content === '' || stripos($content, '<img') === false) {
        return '';
    }

    if (!preg_match_all('/<img\b[^>]*>/i', $content, $matches)) {
        return '';
    }

    foreach ($matches[0] as $tag) {
        foreach (array('data-src', 'data-original', 'src') as $attribute) {
            if (!preg_match('/\b' . $attribute . '\s*=\s*(["\'])(.*?)\1/is', $tag, $m)) {
                continue;
            }

            $src = trim($m[2]);
            if ($src === '' || stripos($src, 'data:') === 0) {
                continue;
            }

            return terminal_absolute_url($src);
        }
    }

    return '';
}

/**
 * 相对地址补全为站点地址。
 */
function terminal_absolute_url($url)
{
    global $zbp;

    $url = trim((string) $url);

    if ($url === '') {
        return '';
    }

    if (preg_match('#^(https?:)?//#i', $url) || strpos($url, '/') === 0) {
        return $url;
    }

    return rtrim($zbp->host, '/') . '/' . ltrim($url, '/');
}

/**
 * 生成截断后的纯文本摘要。
 */
function terminal_make_excerpt($article)
{
    $source = (string) $article->Intro;

    if (trim($source) === '') {
        $source = (string) $article->Content;
    }

    $source = preg_replace('/<!--.*?-->/s', ' ', $source);
    $source = preg_replace('/<[^>]+>/', ' ', $source);
    $text = html_entity_decode($source, ENT_QUOTES, 'UTF-8');
    $text = preg_replace('/\s+/', ' ', $text);
    $text = trim($text);

    if ($text === '') {
        return '';
    }

    $limit = 140;

    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
        if (mb_strlen($text, 'UTF-8') > $limit) {
            $text = mb_substr($text, 0, $limit, 'UTF-8') . '…';
        }
    } elseif (function_exists('SubStrUTF8')) {
        $short = SubStrUTF8($text, $limit);
        if ($short !== $text) {
            $text = $short . '…';
        }
    }

    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
