/*!
 * Terminal-EZ for Z-BlogPHP - 交互脚本
 * 原生 JavaScript，无模块、无构建。参考示例主题 script/custom.js 的组织方式。
 */
(function (window, document) {
  "use strict";

  var APPEARANCE_MODES = ["light", "dark", "system"];
  var TOC_DESKTOP_WIDTH = 1400;
  var TOC_GAP = 12;
  var TOC_OFFSET = 96;
  var FALLBACK_TOC_WIDTH_REM = 17.5;
  var RESIZE_DELAY = 250;

  var tocState = {
    entries: [],
    visible: false,
    bound: false
  };

  /* ------------------------------------------------------------------ *
   * 基础工具
   * ------------------------------------------------------------------ */
  function $(selector, context) {
    return (context || document).querySelector(selector);
  }

  function $$(selector, context) {
    return Array.prototype.slice.call((context || document).querySelectorAll(selector));
  }

  function debounce(callback, wait) {
    var timer = null;
    return function () {
      var args = arguments;
      var self = this;
      window.clearTimeout(timer);
      timer = window.setTimeout(function () {
        callback.apply(self, args);
      }, wait);
    };
  }

  function throttleByFrame(callback) {
    var ticking = false;
    return function () {
      if (ticking) {
        return;
      }
      ticking = true;
      window.requestAnimationFrame(function () {
        ticking = false;
        callback();
      });
    };
  }

  function getMessage(key, fallback) {
    var messages = window.TerminalThemeConfig && window.TerminalThemeConfig.messages;
    return (messages && messages[key]) || fallback;
  }

  function storedPreference(key) {
    if (window.TerminalTheme && window.TerminalTheme.storage) {
      return window.TerminalTheme.storage.get(key);
    }
    try {
      return window.localStorage.getItem(key);
    } catch (error) {
      return null;
    }
  }

  function savePreference(key, value) {
    if (window.TerminalTheme && window.TerminalTheme.storage) {
      window.TerminalTheme.storage.set(key, value);
      return;
    }
    try {
      window.localStorage.setItem(key, value);
    } catch (error) {
      /* ignore */
    }
  }

  /* ------------------------------------------------------------------ *
   * 搜索弹层
   * ------------------------------------------------------------------ */
  function getSearchLayer() {
    return document.getElementById("terminal-search");
  }

  function openSearch() {
    var layer = getSearchLayer();
    if (!layer) {
      return;
    }

    layer.hidden = false;
    document.body.classList.add("terminal-search-open");

    var input = $("#terminal-search-input", layer);
    if (input) {
      window.setTimeout(function () {
        input.focus();
        input.select();
      }, 0);
    }
  }

  function closeSearch() {
    var layer = getSearchLayer();
    if (!layer || layer.hidden) {
      return;
    }

    layer.hidden = true;
    document.body.classList.remove("terminal-search-open");

    var opener = $("[data-search-open]");
    if (opener) {
      opener.focus();
    }
  }

  function bindSearch() {
    var layer = getSearchLayer();
    if (!layer || layer.dataset.bound === "true") {
      return;
    }
    layer.dataset.bound = "true";

    document.addEventListener("click", function (event) {
      var opener = event.target.closest("[data-search-open]");
      if (opener) {
        event.preventDefault();
        openSearch();
        return;
      }

      if (event.target.closest("[data-search-close]")) {
        event.preventDefault();
        closeSearch();
      }
    });

    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape") {
        closeSearch();
      }

      if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === "k") {
        event.preventDefault();
        openSearch();
      }
    });
  }

  /* ------------------------------------------------------------------ *
   * 外观切换（浅色 / 深色 / 跟随系统）
   * ------------------------------------------------------------------ */
  function currentAppearance() {
    var mode = document.documentElement.dataset.themeMode
      || storedPreference("theme-mode")
      || (window.TerminalThemeConfig && window.TerminalThemeConfig.defaultAppearance)
      || "system";

    return APPEARANCE_MODES.indexOf(mode) >= 0 ? mode : "system";
  }

  function syncAppearanceToggle(toggle) {
    var mode = currentAppearance();
    var labels = { light: "Light", dark: "Dark", system: "System" };
    var currentLabel = getMessage("currentAppearance", "Current appearance");
    var modeLabel = getMessage(
      "appearance" + mode.charAt(0).toUpperCase() + mode.slice(1),
      labels[mode]
    );
    var description = currentLabel + ": " + modeLabel;

    toggle.setAttribute("aria-label", description);
    toggle.setAttribute("title", description);
  }

  function bindAppearanceToggle() {
    $$(".appearance-toggle").forEach(function (toggle) {
      if (toggle.dataset.bound === "true") {
        syncAppearanceToggle(toggle);
        return;
      }
      toggle.dataset.bound = "true";
      syncAppearanceToggle(toggle);

      toggle.addEventListener("click", function () {
        var nextMode = APPEARANCE_MODES[(APPEARANCE_MODES.indexOf(currentAppearance()) + 1) % APPEARANCE_MODES.length];

        if (window.TerminalTheme) {
          window.TerminalTheme.applyTheme(nextMode, { clearColorScheme: true });
        }
        savePreference("theme-mode", nextMode);

        $$(".appearance-toggle").forEach(syncAppearanceToggle);
        syncColorSchemePicker();
      });
    });
  }

  /* ------------------------------------------------------------------ *
   * 像素风格开关
   * ------------------------------------------------------------------ */
  function bindPixelToggle() {
    $$(".pixel-toggle").forEach(function (toggle) {
      if (toggle.dataset.bound === "true") {
        return;
      }
      toggle.dataset.bound = "true";

      toggle.addEventListener("click", function () {
        var stored = storedPreference("pixel-style");
        var current = stored || document.documentElement.dataset.pixelStyle;
        var next = current === "true" ? "false" : "true";

        document.documentElement.dataset.pixelStyle = next;
        savePreference("pixel-style", next);

        if (window.TerminalTheme) {
          window.TerminalTheme.syncPixelFont();
        }
      });
    });
  }

  /* ------------------------------------------------------------------ *
   * 配色方案选择器
   * ------------------------------------------------------------------ */
  var SCHEME_PATTERN = /html\[data-theme-color-scheme\s*=\s*['"]?([^'"\]\s]+)['"]?\]/g;

  function collectSchemes(rules, result) {
    for (var i = 0; i < rules.length; i++) {
      var rule = rules[i];

      if (rule.selectorText) {
        var match;
        SCHEME_PATTERN.lastIndex = 0;
        while ((match = SCHEME_PATTERN.exec(rule.selectorText)) !== null) {
          result[match[1]] = true;
        }
      }

      if (rule.cssRules && rule.cssRules.length) {
        collectSchemes(rule.cssRules, result);
      }
    }
  }

  function getDefinedSchemes() {
    var result = {};
    var sheets = document.styleSheets;

    for (var i = 0; i < sheets.length; i++) {
      try {
        collectSchemes(sheets[i].cssRules, result);
      } catch (error) {
        /* 跨域样式表无法读取规则，跳过 */
      }
    }

    return Object.keys(result).sort();
  }

  function createSchemeOption(scheme, label) {
    var option = document.createElement("button");
    option.className = "color-scheme-option";
    option.type = "button";
    option.setAttribute("role", "option");
    option.setAttribute("aria-selected", "false");
    option.tabIndex = -1;
    option.dataset.colorScheme = scheme;
    option.textContent = label || scheme;
    return option;
  }

  function populateSchemeMenu(menu) {
    if (menu.dataset.populated === "true") {
      return;
    }
    menu.dataset.populated = "true";
    menu.appendChild(createSchemeOption("default", "Default"));

    getDefinedSchemes().forEach(function (scheme) {
      menu.appendChild(createSchemeOption(scheme));
    });
  }

  function syncPicker(picker) {
    var stored = storedPreference("theme-color-scheme");
    var options = $$("[data-color-scheme]", picker);
    var matched = options.some(function (option) {
      return option.dataset.colorScheme === stored;
    });

    if (stored && !matched) {
      var mode = storedPreference("theme-mode")
        || (window.TerminalThemeConfig && window.TerminalThemeConfig.defaultAppearance)
        || "system";
      if (window.TerminalTheme) {
        window.TerminalTheme.applyTheme(mode, { clearColorScheme: true });
      }
    }

    var selected = stored && matched ? stored : "default";
    var selectedLabel = selected === "default" ? "Default" : selected;
    var trigger = $(".color-scheme-trigger", picker);

    if (trigger) {
      var description = getMessage("currentColorScheme", "Current color scheme") + ": " + selectedLabel;
      trigger.setAttribute("aria-label", description);
      trigger.setAttribute("title", description);
    }

    options.forEach(function (option) {
      option.setAttribute("aria-selected", String(option.dataset.colorScheme === selected));
    });
  }

  function setSchemeMenuOpen(picker, open) {
    var trigger = $(".color-scheme-trigger", picker);
    var menu = $(".color-scheme-menu", picker);

    if (!trigger || !menu) {
      return;
    }

    trigger.setAttribute("aria-expanded", String(open));
    menu.hidden = !open;
  }

  function focusSchemeOption(picker, position) {
    var options = $$("[data-color-scheme]", picker);
    if (!options.length) {
      return;
    }

    var selectedIndex = -1;
    options.forEach(function (option, index) {
      if (option.getAttribute("aria-selected") === "true") {
        selectedIndex = index;
      }
    });

    var target = position === "last" ? options.length - 1 : 0;
    options[selectedIndex >= 0 ? selectedIndex : target].focus();
  }

  function syncColorSchemePicker() {
    $$(".color-scheme-picker").forEach(syncPicker);
  }

  var pickerBound = false;

  function bindColorSchemePicker() {
    if (!window.TerminalTheme) {
      return;
    }

    if (pickerBound) {
      $$(".color-scheme-picker").forEach(syncPicker);
      return;
    }
    pickerBound = true;

    document.addEventListener("click", function (event) {
      var option = event.target.closest(".color-scheme-option");
      if (option) {
        var picker = option.closest(".color-scheme-picker");
        window.TerminalTheme.applyColorScheme(option.dataset.colorScheme);
        syncColorSchemePicker();
        if (picker) {
          setSchemeMenuOpen(picker, false);
          var trigger = $(".color-scheme-trigger", picker);
          if (trigger) {
            trigger.focus();
          }
        }
        return;
      }

      if (!event.target.closest(".color-scheme-picker")) {
        $$(".color-scheme-picker").forEach(function (item) {
          setSchemeMenuOpen(item, false);
        });
      }
    });

    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape") {
        $$(".color-scheme-picker").forEach(function (item) {
          setSchemeMenuOpen(item, false);
        });
      }
    });

    $$(".color-scheme-picker").forEach(function (picker) {
      if (picker.dataset.bound === "true") {
        syncPicker(picker);
        return;
      }
      picker.dataset.bound = "true";

      var trigger = $(".color-scheme-trigger", picker);
      var menu = $(".color-scheme-menu", picker);
      if (!trigger || !menu) {
        return;
      }

      populateSchemeMenu(menu);
      syncPicker(picker);

      trigger.addEventListener("click", function () {
        var open = trigger.getAttribute("aria-expanded") !== "true";
        setSchemeMenuOpen(picker, open);
        if (open) {
          focusSchemeOption(picker, "first");
        }
      });

      trigger.addEventListener("keydown", function (event) {
        if (event.key !== "ArrowDown" && event.key !== "ArrowUp") {
          return;
        }
        event.preventDefault();
        setSchemeMenuOpen(picker, true);
        focusSchemeOption(picker, event.key === "ArrowUp" ? "last" : "first");
      });

      menu.addEventListener("keydown", function (event) {
        var options = $$("[data-color-scheme]", menu);
        var currentIndex = options.indexOf(document.activeElement);
        var nextIndex = currentIndex;

        if (event.key === "Escape") {
          event.preventDefault();
          setSchemeMenuOpen(picker, false);
          trigger.focus();
          return;
        }

        if (["ArrowDown", "ArrowUp", "Home", "End"].indexOf(event.key) < 0) {
          return;
        }

        event.preventDefault();

        if (event.key === "Home") {
          nextIndex = 0;
        } else if (event.key === "End") {
          nextIndex = options.length - 1;
        } else if (event.key === "ArrowDown") {
          nextIndex = (currentIndex + 1) % options.length;
        } else {
          nextIndex = (currentIndex - 1 + options.length) % options.length;
        }

        options[nextIndex].focus();
      });

      picker.addEventListener("focusout", function (event) {
        if (!picker.contains(event.relatedTarget)) {
          setSchemeMenuOpen(picker, false);
        }
      });
    });
  }

  /* ------------------------------------------------------------------ *
   * 文章目录（TOC）
   * ------------------------------------------------------------------ */
  function getToc() {
    return document.getElementById("toc");
  }

  function getTocContent() {
    return $("#toc-content");
  }

  function getContent() {
    return document.getElementById("content");
  }

  function isTocDefaultOpen(toc) {
    return toc.dataset.defaultOpen !== "false";
  }

  function createTocList() {
    var list = document.createElement("ul");
    list.className = "toc-list";
    return list;
  }

  function ensureHeadingId(heading, index) {
    if (heading.id) {
      return heading.id;
    }

    var id = "terminal-heading-" + index;
    var suffix = 0;
    while (document.getElementById(id)) {
      suffix++;
      id = "terminal-heading-" + index + "-" + suffix;
    }
    heading.id = id;
    return id;
  }

  function buildTocTree(headings, rootList) {
    var entries = [];
    var stack = [{ level: 0, li: null, list: rootList }];

    headings.forEach(function (heading, index) {
      var level = parseInt(heading.tagName.charAt(1), 10) || 1;

      while (stack.length > 1 && stack[stack.length - 1].level >= level) {
        stack.pop();
      }

      var parent = stack[stack.length - 1];
      var list = parent.list;

      if (!list) {
        list = createTocList();
        parent.li.appendChild(list);
        parent.list = list;
      }

      var item = document.createElement("li");
      item.className = "toc-list-item";

      var link = document.createElement("a");
      link.className = "toc-link";
      link.href = "#" + ensureHeadingId(heading, index);
      link.textContent = (heading.textContent || "").trim() || "Section";

      item.appendChild(link);
      list.appendChild(item);

      entries.push({ heading: heading, item: item, link: link });
      stack.push({ level: level, li: item, list: null });
    });

    return entries;
  }

  function updateActiveTocLink() {
    if (!tocState.entries.length) {
      return;
    }

    var activeIndex = 0;
    for (var i = 0; i < tocState.entries.length; i++) {
      if (tocState.entries[i].heading.getBoundingClientRect().top <= TOC_OFFSET) {
        activeIndex = i;
      } else {
        break;
      }
    }

    tocState.entries.forEach(function (entry, index) {
      var active = index === activeIndex;
      entry.link.classList.toggle("is-active-link", active);
      entry.item.classList.toggle("is-active-li", active);
    });
  }

  function syncTocToggle() {
    var toc = getToc();
    var toggle = document.getElementById("toc-toggle");
    if (!toc || !toggle) {
      return;
    }

    var visible = toc.classList.contains("toc-visible");
    toggle.textContent = visible ? "\u2715" : "\u2630";
    toggle.setAttribute(
      "aria-label",
      visible ? getMessage("hideToc", "Hide table of contents") : getMessage("showToc", "Show table of contents")
    );

    if (toggle.dataset.bound === "true") {
      return;
    }
    toggle.dataset.bound = "true";
    toggle.addEventListener("click", function () {
      toc.classList.toggle("toc-visible");
      syncTocToggle();
      locateToc();
    });
  }

  function tocExpandedWidth(toc) {
    if (toc.offsetWidth > 0) {
      return toc.offsetWidth;
    }
    var fontSize = parseFloat(window.getComputedStyle(document.documentElement).fontSize) || 16;
    return fontSize * FALLBACK_TOC_WIDTH_REM;
  }

  function locateToc() {
    var toc = getToc();
    var content = getContent();
    if (!toc || !content) {
      return;
    }

    var contentRect = content.getBoundingClientRect();
    var spaceRight = window.innerWidth - contentRect.right - TOC_GAP;

    if (spaceRight >= tocExpandedWidth(toc)) {
      toc.style.left = (contentRect.right + TOC_GAP) + "px";
      toc.style.right = "auto";
      toc.style.top = "";
    } else {
      toc.style.left = "auto";
      toc.style.right = TOC_GAP + "px";
      toc.style.top = "";
    }
  }

  function setupTocVisibility() {
    var toc = getToc();
    if (!toc) {
      return;
    }

    var expanded = isTocDefaultOpen(toc) && window.innerWidth > TOC_DESKTOP_WIDTH;
    toc.classList.toggle("toc-visible", expanded);
    syncTocToggle();
    locateToc();
  }

  function bindTocInteractions() {
    if (tocState.bound) {
      return;
    }
    tocState.bound = true;

    document.addEventListener("click", function (event) {
      var link = event.target.closest(".toc-link");
      if (!link) {
        return;
      }

      var id = link.getAttribute("href");
      if (!id || id.charAt(0) !== "#") {
        return;
      }

      var target = document.getElementById(id.slice(1));
      if (!target) {
        return;
      }

      event.preventDefault();
      var top = target.getBoundingClientRect().top + window.pageYOffset - 12;
      window.scrollTo({ top: top, behavior: "smooth" });
      if (window.history && window.history.replaceState) {
        window.history.replaceState(null, "", id);
      }
    });

    window.addEventListener("scroll", throttleByFrame(updateActiveTocLink), { passive: true });
    window.addEventListener("resize", debounce(function () {
      setupTocVisibility();
      updateActiveTocLink();
    }, RESIZE_DELAY));
  }

  function buildToc() {
    var toc = getToc();
    var container = getTocContent();
    var content = getContent();

    if (!toc) {
      tocState.entries = [];
      return;
    }

    if (!container || !content) {
      toc.parentNode && toc.parentNode.removeChild(toc);
      tocState.entries = [];
      return;
    }

    var headings = $$("h1, h2, h3, h4", content);
    if (!headings.length) {
      toc.parentNode && toc.parentNode.removeChild(toc);
      tocState.entries = [];
      return;
    }

    var rootList = createTocList();
    container.textContent = "";
    tocState.entries = buildTocTree(headings, rootList);
    container.appendChild(rootList);
    toc.style.display = "block";

    bindTocInteractions();
    setupTocVisibility();
    updateActiveTocLink();
  }

  /* ------------------------------------------------------------------ *
   * 打字机标题
   * ------------------------------------------------------------------ */
  function typeText(container) {
    if (!container || container.dataset.typed === "true") {
      return;
    }

    var text = container.textContent || "";
    if (!text) {
      return;
    }

    container.dataset.typed = "true";
    container.textContent = "";

    var index = 0;
    var step = function () {
      if (index >= text.length) {
        return;
      }
      container.textContent += text.charAt(index);
      index++;
      window.setTimeout(step, Math.random() * 200 + 50);
    };

    step();
  }

  function runTypedText() {
    $$(".typed-text").forEach(typeText);
  }

  /* ------------------------------------------------------------------ *
   * 导航高亮（对应 custom.js 中的 #divNavBar a 逻辑）
   * ------------------------------------------------------------------ */
  function markCurrentNav() {
    var current = location.href.split("#")[0];
    $$(".navigation-menu-inner a").forEach(function (link) {
      try {
        if (link.href.split("#")[0] === current) {
          link.classList.add("on");
        }
      } catch (error) {
        /* ignore */
      }
    });
  }

  /* ------------------------------------------------------------------ *
   * 评论时间：显示为相对时间
   * ------------------------------------------------------------------ */
  function updateRelativeTimes() {
    var nodes = $$("time[data-relative]");
    if (!nodes.length) {
      return;
    }
    var lang = document.documentElement.lang || navigator.language || "en";
    var formatter;
    try {
      formatter = new Intl.RelativeTimeFormat(lang, { numeric: "auto" });
    } catch (error) {
      return;
    }
    var units = [
      ["year", 31536000],
      ["month", 2592000],
      ["day", 86400],
      ["hour", 3600],
      ["minute", 60],
      ["second", 1]
    ];
    nodes.forEach(function (node) {
      var timestamp = Date.parse(node.getAttribute("datetime") || "");
      if (isNaN(timestamp)) {
        return;
      }
      var seconds = Math.round((timestamp - Date.now()) / 1000);
      var absolute = Math.abs(seconds);
      for (var i = 0; i < units.length; i++) {
        if (absolute >= units[i][1] || i === units.length - 1) {
          node.textContent = formatter.format(Math.round(seconds / units[i][1]), units[i][0]);
          break;
        }
      }
    });
  }

  /* ------------------------------------------------------------------ *
   * 初始化
   * ------------------------------------------------------------------ */
  function init() {
    bindSearch();
    bindAppearanceToggle();
    bindPixelToggle();
    bindColorSchemePicker();
  }

  function refresh() {
    init();
    syncColorSchemePicker();
    buildToc();
    runTypedText();
    markCurrentNav();
    updateRelativeTimes();
    if (window.TerminalTheme) {
      window.TerminalTheme.applyCustomCss();
    }
  }

  window.terminal = {
    refresh: refresh,
    openSearch: openSearch,
    closeSearch: closeSearch
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", refresh);
  } else {
    refresh();
  }

  document.addEventListener("terminal:refresh", refresh);
})(window, document);
