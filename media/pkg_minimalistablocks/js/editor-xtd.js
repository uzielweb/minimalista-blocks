/**
 * Minimalista Blocks - Universal Editor-XTD Modal Script
 * Supports 4 tabs with live search: Visual Bootstrap 5.3 Grid Builder (rows/cols + drag resize),
 * Pure Bootstrap 5.3 HTML Presets (30), Saved Component Layouts, and Block Shortcodes.
 */
(() => {
  'use strict';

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

  document.addEventListener('DOMContentLoaded', () => {
    const root = document.querySelector('[data-mb-xtd-root]');
    if (!root) {
      return;
    }
    const editorName = root.getAttribute('data-mb-editor') || '';
    const searchInput = root.querySelector('[data-mb-xtd-search]');
    const gridStage = root.querySelector('[data-mb-xtd-grid-stage]');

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

    root.addEventListener('click', (event) => {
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
