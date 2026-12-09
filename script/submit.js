/* 安博纳导航Nav主题 v1.8.5 —— 提交好站页交互（静态外置） */
(function() {
  "use strict";

  function setVal(id, val) {
    const el = document.getElementById(id);
    if (el && val) { el.value = val; }
  }

  /* 简介字数统计 */
  const intro = document.getElementById("anbona-intro");
  const counter = document.getElementById("anbona-intro-count");
  if (intro && counter) {
    const update = function() { counter.textContent = intro.value.length + " / 300"; };
    intro.addEventListener("input", update);
    update();
  }

  /* 图标快捷按钮 */
  const picks = document.querySelectorAll(".anbona-ico-picks button");
  for (let i = 0; i < picks.length; i++) {
    (function(btn) {
      btn.addEventListener("click", function() {
        const icon = document.getElementById("anbona-sub-icon");
        if (icon) { icon.value = btn.getAttribute("data-icon") || ""; }
      });
    })(picks[i]);
  }

  /* 获取 TKD：同页 AJAX，token 从表单读取 */
  const tkdBtn = document.getElementById("anbona-tkd-btn");
  if (tkdBtn) { tkdBtn.addEventListener("click", function() { window.anbonaFetchTkd(); }); }
  window.anbonaFetchTkd = function() {
    const btn = document.getElementById("anbona-tkd-btn");
    const msg = document.getElementById("anbona-tkd-msg");
    const urlEl = document.getElementById("anbona-sub-url");
    if (!btn || !msg || !urlEl) { return; }
    const url = urlEl.value.trim();
    if (!/^https?:\/\//i.test(url)) { msg.textContent = "请先填写带 http:// 或 https:// 的网址。"; return; }
    btn.disabled = true;
    const old = btn.textContent;
    btn.textContent = "获取中…";
    msg.textContent = "正在读取目标站信息…";
    const fd = new FormData();
    fd.append("anbona_act", "tkd");
    fd.append("url", url);
    const t = document.querySelector("#anbona-submit-form input[name=token]");
    if (t) { fd.append("token", t.value); }
    fetch(window.location.href, { method: "POST", body: fd, credentials: "same-origin" })
      .then(function(r) { return r.json(); })
      .then(function(d) {
        if (!d.ok) { msg.textContent = d.msg || "读取失败，请手动填写。"; return; }
        setVal("anbona-sub-title", d.title);
        setVal("anbona-sub-subtitle", d.keywords);
        setVal("anbona-intro", d.description);
        setVal("anbona-sub-icon", d.icon);
        if (counter) { counter.textContent = (d.description || "").length + " / 300"; }
        msg.textContent = (d.msg || "已自动填入。") + (d.icon ? " 图标网址已填入，可手动修改。" : " 图标可在上方手动选择。");
      })
      .catch(function() { msg.textContent = "读取失败，请稍后重试或手动填写。"; })
      .then(function() { btn.disabled = false; btn.textContent = old; });
  };

  /* 网址去重：失焦 AJAX 查重 + 提交拦截（重复时前端阻断，后端仍二次拦截） */
  const urlEl = document.getElementById("anbona-sub-url");
  const dupTip = document.getElementById("anbona-url-check");
  const subForm = document.getElementById("anbona-submit-form");
  let anbonaUrlDuplicate = false;
  let anbonaCheckSeq = 0;

  function showDup(state, text) {
    if (!dupTip) { return; }
    dupTip.className = "anbona-url-check" + (state ? " " + state : "");
    dupTip.textContent = text || "";
  }

  window.anbonaCheckUrl = function() {
    anbonaUrlDuplicate = false;
    showDup("", "");
    if (!urlEl) { return; }
    const url = urlEl.value.trim();
    if (!/^https?:\/\//i.test(url)) { return; }
    const seq = ++anbonaCheckSeq;
    const fd = new FormData();
    fd.append("anbona_act", "check_url");
    fd.append("url", url);
    const t = document.querySelector("#anbona-submit-form input[name=token]");
    if (t) { fd.append("token", t.value); }
    showDup("checking", "正在检查网址是否已收录…");
    fetch(window.location.href, { method: "POST", body: fd, credentials: "same-origin" })
      .then(function(r) { return r.json(); })
      .then(function(d) {
        if (seq !== anbonaCheckSeq) { return; }
        if (!d.ok) { showDup("", ""); return; }
        anbonaUrlDuplicate = !!d.duplicate;
        showDup(d.duplicate ? "dup" : "ok", d.msg || "");
      })
      .catch(function() {
        if (seq !== anbonaCheckSeq) { return; }
        showDup("", "");
      });
  };

  if (urlEl) {
    urlEl.addEventListener("blur", window.anbonaCheckUrl);
    urlEl.addEventListener("input", function() {
      anbonaUrlDuplicate = false;
      ++anbonaCheckSeq;
      showDup("", "");
    });
  }

  if (subForm) {
    subForm.addEventListener("submit", function(e) {
      if (anbonaUrlDuplicate) {
        e.preventDefault();
        showDup("dup", "该网址已收录或正在审核中，请勿重复提交。");
        if (urlEl) { urlEl.focus(); }
        return false;
      }
      return true;
    });
  }
})();
