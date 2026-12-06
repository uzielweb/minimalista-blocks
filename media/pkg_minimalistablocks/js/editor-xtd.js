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

    if (searchInput) {
      searchInput.addEventListener('input', () => {
        const query = searchInput.value.trim().toLowerCase();
        root.querySelectorAll('[data-mb-xtd-card]').forEach((card) => {
          const haystack = (card.getAttribute('data-mb-xtd-card') || '').toLowerCase();
          card.hidden = query !== '' && !haystack.includes(query);
        });
      });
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
