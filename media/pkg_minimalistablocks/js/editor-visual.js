/**
 * Minimalista Blocks - Ultra-Minimalist Visual Bootstrap 5.3 Grid Editor for TinyMCE
 */
(function () {
    'use strict';

    const COL_CLASS_REGEX = /^col(?:-(sm|md|lg|xl|xxl))?-(\d{1,2})$/;
    const GRID_STYLE_ID = 'mb-inline-grid-css';

    function t(key, fallback) {
        if (window.Joomla && Joomla.Text && typeof Joomla.Text._ === 'function') {
            const val = Joomla.Text._(key);
            if (val && val !== key) {
                return val;
            }
        }
        return fallback || key;
    }

    function buildInlineGridCss() {
        const rules = [
            '.row {',
            '  display: flex;',
            '  flex-wrap: wrap;',
            '  margin: 0;',
            '  padding: 0;',
            '  min-height: 1.5rem;',
            '  outline: 1px solid rgba(128, 128, 128, 0.14);',
            '  outline-offset: -1px;',
            '}',
            '.row + .row {',
            '  margin-top: 2px;',
            '}',
            '.row > * {',
            '  box-sizing: border-box;',
            '  flex-shrink: 0;',
            '  width: 100%;',
            '  max-width: 100%;',
            '}',
            '.row > .col,',
            '.row > [class*="col-"] {',
            '  outline: 1px dashed rgba(128, 128, 128, 0.18);',
            '  outline-offset: -1px;',
            '  min-height: 1.75rem;',
            '  padding: 4px 8px;',
            '}',
            '.row > .col > p:first-child,',
            '.row > [class*="col-"] > p:first-child { margin-top: 0; }',
            '.row > .col > p:last-child,',
            '.row > [class*="col-"] > p:last-child { margin-bottom: 0; }',
            '.col { flex: 1 0 0%; }',
            '.text-center { text-align: center; }',
            '.text-end { text-align: right; }',
            '.p-3 { padding: 1rem !important; }',
            '.p-4 { padding: 1.5rem !important; }',
            '.border { border: 1px solid rgba(128, 128, 128, 0.4) !important; }',
            '.rounded-3 { border-radius: 0.5rem !important; }',
            '.shadow-sm { box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.15) !important; }',
            '.bg-light { background-color: #f8f9fa !important; color: #212529 !important; }',
            '.bg-dark { background-color: #212529 !important; color: #f8f9fa !important; }',
            '.d-flex { display: flex !important; flex-direction: column; }',
            '.align-items-center { align-items: center !important; }'
        ];

        for (let i = 1; i <= 12; i += 1) {
            const pct = ((i / 12) * 100).toFixed(6) + '%';
            rules.push('.col-' + i + ' { flex: 0 0 auto; width: ' + pct + '; }');
        }
        ['sm', 'md', 'lg', 'xl', 'xxl'].forEach(function (bp) {
            for (let i = 1; i <= 12; i += 1) {
                const pct = ((i / 12) * 100).toFixed(6) + '%';
                rules.push('.col-' + bp + '-' + i + ' { flex: 0 0 auto; width: ' + pct + '; }');
            }
        });

        return rules.join('\n');
    }

    function ensureEditorGridCss(editor) {
        const doc = editor.getDoc();
        if (!doc || !doc.head || doc.getElementById(GRID_STYLE_ID)) {
            return;
        }
        const style = doc.createElement('style');
        style.id = GRID_STYLE_ID;
        style.type = 'text/css';
        style.setAttribute('data-mce-bogus', 'all');
        style.textContent = buildInlineGridCss();
        doc.head.appendChild(style);
    }

    function isColElement(el) {
        if (!el || el.nodeType !== 1 || !el.classList) {
            return false;
        }
        if (el.classList.contains('col')) {
            return true;
        }
        for (let i = 0; i < el.classList.length; i += 1) {
            if (COL_CLASS_REGEX.test(el.classList[i])) {
                return true;
            }
        }
        return false;
    }

    function getDirectColumns(rowEl) {
        if (!rowEl || !rowEl.children) {
            return [];
        }
        const cols = [];
        for (let i = 0; i < rowEl.children.length; i += 1) {
            if (isColElement(rowEl.children[i])) {
                cols.push(rowEl.children[i]);
            }
        }
        return cols;
    }

    function getColSpan(colEl) {
        if (!colEl || !colEl.classList) {
            return 12;
        }
        let mdSpan = null;
        let fallbackSpan = null;

        for (let i = 0; i < colEl.classList.length; i += 1) {
            const m = colEl.classList[i].match(COL_CLASS_REGEX);
            if (!m) {
                continue;
            }
            const bp = m[1] || '';
            const num = Math.max(1, Math.min(12, parseInt(m[2], 10)));
            if (bp === 'md') {
                mdSpan = num;
            } else if (!bp && fallbackSpan === null) {
                fallbackSpan = num;
            } else if (fallbackSpan === null) {
                fallbackSpan = num;
            }
        }

        if (mdSpan !== null) {
            return mdSpan;
        }
        if (fallbackSpan !== null) {
            return fallbackSpan;
        }
        if (colEl.classList.contains('col') && colEl.parentElement) {
            const count = Math.max(1, getDirectColumns(colEl.parentElement).length);
            return Math.max(1, Math.min(12, Math.round(12 / count)));
        }
        return 12;
    }

    function setColSpan(colEl, span) {
        const clamped = Math.max(1, Math.min(12, span));
        const toRemove = [];
        let hasBaseCol12 = false;

        for (let i = 0; i < colEl.classList.length; i += 1) {
            const cls = colEl.classList[i];
            if (cls === 'col') {
                toRemove.push(cls);
                continue;
            }
            const m = cls.match(COL_CLASS_REGEX);
            if (!m) {
                continue;
            }
            const bp = m[1] || '';
            if (bp === 'sm' || bp === 'md' || bp === 'lg' || bp === 'xl' || bp === 'xxl') {
                toRemove.push(cls);
            } else if (cls === 'col-12') {
                hasBaseCol12 = true;
            } else {
                toRemove.push(cls);
            }
        }

        toRemove.forEach(function (cls) {
            colEl.classList.remove(cls);
        });
        if (!hasBaseCol12) {
            colEl.classList.add('col-12');
        }
        colEl.classList.add('col-md-' + clamped);
        return clamped;
    }

    function balanceRowWidths(rowEl) {
        const cols = getDirectColumns(rowEl);
        if (!cols.length) {
            return;
        }
        const total = cols.reduce(function (sum, c) {
            return sum + getColSpan(c);
        }, 0);
        if (total <= 12) {
            return;
        }
        const even = Math.max(1, Math.floor(12 / cols.length));
        const remainder = 12 - (even * cols.length);
        cols.forEach(function (colEl, idx) {
            const extra = (idx === cols.length - 1 && remainder > 0) ? remainder : 0;
            setColSpan(colEl, even + extra);
        });
    }

    function getCustomColClasses(colEl) {
        if (!colEl || !colEl.classList) {
            return [];
        }
        const custom = [];
        for (let i = 0; i < colEl.classList.length; i += 1) {
            const cls = colEl.classList[i];
            if (cls !== 'col' && !COL_CLASS_REGEX.test(cls)) {
                custom.push(cls);
            }
        }
        return custom;
    }

    function applyCustomColClasses(colEl, rawText) {
        if (!colEl || !colEl.classList) {
            return [];
        }
        const gridClasses = [];
        for (let i = 0; i < colEl.classList.length; i += 1) {
            const cls = colEl.classList[i];
            if (cls === 'col' || COL_CLASS_REGEX.test(cls)) {
                gridClasses.push(cls);
            }
        }

        const seen = Object.create(null);
        const cleanCustom = [];
        String(rawText || '').split(/\s+/).forEach(function (token) {
            const clean = token.replace(/[^a-zA-Z0-9_-]/g, '');
            if (clean && clean !== 'col' && !COL_CLASS_REGEX.test(clean) && !seen[clean]) {
                seen[clean] = true;
                cleanCustom.push(clean);
            }
        });

        colEl.className = gridClasses.concat(cleanCustom).join(' ');
        return cleanCustom;
    }

    function createColumnElement(doc, span) {
        const col = doc.createElement('div');
        col.className = 'col-12 col-md-' + Math.max(1, Math.min(12, span));
        const p = doc.createElement('p');
        p.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COL_PLACEHOLDER', 'Column content');
        col.appendChild(p);
        return col;
    }

    function createRowElement(doc, spans) {
        const row = doc.createElement('div');
        row.className = 'row g-3';
        spans.forEach(function (span) {
            row.appendChild(createColumnElement(doc, span));
        });
        return row;
    }

    function findGridFromNode(body, node) {
        if (!body || !node || !body.contains(node)) {
            return { row: null, col: null };
        }
        let col = null;
        let row = null;
        let cur = node.nodeType === 1 ? node : node.parentElement;

        while (cur && cur !== body) {
            if (!col && isColElement(cur) && cur.parentElement && cur.parentElement.classList && cur.parentElement.classList.contains('row')) {
                col = cur;
            }
            if (!row && cur.nodeType === 1 && cur.classList && cur.classList.contains('row')) {
                row = cur;
                break;
            }
            cur = cur.parentElement;
        }
        return { row: row, col: col };
    }

    function createActionButton(className, label, title, onClick, iconClass) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = className;
        if (title) {
            btn.title = title;
            btn.setAttribute('aria-label', title);
        }
        if (iconClass) {
            const icon = document.createElement('span');
            icon.className = iconClass;
            icon.setAttribute('aria-hidden', 'true');
            btn.appendChild(icon);
        } else if (label) {
            btn.textContent = label;
        }
        btn.addEventListener('mousedown', function (e) {
            e.preventDefault();
            e.stopPropagation();
        });
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            onClick(e);
        });
        return btn;
    }

    function setBoxVars(el, left, top, width, height) {
        el.style.setProperty('--mb-left', Math.round(left) + 'px');
        el.style.setProperty('--mb-top', Math.round(top) + 'px');
        el.style.setProperty('--mb-width', Math.max(0, Math.round(width)) + 'px');
        el.style.setProperty('--mb-height', Math.max(0, Math.round(height)) + 'px');
    }

    function startDragSession(mode, onMove, onEnd) {
        const shield = document.createElement('div');
        shield.className = 'mb-ve-drag-shield ' + (mode === 'resize' ? 'mb-ve-drag-shield-resize' : 'mb-ve-drag-shield-move');
        document.body.appendChild(shield);

        let cleaned = false;

        function finish(cancelled) {
            if (cleaned) {
                return;
            }
            cleaned = true;
            shield.removeEventListener('pointermove', handleMove);
            shield.removeEventListener('pointerup', handleUp);
            shield.removeEventListener('pointercancel', handleCancel);
            window.removeEventListener('pointermove', handleMove, true);
            window.removeEventListener('pointerup', handleUp, true);
            window.removeEventListener('pointercancel', handleCancel, true);
            window.removeEventListener('blur', handleCancel);
            window.removeEventListener('keydown', handleKey, true);
            if (shield.parentNode) {
                shield.parentNode.removeChild(shield);
            }
            onEnd(Boolean(cancelled));
        }

        function handleMove(ev) {
            ev.preventDefault();
            onMove(ev);
        }

        function handleUp(ev) {
            ev.preventDefault();
            finish(false);
        }

        function handleCancel() {
            finish(true);
        }

        function handleKey(ev) {
            if (ev.key === 'Escape') {
                ev.preventDefault();
                finish(true);
            }
        }

        shield.addEventListener('pointermove', handleMove);
        shield.addEventListener('pointerup', handleUp);
        shield.addEventListener('pointercancel', handleCancel);
        window.addEventListener('pointermove', handleMove, true);
        window.addEventListener('pointerup', handleUp, true);
        window.addEventListener('pointercancel', handleCancel, true);
        window.addEventListener('blur', handleCancel);
        window.addEventListener('keydown', handleKey, true);
    }

    function attachVisualEditor(editor) {
        if (!editor || editor.mbVisualAttached) {
            return;
        }
        const container = typeof editor.getContainer === 'function' ? editor.getContainer() : null;
        if (!container || !container.parentNode) {
            return;
        }

        editor.mbVisualAttached = true;
        ensureEditorGridCss(editor);

        // Minimal ghost quickbar inserted cleanly BEFORE TinyMCE container (never reparenting container)
        const quickbar = document.createElement('div');
        quickbar.className = 'mb-ve-quickbar';

        const qLabel = document.createElement('span');
        qLabel.className = 'mb-ve-quickbar-label';
        const qIcon = document.createElement('span');
        qIcon.className = 'fa-solid fa-table-columns';
        qIcon.setAttribute('aria-hidden', 'true');
        const qText = document.createElement('span');
        qText.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_QUICKBAR_LABEL', 'Bootstrap Grid');
        qLabel.appendChild(qIcon);
        qLabel.appendChild(qText);
        quickbar.appendChild(qLabel);

        const presets = [
            { spans: [12], key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_PRESET_12', fallback: '+ Row (12)' },
            { spans: [6, 6], key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_PRESET_6_6', fallback: '+ 6 + 6' },
            { spans: [4, 4, 4], key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_PRESET_4_4_4', fallback: '+ 4 + 4 + 4' },
            { spans: [3, 3, 3, 3], key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_PRESET_3_3_3_3', fallback: '+ 3 + 3 + 3 + 3' },
            { spans: [8, 4], key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_PRESET_8_4', fallback: '+ 8 + 4' }
        ];

        container.parentNode.insertBefore(quickbar, container);

        // Overlay mounted directly in document.body to keep the iframe intact
        const overlay = document.createElement('div');
        overlay.className = 'mb-ve-overlay';
        document.body.appendChild(overlay);

        const rowBox = document.createElement('div');
        rowBox.className = 'mb-ve-row-box mb-ve-hidden';

        const midTopBtn = createActionButton(
            'mb-ve-mid-top',
            '+',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADD_ROW_ABOVE', '+ Row above'),
            function () {
                if (activeRow) {
                    insertRowPreset([6, 6], activeRow, 'before');
                }
            }
        );

        const midBottomBtn = createActionButton(
            'mb-ve-mid-bottom',
            '+',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADD_ROW_BELOW', '+ Row below'),
            function () {
                if (activeRow) {
                    insertRowPreset([6, 6], activeRow, 'after');
                }
            }
        );

        const rowSide = document.createElement('div');
        rowSide.className = 'mb-ve-row-side';
        rowSide.appendChild(createActionButton(
            'mb-ve-side-btn',
            '+',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADD_COL', '+ Column'),
            function () {
                if (!activeRow) {
                    return;
                }
                const doc = editor.getDoc();
                const count = getDirectColumns(activeRow).length + 1;
                const span = Math.max(1, Math.min(12, Math.floor(12 / count)));
                let newCol = null;
                editor.undoManager.transact(function () {
                    newCol = createColumnElement(doc, span);
                    activeRow.appendChild(newCol);
                    balanceRowWidths(activeRow);
                });
                activeCol = newCol;
                editor.nodeChanged();
                syncOverlay();
            }
        ));
        rowSide.appendChild(createActionButton(
            'mb-ve-side-btn mb-ve-side-btn-danger',
            '×',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_DEL_ROW', 'Delete row'),
            function () {
                if (!activeRow || !activeRow.parentNode) {
                    return;
                }
                const target = activeRow;
                activeRow = null;
                activeCol = null;
                editor.undoManager.transact(function () {
                    target.parentNode.removeChild(target);
                });
                editor.nodeChanged();
                syncOverlay();
            }
        ));

        rowBox.appendChild(midTopBtn);
        rowBox.appendChild(midBottomBtn);
        rowBox.appendChild(rowSide);
        overlay.appendChild(rowBox);

        const colBox = document.createElement('div');
        colBox.className = 'mb-ve-col-box mb-ve-hidden';

        const colChip = document.createElement('div');
        colChip.className = 'mb-ve-col-chip';

        const colDragHandle = document.createElement('div');
        colDragHandle.className = 'mb-ve-col-drag';
        colDragHandle.title = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_DRAG_COL', 'Drag to reorder column');
        const dragIcon = document.createElement('span');
        dragIcon.className = 'fa-solid fa-grip-vertical';
        dragIcon.setAttribute('aria-hidden', 'true');
        colDragHandle.appendChild(dragIcon);

        const spanBadge = document.createElement('span');
        spanBadge.className = 'mb-ve-span-badge';
        spanBadge.textContent = '12';

        colChip.appendChild(colDragHandle);
        colChip.appendChild(spanBadge);

        const classToggleBtn = createActionButton(
            'mb-ve-mini-btn',
            '',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COL_CLASSES', 'Column CSS classes'),
            function () {
                if (isPopoverOpen) {
                    closeClassPopover();
                } else {
                    openClassPopover();
                }
            },
            'fa-solid fa-code'
        );
        colChip.appendChild(classToggleBtn);

        colChip.appendChild(createActionButton(
            'mb-ve-mini-btn',
            '+',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADD_COL_AFTER', '+ Column next'),
            function () {
                if (!activeCol || !activeRow) {
                    return;
                }
                const doc = editor.getDoc();
                const currentSpan = getColSpan(activeCol);
                let newCol = null;
                editor.undoManager.transact(function () {
                    if (currentSpan >= 2) {
                        const firstHalf = Math.ceil(currentSpan / 2);
                        const secondHalf = currentSpan - firstHalf;
                        setColSpan(activeCol, firstHalf);
                        newCol = createColumnElement(doc, secondHalf);
                    } else {
                        newCol = createColumnElement(doc, 1);
                    }
                    activeRow.insertBefore(newCol, activeCol.nextSibling);
                    balanceRowWidths(activeRow);
                });
                activeCol = newCol;
                editor.nodeChanged();
                syncOverlay();
            }
        ));
        colChip.appendChild(createActionButton(
            'mb-ve-mini-btn mb-ve-mini-btn-danger',
            '×',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_DEL_COL', 'Delete column'),
            function () {
                if (!activeCol || !activeRow) {
                    return;
                }
                const colTarget = activeCol;
                const rowTarget = activeRow;
                const sibling = colTarget.previousElementSibling || colTarget.nextElementSibling;
                activeCol = isColElement(sibling) ? sibling : null;
                editor.undoManager.transact(function () {
                    rowTarget.removeChild(colTarget);
                    if (!getDirectColumns(rowTarget).length && rowTarget.parentNode) {
                        rowTarget.parentNode.removeChild(rowTarget);
                        activeRow = null;
                        activeCol = null;
                    }
                });
                editor.nodeChanged();
                syncOverlay();
            }
        ));

        const resizeHandle = document.createElement('div');
        resizeHandle.className = 'mb-ve-resize-handle';
        resizeHandle.title = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_DRAG_RESIZE', 'Drag to resize column');

        const dragTooltip = document.createElement('span');
        dragTooltip.className = 'mb-ve-drag-tooltip mb-ve-hidden';
        resizeHandle.appendChild(dragTooltip);

        const dropLine = document.createElement('div');
        dropLine.className = 'mb-ve-drop-line mb-ve-hidden';

        const classPopover = document.createElement('div');
        classPopover.className = 'mb-ve-class-popover mb-ve-hidden';

        const classRow = document.createElement('div');
        classRow.className = 'mb-ve-class-row';

        const classInput = document.createElement('input');
        classInput.type = 'text';
        classInput.className = 'mb-ve-class-input';
        classInput.placeholder = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COL_CLASSES_PLACEHOLDER', 'e.g. p-4 rounded-3 shadow-sm');

        const classApplyBtn = document.createElement('button');
        classApplyBtn.type = 'button';
        classApplyBtn.className = 'mb-ve-class-apply';
        classApplyBtn.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_APPLY', 'Apply');

        classRow.appendChild(classInput);
        classRow.appendChild(classApplyBtn);
        classPopover.appendChild(classRow);

        const classChipsWrap = document.createElement('div');
        classChipsWrap.className = 'mb-ve-class-chips';
        const utilityPresets = [
            'p-3',
            'p-4',
            'border',
            'rounded-3',
            'shadow-sm',
            'text-center',
            'bg-light',
            'bg-dark',
            'd-flex',
            'align-items-center'
        ];
        const chipButtons = [];

        function syncClassChips() {
            const activeTokens = classInput.value.trim() ? classInput.value.trim().split(/\s+/) : [];
            chipButtons.forEach(function (chipBtn) {
                const clsName = chipBtn.getAttribute('data-class-name');
                chipBtn.classList.toggle('is-active', activeTokens.indexOf(clsName) !== -1);
            });
        }

        function commitClassInput(shouldClose) {
            if (!activeCol) {
                return;
            }
            let updated = [];
            editor.undoManager.transact(function () {
                updated = applyCustomColClasses(activeCol, classInput.value);
            });
            classInput.value = updated.join(' ');
            syncClassChips();
            editor.nodeChanged();
            syncOverlay();
            if (shouldClose) {
                closeClassPopover();
            }
        }

        utilityPresets.forEach(function (clsName) {
            const chipBtn = document.createElement('button');
            chipBtn.type = 'button';
            chipBtn.className = 'mb-ve-class-chip';
            chipBtn.textContent = clsName;
            chipBtn.setAttribute('data-class-name', clsName);
            chipBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                if (!activeCol) {
                    return;
                }
                const tokens = classInput.value.trim() ? classInput.value.trim().split(/\s+/) : [];
                const idx = tokens.indexOf(clsName);
                if (idx === -1) {
                    tokens.push(clsName);
                } else {
                    tokens.splice(idx, 1);
                }
                classInput.value = tokens.join(' ');
                commitClassInput(false);
            });
            chipButtons.push(chipBtn);
            classChipsWrap.appendChild(chipBtn);
        });

        classPopover.appendChild(classChipsWrap);

        classPopover.addEventListener('pointerdown', function (e) {
            e.stopPropagation();
        });
        classInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                commitClassInput(true);
            } else if (e.key === 'Escape') {
                e.preventDefault();
                closeClassPopover();
            }
        });
        classApplyBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            commitClassInput(true);
        });

        colBox.appendChild(colChip);
        colBox.appendChild(resizeHandle);
        colBox.appendChild(classPopover);
        overlay.appendChild(colBox);
        overlay.appendChild(dropLine);

        let activeRow = null;
        let activeCol = null;
        let hoverCount = 0;
        let isInteracting = false;
        let isPopoverOpen = false;
        let hideTimer = null;
        let rafPending = false;

        function openClassPopover() {
            if (!activeCol) {
                return;
            }
            cancelHide();
            isPopoverOpen = true;
            classInput.value = getCustomColClasses(activeCol).join(' ');
            syncClassChips();
            classPopover.classList.remove('mb-ve-hidden');
            window.setTimeout(function () {
                classInput.focus();
                classInput.select();
            }, 0);
        }

        function closeClassPopover() {
            isPopoverOpen = false;
            classPopover.classList.add('mb-ve-hidden');
        }

        function insertRowPreset(spans, refRow, position) {
            ensureEditorGridCss(editor);
            const doc = editor.getDoc();
            const newRow = createRowElement(doc, spans);

            editor.undoManager.transact(function () {
                if (refRow && refRow.parentNode) {
                    const insertAt = position === 'before' ? refRow : refRow.nextSibling;
                    refRow.parentNode.insertBefore(newRow, insertAt);
                } else {
                    const body = editor.getBody();
                    const ctx = findGridFromNode(body, editor.selection ? editor.selection.getNode() : null);
                    if (ctx.row && ctx.row.parentNode) {
                        ctx.row.parentNode.insertBefore(newRow, ctx.row.nextSibling);
                    } else {
                        editor.insertContent(newRow.outerHTML + '<p><br></p>');
                        return;
                    }
                }
            });

            const firstCol = getDirectColumns(newRow)[0];
            if (firstCol && editor.selection) {
                const p = firstCol.querySelector('p') || firstCol;
                editor.selection.select(p, true);
                editor.selection.collapse(true);
            }
            activeRow = newRow;
            activeCol = firstCol || null;
            editor.nodeChanged();
            syncOverlay();
        }

        presets.forEach(function (preset) {
            const label = t(preset.key, preset.fallback);
            quickbar.appendChild(createActionButton('mb-ve-btn', label, label, function () {
                insertRowPreset(preset.spans, null, 'after');
            }));
        });

        function cancelHide() {
            if (hideTimer !== null) {
                window.clearTimeout(hideTimer);
                hideTimer = null;
            }
        }

        function scheduleHide() {
            if (isPopoverOpen) {
                return;
            }
            cancelHide();
            hideTimer = window.setTimeout(function () {
                if (hoverCount === 0 && !isInteracting && !isPopoverOpen) {
                    activeRow = null;
                    activeCol = null;
                    syncOverlay();
                }
            }, 180);
        }

        [rowSide, midTopBtn, midBottomBtn, colChip, resizeHandle, classPopover].forEach(function (handle) {
            handle.addEventListener('pointerenter', function () {
                hoverCount += 1;
                cancelHide();
            });
            handle.addEventListener('pointerleave', function () {
                hoverCount = Math.max(0, hoverCount - 1);
                if (hoverCount === 0 && !isInteracting && !isPopoverOpen) {
                    scheduleHide();
                }
            });
        });

        function syncOverlay() {
            const iframe = editor.iframeElement || (editor.getWin() && editor.getWin().frameElement);
            const body = editor.getBody();
            if (!iframe || !body) {
                rowBox.classList.add('mb-ve-hidden');
                colBox.classList.add('mb-ve-hidden');
                return;
            }

            const iframeRect = iframe.getBoundingClientRect();
            if (iframeRect.width === 0 || iframeRect.height === 0) {
                rowBox.classList.add('mb-ve-hidden');
                colBox.classList.add('mb-ve-hidden');
                return;
            }

            overlay.style.setProperty('--mb-vp-left', Math.round(iframeRect.left) + 'px');
            overlay.style.setProperty('--mb-vp-top', Math.round(iframeRect.top) + 'px');
            overlay.style.setProperty('--mb-vp-w', Math.round(iframeRect.width) + 'px');
            overlay.style.setProperty('--mb-vp-h', Math.round(iframeRect.height) + 'px');

            if (!activeRow || !body.contains(activeRow)) {
                rowBox.classList.add('mb-ve-hidden');
                colBox.classList.add('mb-ve-hidden');
                return;
            }

            const rRect = activeRow.getBoundingClientRect();
            if (rRect.bottom < 0 || rRect.top > iframeRect.height) {
                rowBox.classList.add('mb-ve-hidden');
                colBox.classList.add('mb-ve-hidden');
                return;
            }

            rowBox.classList.remove('mb-ve-hidden');
            setBoxVars(rowBox, rRect.left, rRect.top, rRect.width, rRect.height);

            if (activeCol && body.contains(activeCol)) {
                const cRect = activeCol.getBoundingClientRect();
                const span = getColSpan(activeCol);
                spanBadge.textContent = String(span);
                dragTooltip.textContent = span + '/12';
                colBox.classList.remove('mb-ve-hidden');
                setBoxVars(colBox, cRect.left, cRect.top, cRect.width, cRect.height);
            } else {
                colBox.classList.add('mb-ve-hidden');
            }
        }

        // Hover detection inside TinyMCE iframe
        const editorDoc = editor.getDoc();
        if (editorDoc) {
            editorDoc.addEventListener('mousemove', function (e) {
                if (isInteracting || isPopoverOpen || rafPending) {
                    return;
                }
                rafPending = true;
                window.requestAnimationFrame(function () {
                    rafPending = false;
                    if (isInteracting || isPopoverOpen) {
                        return;
                    }
                    ensureEditorGridCss(editor);
                    const ctx = findGridFromNode(editor.getBody(), e.target);
                    if (ctx.row) {
                        cancelHide();
                        activeRow = ctx.row;
                        activeCol = ctx.col;
                        syncOverlay();
                    } else if (hoverCount === 0) {
                        scheduleHide();
                    }
                });
            }, { passive: true });

            editorDoc.addEventListener('pointerdown', function () {
                if (isPopoverOpen) {
                    closeClassPopover();
                }
            }, { passive: true });

            editorDoc.addEventListener('mouseleave', function () {
                if (!isInteracting && !isPopoverOpen && hoverCount === 0) {
                    scheduleHide();
                }
            }, { passive: true });
        }

        function onOutsidePointerDown(e) {
            if (isPopoverOpen && !classPopover.contains(e.target) && !classToggleBtn.contains(e.target)) {
                closeClassPopover();
            }
        }
        document.addEventListener('pointerdown', onOutsidePointerDown, true);

        // Smooth edge-drag resize shielded from iframe pointer capture issues
        resizeHandle.addEventListener('pointerdown', function (e) {
            if (!activeCol || !activeRow) {
                return;
            }
            e.preventDefault();
            e.stopPropagation();

            isInteracting = true;
            cancelHide();
            resizeHandle.classList.add('is-dragging');
            rowBox.classList.add('is-resizing');
            dragTooltip.classList.remove('mb-ve-hidden');

            const targetCol = activeCol;
            const targetRow = activeRow;
            const startX = e.clientX;
            const startSpan = getColSpan(targetCol);
            const targetTop = targetCol.getBoundingClientRect().top;

            const sibling = targetCol.nextElementSibling;
            const sameLineNext = (
                sibling &&
                isColElement(sibling) &&
                Math.abs(sibling.getBoundingClientRect().top - targetTop) < 12
            ) ? sibling : null;

            const nextStartSpan = sameLineNext ? getColSpan(sameLineNext) : 0;
            const rowWidth = Math.max(120, targetRow.getBoundingClientRect().width);
            const stepPx = rowWidth / 12;
            let lastSpan = startSpan;

            startDragSession(
                'resize',
                function (moveEvent) {
                    const rawDelta = Math.round((moveEvent.clientX - startX) / stepPx);
                    let nextTargetSpan;

                    if (sameLineNext && !moveEvent.shiftKey && (startSpan + nextStartSpan) <= 12) {
                        const combined = startSpan + nextStartSpan;
                        nextTargetSpan = Math.max(1, Math.min(combined - 1, startSpan + rawDelta));
                        const nextSiblingSpan = combined - nextTargetSpan;
                        if (nextTargetSpan !== lastSpan) {
                            lastSpan = setColSpan(targetCol, nextTargetSpan);
                            setColSpan(sameLineNext, nextSiblingSpan);
                        }
                    } else {
                        nextTargetSpan = Math.max(1, Math.min(12, startSpan + rawDelta));
                        if (nextTargetSpan !== lastSpan) {
                            lastSpan = setColSpan(targetCol, nextTargetSpan);
                        }
                    }
                    syncOverlay();
                },
                function (cancelled) {
                    isInteracting = false;
                    resizeHandle.classList.remove('is-dragging');
                    rowBox.classList.remove('is-resizing');
                    dragTooltip.classList.add('mb-ve-hidden');

                    if (cancelled) {
                        setColSpan(targetCol, startSpan);
                        if (sameLineNext) {
                            setColSpan(sameLineNext, nextStartSpan);
                        }
                    } else if (lastSpan !== startSpan) {
                        editor.undoManager.add();
                        editor.nodeChanged();
                    }
                    syncOverlay();
                }
            );
        });

        // Drag-and-drop column reordering excluding adjacent no-op slots
        colDragHandle.addEventListener('pointerdown', function (e) {
            if (!activeCol || !activeRow) {
                return;
            }
            const cols = getDirectColumns(activeRow);
            if (cols.length < 2) {
                return;
            }
            e.preventDefault();
            e.stopPropagation();

            isInteracting = true;
            cancelHide();
            colDragHandle.classList.add('is-dragging');
            colBox.classList.add('is-moving');

            const draggedCol = activeCol;
            const parentRow = activeRow;
            const draggedIdx = cols.indexOf(draggedCol);
            const iframe = editor.iframeElement || (editor.getWin() && editor.getWin().frameElement);
            const iframeRect = iframe.getBoundingClientRect();

            const slots = [];
            for (let i = 0; i <= cols.length; i += 1) {
                if (i === draggedIdx || i === draggedIdx + 1) {
                    continue;
                }
                const refCol = i < cols.length ? cols[i] : cols[cols.length - 1];
                const rect = refCol.getBoundingClientRect();
                slots.push({
                    insertIndex: i,
                    x: i < cols.length ? rect.left : rect.right,
                    top: rect.top,
                    height: rect.height
                });
            }

            let chosenSlot = null;

            startDragSession(
                'move',
                function (moveEvent) {
                    const cursorX = moveEvent.clientX - iframeRect.left;
                    let best = null;
                    let bestDist = Infinity;

                    slots.forEach(function (slot) {
                        const dist = Math.abs(cursorX - slot.x);
                        if (dist < bestDist) {
                            bestDist = dist;
                            best = slot;
                        }
                    });

                    chosenSlot = best;
                    if (chosenSlot) {
                        dropLine.style.setProperty('--mb-drop-left', Math.round(chosenSlot.x - 1) + 'px');
                        dropLine.style.setProperty('--mb-drop-top', Math.round(chosenSlot.top) + 'px');
                        dropLine.style.setProperty('--mb-drop-height', Math.round(chosenSlot.height) + 'px');
                        dropLine.classList.remove('mb-ve-hidden');
                    }
                },
                function (cancelled) {
                    isInteracting = false;
                    colDragHandle.classList.remove('is-dragging');
                    colBox.classList.remove('is-moving');
                    dropLine.classList.add('mb-ve-hidden');

                    if (!cancelled && chosenSlot) {
                        const refNode = chosenSlot.insertIndex < cols.length ? cols[chosenSlot.insertIndex] : null;
                        if (refNode !== draggedCol) {
                            editor.undoManager.transact(function () {
                                parentRow.insertBefore(draggedCol, refNode);
                            });
                            activeCol = draggedCol;
                            editor.nodeChanged();
                        }
                    }
                    syncOverlay();
                }
            );
        });

        editor.on('NodeChange keyup focus SetContent', function () {
            if (isInteracting) {
                return;
            }
            ensureEditorGridCss(editor);
            const ctx = findGridFromNode(editor.getBody(), editor.selection ? editor.selection.getNode() : null);
            if (ctx.row) {
                activeRow = ctx.row;
                activeCol = ctx.col;
                syncOverlay();
            }
        });

        const editorWin = editor.getWin();
        if (editorWin) {
            editorWin.addEventListener('scroll', syncOverlay, { passive: true });
        }
        window.addEventListener('scroll', syncOverlay, true);
        window.addEventListener('resize', syncOverlay, { passive: true });

        editor.on('GetContent', function (ev) {
            if (ev && typeof ev.content === 'string') {
                ev.content = ev.content.replace(/<style[^>]*id=["']mb-inline-grid-css["'][^>]*>[\s\S]*?<\/style>/gi, '');
            }
        });

        editor.on('remove', function () {
            document.removeEventListener('pointerdown', onOutsidePointerDown, true);
            window.removeEventListener('scroll', syncOverlay, true);
            window.removeEventListener('resize', syncOverlay, { passive: true });
            if (overlay.parentNode) {
                overlay.parentNode.removeChild(overlay);
            }
            if (quickbar.parentNode) {
                quickbar.parentNode.removeChild(quickbar);
            }
        });
    }

    function scanEditors() {
        if (!window.tinymce) {
            return;
        }
        if (Array.isArray(window.tinymce.editors)) {
            window.tinymce.editors.forEach(function (editor) {
                if (editor && editor.initialized) {
                    attachVisualEditor(editor);
                } else if (editor && typeof editor.on === 'function') {
                    editor.on('init', function () {
                        attachVisualEditor(editor);
                    });
                }
            });
        }
        if (typeof window.tinymce.on === 'function' && !window.tinymce.mbVisualHooked) {
            window.tinymce.mbVisualHooked = true;
            window.tinymce.on('AddEditor', function (e) {
                if (e && e.editor) {
                    e.editor.on('init', function () {
                        attachVisualEditor(e.editor);
                    });
                }
            });
        }
    }

    function bootstrap() {
        scanEditors();
        let tries = 0;
        const timer = window.setInterval(function () {
            tries += 1;
            scanEditors();
            if (tries >= 20) {
                window.clearInterval(timer);
            }
        }, 500);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootstrap);
    } else {
        bootstrap();
    }
}());
