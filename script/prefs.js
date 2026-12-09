/*!
 * Terminal-EZ for Z-BlogPHP - 外观偏好
 * 在 <head> 中同步执行，避免首屏闪烁。
 * 依赖：window.TerminalThemeConfig（由模板内联输出）
 */
(function (window, document) {
  "use strict";

  var root = document.documentElement;
  var config = window.TerminalThemeConfig || {};
  var KEYS = {
    themeMode: "theme-mode",
    colorScheme: "theme-color-scheme",
    pixelStyle: "pixel-style"
  };
  var EXPIRES_SUFFIX = "-expires-at";
  var PREFER_TTL = Number(config.preferTTL);
  var STORAGE_TTL = isFinite(PREFER_TTL) && PREFER_TTL > 0 ? PREFER_TTL * 60 * 60 * 1000 : 0;
  var APPEARANCE_MODES = ["light", "dark", "system"];

  function readRaw(key) {
    try {
      return window.localStorage.getItem(key);
    } catch (error) {
      return null;
    }
  }

  function writeRaw(key, value) {
    try {
      window.localStorage.setItem(key, value);
    } catch (error) {
      /* 隐私模式下 localStorage 不可写，忽略即可 */
    }
  }

  function removeRaw(key) {
    try {
      window.localStorage.removeItem(key);
    } catch (error) {
      /* ignore */
    }
  }

  function getStoredPreference(key) {
    var value = readRaw(key);
    if (value === null) {
      return null;
    }

    if (!STORAGE_TTL) {
      removeRaw(key + EXPIRES_SUFFIX);
      return value;
    }

    var expiresAt = Number(readRaw(key + EXPIRES_SUFFIX));
    if (!isFinite(expiresAt) || expiresAt <= 0) {
      writeRaw(key + EXPIRES_SUFFIX, String(Date.now() + STORAGE_TTL));
      return value;
    }

    if (expiresAt <= Date.now()) {
      removeStoredPreference(key);
      return null;
    }

    return value;
  }

  function setStoredPreference(key, value) {
    writeRaw(key, value);
    if (STORAGE_TTL) {
      writeRaw(key + EXPIRES_SUFFIX, String(Date.now() + STORAGE_TTL));
    } else {
      removeRaw(key + EXPIRES_SUFFIX);
    }
  }

  function removeStoredPreference(key) {
    removeRaw(key);
    removeRaw(key + EXPIRES_SUFFIX);
  }

  function normalizeMode(mode) {
    return APPEARANCE_MODES.indexOf(mode) >= 0 ? mode : "system";
  }

  function getSystemScheme() {
    return window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
  }

  function resolveTheme(mode) {
    var theme = mode === "light" ? config.lightTheme : config.darkTheme;
    if (theme === "custom") {
      return mode === "light" ? config.customLightTheme : config.customDarkTheme;
    }
    return theme || (mode === "light" ? "day" : "night");
  }

  function getStoredColorScheme() {
    var scheme = getStoredPreference(KEYS.colorScheme);
    return scheme && scheme !== "default" ? scheme : "";
  }

  function applyTheme(mode, options) {
    options = options || {};

    if (options.clearColorScheme) {
      removeStoredPreference(KEYS.colorScheme);
    }

    var normalizedMode = normalizeMode(mode);
    var actualMode = normalizedMode === "system" ? getSystemScheme() : normalizedMode;

    root.dataset.themeMode = normalizedMode;
    root.dataset.colorScheme = actualMode;
    root.dataset.themeColorScheme = getStoredColorScheme() || resolveTheme(actualMode);
  }

  function applyColorScheme(scheme) {
    if (!scheme || scheme === "default") {
      removeStoredPreference(KEYS.colorScheme);
      applyTheme(
        getStoredPreference(KEYS.themeMode) || config.defaultAppearance || "system"
      );
      return;
    }

    setStoredPreference(KEYS.colorScheme, scheme);
    root.dataset.themeColorScheme = scheme;
  }

  function syncPixelStyle() {
    var enabled = config.pixelStyle === true || config.pixelStyle === "true" || config.pixelStyle === "1";
    root.dataset.pixelStyle = getStoredPreference(KEYS.pixelStyle) || String(enabled);
  }

  function syncPixelFont() {
    var existing = document.getElementById("terminal-pixel-font");
    var enabled = root.dataset.pixelStyle === "true";

    if (!enabled) {
      if (existing) {
        existing.parentNode.removeChild(existing);
      }
      return;
    }

    if (existing || !config.pixelCssHref) {
      return;
    }

    var link = document.createElement("link");
    link.id = "terminal-pixel-font";
    link.rel = "stylesheet";
    link.href = config.pixelCssHref;
    document.head.appendChild(link);
  }

  function applyCustomCss(text) {
    var css = typeof text === "string" ? text : config.customCss;
    if (!css) {
      return;
    }

    var style = document.getElementById("terminal-custom-css");
    if (!style) {
      style = document.createElement("style");
      style.id = "terminal-custom-css";
      document.head.appendChild(style);
    }
    style.textContent = css;
  }

  window.TerminalTheme = {
    applyTheme: applyTheme,
    applyColorScheme: applyColorScheme,
    applyCustomCss: applyCustomCss,
    syncPixelStyle: syncPixelStyle,
    syncPixelFont: syncPixelFont,
    storage: {
      get: getStoredPreference,
      set: setStoredPreference,
      remove: removeStoredPreference
    },
    keys: KEYS
  };

  applyTheme(getStoredPreference(KEYS.themeMode) || config.defaultAppearance || "system");
  syncPixelStyle();
  syncPixelFont();
  applyCustomCss();

  if (window.matchMedia) {
    var media = window.matchMedia("(prefers-color-scheme: dark)");
    var onChange = function () {
      var mode = getStoredPreference(KEYS.themeMode) || config.defaultAppearance || "system";
      if (normalizeMode(mode) === "system") {
        applyTheme("system");
      }
    };

    if (typeof media.addEventListener === "function") {
      media.addEventListener("change", onChange);
    } else if (typeof media.addListener === "function") {
      media.addListener(onChange);
    }
  }
})(window, document);
