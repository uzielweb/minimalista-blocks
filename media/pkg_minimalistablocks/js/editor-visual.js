/**
 * Minimalista Blocks - Inline Visual Bootstrap 5.3 Row & Column Editor for TinyMCE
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
            '  outline: 1px dashed rgba(13, 110, 253, 0.35);',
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
            '  outline: 1px dotted rgba(108, 117, 125, 0.45);',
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
        if (!doc || !doc.head) {
            return;
        }
        if (doc.getElementById(GRID_STYLE_ID)) {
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
            if (bp === 'md' || bp === 'lg' || bp === 'xl' || bp === 'xxl' || bp === 'sm') {
                toRemove.push(cls);
            } else if (!bp) {
                if (cls === 'col-12') {
                    hasBaseCol12 = true;
                } else {
                    toRemove.push(cls);
                }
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

    function findActiveGridContext(editor) {
        const body = editor.getBody();
        const node = editor.selection ? editor.selection.getNode() : null;
        if (!body || !node || !body.contains(node)) {
            return { row: null, col: null };
        }

        let col = null;
        let row = null;
        let cur = node;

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

    function createButton(className, label, title, onClick, iconClass) {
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
        }
        if (label) {
            const text = document.createElement('span');
            text.textContent = label;
            btn.appendChild(text);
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

        // Quickbar above TinyMCE container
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

        function insertRowPreset(spans, afterRow) {
            ensureEditorGridCss(editor);
            const doc = editor.getDoc();
            const newRow = createRowElement(doc, spans);

            editor.undoManager.transact(function () {
                if (afterRow && afterRow.parentNode) {
                    afterRow.parentNode.insertBefore(newRow, afterRow.nextSibling);
                } else {
                    const ctx = findActiveGridContext(editor);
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
                const targetP = firstCol.querySelector('p') || firstCol;
                editor.selection.select(targetP, true);
                editor.selection.collapse(true);
            }
            editor.nodeChanged();
            syncOverlay();
        }

        presets.forEach(function (preset) {
            const label = t(preset.key, preset.fallback);
            quickbar.appendChild(createButton('mb-ve-btn', label, label, function () {
                insertRowPreset(preset.spans, null);
            }));
        });

        // Stage wrapper + overlay container sitting cleanly on top of TinyMCE
        const stage = document.createElement('div');
        stage.className = 'mb-ve-stage';
        container.parentNode.insertBefore(quickbar, container);
        container.parentNode.insertBefore(stage, container);
        stage.appendChild(container);

        const overlay = document.createElement('div');
        overlay.className = 'mb-ve-overlay';
        stage.appendChild(overlay);

        // Active Row outline + toolbar
        const rowBox = document.createElement('div');
        rowBox.className = 'mb-ve-row-box mb-ve-hidden';
        const rowBar = document.createElement('div');
        rowBar.className = 'mb-ve-bar mb-ve-row-bar';

        const rowTag = document.createElement('span');
        rowTag.className = 'mb-ve-tag mb-ve-tag-row';
        rowTag.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ROW_LABEL', 'Row');
        rowBar.appendChild(rowTag);

        let activeRow = null;
        let activeCol = null;
        let isDragging = false;

        rowBar.appendChild(createButton(
            'mb-ve-icon-btn',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADD_COL', '+ Column'),
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADD_COL', '+ Column'),
            function () {
                if (!activeRow) {
                    return;
                }
                const doc = editor.getDoc();
                const cols = getDirectColumns(activeRow);
                const newCount = cols.length + 1;
                const autoSpan = Math.max(1, Math.min(12, Math.floor(12 / newCount)));
                let addedCol = null;
                editor.undoManager.transact(function () {
                    addedCol = createColumnElement(doc, autoSpan);
                    activeRow.appendChild(addedCol);
                });
                if (addedCol && editor.selection) {
                    editor.selection.select(addedCol.querySelector('p') || addedCol, true);
                    editor.selection.collapse(true);
                }
                editor.nodeChanged();
                syncOverlay();
            }
        ));

        rowBar.appendChild(createButton(
            'mb-ve-icon-btn',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_EQUALIZE', 'Equalize'),
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_EQUALIZE_TITLE', 'Distribute widths evenly in row'),
            function () {
                if (!activeRow) {
                    return;
                }
                const cols = getDirectColumns(activeRow);
                if (!cols.length) {
                    return;
                }
                const even = Math.max(1, Math.min(12, Math.floor(12 / cols.length)));
                const remainder = 12 - (even * cols.length);
                editor.undoManager.transact(function () {
                    cols.forEach(function (colEl, idx) {
                        const target = idx === cols.length - 1 && even * cols.length <= 12
                            ? even + Math.max(0, remainder)
                            : even;
                        setColSpan(colEl, target);
                    });
                });
                editor.nodeChanged();
                syncOverlay();
            }
        ));

        rowBar.appendChild(createButton(
            'mb-ve-icon-btn',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADD_ROW_BELOW', '+ Row below'),
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADD_ROW_BELOW', '+ Row below'),
            function () {
                if (!activeRow) {
                    return;
                }
                insertRowPreset([6, 6], activeRow);
            }
        ));

        rowBar.appendChild(createButton(
            'mb-ve-icon-btn mb-ve-icon-btn-danger',
            '',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_DEL_ROW', 'Delete row'),
            function () {
                if (!activeRow || !activeRow.parentNode) {
                    return;
                }
                const rowToRemove = activeRow;
                activeRow = null;
                activeCol = null;
                editor.undoManager.transact(function () {
                    rowToRemove.parentNode.removeChild(rowToRemove);
                });
                editor.nodeChanged();
                syncOverlay();
            },
            'fa-solid fa-trash'
        ));

        rowBox.appendChild(rowBar);
        overlay.appendChild(rowBox);

        // Active Column outline + toolbar + drag handle
        const colBox = document.createElement('div');
        colBox.className = 'mb-ve-col-box mb-ve-hidden';
        const colBar = document.createElement('div');
        colBar.className = 'mb-ve-bar mb-ve-col-bar';

        const colTag = document.createElement('span');
        colTag.className = 'mb-ve-tag';
        colTag.textContent = 'col-md-12';

        colBar.appendChild(createButton(
            'mb-ve-icon-btn',
            '-',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COL_DEC', 'Decrease column width'),
            function () {
                if (!activeCol) {
                    return;
                }
                const next = Math.max(1, getColSpan(activeCol) - 1);
                editor.undoManager.transact(function () {
                    setColSpan(activeCol, next);
                });
                editor.nodeChanged();
                syncOverlay();
            }
        ));

        colBar.appendChild(colTag);

        colBar.appendChild(createButton(
            'mb-ve-icon-btn',
            '+',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COL_INC', 'Increase column width'),
            function () {
                if (!activeCol) {
                    return;
                }
                const next = Math.min(12, getColSpan(activeCol) + 1);
                editor.undoManager.transact(function () {
                    setColSpan(activeCol, next);
                });
                editor.nodeChanged();
                syncOverlay();
            }
        ));

        colBar.appendChild(createButton(
            'mb-ve-icon-btn',
            '',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COL_LEFT', 'Move column left'),
            function () {
                if (!activeCol || !activeRow) {
                    return;
                }
                const prev = activeCol.previousElementSibling;
                if (!prev || !isColElement(prev)) {
                    return;
                }
                editor.undoManager.transact(function () {
                    activeRow.insertBefore(activeCol, prev);
                });
                editor.nodeChanged();
                syncOverlay();
            },
            'fa-solid fa-arrow-left'
        ));

        colBar.appendChild(createButton(
            'mb-ve-icon-btn',
            '',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COL_RIGHT', 'Move column right'),
            function () {
                if (!activeCol || !activeRow) {
                    return;
                }
                const next = activeCol.nextElementSibling;
                if (!next || !isColElement(next)) {
                    return;
                }
                editor.undoManager.transact(function () {
                    activeRow.insertBefore(next, activeCol);
                });
                editor.nodeChanged();
                syncOverlay();
            },
            'fa-solid fa-arrow-right'
        ));

        colBar.appendChild(createButton(
            'mb-ve-icon-btn mb-ve-icon-btn-danger',
            '',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_DEL_COL', 'Delete column'),
            function () {
                if (!activeCol || !activeRow) {
                    return;
                }
                const colToRemove = activeCol;
                const sibling = colToRemove.previousElementSibling || colToRemove.nextElementSibling;
                const parentRow = activeRow;
                activeCol = null;
                editor.undoManager.transact(function () {
                    parentRow.removeChild(colToRemove);
                    if (!getDirectColumns(parentRow).length && parentRow.parentNode) {
                        parentRow.parentNode.removeChild(parentRow);
                        activeRow = null;
                    }
                });
                if (sibling && isColElement(sibling) && editor.selection) {
                    editor.selection.select(sibling, true);
                    editor.selection.collapse(true);
                }
                editor.nodeChanged();
                syncOverlay();
            },
            'fa-solid fa-xmark'
        ));

        const resizeHandle = document.createElement('div');
        resizeHandle.className = 'mb-ve-resize-handle';
        resizeHandle.title = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_DRAG_RESIZE', 'Drag to resize column');
        resizeHandle.setAttribute('role', 'separator');
        resizeHandle.setAttribute('aria-orientation', 'vertical');

        const dragTooltip = document.createElement('span');
        dragTooltip.className = 'mb-ve-drag-tooltip mb-ve-hidden';
        resizeHandle.appendChild(dragTooltip);

        colBox.appendChild(colBar);
        colBox.appendChild(resizeHandle);
        overlay.appendChild(colBox);

        function setBoxVars(el, left, top, width, height) {
            el.style.setProperty('--mb-left', Math.round(left) + 'px');
            el.style.setProperty('--mb-top', Math.round(top) + 'px');
            el.style.setProperty('--mb-width', Math.max(0, Math.round(width)) + 'px');
            el.style.setProperty('--mb-height', Math.max(0, Math.round(height)) + 'px');
        }

        function syncOverlay() {
            const iframe = editor.iframeElement || (editor.getWin() && editor.getWin().frameElement);
            if (!iframe || !activeRow || !editor.getBody().contains(activeRow)) {
                if (!isDragging) {
                    const ctx = findActiveGridContext(editor);
                    activeRow = ctx.row;
                    activeCol = ctx.col;
                }
            }

            if (!iframe || !activeRow || !editor.getBody().contains(activeRow)) {
                rowBox.classList.add('mb-ve-hidden');
                colBox.classList.add('mb-ve-hidden');
                return;
            }

            const stageRect = stage.getBoundingClientRect();
            const iframeRect = iframe.getBoundingClientRect();
            const offsetX = iframeRect.left - stageRect.left;
            const offsetY = iframeRect.top - stageRect.top;

            const rRect = activeRow.getBoundingClientRect();
            rowBox.classList.remove('mb-ve-hidden');
            setBoxVars(rowBox, offsetX + rRect.left, offsetY + rRect.top, rRect.width, rRect.height);

            if (activeCol && editor.getBody().contains(activeCol)) {
                const cRect = activeCol.getBoundingClientRect();
                const span = getColSpan(activeCol);
                colTag.textContent = 'col-md-' + span;
                dragTooltip.textContent = 'col-md-' + span + ' (' + span + '/12)';
                colBox.classList.remove('mb-ve-hidden');
                setBoxVars(colBox, offsetX + cRect.left, offsetY + cRect.top, cRect.width, cRect.height);
            } else {
                colBox.classList.add('mb-ve-hidden');
            }
        }

        function refreshSelection() {
            if (isDragging) {
                return;
            }
            ensureEditorGridCss(editor);
            const ctx = findActiveGridContext(editor);
            activeRow = ctx.row;
            activeCol = ctx.col;
            syncOverlay();
        }

        // Dynamic edge-drag column resizing
        resizeHandle.addEventListener('pointerdown', function (e) {
            if (!activeCol || !activeRow) {
                return;
            }
            e.preventDefault();
            e.stopPropagation();

            isDragging = true;
            resizeHandle.classList.add('is-dragging');
            dragTooltip.classList.remove('mb-ve-hidden');

            const targetCol = activeCol;
            const targetRow = activeRow;
            const startX = e.clientX;
            const startSpan = getColSpan(targetCol);
            const rowWidth = Math.max(120, targetRow.getBoundingClientRect().width);
            const stepPx = rowWidth / 12;
            let lastSpan = startSpan;

            function onMove(moveEvent) {
                const deltaCols = Math.round((moveEvent.clientX - startX) / stepPx);
                const nextSpan = Math.max(1, Math.min(12, startSpan + deltaCols));
                if (nextSpan !== lastSpan) {
                    lastSpan = setColSpan(targetCol, nextSpan);
                }
                syncOverlay();
            }

            function onUp() {
                window.removeEventListener('pointermove', onMove, true);
                window.removeEventListener('pointerup', onUp, true);
                window.removeEventListener('pointercancel', onUp, true);
                isDragging = false;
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

        editor.on('NodeChange keyup click focus SetContent', refreshSelection);

        const editorWin = editor.getWin();
        if (editorWin) {
            editorWin.addEventListener('scroll', syncOverlay, { passive: true });
        }
        window.addEventListener('scroll', syncOverlay, { passive: true });
        window.addEventListener('resize', syncOverlay, { passive: true });

        if (typeof ResizeObserver === 'function') {
            const ro = new ResizeObserver(syncOverlay);
            ro.observe(stage);
        }

        // Remove temporary editor stylesheet before TinyMCE serializes HTML
        editor.on('GetContent', function (ev) {
            if (ev && typeof ev.content === 'string') {
                ev.content = ev.content.replace(/<style[^>]*id=["']mb-inline-grid-css["'][^>]*>[\s\S]*?<\/style>/gi, '');
            }
        });

        refreshSelection();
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
