// Preloader control that also plays nicely with Barba transitions
(function() {
  const html = document && document.documentElement;
  const getPreloader = () => document.querySelector('.preloader');

  let shownAt = 0;
  let winLoaded = false;
  let barbaDone = false;
  const pending = new Set();

  // Helpers
  const raf = () => new Promise(resolve => requestAnimationFrame(resolve));
  const nextPaint = async () => { await raf(); await raf(); };

  // Wait for <img> tags and common inline background images within a root
  function waitForImages(root) {
    try {
      const el = root || document;
      const tasks = [];

      // <img> elements
      const imgs = Array.from(el.querySelectorAll('img'));
      imgs.forEach(img => {
        if (img.complete && img.naturalWidth > 0) return;
        tasks.push(new Promise(resolve => {
          const done = () => { img.removeEventListener('load', done); img.removeEventListener('error', done); resolve(); };
          img.addEventListener('load', done, { once: true });
          img.addEventListener('error', done, { once: true });
        }));
      });

      // Inline style background-image URLs
      const urlRe = /url\(("|'|)(.*?)\1\)/g;
      const bgEls = Array.from(el.querySelectorAll('[style*="background"]'));
      const bgUrls = new Set();
      bgEls.forEach(node => {
        const bg = (node.style && (node.style.backgroundImage || node.style.background)) || '';
        let m; // extract all url(...) entries
        while ((m = urlRe.exec(bg))) {
          const u = (m[2] || '').trim();
          if (u) bgUrls.add(u);
        }
      });
      bgUrls.forEach(src => {
        tasks.push(new Promise(resolve => {
          const i = new Image();
          const done = () => { i.onload = i.onerror = null; resolve(); };
          i.onload = done; i.onerror = done; i.src = src;
        }));
      });

      return Promise.all(tasks);
    } catch(_) {
      return Promise.resolve();
    }
  }

  // Conservatively wait for stylesheets already in the document head
  function waitForStyleSheets() {
    try {
      const links = Array.from(document.querySelectorAll('link[rel="stylesheet"]'));
      const tasks = links.map(l => new Promise(resolve => {
        try {
          // If accessible cssRules, we're good; otherwise rely on load event
          if (l.sheet) { try { void l.sheet.cssRules; return resolve(); } catch(e) { /* fallthrough to load */ } }
        } catch (_) {}
        const done = () => { l.removeEventListener('load', done); l.removeEventListener('error', done); resolve(); };
        // If it already fired, setTimeout 0 ensures async resolve
        l.addEventListener('load', done, { once: true });
        l.addEventListener('error', done, { once: true });
      }));
      return Promise.all(tasks);
    } catch(_) {
      return Promise.resolve();
    }
  }

  function showPreloader() {
    const p = getPreloader();
    if (!p) return;
    if (p.style.display !== 'flex') {
      p.style.display = 'flex';
      shownAt = performance.now();
    }
    p.style.opacity = '1';
    if (html) html.classList.add('loading');
  }

  function canHide() {
    // Hide when navigation finished (initial load or Barba) and no pending tasks
    return (winLoaded || barbaDone) && pending.size === 0;
  }

  function hidePreloader(force=false) {
    if (!force && !canHide()) return; // wait until ready
    const p = getPreloader();
    if (!p) return;
    const minShow = 250; // ensure at least 250ms visible to avoid flicker
    const elapsed = performance.now() - shownAt;
    const delay = Math.max(0, minShow - elapsed);
    setTimeout(() => {
      p.style.opacity = '0';
      setTimeout(() => { p.style.display = 'none'; }, 120);
      if (html) html.classList.remove('loading');
    }, delay);
  }

  function tryHide() {
    if (canHide()) hidePreloader();
  }

  // Allow pages to register async tasks that must complete before hiding
  function waitFor(label, promiseLike) {
    try { showPreloader(); } catch(_) {}
    const token = { label: String(label||'task') };
    pending.add(token);
    Promise.allSettled([promiseLike]).catch(()=>{}).finally(() => {
      pending.delete(token);
      tryHide();
    });
    return token;
  }

  // expose for other scripts
  window.__preloader = { show: showPreloader, hide: () => hidePreloader(true), waitFor };

  try { if (html) html.classList.add('loading'); } catch(_) {}
  showPreloader();

  // Initial full window load completes static assets
  window.addEventListener('load', () => {
    // On initial load, also make sure any inline backgrounds are ready
    waitFor('initial:assets', (async () => {
      try { await nextPaint(); } catch(_) {}
      await Promise.all([ waitForImages(document.body), waitForStyleSheets() ]);
    })());
    winLoaded = true;
    tryHide();
  });

  // Also wait for web fonts when available
  try {
    if (document.fonts && document.fonts.ready && document.fonts.ready.then) {
      waitFor('fonts', document.fonts.ready);
    }
  } catch(_) {}

  // Barba SPA transitions
  document.addEventListener('barba:before', () => {
    barbaDone = false;
    showPreloader();
  });
  document.addEventListener('barba:after', () => {
    // Wait for the new container's assets before hiding
    const container = document.querySelector('[data-barba="container"]') || document.body;
    waitFor('barba:assets', (async () => {
      try { await nextPaint(); } catch(_) {}
      await Promise.all([ waitForImages(container), waitForStyleSheets() ]);
    })());
    barbaDone = true;
    tryHide();
  });

  // Safety timeout
  setTimeout(() => {
    pending.clear();
    hidePreloader(true);
  }, 12000);
})();
