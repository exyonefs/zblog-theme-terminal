/*!
 * Terminal-EZ for Z-BlogPHP - 轻量 PJAX
 * 仅拦截站内带 data-pjax 的链接，替换 .content 区域并更新标题与历史记录。
 * 原生实现，无第三方依赖；默认关闭，可在主题设置中开启。
 */
(function (window, document) {
  "use strict";

  if (!window.fetch || !window.history || !window.history.pushState || !window.DOMParser) {
    return;
  }

  var CONTAINER_SELECTOR = ".content";
  var TIMEOUT = 10000;
  var loading = false;

  function isSameOrigin(url) {
    try {
      return new URL(url, window.location.href).origin === window.location.origin;
    } catch (error) {
      return false;
    }
  }

  function isModifiedClick(event) {
    return event.metaKey || event.ctrlKey || event.shiftKey || event.altKey;
  }

  function isEligible(link) {
    if (!link || link.hasAttribute("download") || link.hasAttribute("data-no-pjax")) {
      return false;
    }

    if (link.target && link.target !== "_self") {
      return false;
    }

    var rawHref = link.getAttribute("href");
    if (!rawHref || rawHref.charAt(0) === "#") {
      return false;
    }

    if (/^(mailto:|tel:|javascript:|data:)/i.test(rawHref)) {
      return false;
    }

    if (!link.hasAttribute("data-pjax") || !isSameOrigin(rawHref)) {
      return false;
    }

    var target = new URL(link.href, window.location.href);
    var current = new URL(window.location.href);
    return !(target.pathname === current.pathname && target.search === current.search);
  }

  function setLoading(state) {
    loading = state;
    document.body.classList.toggle("terminal-pjax-loading", state);
  }

  function applyDocument(doc, url, push) {
    var nextContent = doc.querySelector(CONTAINER_SELECTOR);
    var currentContent = document.querySelector(CONTAINER_SELECTOR);

    if (!nextContent || !currentContent) {
      window.location.href = url;
      return;
    }

    currentContent.innerHTML = nextContent.innerHTML;
    document.body.className = doc.body.className;

    var nextTitle = doc.querySelector("title");
    if (nextTitle) {
      document.title = nextTitle.textContent;
    }

    if (push) {
      window.history.pushState({ terminalPjax: true }, "", url);
    }

    window.scrollTo(0, 0);
    document.dispatchEvent(new CustomEvent("terminal:refresh"));
  }

  function fetchDocument(url) {
    var controller = typeof window.AbortController === "function" ? new window.AbortController() : null;
    var timer = null;
    var options = {
      credentials: "same-origin",
      headers: {
        "X-Requested-With": "XMLHttpRequest",
        "X-PJAX": "true"
      }
    };

    if (controller) {
      options.signal = controller.signal;
      timer = window.setTimeout(function () {
        controller.abort();
      }, TIMEOUT);
    }

    return window.fetch(url, options).then(function (response) {
      if (!response.ok) {
        throw new Error("HTTP " + response.status);
      }
      return response.text().then(function (html) {
        return { html: html, url: response.url || url };
      });
    }).then(function (result) {
      window.clearTimeout(timer);
      return {
        doc: new window.DOMParser().parseFromString(result.html, "text/html"),
        url: result.url
      };
    }).catch(function (error) {
      window.clearTimeout(timer);
      throw error;
    });
  }

  function navigate(url, push) {
    if (loading) {
      return;
    }

    setLoading(true);
    fetchDocument(url).then(function (result) {
      setLoading(false);
      applyDocument(result.doc, result.url, push);
    }).catch(function () {
      setLoading(false);
      window.location.href = url;
    });
  }

  document.addEventListener("click", function (event) {
    if (event.defaultPrevented || event.button !== 0 || isModifiedClick(event)) {
      return;
    }

    var link = event.target.closest("a[data-pjax]");
    if (!isEligible(link)) {
      return;
    }

    event.preventDefault();
    navigate(link.href, true);
  });

  window.addEventListener("popstate", function () {
    navigate(window.location.href, false);
  });
})(window, document);
