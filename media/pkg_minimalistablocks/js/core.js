/**
 * Minimalista Blocks - Core Frontend Engine
 * Handles Colour Mode (Light/Dark/Auto), LGPD/GDPR Consent Gate,
 * Entrance Animations, and Scroll Parallax (respecting prefers-reduced-motion).
 */
(() => {
  'use strict';

  const STORAGE_THEME = 'mblocks_colour_mode';
  const STORAGE_CONSENT = 'mblocks_consent';

  function getText(key) {
    if (window.Joomla && window.Joomla.Text && typeof window.Joomla.Text._ === 'function') {
      return window.Joomla.Text._(key);
    }
    return key;
  }

  /* 1. Colour Mode Switcher */
  function resolveTheme(mode) {
    if (mode === 'light' || mode === 'dark') {
      return mode;
    }
    return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }

  function applyColourMode(mode) {
    const resolved = resolveTheme(mode);
    document.documentElement.setAttribute('data-bs-theme', resolved);
    document.querySelectorAll('[data-mb-colour-btn]').forEach((btn) => {
      const active = btn.getAttribute('data-mb-colour-btn') === mode;
      btn.setAttribute('aria-pressed', active ? 'true' : 'false');
      btn.classList.toggle('active', active);
    });
  }

  function initColourMode() {
    const colourButtons = document.querySelectorAll('[data-mb-colour-btn]');
    if (!colourButtons.length) {
      return;
    }

    let saved = '';
    try {
      saved = localStorage.getItem(STORAGE_THEME) || '';
    } catch (err) {
      console.error(err);
    }
    if (saved === 'light' || saved === 'dark') {
      applyColourMode(saved);
    }

    document.addEventListener('click', (event) => {
      const btn = event.target.closest('[data-mb-colour-btn]');
      if (!btn) {
        return;
      }
      const mode = btn.getAttribute('data-mb-colour-btn') || 'auto';
      try {
        localStorage.setItem(STORAGE_THEME, mode);
      } catch (err) {
        console.error(err);
      }
      applyColourMode(mode);
    });

    if (window.matchMedia) {
      window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
        try {
          if (localStorage.getItem(STORAGE_THEME) === 'auto') {
            applyColourMode('auto');
          }
        } catch (err) {
          console.error(err);
        }
      });
    }
  }

  /* 2. LGPD / GDPR Consent Gate */
  function getConsentMap() {
    try {
      const raw = localStorage.getItem(STORAGE_CONSENT);
      return raw ? JSON.parse(raw) : {};
    } catch (err) {
      console.error(err);
      return {};
    }
  }

  function saveConsentMap(map) {
    try {
      localStorage.setItem(STORAGE_CONSENT, JSON.stringify(map));
    } catch (err) {
      console.error(err);
    }
  }

  function unlockProvider(provider) {
    document.querySelectorAll(`[data-mb-consent-provider="${CSS.escape(provider)}"]`).forEach((box) => {
      const tpl = box.querySelector('template[data-mb-consent-tpl]');
      if (!tpl) {
        return;
      }
      const clone = tpl.content.cloneNode(true);
      box.replaceWith(clone);
    });
  }

  function initConsentGate() {
    const map = getConsentMap();
    if (map.all === true) {
      document.querySelectorAll('[data-mb-consent-provider]').forEach((box) => {
        unlockProvider(box.getAttribute('data-mb-consent-provider'));
      });
    } else {
      Object.keys(map).forEach((provider) => {
        if (map[provider] === true) {
          unlockProvider(provider);
        }
      });
    }

    const banner = document.getElementById('mblock-consent-banner');
    if (banner && map.decided === true) {
      banner.hidden = true;
    }

    document.addEventListener('click', (event) => {
      const btn = event.target.closest('[data-mb-consent-accept]');
      if (btn) {
        const provider = btn.getAttribute('data-mb-consent-accept');
        const nextMap = getConsentMap();
        if (provider === 'all') {
          nextMap.all = true;
          nextMap.decided = true;
          saveConsentMap(nextMap);
          document.querySelectorAll('[data-mb-consent-provider]').forEach((box) => {
            unlockProvider(box.getAttribute('data-mb-consent-provider'));
          });
          if (banner) {
            banner.hidden = true;
          }
        } else if (provider) {
          nextMap[provider] = true;
          saveConsentMap(nextMap);
          unlockProvider(provider);
        }
        return;
      }

      const rejectBtn = event.target.closest('[data-mb-consent-reject]');
      if (rejectBtn) {
        const nextMap = getConsentMap();
        nextMap.all = false;
        nextMap.decided = true;
        saveConsentMap(nextMap);
        if (banner) {
          banner.hidden = true;
        }
        return;
      }

      const reopenBtn = event.target.closest('[data-mb-consent-reopen]');
      if (reopenBtn && banner) {
        banner.hidden = false;
        const focusEl = banner.querySelector('button');
        if (focusEl) {
          focusEl.focus();
        }
      }
    });
  }

  /* 3. Entrance Animations */
  function initAnimations() {
    const elements = document.querySelectorAll('[data-mb-anim]');
    if (!elements.length) {
      return;
    }

    const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduced || !('IntersectionObserver' in window)) {
      elements.forEach((el) => el.classList.add('is-visible'));
      return;
    }

    elements.forEach((el) => {
      if (el.getAttribute('data-mb-anim-trigger') === 'load') {
        requestAnimationFrame(() => el.classList.add('is-visible'));
      }
    });

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        const el = entry.target;
        const trigger = el.getAttribute('data-mb-anim-trigger') || 'once';
        if (trigger === 'load') {
          return;
        }
        if (entry.isIntersecting) {
          el.classList.add('is-visible');
          if (trigger === 'once') {
            observer.unobserve(el);
          }
        } else if (trigger === 'every') {
          el.classList.remove('is-visible');
        }
      });
    }, { threshold: 0.12 });

    elements.forEach((el) => {
      if (el.getAttribute('data-mb-anim-trigger') !== 'load') {
        observer.observe(el);
      }
    });
  }

  /* 4. Scroll Parallax */
  function initParallax() {
    const items = Array.from(document.querySelectorAll('[data-mb-parallax]'));
    if (!items.length) {
      return;
    }
    const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduced) {
      return;
    }

    let ticking = false;
    function update() {
      ticking = false;
      const vh = window.innerHeight || 800;
      const vw = window.innerWidth || 1200;

      items.forEach((el) => {
        const minWidth = parseInt(el.getAttribute('data-mb-px-minw') || '0', 10);
        if (vw < minWidth) {
          el.style.removeProperty('--mb-px-x');
          el.style.removeProperty('--mb-px-y');
          el.style.removeProperty('--mb-px-scale');
          el.style.removeProperty('--mb-px-rot');
          el.style.removeProperty('--mb-px-opacity');
          return;
        }

        const rect = el.getBoundingClientRect();
        const rawProgress = (vh - rect.top) / (vh + rect.height);
        const progress = Math.max(0, Math.min(1, rawProgress));
        const centered = (progress - 0.5) * 2;
        const axis = el.getAttribute('data-mb-parallax') || 'y';
        const amount = parseFloat(el.getAttribute('data-mb-px-amount') || '30');

        if (axis === 'y') {
          el.style.setProperty('--mb-px-y', `${(centered * amount).toFixed(2)}px`);
        } else if (axis === 'x') {
          el.style.setProperty('--mb-px-x', `${(centered * amount).toFixed(2)}px`);
        } else if (axis === 'scale') {
          const scale = 1 + (progress - 0.5) * (amount / 100);
          el.style.setProperty('--mb-px-scale', scale.toFixed(3));
        } else if (axis === 'rotate') {
          el.style.setProperty('--mb-px-rot', `${(centered * amount).toFixed(2)}deg`);
        } else if (axis === 'fade') {
          el.style.setProperty('--mb-px-opacity', Math.max(0.15, progress).toFixed(3));
        }
      });
    }

    function requestTick() {
      if (!ticking) {
        ticking = true;
        requestAnimationFrame(update);
      }
    }

    window.addEventListener('scroll', requestTick, { passive: true });
    window.addEventListener('resize', requestTick, { passive: true });
    update();
  }

  /* 5. Bootstrap 5.3 Tooltips, Popovers & Auto Toasts */
  function initBootstrapWidgets() {
    if (!window.bootstrap) {
      return;
    }
    if (typeof window.bootstrap.Tooltip === 'function') {
      document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
        window.bootstrap.Tooltip.getOrCreateInstance(el);
      });
    }
    if (typeof window.bootstrap.Popover === 'function') {
      document.querySelectorAll('[data-bs-toggle="popover"]').forEach((el) => {
        window.bootstrap.Popover.getOrCreateInstance(el);
      });
    }
    if (typeof window.bootstrap.Toast === 'function') {
      document.querySelectorAll('.toast[data-mb-auto-toast="1"]').forEach((el) => {
        window.bootstrap.Toast.getOrCreateInstance(el).show();
      });
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    initColourMode();
    initConsentGate();
    initAnimations();
    initParallax();
    initBootstrapWidgets();
    document.documentElement.dataset.mbCoreReady = '1';
  });

  window.MinimalistaBlocksCore = {
    getText,
    applyColourMode,
    unlockProvider
  };
})();
