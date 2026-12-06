/**
 * Minimalista Blocks - Universal Editor-XTD Modal Script
 * Supports 4 tabs with live search + quick wizard for Video and Map embeds:
 * Visual Bootstrap 5.3 Grid Builder, Pure Bootstrap 5.3 Presets, Saved Layouts, and Block Shortcodes.
 */
(() => {
  'use strict';

  function t(key, fallback) {
    if (window.Joomla && window.Joomla.Text && typeof window.Joomla.Text._ === 'function') {
      const val = window.Joomla.Text._(key);
      if (val && val !== key) {
        return val;
      }
    }
    return fallback || key;
  }

  function escAttr(str) {
    return String(str || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
  }

  function insertIntoEditor(editorName, html) {
    if (window.Joomla && window.Joomla.editors && window.Joomla.editors.instances && window.Joomla.editors.instances[editorName]) {
      window.Joomla.editors.instances[editorName].replaceSelection(html);
      return true;
    }
    if (window.parent && window.parent.Joomla && window.parent.Joomla.editors && window.parent.Joomla.editors.instances[editorName]) {
      window.parent.Joomla.editors.instances[editorName].replaceSelection(html);
      return true;
    }
    return false;
  }

  function closeModal() {
    if (window.parent && window.parent.Joomla && window.parent.Joomla.Modal && window.parent.Joomla.Modal.getCurrent()) {
      window.parent.Joomla.Modal.getCurrent().close();
    }
  }

  function buildVideoRatioHtml(rawUrl, ratio) {
    let val = (rawUrl || '').trim();
    let customTitle = '';
    if (/<iframe\b/i.test(val)) {
      const tmp = document.createElement('div');
      tmp.innerHTML = val;
      const ifr = tmp.querySelector('iframe');
      if (ifr) {
        val = (ifr.getAttribute('src') || val).trim();
        customTitle = (ifr.getAttribute('title') || '').trim();
      }
    }
    const cls = ratio === '9x16'
      ? 'ratio my-3 rounded overflow-hidden mx-auto" style="--bs-aspect-ratio:177.78%;max-width:420px;'
      : 'ratio ratio-' + ratio + ' my-3 rounded overflow-hidden';

    const ytMatch = val.match(/(?:youtube\.com\/(?:watch\?.*v=|embed\/|shorts\/|live\/)|youtu\.be\/)([a-zA-Z0-9_-]{6,})/);
    const attrs = 'width="1280" height="720" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen loading="lazy"';
    if (ytMatch) {
      return '<div class="' + cls + '"><iframe ' + attrs + ' src="https://www.youtube.com/embed/' + ytMatch[1] + '" title="' + escAttr(customTitle || 'YouTube') + '"></iframe></div>';
    }
    const vmMatch = val.match(/vimeo\.com\/(?:video\/)?(\d+)(?:\/([a-zA-Z0-9]+))?/);
    if (vmMatch) {
      const h = vmMatch[2] ? '?h=' + vmMatch[2] : '';
      return '<div class="' + cls + '"><iframe ' + attrs + ' src="https://player.vimeo.com/video/' + vmMatch[1] + h + '" title="' + escAttr(customTitle || 'Vimeo') + '"></iframe></div>';
    }
    if (/\.(mp4|webm|ogg)(\?|#|$)/i.test(val) || val.startsWith('images/') || val.startsWith('/')) {
      return '<div class="' + cls + '"><video class="w-100 h-100" controls playsinline preload="metadata"><source src="' + escAttr(val) + '"></video></div>';
    }
    return '<div class="' + cls + '"><iframe ' + attrs + ' src="' + escAttr(val) + '" title="' + escAttr(customTitle || 'Video') + '"></iframe></div>';
  }

  function buildMapRatioHtml(rawInput, ratio) {
    const val = (rawInput || '').trim() || 'Sao Paulo, Brasil';
    const cls = ratio === '9x16'
      ? 'ratio my-3 rounded overflow-hidden mx-auto" style="--bs-aspect-ratio:177.78%;max-width:420px;'
      : 'ratio ratio-' + ratio + ' my-3 rounded overflow-hidden';

    let src = 'https://maps.google.com/maps?q=' + encodeURIComponent(val) + '&z=15&output=embed';
    const ifrMatch = val.match(/src=["']([^"']+)["']/i);
    if (ifrMatch) {
      src = ifrMatch[1];
    } else if (/openstreetmap\.org\/[^#]*#map=(\d+)\/(-?\d+(?:\.\d+)?)\/(-?\d+(?:\.\d+)?)/i.test(val)) {
      const om = val.match(/openstreetmap\.org\/[^#]*#map=(\d+)\/(-?\d+(?:\.\d+)?)\/(-?\d+(?:\.\d+)?)/i);
      const z = Math.max(2, Math.min(18, parseInt(om[1], 10) || 15));
      const lat = parseFloat(om[2]);
      const lng = parseFloat(om[3]);
      const delta = Math.max(0.001, Math.min(20, 180 / Math.pow(2, z + 1)));
      const bbox = (lng - delta).toFixed(5) + '%2C' + (lat - delta).toFixed(5) + '%2C' + (lng + delta).toFixed(5) + '%2C' + (lat + delta).toFixed(5);
      src = 'https://www.openstreetmap.org/export/embed.html?bbox=' + bbox + '&layer=mapnik&marker=' + lat + '%2C' + lng;
    } else if (/output=embed|maps\/embed|openstreetmap\.org\/export\/embed/i.test(val)) {
      src = val;
    }

    return '<div class="' + cls + '"><iframe src="' + escAttr(src) + '" title="' + escAttr(val.slice(0, 80)) + '" loading="lazy"></iframe></div>';
  }

  document.addEventListener('DOMContentLoaded', () => {
    const root = document.querySelector('[data-mb-xtd-root]');
    if (!root) {
      return;
    }
    const editorName = root.getAttribute('data-mb-editor') || '';
    const searchInput = root.querySelector('[data-mb-xtd-search]');
    const gridStage = root.querySelector('[data-mb-xtd-grid-stage]');
    const wizardBox = root.querySelector('[data-mb-xtd-wizard-box]');
    const wizHeading = root.querySelector('[data-mb-xtd-wiz-heading]');
    const wizInput = root.querySelector('[data-mb-xtd-wiz-input]');
    const wizRatio = root.querySelector('[data-mb-xtd-wiz-ratio]');
    const wizConsent = root.querySelector('[data-mb-xtd-wiz-consent]');
    let wizType = 'video';

    if (gridStage && window.MinimalistaGridBuilder && typeof window.MinimalistaGridBuilder.init === 'function') {
      window.MinimalistaGridBuilder.init(gridStage, (html) => {
        if (insertIntoEditor(editorName, html)) {
          closeModal();
        }
      });
    }

    root.querySelectorAll('[data-mb-xtd-tab]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = btn.getAttribute('data-mb-xtd-tab');
        root.querySelectorAll('[data-mb-xtd-tab]').forEach((b) => b.classList.toggle('active', b === btn));
        root.querySelectorAll('[data-mb-xtd-pane]').forEach((p) => {
          p.hidden = p.getAttribute('data-mb-xtd-pane') !== target;
        });
      });
    });

    function applyFilters() {
      const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
      root.querySelectorAll('[data-mb-xtd-pane]').forEach((pane) => {
        const activePill = pane.querySelector('.mb-xtd-cat-pill.active');
        const activeCat = activePill ? (activePill.getAttribute('data-mb-xtd-cat-value') || '') : '';
        pane.querySelectorAll('[data-mb-xtd-card]').forEach((card) => {
          const haystack = (card.getAttribute('data-mb-xtd-card') || '').toLowerCase();
          const cardCat = card.getAttribute('data-mb-xtd-cat') || '';
          const matchSearch = query === '' || haystack.includes(query);
          const matchCat = activeCat === '' || cardCat === activeCat;
          card.hidden = !(matchSearch && matchCat);
        });
      });
    }

    root.querySelectorAll('[data-mb-xtd-cat-filter]').forEach((bar) => {
      bar.addEventListener('click', (event) => {
        const pill = event.target.closest('.mb-xtd-cat-pill');
        if (!pill) {
          return;
        }
        bar.querySelectorAll('.mb-xtd-cat-pill').forEach((p) => p.classList.toggle('active', p === pill));
        applyFilters();
      });
    });

    if (searchInput) {
      searchInput.addEventListener('input', applyFilters);
    }

    root.querySelector('[data-mb-xtd-wiz-close]')?.addEventListener('click', () => {
      if (wizardBox) {
        wizardBox.hidden = true;
      }
    });

    root.addEventListener('click', (event) => {
      const wizOpen = event.target.closest('[data-mb-xtd-wizard]');
      if (wizOpen && wizardBox) {
        wizType = wizOpen.getAttribute('data-mb-xtd-wizard') || 'video';
        wizardBox.hidden = false;
        if (wizHeading) {
          wizHeading.textContent = wizType === 'map'
            ? t('PLG_EDITORSXTD_MINIMALISTABLOCKS_WIZ_TITLE_MAP', 'Configure Map')
            : t('PLG_EDITORSXTD_MINIMALISTABLOCKS_WIZ_TITLE_VIDEO', 'Configure Video');
        }
        if (wizInput) {
          wizInput.value = '';
          wizInput.placeholder = wizType === 'map'
            ? t('PLG_EDITORSXTD_MINIMALISTABLOCKS_WIZ_PH_MAP', 'Address or Google Maps / OSM URL...')
            : t('PLG_EDITORSXTD_MINIMALISTABLOCKS_WIZ_PH_VIDEO', 'YouTube, Vimeo or MP4 URL...');
          wizInput.focus();
        }
        wizardBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        return;
      }

      const wizInsertBtn = event.target.closest('[data-mb-xtd-wiz-insert]');
      if (wizInsertBtn) {
        const mode = wizInsertBtn.getAttribute('data-mb-xtd-wiz-insert');
        const val = (wizInput?.value || '').trim();
        const ratio = wizRatio?.value || '16x9';
        const consent = wizConsent?.value || '0';
        let output = '';

        if (mode === 'html') {
          output = wizType === 'map'
            ? buildMapRatioHtml(val, ratio)
            : buildVideoRatioHtml(val || 'https://www.youtube.com/watch?v=aqz-KE-bpKQ', ratio);
        } else if (wizType === 'map') {
          const isLink = /^https?:\/\/|<iframe/i.test(val);
          const attr = isLink
            ? 'map_url="' + escAttr(val) + '"'
            : 'address="' + escAttr(val || 'Av. Paulista, 1000, Sao Paulo') + '"';
          output = '{mblock type="map" ' + attr + ' ratio="' + escAttr(ratio) + '" require_consent="' + escAttr(consent) + '"}{/mblock}';
        } else {
          output = '{mblock type="video" url="' + escAttr(val || 'https://www.youtube.com/watch?v=aqz-KE-bpKQ') + '" ratio="' + escAttr(ratio) + '" require_consent="' + escAttr(consent) + '"}{/mblock}';
        }

        if (output && insertIntoEditor(editorName, output)) {
          closeModal();
        }
        return;
      }

      const insertBtn = event.target.closest('[data-mb-insert-snippet]');
      if (!insertBtn) {
        return;
      }
      const tplId = insertBtn.getAttribute('data-mb-insert-snippet');
      const tpl = tplId ? document.getElementById(tplId) : null;
      const snippet = tpl ? tpl.value : (insertBtn.getAttribute('data-mb-raw-snippet') || '');
      if (snippet && insertIntoEditor(editorName, snippet)) {
        closeModal();
      }
    });
  });
})();
