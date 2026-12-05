/* 安博纳导航Nav主题 v1.8.2 —— 搜索切换、分类联动高亮、回到顶部、移动端菜单 */
(function () {
  'use strict';

  /* 搜索源切换 */
  let sources = {
    baidu:  { action: 'https://www.baidu.com/s',       name: 'wd', placeholder: '搜索全网好工具…',    label: '百度一下' },
    google: { action: 'https://www.google.com/search', name: 'q',  placeholder: 'Google 搜索…',       label: 'Google' },
    bing:   { action: 'https://www.bing.com/search',   name: 'q',  placeholder: 'Bing 搜索…',         label: 'Bing' },
    site:   { action: '',                              name: 'q',  placeholder: '搜索站内收录的网址…', label: '站内搜索' }
  };
  let form = document.getElementById('anbona-search-form');
  let input = document.getElementById('anbona-search-input');
  let btn = document.getElementById('anbona-search-btn');
  let tabs = document.querySelectorAll('.anbona-search-tab');

  function use(key, el) {
    let s = sources[key];
    if (!s || !form) { return; }
    form.setAttribute('action', s.action || form.getAttribute('data-site-action') || '#');
    form.setAttribute('method', key === 'site' ? 'post' : 'get');
    form.setAttribute('target', key === 'site' ? '_self' : '_blank');
    if (input) { input.setAttribute('name', s.name); input.placeholder = s.placeholder; }
    if (btn) { btn.textContent = s.label; }
    for (let i = 0; i < tabs.length; i++) { tabs[i].classList.remove('on'); }
    if (el) { el.classList.add('on'); }
  }
  for (let i = 0; i < tabs.length; i++) {
    (function (tab) {
      tab.addEventListener('click', function () { use(tab.getAttribute('data-source'), tab); });
    })(tabs[i]);
  }

  /* 左侧分类：唯一高亮 + 滚动联动 + 侧栏内部自动定位 */
  let side = document.querySelector('.anbona-sidebar');
  let items = document.querySelectorAll('.anbona-side-item[data-target]');
  let sections = document.querySelectorAll('.anbona-section[id]');
  let syncOn = side && side.getAttribute('data-sync') === '1';

  function scrollSideTo(el) {
    if (!side || !el || side.scrollHeight <= side.clientHeight + 2) { return; }
    let r = el.getBoundingClientRect();
    let sr = side.getBoundingClientRect();
    let pad = 10;
    let delta = 0;
    if (r.top < sr.top + pad) { delta = r.top - (sr.top + pad); }
    else if (r.bottom > sr.bottom - pad) { delta = r.bottom - (sr.bottom - pad); }
    if (delta !== 0) {
      let max = side.scrollHeight - side.clientHeight;
      side.scrollTop = Math.max(0, Math.min(max, side.scrollTop + delta));
    }
  }

  function activate(id, doScroll) {
    let hit = null;
    for (let j = 0; j < items.length; j++) {
      let on = items[j].getAttribute('data-target') === id;
      items[j].classList.toggle('on', on);
      if (on && !hit) { hit = items[j]; }
    }
    if (doScroll && hit) { scrollSideTo(hit); }
  }

  /* 点击分类：立即高亮（同源锚点仍由浏览器平滑滚动） */
  for (let k = 0; k < items.length; k++) {
    (function (it) {
      it.addEventListener('click', function () { activate(it.getAttribute('data-target'), true); });
    })(items[k]);
  }
  /* 「热门推荐」不参与高亮，点击后高亮第一个真实分类 */
  let hot = document.querySelector('.anbona-side-item[data-jump]');
  if (hot) {
    hot.addEventListener('click', function () {
      let first = document.querySelector('.anbona-side-item[data-target]');
      if (first) { activate(first.getAttribute('data-target'), true); }
    });
  }

  /* 滚动到哪个分区，就选中对应菜单 */
  if (syncOn && sections.length) {
    let ticking = false;
    function syncActive() {
      ticking = false;
      let line = 170;
      let current = sections[0];
      for (let m = 0; m < sections.length; m++) {
        if (sections[m].getBoundingClientRect().top <= line) { current = sections[m]; }
      }
      let atBottom = (window.innerHeight + window.pageYOffset) >= (document.body.scrollHeight - 4);
      if (atBottom) { current = sections[sections.length - 1]; }
      activate(current.id, true);
    }
    function onScroll() {
      if (!ticking) { ticking = true; window.requestAnimationFrame(syncActive); }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    syncActive();
  }

  /* 回到顶部 */
  let back = document.getElementById('anbona-backtop');
  if (back) {
    window.addEventListener('scroll', function () {
      back.classList.toggle('show', window.pageYOffset > 320);
    }, { passive: true });
    back.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* 移动端菜单：分类侧栏抽屉（桌面端保持原顶部导航开合） */
  let menu = document.getElementById('anbona-menu-btn');
  let nav = document.getElementById('anbona-topnav');
  let sideEl = document.querySelector('.anbona-sidebar');
  let mask = document.getElementById('anbona-side-mask');
  if (!mask) {
    mask = document.createElement('div');
    mask.id = 'anbona-side-mask';
    mask.className = 'anbona-side-mask';
    document.body.appendChild(mask);
  }
  function sideOpen(open) {
    if (sideEl) { sideEl.classList.toggle('open', open); }
    mask.classList.toggle('open', open);
    document.body.classList.toggle('anbona-side-open', open);
  }
  function isMobile() { return window.matchMedia('(max-width:960px)').matches; }
  if (menu) {
    menu.addEventListener('click', function () {
      if (isMobile() && sideEl) {
        sideOpen(!sideEl.classList.contains('open'));
      } else if (nav) {
        nav.classList.toggle('open');
      }
    });
  }
  mask.addEventListener('click', function () { sideOpen(false); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && sideEl && sideEl.classList.contains('open')) { sideOpen(false); }
  });
  if (nav) {
    let links = nav.querySelectorAll('a');
    for (let q = 0; q < links.length; q++) {
      links[q].addEventListener('click', function () { nav.classList.remove('open'); });
    }
  }
  /* 手机端点分类后自动收起抽屉 */
  let sideItems = document.querySelectorAll('.anbona-side-item');
  for (let s = 0; s < sideItems.length; s++) {
    sideItems[s].addEventListener('click', function () {
      if (isMobile()) { sideOpen(false); }
    });
  }
  /* 视口放大回桌面时复位抽屉状态 */
  window.addEventListener('resize', function () {
    if (!isMobile() && sideEl && sideEl.classList.contains('open')) { sideOpen(false); }
  });

  /* 暗夜模式：自动切换时每分钟复查，跨 22:00 / 06:00 自动生效 */
  let root = document.documentElement;
  if (root.getAttribute('data-night-mode') === 'auto') {
    setInterval(function () {
      let h = new Date().getHours();
      if (h >= 22 || h < 6) { root.classList.add('anbona-night'); }
      else { root.classList.remove('anbona-night'); }
    }, 60000);
  }
})();
