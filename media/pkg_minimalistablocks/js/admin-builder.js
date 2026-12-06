/**
 * Minimalista Blocks - Visual Block Builder, Drag & Drop, Dynamic Column Resize,
 * Multi-Row Bootstrap 5.3 Grid Builder, Bootstrap Studio & Dashboard Filter.
 * 100% i18n via Joomla.Text._() — zero hardcoded UI strings.
 */
(() => {
  'use strict';

  function t(key) {
    if (window.Joomla && window.Joomla.Text && typeof window.Joomla.Text._ === 'function') {
      return window.Joomla.Text._(key);
    }
    return key;
  }

  function createEl(tag, attrs = {}, children = []) {
    const el = document.createElement(tag);
    Object.entries(attrs).forEach(([k, v]) => {
      if (k === 'className') {
        el.className = v;
      } else if (k === 'text') {
        el.textContent = v;
      } else if (v !== null && v !== undefined) {
        el.setAttribute(k, String(v));
      }
    });
    children.forEach((child) => {
      if (typeof child === 'string') {
        el.appendChild(document.createTextNode(child));
      } else if (child) {
        el.appendChild(child);
      }
    });
    return el;
  }

  const GRID_PRESETS = [
    { label: '12', sizes: [12] },
    { label: '6 + 6', sizes: [6, 6] },
    { label: '4 + 4 + 4', sizes: [4, 4, 4] },
    { label: '3 + 3 + 3 + 3', sizes: [3, 3, 3, 3] },
    { label: '8 + 4', sizes: [8, 4] },
    { label: '4 + 8', sizes: [4, 8] }
  ];

  const GAP_OPTIONS = [
    { value: 'g-0', label: 'g-0' },
    { value: 'g-2', label: 'g-2' },
    { value: 'g-3', label: 'g-3' },
    { value: 'g-4', label: 'g-4' },
    { value: 'g-5', label: 'g-5' }
  ];

  const VALIGN_OPTIONS = [
    { value: 'align-items-stretch', label: 'LIB_MBLOCKS_VALIGN_STRETCH' },
    { value: 'align-items-start', label: 'LIB_MBLOCKS_VALIGN_START' },
    { value: 'align-items-center', label: 'LIB_MBLOCKS_VALIGN_CENTER' },
    { value: 'align-items-end', label: 'LIB_MBLOCKS_VALIGN_END' }
  ];

  /**
   * Shared 12-column interactive Bootstrap row canvas with:
   * - Add / delete columns
   * - Presets, gap, vertical alignment
   * - Drag-and-drop column reordering
   * - Dynamic pointer drag-resize on right border (col-md-1..12)
   */
  function renderVisualRowCanvas(rowObj, options) {
    if (!Array.isArray(rowObj.cols) || !rowObj.cols.length) {
      rowObj.cols = [
        { size: 6, content: '', blocks: [] },
        { size: 6, content: '', blocks: [] }
      ];
    }
    rowObj.gap = rowObj.gap || 'g-4';
    rowObj.valign = rowObj.valign || 'align-items-stretch';

    const wrap = createEl('div', { className: 'mb-visual-row-inner' });
    const toolbar = createEl('div', { className: 'mb-grid-toolbar' });

    // Left: Presets + Add Column
    const leftGroup = createEl('div', { className: 'd-flex flex-wrap align-items-center gap-1' });
    leftGroup.appendChild(createEl('span', { className: 'small fw-semibold me-1', text: `${t('COM_MINIMALISTABLOCKS_PRESETS_LABEL')}:` }));
    GRID_PRESETS.forEach((preset) => {
      const btn = createEl('button', {
        type: 'button',
        className: 'btn btn-sm btn-outline-secondary py-0 px-2',
        text: preset.label
      });
      btn.addEventListener('click', () => {
        const oldCols = rowObj.cols || [];
        rowObj.cols = preset.sizes.map((sz, i) => ({
          size: sz,
          content: oldCols[i]?.content || '',
          blocks: Array.isArray(oldCols[i]?.blocks) ? oldCols[i].blocks : []
        }));
        options.onChange();
        drawCanvas();
      });
      leftGroup.appendChild(btn);
    });

    const addColBtn = createEl('button', {
      type: 'button',
      className: 'btn btn-sm btn-primary ms-1',
      text: `+ ${t('COM_MINIMALISTABLOCKS_ADD_BS_COL')}`
    });
    addColBtn.addEventListener('click', () => {
      if (rowObj.cols.length >= 12) {
        return;
      }
      rowObj.cols.push({ size: 4, content: '', blocks: [] });
      options.onChange();
      drawCanvas();
    });
    leftGroup.appendChild(addColBtn);

    // Right: Gap & Valign
    const rightGroup = createEl('div', { className: 'd-flex flex-wrap align-items-center gap-2' });
    const gapSel = createEl('select', { className: 'form-select form-select-sm w-auto' });
    GAP_OPTIONS.forEach((opt) => {
      const o = createEl('option', { value: opt.value, text: opt.label });
      if (rowObj.gap === opt.value) {
        o.selected = true;
      }
      gapSel.appendChild(o);
    });
    gapSel.addEventListener('change', () => {
      rowObj.gap = gapSel.value;
      options.onChange();
    });

    const valignSel = createEl('select', { className: 'form-select form-select-sm w-auto' });
    VALIGN_OPTIONS.forEach((opt) => {
      const o = createEl('option', { value: opt.value, text: t(opt.label) });
      if (rowObj.valign === opt.value) {
        o.selected = true;
      }
      valignSel.appendChild(o);
    });
    valignSel.addEventListener('change', () => {
      rowObj.valign = valignSel.value;
      options.onChange();
    });

    rightGroup.append(gapSel, valignSel);
    toolbar.append(leftGroup, rightGroup);

    const canvas = createEl('div', { className: 'mb-grid-row-canvas' });
    let dragColIdx = -1;

    function drawCanvas() {
      canvas.innerHTML = '';
      rowObj.cols.forEach((col, cIdx) => {
        col.size = Math.max(1, Math.min(12, parseInt(col.size || 6, 10)));
        if (!Array.isArray(col.blocks)) {
          col.blocks = [];
        }

        const colBox = createEl('div', {
          className: 'mb-grid-col-box',
          draggable: 'true',
          style: `--mb-col-span:${col.size};`
        });

        // Drag-and-drop column reordering (isolated from parent block card drag)
        colBox.addEventListener('dragstart', (e) => {
          e.stopPropagation();
          dragColIdx = cIdx;
          colBox.classList.add('is-col-dragging');
          if (e.dataTransfer) {
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', `col:${cIdx}`);
          }
        });
        colBox.addEventListener('dragend', (e) => {
          e.stopPropagation();
          dragColIdx = -1;
          colBox.classList.remove('is-col-dragging');
          canvas.querySelectorAll('.is-col-drag-over').forEach((n) => n.classList.remove('is-col-drag-over'));
        });
        colBox.addEventListener('dragover', (e) => {
          if (dragColIdx !== -1) {
            e.preventDefault();
            e.stopPropagation();
            if (dragColIdx !== cIdx) {
              colBox.classList.add('is-col-drag-over');
            }
          }
        });
        colBox.addEventListener('dragleave', (e) => {
          e.stopPropagation();
          colBox.classList.remove('is-col-drag-over');
        });
        colBox.addEventListener('drop', (e) => {
          if (dragColIdx !== -1) {
            e.preventDefault();
            e.stopPropagation();
            colBox.classList.remove('is-col-drag-over');
            if (dragColIdx !== cIdx) {
              const [moved] = rowObj.cols.splice(dragColIdx, 1);
              rowObj.cols.splice(cIdx, 0, moved);
              dragColIdx = -1;
              options.onChange();
              drawCanvas();
            }
          }
        });

        const head = createEl('div', { className: 'mb-grid-col-head' });
        const sizeBadge = createEl('span', { className: 'badge text-bg-primary font-monospace', text: `col-md-${col.size}` });
        const colDragIcon = createEl('span', { className: 'mb-drag-handle', title: t('COM_MINIMALISTABLOCKS_DRAG_REORDER') }, [
          createEl('i', { className: 'fa-solid fa-grip-vertical', 'aria-hidden': 'true' })
        ]);

        const btnMinus = createEl('button', { type: 'button', className: 'btn btn-sm btn-outline-secondary py-0 px-1', text: '-' });
        const btnPlus = createEl('button', { type: 'button', className: 'btn btn-sm btn-outline-secondary py-0 px-1', text: '+' });
        const btnDelCol = createEl('button', {
          type: 'button',
          className: 'btn btn-sm btn-outline-danger py-0 px-1',
          title: t('COM_MINIMALISTABLOCKS_DELETE_COL')
        }, [createEl('i', { className: 'fa-solid fa-trash', 'aria-hidden': 'true' })]);

        btnDelCol.disabled = rowObj.cols.length <= 1;

        btnMinus.addEventListener('click', (e) => {
          e.stopPropagation();
          if (col.size > 1) {
            col.size -= 1;
            options.onChange();
            drawCanvas();
          }
        });
        btnPlus.addEventListener('click', (e) => {
          e.stopPropagation();
          if (col.size < 12) {
            col.size += 1;
            options.onChange();
            drawCanvas();
          }
        });
        btnDelCol.addEventListener('click', (e) => {
          e.stopPropagation();
          if (rowObj.cols.length > 1) {
            rowObj.cols.splice(cIdx, 1);
            options.onChange();
            drawCanvas();
          }
        });

        const leftHead = createEl('div', { className: 'd-flex align-items-center gap-1' }, [colDragIcon, sizeBadge]);
        const rightHead = createEl('div', { className: 'd-flex align-items-center gap-1' }, [btnMinus, btnPlus, btnDelCol]);
        head.append(leftHead, rightHead);

        const body = createEl('div', { className: 'mb-grid-col-body' });
        const area = createEl('textarea', {
          className: 'form-control form-control-sm font-monospace',
          rows: 3,
          placeholder: t('COM_MINIMALISTABLOCKS_COL_CONTENT_PLACEHOLDER')
        });
        area.value = col.content || '';
        area.addEventListener('input', () => {
          col.content = area.value;
          options.onChange();
        });
        body.appendChild(area);

        // Nested blocks inside column (when inside BlockbuilderField)
        if (options.allowNestedBlocks) {
          if (col.blocks.length) {
            const nestedWrap = createEl('div', { className: 'd-flex flex-column gap-1' });
            col.blocks.forEach((nBlk, nIdx) => {
              const nDef = (options.catalog || {})[nBlk.type] || { label: nBlk.type, icon: 'fa-solid fa-cube' };
              const nItem = createEl('div', { className: 'mb-nested-item' }, [
                createEl('span', { className: 'text-truncate' }, [
                  createEl('i', { className: `${nDef.icon || 'fa-solid fa-cube'} text-primary me-1`, 'aria-hidden': 'true' }),
                  createEl('span', { text: t(nDef.label || nBlk.type) })
                ]),
                createEl('button', {
                  type: 'button',
                  className: 'btn btn-sm btn-outline-danger py-0 px-1',
                  title: t('LIB_MBLOCKS_REMOVE')
                }, [createEl('i', { className: 'fa-solid fa-xmark', 'aria-hidden': 'true' })])
              ]);
              nItem.querySelector('button').addEventListener('click', () => {
                col.blocks.splice(nIdx, 1);
                options.onChange();
                drawCanvas();
              });
              nestedWrap.appendChild(nItem);
            });
            body.appendChild(nestedWrap);
          }

          const addNestedBtn = createEl('button', {
            type: 'button',
            className: 'btn btn-sm btn-outline-primary py-1',
            text: `+ ${t('COM_MINIMALISTABLOCKS_NESTED_BLOCKS')}`
          });
          addNestedBtn.addEventListener('click', () => {
            if (typeof options.onPickNestedBlock === 'function') {
              options.onPickNestedBlock(col, drawCanvas);
            }
          });
          body.appendChild(addNestedBtn);
        }

        // Dynamic right-edge drag resize handle (col-md-1..12)
        const resizeHandle = createEl('div', {
          className: 'mb-col-resize-handle',
          title: t('COM_MINIMALISTABLOCKS_COL_RESIZE_HINT')
        });

        resizeHandle.addEventListener('pointerdown', (e) => {
          e.preventDefault();
          e.stopPropagation();
          colBox.setAttribute('draggable', 'false');
          colBox.classList.add('is-resizing');

          const startX = e.clientX;
          const startSize = col.size;
          const canvasWidth = Math.max(240, canvas.getBoundingClientRect().width);
          const colUnit = canvasWidth / 12;

          function onMove(mv) {
            const deltaCols = Math.round((mv.clientX - startX) / colUnit);
            const nextSize = Math.max(1, Math.min(12, startSize + deltaCols));
            if (nextSize !== col.size) {
              col.size = nextSize;
              colBox.style.setProperty('--mb-col-span', String(nextSize));
              sizeBadge.textContent = `col-md-${nextSize}`;
            }
          }

          function onUp() {
            window.removeEventListener('pointermove', onMove);
            window.removeEventListener('pointerup', onUp);
            window.removeEventListener('pointercancel', onUp);
            colBox.classList.remove('is-resizing');
            colBox.setAttribute('draggable', 'true');
            options.onChange();
          }

          window.addEventListener('pointermove', onMove);
          window.addEventListener('pointerup', onUp);
          window.addEventListener('pointercancel', onUp);
        });

        colBox.append(head, body, resizeHandle);
        canvas.appendChild(colBox);
      });
    }

    drawCanvas();
    wrap.append(toolbar, canvas);
    return wrap;
  }

  /**
   * Standalone Multi-Row Bootstrap 5.3 Grid Builder (used in editors-xtd & Bootstrap Studio).
   */
  function initVisualGridBuilder(container, onInsertHtml) {
    if (!container) {
      return;
    }

    const rows = [
      {
        gap: 'g-4',
        valign: 'align-items-stretch',
        cols: [
          { size: 6, content: '<p>Coluna 1</p>', blocks: [] },
          { size: 6, content: '<p>Coluna 2</p>', blocks: [] }
        ]
      }
    ];

    // Localize default sample text when available
    if (window.Joomla?.Text?._) {
      const c1 = t('LIB_MBLOCKS_SAMPLE_COL_1');
      const c2 = t('LIB_MBLOCKS_SAMPLE_COL_2');
      if (c1 !== 'LIB_MBLOCKS_SAMPLE_COL_1') rows[0].cols[0].content = `<p>${c1}</p>`;
      if (c2 !== 'LIB_MBLOCKS_SAMPLE_COL_2') rows[0].cols[1].content = `<p>${c2}</p>`;
    }

    container.innerHTML = '';

    const topBar = createEl('div', { className: 'd-flex flex-wrap justify-content-between align-items-center gap-2 mb-3' });
    const addRowBtn = createEl('button', {
      type: 'button',
      className: 'btn btn-sm btn-outline-primary',
      text: `+ ${t('COM_MINIMALISTABLOCKS_ADD_BS_ROW')}`
    });
    const insertHtmlBtn = createEl('button', {
      type: 'button',
      className: 'btn btn-sm btn-primary',
      text: t('COM_MINIMALISTABLOCKS_INSERT_GRID_HTML')
    });
    topBar.append(addRowBtn, insertHtmlBtn);

    const rowsHost = createEl('div');
    container.append(topBar, rowsHost);

    function buildHtml() {
      return rows.map((row) => {
        const colsHtml = (row.cols || []).map((col) => {
          const sz = Math.max(1, Math.min(12, parseInt(col.size || 6, 10)));
          const inner = (col.content || '').trim() || '<p></p>';
          return `  <div class="col-12 col-md-${sz}">\n    ${inner}\n  </div>`;
        }).join('\n');
        return `<div class="row ${row.gap || 'g-4'} ${row.valign || 'align-items-stretch'} my-3">\n${colsHtml}\n</div>`;
      }).join('\n');
    }

    function drawRows() {
      rowsHost.innerHTML = '';
      rows.forEach((rowObj, rIdx) => {
        const shell = createEl('div', { className: 'mb-visual-row-shell' });
        const rHead = createEl('div', { className: 'd-flex justify-content-between align-items-center mb-2' });
        const rTitle = createEl('strong', { className: 'small', text: `${t('COM_MINIMALISTABLOCKS_ROW_LABEL')} #${rIdx + 1}` });
        const rBtns = createEl('div', { className: 'd-flex gap-1' });

        const btnUp = createEl('button', { type: 'button', className: 'btn btn-sm btn-outline-secondary py-0 px-2', title: t('COM_MINIMALISTABLOCKS_ROW_MOVE_UP') }, [
          createEl('i', { className: 'fa-solid fa-arrow-up', 'aria-hidden': 'true' })
        ]);
        const btnDown = createEl('button', { type: 'button', className: 'btn btn-sm btn-outline-secondary py-0 px-2', title: t('COM_MINIMALISTABLOCKS_ROW_MOVE_DOWN') }, [
          createEl('i', { className: 'fa-solid fa-arrow-down', 'aria-hidden': 'true' })
        ]);
        const btnDel = createEl('button', { type: 'button', className: 'btn btn-sm btn-outline-danger py-0 px-2', title: t('COM_MINIMALISTABLOCKS_DELETE_ROW') }, [
          createEl('i', { className: 'fa-solid fa-trash', 'aria-hidden': 'true' })
        ]);

        btnUp.disabled = rIdx === 0;
        btnDown.disabled = rIdx === rows.length - 1;
        btnDel.disabled = rows.length <= 1;

        btnUp.addEventListener('click', () => {
          if (rIdx > 0) {
            [rows[rIdx - 1], rows[rIdx]] = [rows[rIdx], rows[rIdx - 1]];
            drawRows();
          }
        });
        btnDown.addEventListener('click', () => {
          if (rIdx < rows.length - 1) {
            [rows[rIdx + 1], rows[rIdx]] = [rows[rIdx], rows[rIdx + 1]];
            drawRows();
          }
        });
        btnDel.addEventListener('click', () => {
          if (rows.length > 1) {
            rows.splice(rIdx, 1);
            drawRows();
          }
        });

        rBtns.append(btnUp, btnDown, btnDel);
        rHead.append(rTitle, rBtns);
        shell.append(rHead, renderVisualRowCanvas(rowObj, { allowNestedBlocks: false, onChange: () => {} }));
        rowsHost.appendChild(shell);
      });
    }

    addRowBtn.addEventListener('click', () => {
      rows.push({
        gap: 'g-4',
        valign: 'align-items-stretch',
        cols: [
          { size: 4, content: '', blocks: [] },
          { size: 4, content: '', blocks: [] },
          { size: 4, content: '', blocks: [] }
        ]
      });
      drawRows();
    });

    insertHtmlBtn.addEventListener('click', () => {
      if (typeof onInsertHtml === 'function') {
        onInsertHtml(buildHtml());
      }
    });

    drawRows();
  }

  function initBuilder(root) {
    const input = root.querySelector('[data-mb-builder-input]');
    if (!input) {
      return;
    }

    let catalog = {};
    const catalogScript = root.querySelector('script[data-mb-catalog-json]');
    const catalogRaw = catalogScript ? catalogScript.textContent : (root.getAttribute('data-mb-catalog') || '{}');
    try {
      catalog = JSON.parse(catalogRaw || '{}');
    } catch (err) {
      console.error(err);
      catalog = {};
    }

    let blocks = [];
    try {
      const parsed = JSON.parse(input.value || '[]');
      blocks = Array.isArray(parsed) ? parsed : [];
    } catch (err) {
      console.error(err);
      blocks = [];
    }

    // Smart Load UX: saved blocks start collapsed
    const collapsedState = new WeakMap();
    blocks.forEach((block) => collapsedState.set(block, true));

    const listEl = root.querySelector('[data-mb-builder-list]');
    const emptyEl = root.querySelector('[data-mb-builder-empty]');
    const countEl = root.querySelector('[data-mb-count]');
    const pickerEl = root.querySelector('[data-mb-picker]');
    const pickerGrid = root.querySelector('[data-mb-picker-grid]');
    const pickerSearch = root.querySelector('[data-mb-picker-search]');
    const pickerCats = root.querySelector('[data-mb-picker-cats]');

    let activeCat = 'all';
    let dragFromIndex = -1;
    let pendingTargetList = null;
    let pendingAfterInsert = null;

    function syncInput() {
      input.value = JSON.stringify(blocks);
      if (countEl) {
        countEl.textContent = String(blocks.length);
      }
    }

    function defaultBlockData(type) {
      const def = catalog[type] || {};
      const data = {};
      (def.fields || []).forEach((field) => {
        if (field.type === 'repeater') {
          data[field.name] = [];
        } else {
          data[field.name] = field.default !== undefined ? field.default : '';
        }
      });

      if (type === 'bs_row') {
        data.gap = 'g-4';
        data.valign = 'align-items-stretch';
        data.cols = [
          { size: 6, content: '', blocks: [] },
          { size: 6, content: '', blocks: [] }
        ];
      }

      return {
        uid: `mb_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 6)}`,
        type,
        data,
        layout: {
          pure_bootstrap: def.category === 'bootstrap' ? '1' : '0',
          wrapper: 'section',
          width: 'container',
          scheme: 'inherit',
          align: 'start',
          max_width: '',
          py: '4',
          px: '0',
          my: '0',
          bg_color: '',
          bg_image: '',
          overlay_opacity: '0.45',
          text_color: '',
          custom_class: '',
          element_id: ''
        },
        animation: {
          effect: '',
          trigger: 'once',
          duration: '600',
          delay: '0',
          parallax: ''
        }
      };
    }

    function openPickerFor(targetArray, afterCallback) {
      pendingTargetList = targetArray;
      pendingAfterInsert = afterCallback;
      if (pickerEl) {
        if (pickerEl.parentElement !== document.body) {
          document.body.appendChild(pickerEl);
        }
        pickerEl.hidden = false;
        renderPicker(pickerSearch?.value || '');
        pickerSearch?.focus();
      }
    }

    function renderFieldControl(field, value, onChange, fullWidth = false) {
      const isWide = fullWidth || ['textarea', 'code', 'repeater'].includes(field.type);
      const wrap = createEl('div', { className: isWide ? 'mb-field-full' : '' });
      const label = createEl('label', { className: 'form-label fw-semibold small mb-1', text: t(field.label || field.name) });
      wrap.appendChild(label);

      if (field.type === 'textarea' || field.type === 'code') {
        const area = createEl('textarea', {
          className: field.type === 'code' ? 'form-control form-control-sm font-monospace' : 'form-control form-control-sm',
          rows: field.rows || 4
        });
        area.value = value ?? '';
        area.addEventListener('input', () => onChange(area.value));
        wrap.appendChild(area);
        return wrap;
      }

      if (field.type === 'select') {
        const sel = createEl('select', { className: 'form-select form-select-sm' });
        (field.options || []).forEach((opt) => {
          const o = createEl('option', { value: opt.value, text: t(opt.label) });
          if (String(value) === String(opt.value)) {
            o.selected = true;
          }
          sel.appendChild(o);
        });
        sel.addEventListener('change', () => onChange(sel.value));
        wrap.appendChild(sel);
        return wrap;
      }

      if (field.type === 'checkbox') {
        const checkWrap = createEl('div', { className: 'form-check form-switch mt-1' });
        const cb = createEl('input', { type: 'checkbox', className: 'form-check-input' });
        cb.checked = value === true || value === '1' || value === 1;
        cb.addEventListener('change', () => onChange(cb.checked ? '1' : '0'));
        checkWrap.appendChild(cb);
        wrap.appendChild(checkWrap);
        return wrap;
      }

      if (field.type === 'repeater') {
        const items = Array.isArray(value) ? value : [];
        const rowsBox = createEl('div');

        function drawRows() {
          rowsBox.innerHTML = '';
          items.forEach((row, rIdx) => {
            const rowCard = createEl('div', { className: 'mb-repeater-row' });
            const rowHead = createEl('div', { className: 'd-flex justify-content-between align-items-center mb-2' }, [
              createEl('strong', { className: 'small', text: `#${rIdx + 1}` }),
              createEl('button', {
                type: 'button',
                className: 'btn btn-sm btn-outline-danger py-0 px-2',
                text: t('LIB_MBLOCKS_REMOVE')
              })
            ]);
            rowHead.querySelector('button').addEventListener('click', () => {
              items.splice(rIdx, 1);
              onChange(items);
              drawRows();
            });
            rowCard.appendChild(rowHead);

            const subGrid = createEl('div', { className: 'mb-fields-grid' });
            (field.fields || []).forEach((subField) => {
              subGrid.appendChild(renderFieldControl(subField, row[subField.name] ?? subField.default ?? '', (val) => {
                row[subField.name] = val;
                onChange(items);
              }));
            });
            rowCard.appendChild(subGrid);
            rowsBox.appendChild(rowCard);
          });
        }

        drawRows();
        const addRowBtn = createEl('button', {
          type: 'button',
          className: 'btn btn-sm btn-outline-primary',
          text: `+ ${t('LIB_MBLOCKS_ADD_ITEM')}`
        });
        addRowBtn.addEventListener('click', () => {
          const blank = {};
          (field.fields || []).forEach((sf) => {
            blank[sf.name] = sf.default !== undefined ? sf.default : '';
          });
          items.push(blank);
          onChange(items);
          drawRows();
        });
        wrap.append(rowsBox, addRowBtn);
        return wrap;
      }

      const inputType = ['number', 'color', 'url', 'date', 'email'].includes(field.type) ? field.type : 'text';
      const inp = createEl('input', {
        type: inputType,
        className: inputType === 'color' ? 'form-control form-control-color' : 'form-control form-control-sm'
      });
      inp.value = value ?? '';
      inp.addEventListener('input', () => onChange(inp.value));
      wrap.appendChild(inp);
      return wrap;
    }

    function renderBlockCard(block, index) {
      const def = catalog[block.type] || { label: block.type, icon: 'fa-solid fa-cube' };
      const isCollapsed = collapsedState.get(block) === true;

      const card = createEl('div', {
        className: `mb-block-card${isCollapsed ? ' mb-block-card--collapsed' : ''}`,
        draggable: 'true'
      });

      card.addEventListener('dragstart', (e) => {
        dragFromIndex = index;
        card.classList.add('is-dragging');
        if (e.dataTransfer) {
          e.dataTransfer.effectAllowed = 'move';
          e.dataTransfer.setData('text/plain', String(index));
        }
      });
      card.addEventListener('dragend', () => {
        dragFromIndex = -1;
        card.classList.remove('is-dragging');
        listEl.querySelectorAll('.is-drag-over').forEach((n) => n.classList.remove('is-drag-over'));
      });
      card.addEventListener('dragover', (e) => {
        if (dragFromIndex !== -1) {
          e.preventDefault();
          if (dragFromIndex !== index) {
            card.classList.add('is-drag-over');
          }
        }
      });
      card.addEventListener('dragleave', () => card.classList.remove('is-drag-over'));
      card.addEventListener('drop', (e) => {
        if (dragFromIndex !== -1) {
          e.preventDefault();
          card.classList.remove('is-drag-over');
          if (dragFromIndex !== index) {
            const [moved] = blocks.splice(dragFromIndex, 1);
            blocks.splice(index, 0, moved);
            syncInput();
            renderList();
          }
        }
      });

      const titleSummary = block.type === 'bs_row' && Array.isArray(block.data?.cols)
        ? block.data.cols.map((c) => `col-${c.size}`).join(' / ')
        : (block.data?.title || block.data?.heading || '');
      const header = createEl('div', { className: 'mb-block-card-header' });
      const dragHandle = createEl('span', { className: 'mb-drag-handle', title: t('COM_MINIMALISTABLOCKS_DRAG_REORDER') }, [
        createEl('i', { className: 'fa-solid fa-grip-vertical', 'aria-hidden': 'true' })
      ]);
      const titleBox = createEl('div', { className: 'mb-block-card-title' }, [
        dragHandle,
        createEl('i', { className: `${def.icon || 'fa-solid fa-cube'} text-primary`, 'aria-hidden': 'true' }),
        createEl('span', { text: `${index + 1}. ${t(def.label || block.type)}` }),
        titleSummary ? createEl('span', { className: 'badge bg-body text-body border fw-normal', text: String(titleSummary).slice(0, 42) }) : null
      ]);

      const actions = createEl('div', { className: 'mb-block-card-actions' });
      const btnUp = createEl('button', { type: 'button', className: 'btn btn-sm btn-outline-secondary', title: t('LIB_MBLOCKS_MOVE_UP') }, [
        createEl('i', { className: 'fa-solid fa-arrow-up', 'aria-hidden': 'true' })
      ]);
      const btnDown = createEl('button', { type: 'button', className: 'btn btn-sm btn-outline-secondary', title: t('LIB_MBLOCKS_MOVE_DOWN') }, [
        createEl('i', { className: 'fa-solid fa-arrow-down', 'aria-hidden': 'true' })
      ]);
      const btnDup = createEl('button', { type: 'button', className: 'btn btn-sm btn-outline-secondary', title: t('LIB_MBLOCKS_DUPLICATE') }, [
        createEl('i', { className: 'fa-solid fa-copy', 'aria-hidden': 'true' })
      ]);
      const btnDel = createEl('button', { type: 'button', className: 'btn btn-sm btn-outline-danger', title: t('LIB_MBLOCKS_REMOVE') }, [
        createEl('i', { className: 'fa-solid fa-trash', 'aria-hidden': 'true' })
      ]);
      const btnToggle = createEl('button', { type: 'button', className: 'btn btn-sm btn-outline-primary', title: t('LIB_MBLOCKS_TOGGLE') }, [
        createEl('i', { className: isCollapsed ? 'fa-solid fa-chevron-down' : 'fa-solid fa-chevron-up', 'aria-hidden': 'true' })
      ]);

      btnUp.disabled = index === 0;
      btnDown.disabled = index === blocks.length - 1;

      btnUp.addEventListener('click', (e) => {
        e.stopPropagation();
        if (index > 0) {
          [blocks[index - 1], blocks[index]] = [blocks[index], blocks[index - 1]];
          syncInput();
          renderList();
        }
      });
      btnDown.addEventListener('click', (e) => {
        e.stopPropagation();
        if (index < blocks.length - 1) {
          [blocks[index + 1], blocks[index]] = [blocks[index], blocks[index + 1]];
          syncInput();
          renderList();
        }
      });
      btnDup.addEventListener('click', (e) => {
        e.stopPropagation();
        const copy = JSON.parse(JSON.stringify(block));
        copy.uid = `mb_${Date.now().toString(36)}`;
        collapsedState.set(copy, false);
        blocks.splice(index + 1, 0, copy);
        syncInput();
        renderList();
      });
      btnDel.addEventListener('click', (e) => {
        e.stopPropagation();
        blocks.splice(index, 1);
        syncInput();
        renderList();
      });

      const toggleCard = () => {
        collapsedState.set(block, !collapsedState.get(block));
        renderList();
      };
      btnToggle.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleCard();
      });
      header.addEventListener('click', toggleCard);

      actions.append(btnUp, btnDown, btnDup, btnDel, btnToggle);
      header.append(titleBox, actions);

      const body = createEl('div', { className: 'mb-block-card-body' });
      const tabsBar = createEl('div', { className: 'mb-block-tabs' });
      const paneContent = createEl('div', { className: 'mb-block-tab-pane is-active' });
      const paneLayout = createEl('div', { className: 'mb-block-tab-pane' });
      const paneAnim = createEl('div', { className: 'mb-block-tab-pane' });

      const tabButtons = [
        { key: 'LIB_MBLOCKS_TAB_CONTENT', pane: paneContent },
        { key: 'LIB_MBLOCKS_TAB_LAYOUT', pane: paneLayout },
        { key: 'LIB_MBLOCKS_TAB_ANIMATION', pane: paneAnim }
      ];

      tabButtons.forEach((tb, tIdx) => {
        const b = createEl('button', {
          type: 'button',
          className: `mb-block-tab-btn${tIdx === 0 ? ' is-active' : ''}`,
          text: t(tb.key)
        });
        b.addEventListener('click', () => {
          tabsBar.querySelectorAll('.mb-block-tab-btn').forEach((x) => x.classList.remove('is-active'));
          [paneContent, paneLayout, paneAnim].forEach((p) => p.classList.remove('is-active'));
          b.classList.add('is-active');
          tb.pane.classList.add('is-active');
        });
        tabsBar.appendChild(b);
      });

      if (block.type === 'bs_row') {
        paneContent.appendChild(renderVisualRowCanvas(block.data, {
          allowNestedBlocks: true,
          catalog,
          onChange: syncInput,
          onPickNestedBlock: (col, redrawColCanvas) => {
            openPickerFor(col.blocks, () => {
              syncInput();
              redrawColCanvas();
            });
          }
        }));
      } else {
        const contentGrid = createEl('div', { className: 'mb-fields-grid' });
        (def.fields || []).forEach((field) => {
          contentGrid.appendChild(renderFieldControl(field, block.data[field.name], (val) => {
            block.data[field.name] = val;
            syncInput();
          }));
        });
        paneContent.appendChild(contentGrid);
      }

      const layoutGrid = createEl('div', { className: 'mb-fields-grid' });
      const layoutFields = [
        { name: 'pure_bootstrap', type: 'checkbox', label: 'LIB_MBLOCKS_PURE_BOOTSTRAP' },
        {
          name: 'wrapper',
          type: 'select',
          label: 'LIB_MBLOCKS_WRAPPER',
          options: [
            { value: 'section', label: 'LIB_MBLOCKS_WRAPPER_SECTION' },
            { value: 'aside', label: 'LIB_MBLOCKS_WRAPPER_ASIDE' },
            { value: 'div', label: 'LIB_MBLOCKS_WRAPPER_DIV' }
          ]
        },
        {
          name: 'width',
          type: 'select',
          label: 'LIB_MBLOCKS_WIDTH',
          options: [
            { value: 'container', label: 'LIB_MBLOCKS_WIDTH_CONTAINER' },
            { value: 'full', label: 'LIB_MBLOCKS_WIDTH_FULL' }
          ]
        },
        {
          name: 'scheme',
          type: 'select',
          label: 'LIB_MBLOCKS_COLOUR_SCHEME',
          options: [
            { value: 'inherit', label: 'LIB_MBLOCKS_SCHEME_INHERIT' },
            { value: 'light', label: 'LIB_MBLOCKS_SCHEME_LIGHT' },
            { value: 'dark', label: 'LIB_MBLOCKS_SCHEME_DARK' }
          ]
        },
        {
          name: 'align',
          type: 'select',
          label: 'LIB_MBLOCKS_ALIGN',
          options: [
            { value: 'start', label: 'LIB_MBLOCKS_ALIGN_START' },
            { value: 'center', label: 'LIB_MBLOCKS_ALIGN_CENTER' },
            { value: 'end', label: 'LIB_MBLOCKS_ALIGN_END' }
          ]
        },
        {
          name: 'py',
          type: 'select',
          label: 'LIB_MBLOCKS_PADDING_Y',
          options: ['0', '1', '2', '3', '4', '5'].map((n) => ({ value: n, label: `LIB_MBLOCKS_SPACE_${n}` }))
        },
        { name: 'bg_color', type: 'text', label: 'LIB_MBLOCKS_BG_COLOR' },
        { name: 'bg_image', type: 'text', label: 'LIB_MBLOCKS_BG_IMAGE' },
        { name: 'text_color', type: 'text', label: 'LIB_MBLOCKS_TEXT_COLOR' },
        { name: 'custom_class', type: 'text', label: 'LIB_MBLOCKS_CSS_CLASS' },
        { name: 'element_id', type: 'text', label: 'LIB_MBLOCKS_ELEMENT_ID' }
      ];
      layoutFields.forEach((lf) => {
        layoutGrid.appendChild(renderFieldControl(lf, block.layout[lf.name] ?? '', (val) => {
          block.layout[lf.name] = val;
          syncInput();
        }));
      });
      paneLayout.appendChild(layoutGrid);

      const animGrid = createEl('div', { className: 'mb-fields-grid' });
      const animFields = [
        {
          name: 'effect',
          type: 'select',
          label: 'LIB_MBLOCKS_ANIM_EFFECT',
          options: [
            { value: '', label: 'LIB_MBLOCKS_NONE' },
            { value: 'fade', label: 'LIB_MBLOCKS_ANIM_FADE' },
            { value: 'grow', label: 'LIB_MBLOCKS_ANIM_GROW' },
            { value: 'shrink', label: 'LIB_MBLOCKS_ANIM_SHRINK' },
            { value: 'zoom', label: 'LIB_MBLOCKS_ANIM_ZOOM' },
            { value: 'slide-up-md', label: 'LIB_MBLOCKS_ANIM_SLIDE_UP' },
            { value: 'slide-down-md', label: 'LIB_MBLOCKS_ANIM_SLIDE_DOWN' },
            { value: 'slide-left-md', label: 'LIB_MBLOCKS_ANIM_SLIDE_LEFT' },
            { value: 'slide-right-md', label: 'LIB_MBLOCKS_ANIM_SLIDE_RIGHT' }
          ]
        },
        {
          name: 'trigger',
          type: 'select',
          label: 'LIB_MBLOCKS_ANIM_TRIGGER',
          options: [
            { value: 'once', label: 'LIB_MBLOCKS_ANIM_ONCE' },
            { value: 'every', label: 'LIB_MBLOCKS_ANIM_EVERY' },
            { value: 'load', label: 'LIB_MBLOCKS_ANIM_LOAD' }
          ]
        },
        { name: 'duration', type: 'number', label: 'LIB_MBLOCKS_ANIM_DURATION' },
        { name: 'delay', type: 'number', label: 'LIB_MBLOCKS_ANIM_DELAY' },
        {
          name: 'parallax',
          type: 'select',
          label: 'LIB_MBLOCKS_PARALLAX',
          options: [
            { value: '', label: 'LIB_MBLOCKS_NONE' },
            { value: 'y', label: 'LIB_MBLOCKS_PARALLAX_Y' },
            { value: 'x', label: 'LIB_MBLOCKS_PARALLAX_X' },
            { value: 'scale', label: 'LIB_MBLOCKS_PARALLAX_SCALE' },
            { value: 'rotate', label: 'LIB_MBLOCKS_PARALLAX_ROTATE' },
            { value: 'fade', label: 'LIB_MBLOCKS_PARALLAX_FADE' }
          ]
        }
      ];
      animFields.forEach((af) => {
        animGrid.appendChild(renderFieldControl(af, block.animation[af.name] ?? '', (val) => {
          block.animation[af.name] = val;
          syncInput();
        }));
      });
      paneAnim.appendChild(animGrid);

      body.append(tabsBar, paneContent, paneLayout, paneAnim);
      card.append(header, body);
      return card;
    }

    function renderList() {
      listEl.innerHTML = '';
      if (emptyEl) {
        emptyEl.hidden = blocks.length > 0;
      }
      blocks.forEach((block, index) => {
        listEl.appendChild(renderBlockCard(block, index));
      });
    }

    function renderPicker(filter = '') {
      if (!pickerGrid) {
        return;
      }
      pickerGrid.innerHTML = '';
      const q = filter.trim().toLowerCase();
      Object.entries(catalog).forEach(([type, def]) => {
        if (activeCat !== 'all' && def.category !== activeCat) {
          return;
        }
        const labelText = t(def.label || type);
        const catText = t(def.categoryLabel || def.category || '');
        const descText = (def.description || '').trim();
        const hay = `${labelText} ${catText} ${descText} ${type}`.toLowerCase();
        if (q && !hay.includes(q)) {
          return;
        }
        const thumbBox = createEl('div', { className: 'mb-picker-thumb' });
        if (def.thumbnail) {
          thumbBox.innerHTML = def.thumbnail;
        } else {
          thumbBox.appendChild(createEl('i', { className: `${def.icon || 'fa-solid fa-cube'} fa-2x text-primary`, 'aria-hidden': 'true' }));
        }
        const bodyChildren = [
          createEl('small', { className: 'text-muted', text: catText }),
          createEl('div', { className: 'd-flex align-items-center gap-2 fw-semibold' }, [
            createEl('i', { className: `${def.icon || 'fa-solid fa-cube'} text-primary`, 'aria-hidden': 'true' }),
            createEl('span', { text: labelText })
          ])
        ];
        if (descText) {
          bodyChildren.push(createEl('p', { className: 'mb-picker-desc', text: descText }));
        }
        const item = createEl('button', { type: 'button', className: 'mb-picker-item' }, [
          thumbBox,
          createEl('div', { className: 'mb-picker-body' }, bodyChildren)
        ]);
        item.addEventListener('click', () => {
          const fresh = defaultBlockData(type);
          const target = pendingTargetList || blocks;
          if (target === blocks) {
            collapsedState.set(fresh, false);
          }
          target.push(fresh);
          if (pickerEl) {
            pickerEl.hidden = true;
          }
          if (typeof pendingAfterInsert === 'function') {
            pendingAfterInsert();
          } else {
            syncInput();
            renderList();
          }
        });
        pickerGrid.appendChild(item);
      });
    }

    pickerCats?.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-mb-picker-cat]');
      if (!btn) {
        return;
      }
      activeCat = btn.getAttribute('data-mb-picker-cat') || 'all';
      pickerCats.querySelectorAll('[data-mb-picker-cat]').forEach((b) => {
        const on = b === btn;
        b.classList.toggle('btn-primary', on);
        b.classList.toggle('btn-outline-secondary', !on);
      });
      renderPicker(pickerSearch?.value || '');
    });

    root.querySelector('[data-mb-add-block]')?.addEventListener('click', () => {
      openPickerFor(blocks, null);
    });

    root.querySelector('[data-mb-add-row]')?.addEventListener('click', () => {
      const fresh = defaultBlockData('bs_row');
      collapsedState.set(fresh, false);
      blocks.push(fresh);
      syncInput();
      renderList();
    });

    root.querySelector('[data-mb-expand-all]')?.addEventListener('click', () => {
      blocks.forEach((b) => collapsedState.set(b, false));
      renderList();
    });

    root.querySelector('[data-mb-collapse-all]')?.addEventListener('click', () => {
      blocks.forEach((b) => collapsedState.set(b, true));
      renderList();
    });

    root.querySelector('[data-mb-picker-close]')?.addEventListener('click', () => {
      if (pickerEl) {
        pickerEl.hidden = true;
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && pickerEl && !pickerEl.hidden) {
        pickerEl.hidden = true;
      }
    });

    pickerEl?.addEventListener('click', (e) => {
      if (e.target === pickerEl) {
        pickerEl.hidden = true;
      }
    });

    pickerSearch?.addEventListener('input', () => renderPicker(pickerSearch.value));

    root.querySelector('[data-mb-load-layout-btn]')?.addEventListener('click', () => {
      const select = root.querySelector('[data-mb-load-layout]');
      if (!select || !select.value) {
        return;
      }
      try {
        const imported = JSON.parse(select.value);
        if (Array.isArray(imported)) {
          imported.forEach((blk) => {
            const copy = JSON.parse(JSON.stringify(blk));
            copy.uid = `mb_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 6)}`;
            collapsedState.set(copy, false);
            blocks.push(copy);
          });
          syncInput();
          renderList();
        }
      } catch (err) {
        console.error(err);
      }
    });

    renderList();
    syncInput();
  }

  /* Bootstrap 5.3 Studio in Layout Edit */
  function initBootstrapStudio() {
    const studio = document.querySelector('[data-mb-bs-studio]');
    if (!studio) {
      return;
    }

    const select = studio.querySelector('[data-mb-bs-preset-select]');
    const insertBtn = studio.querySelector('[data-mb-bs-preset-insert]');
    const previewBtn = studio.querySelector('[data-mb-bs-preview-btn]');
    const previewStage = studio.querySelector('[data-mb-bs-preview-stage]');
    const gridBtn = studio.querySelector('[data-mb-bs-grid-btn]');
    const gridStage = studio.querySelector('[data-mb-bs-grid-stage]');

    function getEditorValue() {
      const inst = window.Joomla?.editors?.instances?.jform_html_code;
      if (inst && typeof inst.getValue === 'function') {
        return inst.getValue();
      }
      const area = document.getElementById('jform_html_code');
      return area ? area.value : '';
    }

    function insertEditorValue(html) {
      const inst = window.Joomla?.editors?.instances?.jform_html_code;
      if (inst && typeof inst.replaceSelection === 'function') {
        inst.replaceSelection(html);
        return;
      }
      if (inst && typeof inst.setValue === 'function') {
        inst.setValue((inst.getValue ? inst.getValue() : '') + '\n' + html);
        return;
      }
      const area = document.getElementById('jform_html_code');
      if (area) {
        area.value = area.value ? `${area.value}\n${html}` : html;
      }
    }

    insertBtn?.addEventListener('click', () => {
      if (select && select.value) {
        insertEditorValue(select.value);
      }
    });

    previewBtn?.addEventListener('click', () => {
      if (!previewStage) {
        return;
      }
      previewStage.hidden = !previewStage.hidden;
      if (!previewStage.hidden) {
        previewStage.innerHTML = getEditorValue();
      }
    });

    let gridInit = false;
    gridBtn?.addEventListener('click', () => {
      if (!gridStage) {
        return;
      }
      gridStage.hidden = !gridStage.hidden;
      if (!gridStage.hidden && !gridInit) {
        gridInit = true;
        initVisualGridBuilder(gridStage, (html) => {
          insertEditorValue(html);
          gridStage.hidden = true;
        });
      }
    });
  }

  /* Copy Shortcode Buttons */
  function initCopyButtons() {
    document.addEventListener('click', async (event) => {
      const btn = event.target.closest('[data-mb-copy]');
      if (!btn) {
        return;
      }
      const textToCopy = btn.getAttribute('data-mb-copy') || '';
      if (!textToCopy) {
        return;
      }
      try {
        await navigator.clipboard.writeText(textToCopy);
        const origHtml = btn.innerHTML;
        btn.textContent = t('COM_MINIMALISTABLOCKS_COPIED');
        setTimeout(() => {
          btn.innerHTML = origHtml;
        }, 1600);
      } catch (err) {
        console.error(err);
      }
    });
  }

  /* Dashboard Catalog Filter */
  function initDashboardCatalog() {
    const dashCatBar = document.querySelector('[data-mb-dash-cats]');
    const dashSearch = document.querySelector('[data-mb-dash-search]');
    const items = Array.from(document.querySelectorAll('[data-mb-dash-block]'));
    if (!items.length) {
      return;
    }

    let currentCat = 'all';

    function filter() {
      const q = (dashSearch?.value || '').trim().toLowerCase();
      items.forEach((el) => {
        const cat = el.getAttribute('data-mb-dash-cat') || '';
        const text = (el.getAttribute('data-mb-dash-block') || '').toLowerCase();
        const show = (currentCat === 'all' || cat === currentCat) && (q === '' || text.includes(q));
        el.hidden = !show;
      });
    }

    dashCatBar?.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-mb-dash-cat-btn]');
      if (!btn) {
        return;
      }
      currentCat = btn.getAttribute('data-mb-dash-cat-btn') || 'all';
      dashCatBar.querySelectorAll('[data-mb-dash-cat-btn]').forEach((b) => {
        const on = b === btn;
        b.classList.toggle('btn-primary', on);
        b.classList.toggle('btn-outline-secondary', !on);
      });
      filter();
    });

    dashSearch?.addEventListener('input', filter);
  }

  window.MinimalistaGridBuilder = {
    init: initVisualGridBuilder
  };

  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-mb-builder]').forEach(initBuilder);
    initBootstrapStudio();
    initCopyButtons();
    initDashboardCatalog();
  });
})();
