/**
 * Minimalista Blocks - Universal Inline Bootstrap 5.3 Visual Grid & Utility Inspector
 */
(function () {
    'use strict';

    const COL_CLASS_REGEX = /^col(?:-(sm|md|lg|xl|xxl))?-(\d{1,2})$/;
    const CORE_COL_REGEX = /^col(?:-\d{1,2}|-md-\d{1,2})$/;
    const GRID_STYLE_ID = 'mb-inline-grid-css';
    const HEADING_REGEX = /^H[1-6]$/;
    const ITEM_TAGS = new Set(['SECTION', 'P', 'A', 'IMG', 'H1', 'H2', 'H3', 'H4', 'H5', 'H6', 'TABLE', 'UL', 'OL', 'BLOCKQUOTE']);
    const ITEM_CLASSES = ['container', 'container-fluid', 'card', 'alert', 'accordion', 'list-group', 'badge', 'carousel', 'nav-tabs', 'nav-pills', 'nav-underline', 'tab-content', 'btn-group', 'btn-group-vertical', 'progress', 'progress-stacked', 'modal', 'offcanvas', 'ratio', 'dropdown', 'dropup', 'dropend', 'dropstart', 'breadcrumb', 'pagination'];

    function getCatalog() {
        return window.MinimalistaBsCatalog || {
            TABS: [],
            TAB_PRESETS: {},
            CONTEXT_PRESETS: {},
            AUTOCOMPLETE_CLASSES: [],
            COMPONENTS: [],
            buildPreviewCss: null
        };
    }

    function t(key, fallback) {
        if (window.Joomla && Joomla.Text && typeof Joomla.Text._ === 'function') {
            const val = Joomla.Text._(key);
            if (val && val !== key) {
                return val;
            }
        }
        return fallback || key;
    }

    function ensureEditorGridCss(editor) {
        const doc = editor.getDoc();
        if (!doc || !doc.head || doc.getElementById(GRID_STYLE_ID)) {
            return;
        }
        const catalog = getCatalog();
        const cssText = typeof catalog.buildPreviewCss === 'function' ? catalog.buildPreviewCss() : '';
        if (!cssText) {
            return;
        }
        const style = doc.createElement('style');
        style.id = GRID_STYLE_ID;
        style.type = 'text/css';
        style.setAttribute('data-mce-bogus', 'all');
        style.textContent = cssText;
        doc.head.appendChild(style);
    }

    function syncVideoPosters(editor) {
        const body = editor && editor.getBody ? editor.getBody() : null;
        if (!body) {
            return;
        }
        const doc = editor.getDoc();
        body.querySelectorAll('.ratio').forEach(function (ratioEl) {
            const ifr = ratioEl.querySelector('iframe');
            const src = ifr ? (ifr.getAttribute('src') || ifr.getAttribute('data-mce-p-src') || '') : '';
            const m = src.match(/youtube(?:-nocookie)?\.com\/embed\/([a-zA-Z0-9_-]{6,})/i);
            const existing = ratioEl.querySelector(':scope > .mb-ve-yt-poster');
            if (!m) {
                if (existing && existing.parentNode) {
                    existing.parentNode.removeChild(existing);
                }
                return;
            }
            const vidId = m[1];
            const poster = existing || doc.createElement('span');
            poster.className = 'mb-ve-yt-poster';
            poster.setAttribute('data-mce-bogus', 'all');
            poster.setAttribute('contenteditable', 'false');
            poster.style.backgroundImage = 'url("https://i.ytimg.com/vi/' + vidId + '/hqdefault.jpg")';
            if (!existing) {
                const play = doc.createElement('span');
                play.className = 'mb-ve-yt-play';
                const badge = doc.createElement('span');
                badge.className = 'mb-ve-yt-badge';
                badge.textContent = 'YouTube · ' + vidId;
                poster.appendChild(play);
                poster.appendChild(badge);
                ratioEl.appendChild(poster);
            } else {
                const badgeEl = poster.querySelector('.mb-ve-yt-badge');
                if (badgeEl) {
                    badgeEl.textContent = 'YouTube · ' + vidId;
                }
            }
        });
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

    function detectElementKind(el) {
        if (!el || el.nodeType !== 1 || !el.classList) {
            return 'generic';
        }
        const tag = el.tagName;
        if (tag === 'SECTION' || el.classList.contains('container') || el.classList.contains('container-fluid')) {
            return 'section';
        }
        if (el.classList.contains('row')) {
            return 'row';
        }
        if (isColElement(el)) {
            return 'col';
        }
        if (tag === 'A') {
            return 'a';
        }
        if (tag === 'IMG') {
            return 'img';
        }
        if (HEADING_REGEX.test(tag)) {
            return 'heading';
        }
        if (el.classList.contains('card')) {
            return 'card';
        }
        if (el.classList.contains('alert')) {
            return 'alert';
        }
        if (tag === 'TABLE') {
            return 'table';
        }
        if (tag === 'UL' || tag === 'OL') {
            return 'list';
        }
        if (tag === 'P' || tag === 'BLOCKQUOTE') {
            return 'text';
        }
        return 'generic';
    }

    function getTargetLabel(el, kind) {
        if (!el || el.nodeType !== 1) {
            return '';
        }
        if (kind === 'row') {
            return '<div.row>';
        }
        if (kind === 'col') {
            return '<div.col-md-' + getColSpan(el) + '>';
        }
        const tag = el.tagName.toLowerCase();
        if (el.classList.contains('card')) {
            return '<' + tag + '.card>';
        }
        if (el.classList.contains('alert')) {
            return '<' + tag + '.alert>';
        }
        if (el.classList.contains('container-fluid')) {
            return '<' + tag + '.container-fluid>';
        }
        if (el.classList.contains('container')) {
            return '<' + tag + '.container>';
        }
        return '<' + tag + '>';
    }

    function getItemBadgeText(el) {
        if (!el || el.nodeType !== 1) {
            return '';
        }
        if (el.classList.contains('card')) {
            return 'card';
        }
        if (el.classList.contains('alert')) {
            return 'alert';
        }
        if (el.classList.contains('accordion')) {
            return 'accordion';
        }
        if (el.classList.contains('list-group')) {
            return 'list-group';
        }
        if (el.classList.contains('badge')) {
            return 'badge';
        }
        if (el.classList.contains('container-fluid') || el.classList.contains('container')) {
            return 'container';
        }
        return el.tagName.toLowerCase();
    }

    function getEditableClasses(el, kind) {
        if (!el || !el.classList) {
            return [];
        }
        const list = [];
        for (let i = 0; i < el.classList.length; i += 1) {
            const cls = el.classList[i];
            if (kind === 'col' && (cls === 'col' || CORE_COL_REGEX.test(cls))) {
                continue;
            }
            if (kind === 'row' && cls === 'row') {
                continue;
            }
            list.push(cls);
        }
        return list;
    }

    function applyElementClasses(el, kind, rawText) {
        if (!el || !el.classList) {
            return [];
        }
        const preserved = [];
        for (let i = 0; i < el.classList.length; i += 1) {
            const cls = el.classList[i];
            if (kind === 'col' && (cls === 'col' || CORE_COL_REGEX.test(cls))) {
                preserved.push(cls);
            } else if (kind === 'row' && cls === 'row') {
                preserved.push(cls);
            }
        }

        const seen = Object.create(null);
        const cleanList = [];
        String(rawText || '').split(/\s+/).forEach(function (token) {
            const clean = token.replace(/[^a-zA-Z0-9_-]/g, '');
            if (!clean || seen[clean]) {
                return;
            }
            if (kind === 'col' && (clean === 'col' || CORE_COL_REGEX.test(clean))) {
                return;
            }
            if (kind === 'row' && clean === 'row') {
                return;
            }
            seen[clean] = true;
            cleanList.push(clean);
        });

        const merged = preserved.concat(cleanList).join(' ');
        if (merged) {
            el.className = merged;
        } else {
            el.removeAttribute('class');
        }
        return cleanList;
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

    function isInspectableItem(el) {
        if (!el || el.nodeType !== 1 || !el.classList) {
            return false;
        }
        if (el.classList.contains('row') || isColElement(el)) {
            return false;
        }
        if (ITEM_TAGS.has(el.tagName)) {
            return true;
        }
        for (let i = 0; i < ITEM_CLASSES.length; i += 1) {
            if (el.classList.contains(ITEM_CLASSES[i])) {
                return true;
            }
        }
        return false;
    }

    function findGridAndItemFromNode(body, node) {
        if (!body || !node || !body.contains(node)) {
            return { row: null, col: null, item: null };
        }
        let col = null;
        let row = null;
        let item = null;
        let cur = node.nodeType === 1 ? node : node.parentElement;

        while (cur && cur !== body) {
            if (!col && isColElement(cur) && cur.parentElement && cur.parentElement.classList && cur.parentElement.classList.contains('row')) {
                col = cur;
            } else if (!row && cur.nodeType === 1 && cur.classList && cur.classList.contains('row')) {
                row = cur;
            } else if (!item && isInspectableItem(cur)) {
                item = cur;
            }
            cur = cur.parentElement;
        }
        return { row: row, col: col, item: item };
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

        const catalog = getCatalog();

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

        presets.forEach(function (preset) {
            const label = t(preset.key, preset.fallback);
            quickbar.appendChild(createActionButton('mb-ve-btn', label, label, function () {
                insertRowPreset(preset.spans, null, 'after');
            }));
        });

        // + Bootstrap Component Quick-Inserter Dropdown
        const bsWrap = document.createElement('div');
        bsWrap.className = 'mb-ve-bs-wrap';
        const bsBtnLabel = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_INSERT_BS', '+ Bootstrap');
        const bsMenu = document.createElement('div');
        bsMenu.className = 'mb-ve-bs-menu mb-ve-hidden';

        const bsToggleBtn = createActionButton('mb-ve-btn', bsBtnLabel, bsBtnLabel, function () {
            bsMenu.classList.toggle('mb-ve-hidden');
        });

        (catalog.COMPONENTS || []).forEach(function (comp) {
            const compLabel = t(comp.key, comp.fallback);
            const itemBtn = createActionButton('mb-ve-bs-item', '', compLabel, function () {
                bsMenu.classList.add('mb-ve-hidden');
                ensureEditorGridCss(editor);
                const html = comp.buildHtml(t);
                editor.undoManager.transact(function () {
                    editor.insertContent(html);
                });
                editor.nodeChanged();
                syncOverlay();
            }, comp.icon);
            const textSpan = document.createElement('span');
            textSpan.textContent = compLabel;
            itemBtn.appendChild(textSpan);
            bsMenu.appendChild(itemBtn);
        });

        bsWrap.appendChild(bsToggleBtn);
        bsWrap.appendChild(bsMenu);
        quickbar.appendChild(bsWrap);

        container.parentNode.insertBefore(quickbar, container);

        // Overlay mounted directly in document.body to keep the iframe intact
        const overlay = document.createElement('div');
        overlay.className = 'mb-ve-overlay';
        document.body.appendChild(overlay);

        // Row box + handles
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

        const rowClassesBtn = createActionButton(
            'mb-ve-side-btn',
            '',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ROW_CLASSES', 'Row CSS classes'),
            function (e) {
                if (activeRow) {
                    toggleInspectorFor(activeRow, 'row', e.currentTarget);
                }
            },
            'fa-solid fa-code'
        );
        rowSide.appendChild(rowClassesBtn);

        rowSide.appendChild(createActionButton(
            'mb-ve-side-btn mb-ve-side-btn-danger',
            '×',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_DEL_ROW', 'Delete row'),
            function () {
                if (!activeRow || !activeRow.parentNode) {
                    return;
                }
                closeInspector();
                const target = activeRow;
                activeRow = null;
                activeCol = null;
                activeItem = null;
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

        // Column box + chip + resize handle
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

        const colClassesBtn = createActionButton(
            'mb-ve-mini-btn',
            '',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COL_CLASSES', 'Column CSS classes'),
            function (e) {
                if (activeCol) {
                    toggleInspectorFor(activeCol, 'col', e.currentTarget);
                }
            },
            'fa-solid fa-code'
        );

        colChip.appendChild(colDragHandle);
        colChip.appendChild(spanBadge);
        colChip.appendChild(colClassesBtn);
        colChip.appendChild(createActionButton(
            'mb-ve-mini-btn',
            '+',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADD_COL_AFTER', '+ Column next'),
            function () {
                if (!activeCol || !activeRow) {
                    return;
                }
                closeInspector();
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
                closeInspector();
                const colTarget = activeCol;
                const rowTarget = activeRow;
                const sibling = colTarget.previousElementSibling || colTarget.nextElementSibling;
                activeCol = isColElement(sibling) ? sibling : null;
                activeItem = null;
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

        colBox.appendChild(colChip);
        colBox.appendChild(resizeHandle);
        overlay.appendChild(colBox);
        overlay.appendChild(dropLine);

        // Inner item / section box + chip
        const itemBox = document.createElement('div');
        itemBox.className = 'mb-ve-item-box mb-ve-hidden';
        const itemChip = document.createElement('div');
        itemChip.className = 'mb-ve-item-chip';

        const itemTag = document.createElement('span');
        itemTag.className = 'mb-ve-item-tag';
        itemTag.textContent = 'p';

        const itemConfigBtn = createActionButton(
            'mb-ve-mini-btn mb-ve-hidden',
            '',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_BTN', 'Configure component'),
            function (e) {
                if (activeItem && window.MinimalistaBsAdapters) {
                    const match = window.MinimalistaBsAdapters.detectInTree(activeItem, editor.getBody());
                    if (match) {
                        toggleCompPopover(match, e.currentTarget);
                    }
                }
            },
            'fa-solid fa-sliders'
        );

        const itemClassesBtn = createActionButton(
            'mb-ve-mini-btn',
            '',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ITEM_CLASSES', 'Element CSS classes'),
            function (e) {
                if (activeItem) {
                    toggleInspectorFor(activeItem, detectElementKind(activeItem), e.currentTarget);
                }
            },
            'fa-solid fa-code'
        );

        const itemDelBtn = createActionButton(
            'mb-ve-mini-btn mb-ve-mini-btn-danger',
            '×',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_DEL_ITEM', 'Delete element'),
            function () {
                if (!activeItem || !activeItem.parentNode) {
                    return;
                }
                closeInspector();
                closeCompPopover();
                const target = activeItem;
                activeItem = null;
                editor.undoManager.transact(function () {
                    target.parentNode.removeChild(target);
                });
                editor.nodeChanged();
                syncOverlay();
            }
        );

        itemChip.appendChild(itemTag);
        itemChip.appendChild(itemConfigBtn);
        itemChip.appendChild(itemClassesBtn);
        itemChip.appendChild(itemDelBtn);
        itemBox.appendChild(itemChip);
        overlay.appendChild(itemBox);

        // Shared Universal Class Inspector Popover (fixed in document.body)
        const classPopover = document.createElement('div');
        classPopover.className = 'mb-ve-class-popover mb-ve-hidden';

        const popHead = document.createElement('div');
        popHead.className = 'mb-ve-pop-head';
        const popTarget = document.createElement('span');
        popTarget.className = 'mb-ve-pop-target';
        const popClose = createActionButton(
            'mb-ve-mini-btn',
            '×',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_CLOSE_INSPECTOR', 'Close inspector'),
            function () {
                closeInspector();
            }
        );
        popHead.appendChild(popTarget);
        popHead.appendChild(popClose);
        classPopover.appendChild(popHead);

        const tabsBar = document.createElement('div');
        tabsBar.className = 'mb-ve-class-tabs';
        const tabButtons = [];
        let currentTabId = 'context';

        (catalog.TABS || []).forEach(function (tab) {
            const tabTitle = t(tab.key, tab.fallback);
            const btn = createActionButton('mb-ve-tab-btn', '', tabTitle, function () {
                currentTabId = tab.id;
                renderInspectorTabsAndChips();
            }, tab.icon);
            btn.setAttribute('data-tab-id', tab.id);
            tabButtons.push(btn);
            tabsBar.appendChild(btn);
        });
        classPopover.appendChild(tabsBar);

        const acWrap = document.createElement('div');
        acWrap.className = 'mb-ve-ac-wrap';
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

        const acList = document.createElement('div');
        acList.className = 'mb-ve-ac-list mb-ve-hidden';

        classRow.appendChild(classInput);
        classRow.appendChild(classApplyBtn);
        acWrap.appendChild(classRow);
        acWrap.appendChild(acList);
        classPopover.appendChild(acWrap);

        const classChipsWrap = document.createElement('div');
        classChipsWrap.className = 'mb-ve-class-chips';
        classPopover.appendChild(classChipsWrap);
        document.body.appendChild(classPopover);

        // Component Settings Studio Popover (fixed in document.body)
        const compPopover = document.createElement('div');
        compPopover.className = 'mb-ve-comp-popover mb-ve-hidden';
        const compHead = document.createElement('div');
        compHead.className = 'mb-ve-pop-head';
        const compTitle = document.createElement('span');
        compTitle.className = 'mb-ve-pop-target';
        const compClose = createActionButton(
            'mb-ve-mini-btn',
            '×',
            t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_CLOSE_INSPECTOR', 'Close inspector'),
            function () {
                closeCompPopover();
            }
        );
        compHead.appendChild(compTitle);
        compHead.appendChild(compClose);
        const compBody = document.createElement('div');
        compPopover.appendChild(compHead);
        compPopover.appendChild(compBody);
        document.body.appendChild(compPopover);

        let activeRow = null;
        let activeCol = null;
        let activeItem = null;
        let inspectTargetEl = null;
        let inspectTargetKind = 'col';
        let inspectTriggerBtn = null;
        let compMatchRoot = null;
        let compTriggerBtn = null;
        let hoverCount = 0;
        let isInteracting = false;
        let isPopoverOpen = false;
        let isCompOpen = false;
        let hideTimer = null;
        let rafPending = false;
        let acMatches = [];
        let acSelectedIdx = -1;

        function getCurrentTokenBounds() {
            const val = classInput.value;
            const pos = typeof classInput.selectionStart === 'number' ? classInput.selectionStart : val.length;
            let start = pos;
            while (start > 0 && !/\s/.test(val.charAt(start - 1))) {
                start -= 1;
            }
            let end = pos;
            while (end < val.length && !/\s/.test(val.charAt(end))) {
                end += 1;
            }
            return {
                start: start,
                end: end,
                word: val.slice(start, end)
            };
        }

        function hideAutocomplete() {
            acMatches = [];
            acSelectedIdx = -1;
            acList.classList.add('mb-ve-hidden');
        }

        function applyAutocompleteChoice(clsName) {
            const bounds = getCurrentTokenBounds();
            const val = classInput.value;
            const before = val.slice(0, bounds.start);
            const after = val.slice(bounds.end);
            const otherTokens = (before + ' ' + after).trim().split(/\s+/).filter(function (token) {
                return Boolean(token) && token !== clsName;
            });
            const nextTokens = typeof catalog.toggleClassInList === 'function'
                ? catalog.toggleClassInList(otherTokens, clsName)
                : otherTokens.concat([clsName]);
            classInput.value = nextTokens.join(' ') + ' ';
            commitInspectorInput(false);
            hideAutocomplete();
            classInput.focus();
            classInput.setSelectionRange(classInput.value.length, classInput.value.length);
        }

        function updateAutocomplete() {
            const bounds = getCurrentTokenBounds();
            const query = bounds.word.trim().toLowerCase();
            if (!query) {
                hideAutocomplete();
                return;
            }

            const starts = [];
            const contains = [];
            (catalog.AUTOCOMPLETE_CLASSES || []).forEach(function (cls) {
                const low = cls.toLowerCase();
                if (low.indexOf(query) === 0) {
                    starts.push(cls);
                } else if (low.indexOf(query) !== -1) {
                    contains.push(cls);
                }
            });

            acMatches = starts.concat(contains).slice(0, 8);
            if (!acMatches.length) {
                hideAutocomplete();
                return;
            }

            acSelectedIdx = 0;
            renderAutocompleteList();
        }

        function renderAutocompleteList() {
            while (acList.firstChild) {
                acList.removeChild(acList.firstChild);
            }
            acMatches.forEach(function (cls, idx) {
                const opt = document.createElement('button');
                opt.type = 'button';
                opt.className = 'mb-ve-ac-item' + (idx === acSelectedIdx ? ' is-selected' : '');
                opt.textContent = cls;
                opt.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    applyAutocompleteChoice(cls);
                });
                acList.appendChild(opt);
            });
            acList.classList.remove('mb-ve-hidden');
        }

        function renderInspectorTabsAndChips() {
            tabButtons.forEach(function (btn) {
                btn.classList.toggle('is-active', btn.getAttribute('data-tab-id') === currentTabId);
            });

            while (classChipsWrap.firstChild) {
                classChipsWrap.removeChild(classChipsWrap.firstChild);
            }

            let presetList = [];
            if (currentTabId === 'context') {
                const ctxMap = catalog.CONTEXT_PRESETS || {};
                presetList = ctxMap[inspectTargetKind] || ctxMap.generic || [];
            } else {
                presetList = (catalog.TAB_PRESETS && catalog.TAB_PRESETS[currentTabId]) || [];
            }

            const activeTokens = classInput.value.trim() ? classInput.value.trim().split(/\s+/) : [];
            presetList.forEach(function (clsName) {
                const chipBtn = document.createElement('button');
                chipBtn.type = 'button';
                chipBtn.className = 'mb-ve-class-chip' + (activeTokens.indexOf(clsName) !== -1 ? ' is-active' : '');
                chipBtn.textContent = clsName;
                chipBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (!inspectTargetEl) {
                        return;
                    }
                    let tokens = classInput.value.trim() ? classInput.value.trim().split(/\s+/) : [];
                    if (typeof catalog.toggleClassInList === 'function') {
                        tokens = catalog.toggleClassInList(tokens, clsName);
                    } else {
                        const idx = tokens.indexOf(clsName);
                        if (idx === -1) {
                            tokens.push(clsName);
                        } else {
                            tokens.splice(idx, 1);
                        }
                    }
                    classInput.value = tokens.join(' ');
                    commitInspectorInput(false);
                });
                classChipsWrap.appendChild(chipBtn);
            });
        }

        function commitInspectorInput(shouldClose) {
            if (!inspectTargetEl) {
                return;
            }
            let updated = [];
            editor.undoManager.transact(function () {
                updated = applyElementClasses(inspectTargetEl, inspectTargetKind, classInput.value);
            });
            classInput.value = updated.join(' ');
            renderInspectorTabsAndChips();
            editor.nodeChanged();
            syncOverlay();
            if (shouldClose) {
                closeInspector();
            }
        }

        function positionFloatingBox(boxEl, triggerEl, boxW, boxH, leftVar, topVar) {
            const margin = 8;
            let left = margin;
            let top = margin;

            if (triggerEl && typeof triggerEl.getBoundingClientRect === 'function') {
                const r = triggerEl.getBoundingClientRect();
                left = r.right - boxW;
                top = r.bottom + 6;
                if (left < margin) {
                    left = r.left;
                }
                if (top + boxH > window.innerHeight - margin) {
                    top = Math.max(margin, r.top - boxH - 6);
                }
            }

            left = Math.max(margin, Math.min(window.innerWidth - boxW - margin, left));
            top = Math.max(margin, Math.min(window.innerHeight - boxH - margin, top));
            boxEl.style.setProperty(leftVar, Math.round(left) + 'px');
            boxEl.style.setProperty(topVar, Math.round(top) + 'px');
        }

        function openInspector(targetEl, kind, triggerBtn) {
            if (!targetEl) {
                return;
            }
            closeCompPopover();
            cancelHide();
            inspectTargetEl = targetEl;
            inspectTargetKind = kind;
            inspectTriggerBtn = triggerBtn || null;
            currentTabId = 'context';
            isPopoverOpen = true;

            popTarget.textContent = getTargetLabel(targetEl, kind);
            classInput.value = getEditableClasses(targetEl, kind).join(' ');
            hideAutocomplete();
            renderInspectorTabsAndChips();
            positionFloatingBox(classPopover, triggerBtn, 264, 260, '--mb-pop-left', '--mb-pop-top');
            classPopover.classList.remove('mb-ve-hidden');
            positionFloatingBox(classPopover, triggerBtn, 264, 260, '--mb-pop-left', '--mb-pop-top');

            window.setTimeout(function () {
                classInput.focus();
                classInput.select();
            }, 0);
        }

        function closeInspector() {
            isPopoverOpen = false;
            inspectTargetEl = null;
            inspectTriggerBtn = null;
            hideAutocomplete();
            classPopover.classList.add('mb-ve-hidden');
        }

        function openCompPopover(match, triggerBtn) {
            if (!match || !match.root || !window.MinimalistaBsAdapters) {
                return;
            }
            closeInspector();
            cancelHide();
            compMatchRoot = match.root;
            compTriggerBtn = triggerBtn || null;
            isCompOpen = true;
            compTitle.textContent = t(match.key, match.fallback);
            window.MinimalistaBsAdapters.renderPanel(compBody, match, editor, {
                t: t,
                sync: syncOverlay
            });
            positionFloatingBox(compPopover, triggerBtn, 288, 340, '--mb-cpop-left', '--mb-cpop-top');
            compPopover.classList.remove('mb-ve-hidden');
            positionFloatingBox(compPopover, triggerBtn, 288, 340, '--mb-cpop-left', '--mb-cpop-top');
        }

        function closeCompPopover() {
            isCompOpen = false;
            compMatchRoot = null;
            compTriggerBtn = null;
            compPopover.classList.add('mb-ve-hidden');
        }

        function toggleCompPopover(match, triggerBtn) {
            if (isCompOpen && compMatchRoot === match.root) {
                closeCompPopover();
            } else {
                openCompPopover(match, triggerBtn);
            }
        }

        function toggleInspectorFor(targetEl, kind, triggerBtn) {
            if (isPopoverOpen && inspectTargetEl === targetEl) {
                closeInspector();
            } else {
                openInspector(targetEl, kind, triggerBtn);
            }
        }

        compPopover.addEventListener('pointerdown', function (e) {
            e.stopPropagation();
        });
        compPopover.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                e.preventDefault();
                closeCompPopover();
            }
        });

        classPopover.addEventListener('pointerdown', function (e) {
            e.stopPropagation();
        });
        classInput.addEventListener('input', updateAutocomplete);
        classInput.addEventListener('keydown', function (e) {
            if (!acList.classList.contains('mb-ve-hidden') && acMatches.length) {
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    acSelectedIdx = (acSelectedIdx + 1) % acMatches.length;
                    renderAutocompleteList();
                    return;
                }
                if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    acSelectedIdx = (acSelectedIdx - 1 + acMatches.length) % acMatches.length;
                    renderAutocompleteList();
                    return;
                }
                if (e.key === 'Tab' || (e.key === 'Enter' && acSelectedIdx >= 0)) {
                    e.preventDefault();
                    applyAutocompleteChoice(acMatches[acSelectedIdx]);
                    return;
                }
                if (e.key === 'Escape') {
                    e.preventDefault();
                    hideAutocomplete();
                    return;
                }
            }

            if (e.key === 'Enter') {
                e.preventDefault();
                commitInspectorInput(true);
            } else if (e.key === 'Escape') {
                e.preventDefault();
                closeInspector();
            }
        });
        classApplyBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            commitInspectorInput(true);
        });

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
                    const ctx = findGridAndItemFromNode(body, editor.selection ? editor.selection.getNode() : null);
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
            activeItem = null;
            editor.nodeChanged();
            syncOverlay();
        }

        function cancelHide() {
            if (hideTimer !== null) {
                window.clearTimeout(hideTimer);
                hideTimer = null;
            }
        }

        function scheduleHide() {
            if (isPopoverOpen || isCompOpen) {
                return;
            }
            cancelHide();
            hideTimer = window.setTimeout(function () {
                if (hoverCount === 0 && !isInteracting && !isPopoverOpen && !isCompOpen) {
                    activeRow = null;
                    activeCol = null;
                    activeItem = null;
                    syncOverlay();
                }
            }, 180);
        }

        [rowSide, midTopBtn, midBottomBtn, colChip, resizeHandle, itemChip, classPopover, compPopover].forEach(function (handle) {
            handle.addEventListener('pointerenter', function () {
                hoverCount += 1;
                cancelHide();
            });
            handle.addEventListener('pointerleave', function () {
                hoverCount = Math.max(0, hoverCount - 1);
                if (hoverCount === 0 && !isInteracting && !isPopoverOpen && !isCompOpen) {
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
                itemBox.classList.add('mb-ve-hidden');
                return;
            }

            const iframeRect = iframe.getBoundingClientRect();
            if (iframeRect.width === 0 || iframeRect.height === 0) {
                rowBox.classList.add('mb-ve-hidden');
                colBox.classList.add('mb-ve-hidden');
                itemBox.classList.add('mb-ve-hidden');
                return;
            }

            overlay.style.setProperty('--mb-vp-left', Math.round(iframeRect.left) + 'px');
            overlay.style.setProperty('--mb-vp-top', Math.round(iframeRect.top) + 'px');
            overlay.style.setProperty('--mb-vp-w', Math.round(iframeRect.width) + 'px');
            overlay.style.setProperty('--mb-vp-h', Math.round(iframeRect.height) + 'px');

            function clampBoxToIframe(rect, iframeH, iframeW) {
                if (!rect || rect.width <= 0 || rect.height <= 0) {
                    return null;
                }
                const top = Math.max(14, Math.round(rect.top));
                const bottom = Math.min(Math.round(iframeH) - 14, Math.round(rect.bottom));
                const height = bottom - top;
                if (height < 14) {
                    return null;
                }
                const left = Math.max(4, Math.round(rect.left));
                const right = Math.min(Math.round(iframeW) - 4, Math.round(rect.right));
                const width = right - left;
                if (width < 20) {
                    return null;
                }
                return { left: left, top: top, width: width, height: height };
            }

            if (activeRow && body.contains(activeRow)) {
                const rClamped = clampBoxToIframe(activeRow.getBoundingClientRect(), iframeRect.height, iframeRect.width);
                if (rClamped) {
                    rowBox.classList.remove('mb-ve-hidden');
                    setBoxVars(rowBox, rClamped.left, rClamped.top, rClamped.width, rClamped.height);
                } else {
                    rowBox.classList.add('mb-ve-hidden');
                }
            } else {
                rowBox.classList.add('mb-ve-hidden');
            }

            if (activeCol && body.contains(activeCol)) {
                const cClamped = clampBoxToIframe(activeCol.getBoundingClientRect(), iframeRect.height, iframeRect.width);
                if (cClamped) {
                    const span = getColSpan(activeCol);
                    spanBadge.textContent = String(span);
                    dragTooltip.textContent = span + '/12';
                    colBox.classList.remove('mb-ve-hidden');
                    setBoxVars(colBox, cClamped.left, cClamped.top, cClamped.width, cClamped.height);
                } else {
                    colBox.classList.add('mb-ve-hidden');
                }
            } else {
                colBox.classList.add('mb-ve-hidden');
            }

            if (activeItem && body.contains(activeItem) && activeItem !== activeRow && activeItem !== activeCol) {
                const iClamped = clampBoxToIframe(activeItem.getBoundingClientRect(), iframeRect.height, iframeRect.width);
                if (iClamped) {
                    itemTag.textContent = getItemBadgeText(activeItem);
                    const adpMatch = window.MinimalistaBsAdapters ? window.MinimalistaBsAdapters.detectInTree(activeItem, body) : null;
                    if (adpMatch) {
                        const adpTitle = t(adpMatch.key, adpMatch.fallback);
                        itemConfigBtn.title = adpTitle;
                        itemConfigBtn.setAttribute('aria-label', adpTitle);
                        itemConfigBtn.classList.remove('mb-ve-hidden');
                    } else {
                        itemConfigBtn.classList.add('mb-ve-hidden');
                    }
                    itemBox.classList.remove('mb-ve-hidden');
                    setBoxVars(itemBox, iClamped.left, iClamped.top, iClamped.width, iClamped.height);
                } else {
                    itemBox.classList.add('mb-ve-hidden');
                }
            } else {
                itemBox.classList.add('mb-ve-hidden');
            }

            if (isPopoverOpen && inspectTriggerBtn) {
                positionFloatingBox(classPopover, inspectTriggerBtn, 264, 260, '--mb-pop-left', '--mb-pop-top');
            }
            if (isCompOpen && compTriggerBtn) {
                positionFloatingBox(compPopover, compTriggerBtn, 288, 340, '--mb-cpop-left', '--mb-cpop-top');
            }
        }

        const editorDoc = editor.getDoc();
        if (editorDoc) {
            editorDoc.addEventListener('mousemove', function (e) {
                if (isInteracting || isPopoverOpen || isCompOpen || rafPending) {
                    return;
                }
                rafPending = true;
                window.requestAnimationFrame(function () {
                    rafPending = false;
                    if (isInteracting || isPopoverOpen || isCompOpen) {
                        return;
                    }
                    ensureEditorGridCss(editor);
                    const ctx = findGridAndItemFromNode(editor.getBody(), e.target);
                    if (ctx.row || ctx.item) {
                        cancelHide();
                        activeRow = ctx.row;
                        activeCol = ctx.col;
                        activeItem = ctx.item;
                        syncOverlay();
                    } else if (hoverCount === 0) {
                        scheduleHide();
                    }
                });
            }, { passive: true });

            editorDoc.addEventListener('pointerdown', function () {
                if (!bsMenu.classList.contains('mb-ve-hidden')) {
                    bsMenu.classList.add('mb-ve-hidden');
                }
                if (isPopoverOpen) {
                    closeInspector();
                }
                if (isCompOpen) {
                    closeCompPopover();
                }
            }, { passive: true });

            editorDoc.addEventListener('mouseleave', function () {
                if (!isInteracting && !isPopoverOpen && !isCompOpen && hoverCount === 0) {
                    scheduleHide();
                }
            }, { passive: true });
        }

        function onOutsidePointerDown(e) {
            if (!bsMenu.classList.contains('mb-ve-hidden') && !bsWrap.contains(e.target)) {
                bsMenu.classList.add('mb-ve-hidden');
            }
            if (isPopoverOpen && !classPopover.contains(e.target) && (!inspectTriggerBtn || !inspectTriggerBtn.contains(e.target))) {
                closeInspector();
            }
            if (isCompOpen && !compPopover.contains(e.target) && (!compTriggerBtn || !compTriggerBtn.contains(e.target))) {
                closeCompPopover();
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
            if (isInteracting || isPopoverOpen || isCompOpen) {
                return;
            }
            ensureEditorGridCss(editor);
            syncVideoPosters(editor);
            const ctx = findGridAndItemFromNode(editor.getBody(), editor.selection ? editor.selection.getNode() : null);
            if (ctx.row || ctx.item) {
                activeRow = ctx.row;
                activeCol = ctx.col;
                activeItem = ctx.item;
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
                ev.content = ev.content
                    .replace(/<style[^>]*id=["']mb-inline-grid-css["'][^>]*>[\s\S]*?<\/style>/gi, '')
                    .replace(/<span[^>]*class=["'][^"']*mb-ve-yt-poster[^"']*["'][^>]*>[\s\S]*?<\/span>/gi, '')
                    .replace(/<iframe\b[^>]*>/gi, function (tag) {
                        const srcMatch = tag.match(/\bsrc\s*=\s*["']([^"']+)["']/i);
                        if (!srcMatch) {
                            return tag;
                        }
                        const src = srcMatch[1];
                        if (!/^https:\/\/(?:www\.youtube\.com\/embed\/|player\.vimeo\.com\/video\/|maps\.google\.com\/maps|www\.google\.com\/maps|www\.openstreetmap\.org\/export\/embed\.html)/i.test(src)) {
                            return tag;
                        }
                        return tag.replace(/\s+sandbox(?:\s*=\s*(?:""|''))?(?=[\s>])/gi, '');
                    });
            }
        });

        editor.on('remove', function () {
            document.removeEventListener('pointerdown', onOutsidePointerDown, true);
            window.removeEventListener('scroll', syncOverlay, true);
            window.removeEventListener('resize', syncOverlay, { passive: true });
            if (compPopover.parentNode) {
                compPopover.parentNode.removeChild(compPopover);
            }
            if (classPopover.parentNode) {
                classPopover.parentNode.removeChild(classPopover);
            }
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
