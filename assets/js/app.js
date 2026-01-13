/* WebKyy JS - tiny helpers for UI components */
(() => {
  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

  // ---------- Theme ----------
  // ---------- Theme ----------
  const THEME_KEY = 'webkyy:theme'; // 'light' | 'dark' | null (system)
  const media = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;

  function systemTheme() {
    return media && media.matches ? 'dark' : 'light';
  }

  function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    // Update toggle icon + label
    const isDark = theme === 'dark';
    $$('[data-theme-toggle]').forEach((btn) => {
      const icon = btn.querySelector('[data-theme-icon]') || btn;
      // If button contains dedicated icon span, update only that
      if (icon) icon.textContent = isDark ? '☀' : '☾';
      btn.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
      btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
      btn.dataset.themeState = isDark ? 'dark' : 'light';
    });

    // Keep browser UI color closer to theme (mobile address bar, etc.)
    const meta = document.querySelector('meta[name="theme-color"]');
    if (meta) meta.setAttribute('content', isDark ? '#070a14' : '#eef2ff');
  }

  function getSavedTheme() {
    const v = localStorage.getItem(THEME_KEY);
    return v === 'dark' || v === 'light' ? v : null;
  }

  function setTheme(next, persist = true) {
    const theme = next === 'dark' || next === 'light' ? next : systemTheme();
    if (persist) localStorage.setItem(THEME_KEY, theme);
    applyTheme(theme);
  }

  // Initial theme: saved > system
  try {
    const saved = getSavedTheme();
    applyTheme(saved || systemTheme());

    // If user has not explicitly chosen a theme, follow system changes
    if (!saved && media) {
      media.addEventListener?.('change', () => applyTheme(systemTheme()));
      // Safari < 14
      media.addListener?.(() => applyTheme(systemTheme()));
    }
  } catch (e) {
    applyTheme(systemTheme());
  }

  $$('[data-theme-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const current = document.documentElement.getAttribute('data-theme') || systemTheme();
      const next = current === 'dark' ? 'light' : 'dark';
      setTheme(next, true);
    });
  });


  // ---------- Mobile menu ----------
  const mobile = $('#mobileMenu');
  const mobileBtn = $('[data-mobile-toggle]');
  function setMobileOpen(open) {
    if (!mobile || !mobileBtn) return;
    mobile.hidden = !open;
    mobileBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.style.overflow = open ? 'hidden' : '';
  }
  if (mobileBtn && mobile) {
    mobileBtn.addEventListener('click', () => setMobileOpen(mobile.hidden));
    // Close on outside click
    document.addEventListener('click', (e) => {
      if (mobile.hidden) return;
      const t = e.target;
      if (!(t instanceof Element)) return;
      if (t.closest('#mobileMenu') || t.closest('[data-mobile-toggle]')) return;
      setMobileOpen(false);
    });
    // Close on link click
    $$('#mobileMenu a').forEach((a) => a.addEventListener('click', () => setMobileOpen(false)));
    // Close on Escape
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') setMobileOpen(false);
    });
  }

  // ---------- Dropdown ----------
  function closeAllDropdowns(except) {
    $$('[data-dropdown]').forEach((dd) => {
      if (except && dd === except) return;
      dd.classList.remove('is-open');
      const trigger = $('.dropdown__trigger', dd);
      if (trigger) trigger.setAttribute('aria-expanded', 'false');
    });
  }

  $$('[data-dropdown]').forEach((dd) => {
    const trigger = $('.dropdown__trigger', dd);
    if (!trigger) return;

    trigger.addEventListener('click', (e) => {
      e.stopPropagation();
      const open = dd.classList.toggle('is-open');
      closeAllDropdowns(open ? dd : null);
      trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    dd.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        dd.classList.remove('is-open');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.focus();
      }
    });
  });

  document.addEventListener('click', () => closeAllDropdowns(null));

  // ---------- Toasts ----------
  const toastRoot = $('[data-toasts]');
  function toast(message, opts = {}) {
    if (!toastRoot) return;
    const duration = Number.isFinite(opts.duration) ? opts.duration : 3200;

    const el = document.createElement('div');
    el.className = 'toast';
    el.innerHTML = `
      <div class="toast__msg">${String(message)}</div>
      <button class="toast__close" type="button" aria-label="Tutup">✕</button>
    `;

    const close = () => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(8px)';
      setTimeout(() => el.remove(), 160);
    };

    $('.toast__close', el).addEventListener('click', close);
    toastRoot.appendChild(el);

    if (duration > 0) {
      setTimeout(close, duration);
    }
  }

  document.addEventListener('click', (e) => {
    const t = e.target;
    if (!(t instanceof Element)) return;
    const msg = t.getAttribute('data-toast');
    if (msg) toast(msg);
  });

  // ---------- Modal ----------
  const modal = $('[data-modal]');
  const modalBody = $('[data-modal-body]');
  const modalTitle = $('#modalTitle');
  let modalOnOkay = null;

  function openModal({ title = 'Modal', html = '', onOkay = null } = {}) {
    if (!modal || !modalBody || !modalTitle) return;
    modalTitle.textContent = title;
    modalBody.innerHTML = html;
    modalOnOkay = typeof onOkay === 'function' ? onOkay : null;
    modal.hidden = false;
    document.body.style.overflow = 'hidden';
    // Focus close button
    const closeBtn = $('[data-modal-close]', modal);
    if (closeBtn) closeBtn.focus();
  }

  function closeModal() {
    if (!modal) return;
    modal.hidden = true;
    document.body.style.overflow = '';
    modalOnOkay = null;
  }

  if (modal) {
    $$('[data-modal-close]', modal).forEach((b) => b.addEventListener('click', closeModal));
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !modal.hidden) closeModal();
    });

    const okay = $('[data-modal-okay]', modal);
    if (okay) {
      okay.addEventListener('click', () => {
        if (modalOnOkay) {
          try { modalOnOkay(); } catch (_) {}
        }
        closeModal();
      });
    }
  }

  document.addEventListener('click', (e) => {
    const t = e.target;
    if (!(t instanceof Element)) return;
    if (t.matches('[data-modal-open]')) {
      const html = t.getAttribute('data-modal-content') || '<p class="muted">(Kosong)</p>';
      openModal({ title: 'WebKyy', html });
    }
  });

  // ---------- Tabs ----------
  $$('[data-tabs]').forEach((root) => {
    const tabs = $$('[data-tab]', root);
    const panels = $$('[data-panel]', root);

    function activate(key) {
      tabs.forEach((t) => {
        const on = t.getAttribute('data-tab') === key;
        t.setAttribute('aria-selected', on ? 'true' : 'false');
        t.classList.toggle('is-active', on);
      });
      panels.forEach((p) => {
        p.hidden = p.getAttribute('data-panel') !== key;
      });
    }

    tabs.forEach((t) => {
      t.addEventListener('click', () => activate(t.getAttribute('data-tab')));
    });
  });

  // ---------- Accordion ----------
  $$('[data-accordion]').forEach((acc) => {
    const heads = $$('.accordion__head', acc);
    heads.forEach((head) => {
      head.addEventListener('click', () => {
        const body = head.nextElementSibling;
        if (!(body instanceof HTMLElement)) return;
        const open = !body.hidden;
        // close others
        $$('.accordion__body', acc).forEach((b) => (b.hidden = true));
        if (!open) body.hidden = false;
      });
    });
  });

  // ---------- Scroll top ----------
  $$('[data-scroll-top]').forEach((btn) => {
    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  });

  // ---------- Public API ----------
  window.WebKyy = {
    toast,
    modal: ({ title, html, onOkay } = {}) => openModal({ title, html, onOkay }),
  };
})();
