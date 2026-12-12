# Terminal-EZ for Z-BlogPHP

由 Halo 主题 [Terminal-EZ](https://github.com/Erzbir/halo-theme-terminal) 迁移而来的 Z-BlogPHP 主题：等宽字体、复古命令行视觉、浅色/深色/多配色、像素风格、文章目录与响应式布局。

- **作者**：[exyone](https://blog.exyon.ee)
- **项目地址**：[zblog-theme-terminal](https://github.com/exyonefs/zblog-theme-terminal)

![预览](screenshot.png)

## 环境要求

- Z-BlogPHP 1.7.x
- PHP 7.4 及以上
- `zb_users/cache` 可写（核心编译模板时需要）

## 安装

1. 将本目录重命名为 `terminal`（目录名必须与 `theme.xml` 的 `<id>` 一致）。
2. 上传到站点的 `zb_users/theme/` 目录。
3. 后台 → 主题 → 启用 **Terminal-EZ**。
4. 首次启用时会自动写入默认配置，缺失的配置项也会在后续自动补齐。

启用后可在后台 **主题管理 → Terminal 主题设置**（即 `zb_users/theme/terminal/main.php`）中可视化调整主题，设置页仅超级管理员可访问。

## 功能

- **外观与配色**：提供多种浅色/深色配色方案，默认外观可设为浅色、深色或跟随系统；访客可通过页头按钮临时切换。
- **字体与排版**：内置 JetBrains Mono、Hack、Fira Code 三款等宽字体，也可使用访客的系统字体；字号、行高、内容区宽度、内边距均可调整。
- **像素风格**：一键切换像素化图标与边框风格。
- **列表配图**：自动抓取每篇文章正文中的第一张图片作为列表配图，兼容 `data-src`、`data-original` 等懒加载写法，正文无图时不显示配图。
- **摘要**：优先使用文章摘要，没有摘要时从正文提取纯文本并截断，列表中最多显示 3 行。
- **文章目录**：文章页右侧自动生成目录并跟随滚动高亮，支持展开/收起与默认展开状态设置。
- **分页**：数字页码固定 6 个位置（末页单独占一位，其余为连续页码），首尾提供首页/尾页跳转；翻到首页或尾页时按钮置灰占位。
- **评论**：按 Halo Terminal 版本重做，表单在上、列表在下：圆形头像、昵称与相对时间、回复操作、楼中楼缩进；验证码字段与提交按钮直接内嵌在主题表单中。
- **其他**：首页公告、社交链接、置顶文章标记、RSS 链接、ICP 备案与公安备案信息、自定义 CSS、可选 PJAX。

## 主题设置

设置项保存在 `$zbp->Config('terminal')` 中，主要分组如下：

| 分组 | 说明 |
| --- | --- |
| 页头 | Logo 文字、默认外观、浅色/深色配色、字体、RSS 链接、社交链接 |
| 排版 | 字号、行高、内容区最大宽度、内边距、表格宽度、全屏布局、文章信息分隔符 |
| 首页 | 公告标题与内容、置顶开关与位置、标签开关、头像/社交栏开关 |
| 文章页 | 标签开关、目录开关与默认展开状态 |
| 页脚 | ICP 备案号与链接、公安备案号与链接、自定义 CSS |
| 其他 | PJAX 开关、访客偏好保存时长、像素风格 |

## 目录结构

```
terminal/
├── theme.xml           主题信息（<path> 指向 main.php，<include> 指向 include.php）
├── include.php         主题注册、默认配置、i18n、列表数据注入
├── main.php            后台可视化设置页
├── language/           主题语言包（zh-cn / zh-tw / en）
├── script/
│   ├── terminal.js     目录、搜索、配色、打字机标题等交互
│   ├── prefs.js        访客偏好（外观/配色/像素风格）本地保存
│   └── pjax.js         可选的局部刷新
├── style/
│   └── terminal.css    主题基础样式（style/ 仅保留此文件，其余样式与字体移至 assets/）
├── assets/
│   ├── css/
│   │   ├── zbp.css     Z-BlogPHP 元素适配样式
│   │   └── pixel.css   像素风格
│   ├── fonts/          内置字体文件
│   └── icons/          社交图标（SVG，内联继承文字颜色）
└── template/           模板文件
```

模板分工：`index.php` 为列表/分类/标签/日期归档共用入口，`post-multi.php`、`post-istop.php`、`post-search.php` 为列表条目，`post-single.php`、`single.php`、`post-page.php` 为文章与独立页面，`comments.php`、`comment.php`、`commentpost.php` 为评论相关，`pagebar.php` 为分页条。

## 注意事项

- 修改模板或样式后，需在后台执行「清空缓存并重建模板」，否则页面不会更新。
- `PJAX` 默认关闭；开启后若与插件冲突，可随时关闭。
- 主题语言包缺失或缺少条目时，会回退到 `include.php` 中的简体中文兜底文案。
- 文章目录为固定定位，展开状态下的位置与滚动高亮由 `script/terminal.js` 控制。

## 未迁移的 Halo 功能

Halo 的独立归档页（按年份折叠）、分类/标签汇总页、友链、朋友圈、作品集依赖 Halo 专有路由或插件，Z-BlogPHP 下请使用独立页面、链接管理或对应插件实现。

## 许可证与致谢

- 本项目基于 MIT 许可证发布，见仓库根目录的 `LICENSE`。
- 原主题 Terminal-EZ © [Erzbir](https://github.com/Erzbir/halo-theme-terminal)。
