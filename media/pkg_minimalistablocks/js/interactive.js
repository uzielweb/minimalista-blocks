/**
 * Minimalista Blocks - Interactive Frontend Blocks
 * Lightbox, Slideshow, Carousel, Counters, Countdown, Live Opening Hours,
 * Accessible Form Submission & Newsletter AJAX.
 */
(() => {
  'use strict';

  function getText(key) {
    if (window.Joomla && window.Joomla.Text && typeof window.Joomla.Text._ === 'function') {
      return window.Joomla.Text._(key);
    }
    return key;
  }

  /* 1. Lightbox */
  function initLightbox() {
    let dialog = document.getElementById('mblock-lightbox-dialog');
    let activeList = [];
    let activeIndex = 0;

    function ensureDialog() {
      if (dialog) {
        return dialog;
      }
      dialog = document.createElement('dialog');
      dialog.id = 'mblock-lightbox-dialog';
      dialog.className = 'mblock-lightbox';
      dialog.setAttribute('aria-modal', 'true');
      dialog.setAttribute('aria-label', getText('LIB_MBLOCKS_LIGHTBOX_LABEL'));

      const stage = document.createElement('div');
      stage.className = 'mblock-lightbox-stage';

      const closeBtn = document.createElement('button');
      closeBtn.type = 'button';
      closeBtn.className = 'btn btn-light mblock-hit-target align-self-end';
      closeBtn.setAttribute('aria-label', getText('LIB_MBLOCKS_CLOSE'));
      closeBtn.dataset.mbLbClose = '1';
      closeBtn.innerHTML = '<i class="fa-solid fa-xmark" aria-hidden="true"></i>';

      const img = document.createElement('img');
      img.alt = '';
      img.dataset.mbLbImg = '1';

      const caption = document.createElement('p');
      caption.className = 'mb-0 text-center text-light';
      caption.dataset.mbLbCaption = '1';

      const nav = document.createElement('div');
      nav.className = 'd-flex gap-3';

      const prevBtn = document.createElement('button');
      prevBtn.type = 'button';
      prevBtn.className = 'btn btn-outline-light mblock-hit-target';
      prevBtn.setAttribute('aria-label', getText('LIB_MBLOCKS_PREVIOUS'));
      prevBtn.dataset.mbLbPrev = '1';
      prevBtn.innerHTML = '<i class="fa-solid fa-chevron-left" aria-hidden="true"></i>';

      const nextBtn = document.createElement('button');
      nextBtn.type = 'button';
      nextBtn.className = 'btn btn-outline-light mblock-hit-target';
      nextBtn.setAttribute('aria-label', getText('LIB_MBLOCKS_NEXT'));
      nextBtn.dataset.mbLbNext = '1';
      nextBtn.innerHTML = '<i class="fa-solid fa-chevron-right" aria-hidden="true"></i>';

      nav.append(prevBtn, nextBtn);
      stage.append(closeBtn, img, caption, nav);
      dialog.append(stage);
      document.body.append(dialog);

      closeBtn.addEventListener('click', () => dialog.close());
      prevBtn.addEventListener('click', () => showIndex(activeIndex - 1));
      nextBtn.addEventListener('click', () => showIndex(activeIndex + 1));
      dialog.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
          showIndex(activeIndex - 1);
        } else if (e.key === 'ArrowRight') {
          showIndex(activeIndex + 1);
        }
      });

      return dialog;
    }

    function showIndex(idx) {
      if (!activeList.length) {
        return;
      }
      activeIndex = (idx + activeList.length) % activeList.length;
      const item = activeList[activeIndex];
      const dlg = ensureDialog();
      const img = dlg.querySelector('[data-mb-lb-img]');
      const cap = dlg.querySelector('[data-mb-lb-caption]');
      const nav = dlg.querySelector('[data-mb-lb-prev]')?.parentElement;
      if (img) {
        img.src = item.src;
        img.alt = item.alt || '';
      }
      if (cap) {
        cap.textContent = item.caption || '';
      }
      if (nav) {
        nav.hidden = activeList.length <= 1;
      }
    }

    document.addEventListener('click', (event) => {
      const trigger = event.target.closest('[data-mb-lightbox]');
      if (!trigger) {
        return;
      }
      event.preventDefault();
      const group = trigger.getAttribute('data-mb-lightbox') || 'single';
      const nodes = group === 'single'
        ? [trigger]
        : Array.from(document.querySelectorAll(`[data-mb-lightbox="${CSS.escape(group)}"]`));

      activeList = nodes.map((el) => ({
        src: el.getAttribute('data-mb-src') || el.getAttribute('href') || '',
        alt: el.getAttribute('data-mb-alt') || '',
        caption: el.getAttribute('data-mb-caption') || ''
      }));
      const idx = Math.max(0, nodes.indexOf(trigger));
      const dlg = ensureDialog();
      showIndex(idx);
      if (typeof dlg.showModal === 'function') {
        dlg.showModal();
      }
    });
  }

  /* 2. Slideshows & Carousels */
  function initSlideshows() {
    document.querySelectorAll('[data-mb-slideshow]').forEach((root) => {
      const slides = Array.from(root.querySelectorAll('.mblock-slide'));
      if (slides.length <= 1) {
        return;
      }
      let current = 0;
      const intervalMs = parseInt(root.getAttribute('data-mb-interval') || '0', 10);

      function go(nextIdx) {
        slides[current].classList.remove('is-active');
        current = (nextIdx + slides.length) % slides.length;
        slides[current].classList.add('is-active');
        root.querySelectorAll('[data-mb-slide-dot]').forEach((dot, i) => {
          dot.setAttribute('aria-current', i === current ? 'true' : 'false');
          dot.classList.toggle('active', i === current);
        });
      }

      root.addEventListener('click', (e) => {
        if (e.target.closest('[data-mb-slide-prev]')) {
          go(current - 1);
        } else if (e.target.closest('[data-mb-slide-next]')) {
          go(current + 1);
        } else {
          const dot = e.target.closest('[data-mb-slide-dot]');
          if (dot) {
            go(parseInt(dot.getAttribute('data-mb-slide-dot') || '0', 10));
          }
        }
      });

      if (intervalMs > 0) {
        const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!reduced) {
          setInterval(() => go(current + 1), intervalMs);
        }
      }
    });

    document.querySelectorAll('[data-mb-carousel]').forEach((wrap) => {
      const track = wrap.querySelector('.mblock-carousel-track');
      if (!track) {
        return;
      }
      wrap.addEventListener('click', (e) => {
        const step = Math.max(260, track.clientWidth * 0.8);
        if (e.target.closest('[data-mb-car-prev]')) {
          track.scrollBy({ left: -step, behavior: 'smooth' });
        } else if (e.target.closest('[data-mb-car-next]')) {
          track.scrollBy({ left: step, behavior: 'smooth' });
        }
      });
    });
  }

  /* 3. Counters */
  function initCounters() {
    const counters = document.querySelectorAll('[data-mb-counter]');
    if (!counters.length) {
      return;
    }
    const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function animate(el) {
      const target = parseFloat(el.getAttribute('data-mb-counter') || '0');
      const prefix = el.getAttribute('data-mb-prefix') || '';
      const suffix = el.getAttribute('data-mb-suffix') || '';
      const decimals = parseInt(el.getAttribute('data-mb-decimals') || '0', 10);

      if (reduced) {
        el.textContent = `${prefix}${target.toFixed(decimals)}${suffix}`;
        return;
      }

      const start = performance.now();
      const duration = 1100;
      function frame(now) {
        const p = Math.min(1, (now - start) / duration);
        const eased = 1 - Math.pow(1 - p, 3);
        const val = target * eased;
        el.textContent = `${prefix}${val.toFixed(decimals)}${suffix}`;
        if (p < 1) {
          requestAnimationFrame(frame);
        }
      }
      requestAnimationFrame(frame);
    }

    if (!('IntersectionObserver' in window)) {
      counters.forEach(animate);
      return;
    }

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          animate(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.25 });

    counters.forEach((el) => observer.observe(el));
  }

  /* 4. Countdown */
  function initCountdowns() {
    const nodes = document.querySelectorAll('[data-mb-countdown]');
    if (!nodes.length) {
      return;
    }

    function tick(el) {
      const targetIso = el.getAttribute('data-mb-countdown') || '';
      const targetTime = Date.parse(targetIso);
      if (Number.isNaN(targetTime)) {
        return;
      }
      const diff = Math.max(0, Math.floor((targetTime - Date.now()) / 1000));
      const days = Math.floor(diff / 86400);
      const hours = Math.floor((diff % 86400) / 3600);
      const mins = Math.floor((diff % 3600) / 60);
      const secs = diff % 60;

      const dEl = el.querySelector('[data-mb-cd="d"]');
      const hEl = el.querySelector('[data-mb-cd="h"]');
      const mEl = el.querySelector('[data-mb-cd="m"]');
      const sEl = el.querySelector('[data-mb-cd="s"]');
      const srEl = el.querySelector('[data-mb-cd-sr]');

      if (dEl) dEl.textContent = String(days).padStart(2, '0');
      if (hEl) hEl.textContent = String(hours).padStart(2, '0');
      if (mEl) mEl.textContent = String(mins).padStart(2, '0');
      if (sEl) sEl.textContent = String(secs).padStart(2, '0');
      if (srEl) {
        srEl.textContent = `${days} ${getText('LIB_MBLOCKS_DAYS')}, ${hours} ${getText('LIB_MBLOCKS_HOURS')}, ${mins} ${getText('LIB_MBLOCKS_MINUTES')}`;
      }
    }

    nodes.forEach((el) => {
      tick(el);
      setInterval(() => tick(el), 1000);
    });
  }

  /* 5. Live Opening Hours */
  function initHours() {
    document.querySelectorAll('[data-mb-hours-live]').forEach((badge) => {
      const scheduleRaw = badge.getAttribute('data-mb-hours-live') || '[]';
      try {
        const schedule = JSON.parse(scheduleRaw);
        const now = new Date();
        const dayIndex = now.getDay(); // 0=Sun..6=Sat
        const currentMins = now.getHours() * 60 + now.getMinutes();
        let isOpen = false;
        const entry = Array.isArray(schedule) ? schedule.find((item) => Number(item.day) === dayIndex) : null;
        if (entry && entry.open && entry.close) {
          const [oh, om] = String(entry.open).split(':').map(Number);
          const [ch, cm] = String(entry.close).split(':').map(Number);
          const start = oh * 60 + om;
          const end = ch * 60 + cm;
          if (!Number.isNaN(start) && !Number.isNaN(end) && currentMins >= start && currentMins <= end) {
            isOpen = true;
          }
        }
        badge.classList.remove('text-bg-secondary', 'text-bg-success', 'text-bg-danger');
        badge.classList.add(isOpen ? 'text-bg-success' : 'text-bg-danger');
        badge.textContent = getText(isOpen ? 'LIB_MBLOCKS_OPEN_NOW' : 'LIB_MBLOCKS_CLOSED_NOW');
      } catch (err) {
        console.error(err);
      }
    });
  }

  /* 6. Accessible Tabs Fallback Enhancement */
  function initTabs() {
    document.querySelectorAll('[data-mb-tabs]').forEach((wrap) => {
      const tabs = Array.from(wrap.querySelectorAll('[role="tab"]'));
      const panels = Array.from(wrap.querySelectorAll('[role="tabpanel"]'));
      if (!tabs.length) {
        return;
      }

      function activate(tab) {
        const targetId = tab.getAttribute('aria-controls');
        tabs.forEach((t) => {
          const isMe = t === tab;
          t.setAttribute('aria-selected', isMe ? 'true' : 'false');
          t.classList.toggle('active', isMe);
        });
        panels.forEach((p) => {
          const isTarget = p.id === targetId;
          p.hidden = !isTarget;
          p.classList.toggle('show', isTarget);
          p.classList.toggle('active', isTarget);
        });
      }

      tabs.forEach((t) => {
        t.addEventListener('click', () => activate(t));
      });
    });
  }

  /* 7. AJAX Forms (Contact Form & Mailchimp Newsletter) */
  function initAjaxForms() {
    document.addEventListener('submit', async (event) => {
      const form = event.target.closest('form[data-mb-ajax-form]');
      if (!form) {
        return;
      }
      event.preventDefault();
      const statusEl = form.querySelector('[data-mb-form-status]');
      const submitBtn = form.querySelector('[type="submit"]');
      if (submitBtn) {
        submitBtn.disabled = true;
      }

      try {
        const response = await fetch(form.action, {
          method: 'POST',
          body: new FormData(form),
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await response.json();
        if (statusEl) {
          statusEl.hidden = false;
          statusEl.className = `alert mt-3 ${data.success ? 'alert-success' : 'alert-danger'}`;
          statusEl.textContent = data.message || getText(data.success ? 'LIB_MBLOCKS_FORM_SUCCESS' : 'LIB_MBLOCKS_FORM_ERROR');
        }
        if (data.success) {
          form.reset();
        }
      } catch (err) {
        console.error(err);
        if (statusEl) {
          statusEl.hidden = false;
          statusEl.className = 'alert alert-danger mt-3';
          statusEl.textContent = getText('LIB_MBLOCKS_FORM_ERROR');
        }
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
        }
      }
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initLightbox();
    initSlideshows();
    initCounters();
    initCountdowns();
    initHours();
    initTabs();
    initAjaxForms();
  });
})();
