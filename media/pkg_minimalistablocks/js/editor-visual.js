/**
 * Minimalista Blocks - Minimal Hover-Activated Bootstrap 5.3 Visual Grid Editor for TinyMCE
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
            '  margin-left: -0.5rem;',
            '  margin-right: -0.5rem;',
            '  padding: 0.45rem;',
            '  outline: 1px dashed rgba(13, 110, 253, 0.32);',
            '  outline-offset: -2px;',
            '  border-radius: 0.25rem;',
            '  min-height: 2.5rem;',
            '}',
            '.row > * {',
            '  box-sizing: border-box;',
            '  flex-shrink: 0;',
            '  width: 100%;',
            '  max-width: 100%;',
            '  padding-left: 0.5rem;',
            '  padding-right: 0.5rem;',
            '}',
            '.row > .col,',
            '.row > [class*="col-"] {',
            '  outline: 1px dotted rgba(108, 117, 125, 0.4);',
            '  outline-offset: -3px;',
            '  min-height: 2.25rem;',
            '  padding-top: 0.35rem;',
            '  padding-bottom: 0.35rem;',
            '}',
            '.col { flex: 1 0 0%; }'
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
        row.className = 'row g-4 my-3';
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

        // Quickbar inserted cleanly BEFORE TinyMCE container (never reparenting container)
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

        // Overlay mounted directly in document.body to never disturb the iframe DOM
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

        const rowCornerTL = document.createElement('div');
        rowCornerTL.className = 'mb-ve-corner-tl';
        rowCornerTL.appendChild(createActionButton(
            'mb-ve-mini-btn',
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
        rowCornerTL.appendChild(createActionButton(
            'mb-ve-mini-btn mb-ve-mini-btn-danger',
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
        rowBox.appendChild(rowCornerTL);
        overlay.appendChild(rowBox);

        const colBox = document.createElement('div');
        colBox.className = 'mb-ve-col-box mb-ve-hidden';

        const colDragHandle = document.createElement('div');
        colDragHandle.className = 'mb-ve-col-drag';
        colDragHandle.title = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_DRAG_COL', 'Drag to reorder column');
        const dragIcon = document.createElement('span');
        dragIcon.className = 'fa-solid fa-grip-vertical';
        dragIcon.setAttribute('aria-hidden', 'true');
        colDragHandle.appendChild(dragIcon);

        const colCornerTR = document.createElement('div');
        colCornerTR.className = 'mb-ve-corner-tr';

        const spanBadge = document.createElement('span');
        spanBadge.className = 'mb-ve-span-badge';
        spanBadge.textContent = '12';

        colCornerTR.appendChild(spanBadge);
        colCornerTR.appendChild(createActionButton(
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
        colCornerTR.appendChild(createActionButton(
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

        colBox.appendChild(colDragHandle);
        colBox.appendChild(colCornerTR);
        colBox.appendChild(resizeHandle);
        overlay.appendChild(colBox);
        overlay.appendChild(dropLine);

        let activeRow = null;
        let activeCol = null;
        let pointerInOverlay = false;
        let isInteracting = false;
        let hideTimer = null;
        let rafPending = false;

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
            cancelHide();
            hideTimer = window.setTimeout(function () {
                if (!pointerInOverlay && !isInteracting) {
                    activeRow = null;
                    activeCol = null;
                    syncOverlay();
                }
            }, 200);
        }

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

        // Hover activation inside editor iframe
        const editorDoc = editor.getDoc();
        if (editorDoc) {
            editorDoc.addEventListener('mousemove', function (e) {
                if (isInteracting || rafPending) {
                    return;
                }
                rafPending = true;
                window.requestAnimationFrame(function () {
                    rafPending = false;
                    if (isInteracting) {
                        return;
                    }
                    ensureEditorGridCss(editor);
                    const ctx = findGridFromNode(editor.getBody(), e.target);
                    if (ctx.row) {
                        cancelHide();
                        activeRow = ctx.row;
                        activeCol = ctx.col;
                        syncOverlay();
                    } else if (!pointerInOverlay) {
                        scheduleHide();
                    }
                });
            }, { passive: true });

            editorDoc.addEventListener('mouseleave', function () {
                if (!isInteracting && !pointerInOverlay) {
                    scheduleHide();
                }
            }, { passive: true });
        }

        overlay.addEventListener('pointerenter', function () {
            pointerInOverlay = true;
            cancelHide();
        });

        overlay.addEventListener('pointerleave', function () {
            pointerInOverlay = false;
            if (!isInteracting) {
                scheduleHide();
            }
        });

        // Right-midpoint fluid resize (cooperatively adjusts adjacent sibling if present unless Shift is held)
        resizeHandle.addEventListener('pointerdown', function (e) {
            if (!activeCol || !activeRow) {
                return;
            }
            e.preventDefault();
            e.stopPropagation();

            isInteracting = true;
            resizeHandle.classList.add('is-dragging');
            dragTooltip.classList.remove('mb-ve-hidden');

            const targetCol = activeCol;
            const targetRow = activeRow;
            const startX = e.clientX;
            const startSpan = getColSpan(targetCol);
            const nextSibling = targetCol.nextElementSibling;
            const nextCol = (nextSibling && isColElement(nextSibling)) ? nextSibling : null;
            const nextStartSpan = nextCol ? getColSpan(nextCol) : 0;
            const rowWidth = Math.max(120, targetRow.getBoundingClientRect().width);
            const stepPx = rowWidth / 12;
            let lastSpan = startSpan;

            function onMove(moveEvent) {
                const rawDelta = Math.round((moveEvent.clientX - startX) / stepPx);
                let nextTargetSpan;

                if (nextCol && !moveEvent.shiftKey && (startSpan + nextStartSpan) <= 12) {
                    const combined = startSpan + nextStartSpan;
                    nextTargetSpan = Math.max(1, Math.min(combined - 1, startSpan + rawDelta));
                    const nextSiblingSpan = combined - nextTargetSpan;
                    if (nextTargetSpan !== lastSpan) {
                        lastSpan = setColSpan(targetCol, nextTargetSpan);
                        setColSpan(nextCol, nextSiblingSpan);
                    }
                } else {
                    nextTargetSpan = Math.max(1, Math.min(12, startSpan + rawDelta));
                    if (nextTargetSpan !== lastSpan) {
                        lastSpan = setColSpan(targetCol, nextTargetSpan);
                    }
                }
                syncOverlay();
            }

            function onUp() {
                window.removeEventListener('pointermove', onMove, true);
                window.removeEventListener('pointerup', onUp, true);
                window.removeEventListener('pointercancel', onUp, true);
                isInteracting = false;
                resizeHandle.classList.remove('is-dragging');
                dragTooltip.classList.add('mb-ve-hidden');

                if (lastSpan !== startSpan) {
                    editor.undoManager.add();
                    editor.nodeChanged();
                }
                syncOverlay();
            }

            window.addEventListener('pointermove', onMove, true);
            window.addEventListener('pointerup', onUp, true);
            window.addEventListener('pointercancel', onUp, true);
        });

        // Drag-and-drop column reordering inside the row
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
            colDragHandle.classList.add('is-dragging');

            const draggedCol = activeCol;
            const parentRow = activeRow;
            const iframe = editor.iframeElement || (editor.getWin() && editor.getWin().frameElement);
            const iframeRect = iframe.getBoundingClientRect();
            let dropTargetCol = null;
            let insertBefore = true;

            function onMove(moveEvent) {
                const cursorX = moveEvent.clientX - iframeRect.left;
                const currentCols = getDirectColumns(parentRow);
                let bestCol = null;
                let bestBefore = true;
                let bestDist = Infinity;

                currentCols.forEach(function (col) {
                    const rect = col.getBoundingClientRect();
                    const distLeft = Math.abs(cursorX - rect.left);
                    const distRight = Math.abs(cursorX - rect.right);
                    if (distLeft < bestDist) {
                        bestDist = distLeft;
                        bestCol = col;
                        bestBefore = true;
                    }
                    if (distRight < bestDist) {
                        bestDist = distRight;
                        bestCol = col;
                        bestBefore = false;
                    }
                });

                if (bestCol) {
                    dropTargetCol = bestCol;
                    insertBefore = bestBefore;
                    const rect = bestCol.getBoundingClientRect();
                    const lineX = bestBefore ? rect.left : rect.right;
                    dropLine.style.setProperty('--mb-drop-left', Math.round(lineX - 1) + 'px');
                    dropLine.style.setProperty('--mb-drop-top', Math.round(rect.top) + 'px');
                    dropLine.style.setProperty('--mb-drop-height', Math.round(rect.height) + 'px');
                    dropLine.classList.remove('mb-ve-hidden');
                }
            }

            function onUp() {
                window.removeEventListener('pointermove', onMove, true);
                window.removeEventListener('pointerup', onUp, true);
                window.removeEventListener('pointercancel', onUp, true);
                isInteracting = false;
                colDragHandle.classList.remove('is-dragging');
                dropLine.classList.add('mb-ve-hidden');

                if (dropTargetCol && dropTargetCol !== draggedCol) {
                    const refNode = insertBefore ? dropTargetCol : dropTargetCol.nextSibling;
                    if (refNode !== draggedCol) {
                        editor.undoManager.transact(function () {
                            parentRow.insertBefore(draggedCol, refNode);
                        });
                        editor.nodeChanged();
                    }
                }
                syncOverlay();
            }

            window.addEventListener('pointermove', onMove, true);
            window.addEventListener('pointerup', onUp, true);
            window.addEventListener('pointercancel', onUp, true);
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
