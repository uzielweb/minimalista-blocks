/**
 * Minimalista Blocks - Complete Inline Bootstrap 5.3 Component Studio Adapters
 * Supports Carousel, Tabs/Pills, Accordion, List Group, Card, Button, Button Group,
 * Alert, Table, Progress, Modal, Offcanvas, Image, Ratio, Dropdown, Breadcrumb & Pagination.
 */
(function () {
    'use strict';

    let uidSeq = 0;
    const SEMANTIC_COLORS = ['primary', 'secondary', 'success', 'danger', 'warning', 'info', 'light', 'dark'];

    function uid(prefix) {
        uidSeq += 1;
        return prefix + '-' + Date.now().toString(36) + '-' + uidSeq;
    }

    function clearEl(el) {
        while (el.firstChild) {
            el.removeChild(el.firstChild);
        }
    }

    function makeSection(label) {
        const sec = document.createElement('div');
        sec.className = 'mb-ve-adp-section';
        if (label) {
            const lbl = document.createElement('div');
            lbl.className = 'mb-ve-adp-label';
            lbl.textContent = label;
            sec.appendChild(lbl);
        }
        return sec;
    }

    function makeRow() {
        const row = document.createElement('div');
        row.className = 'mb-ve-adp-row';
        return row;
    }

    function makeBtn(label, title, onClick, variantClass, iconClass) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'mb-ve-adp-btn' + (variantClass ? ' ' + variantClass : '');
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
            const span = document.createElement('span');
            span.textContent = label;
            btn.appendChild(span);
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

    function makeTogglePill(label, isActive, onClick) {
        return makeBtn(label, label, onClick, 'mb-ve-adp-pill' + (isActive ? ' is-active' : ''));
    }

    function makeInput(value, placeholder, onChange, type) {
        const input = document.createElement('input');
        input.type = type || 'text';
        input.className = 'mb-ve-adp-input';
        input.value = value !== undefined && value !== null ? String(value) : '';
        if (placeholder) {
            input.placeholder = placeholder;
        }
        input.addEventListener('pointerdown', function (e) {
            e.stopPropagation();
        });
        input.addEventListener('change', function () {
            onChange(input.value);
        });
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                onChange(input.value);
            }
        });
        return input;
    }

    function commit(editor, helpers, fn) {
        editor.undoManager.transact(fn);
        editor.nodeChanged();
        if (helpers && typeof helpers.sync === 'function') {
            helpers.sync();
        }
    }

    function findPairedTabNav(tabContentEl) {
        let prev = tabContentEl ? tabContentEl.previousElementSibling : null;
        while (prev) {
            if (prev.classList && (prev.classList.contains('nav-tabs') || prev.classList.contains('nav-pills') || prev.classList.contains('nav-underline'))) {
                return prev;
            }
            prev = prev.previousElementSibling;
        }
        return null;
    }

    function findPairedTabContent(navEl) {
        let next = navEl ? navEl.nextElementSibling : null;
        while (next) {
            if (next.classList && next.classList.contains('tab-content')) {
                return next;
            }
            next = next.nextElementSibling;
        }
        return null;
    }

    function detect(el) {
        if (!el || el.nodeType !== 1 || !el.classList) {
            return null;
        }
        if (el.classList.contains('carousel')) {
            return { id: 'carousel', root: el, key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_CAROUSEL', fallback: 'Carousel' };
        }
        if (el.classList.contains('nav-tabs') || el.classList.contains('nav-pills') || el.classList.contains('nav-underline')) {
            return { id: 'tabs', root: el, key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TABS', fallback: 'Tabs / Pills' };
        }
        if (el.classList.contains('tab-content')) {
            const paired = findPairedTabNav(el);
            if (paired) {
                return { id: 'tabs', root: paired, key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TABS', fallback: 'Tabs / Pills' };
            }
        }
        if (el.classList.contains('accordion')) {
            return { id: 'accordion', root: el, key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ACCORDION', fallback: 'Accordion' };
        }
        if (el.classList.contains('list-group')) {
            return { id: 'listgroup', root: el, key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_LISTGROUP', fallback: 'List Group' };
        }
        if (el.tagName === 'A' && el.classList.contains('btn')) {
            return { id: 'button', root: el, key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BUTTON', fallback: 'Button' };
        }
        if (el.classList.contains('btn-group') || el.classList.contains('btn-group-vertical')) {
            return { id: 'btngroup', root: el, key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BTN_GROUP', fallback: 'Button Group' };
        }
        if (el.classList.contains('card')) {
            return { id: 'card', root: el, key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_CARD', fallback: 'Card' };
        }
        if (el.classList.contains('alert')) {
            return { id: 'alert', root: el, key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ALERT', fallback: 'Alert' };
        }
        if (el.tagName === 'TABLE' || el.classList.contains('table')) {
            return { id: 'table', root: el, key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TABLE', fallback: 'Table' };
        }
        if (el.classList.contains('progress-stacked') || el.classList.contains('progress')) {
            const pRoot = (el.parentElement && el.parentElement.classList.contains('progress-stacked')) ? el.parentElement : el;
            return { id: 'progress', root: pRoot, key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_PROGRESS', fallback: 'Progress Bar' };
        }
        if (el.classList.contains('modal')) {
            return { id: 'modal', root: el, key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_MODAL', fallback: 'Modal' };
        }
        if (el.classList.contains('offcanvas') || /^offcanvas-(?:start|end|top|bottom)$/.test(el.className)) {
            return { id: 'offcanvas', root: el, key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_OFFCANVAS', fallback: 'Offcanvas' };
        }
        if (el.classList.contains('ratio')) {
            return { id: 'ratio', root: el, key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_RATIO', fallback: 'Aspect Ratio' };
        }
        if (el.classList.contains('dropdown') || el.classList.contains('dropup') || el.classList.contains('dropend') || el.classList.contains('dropstart')) {
            return { id: 'dropdown', root: el, key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_DROPDOWN', fallback: 'Dropdown' };
        }
        if (el.classList.contains('breadcrumb') || (el.tagName === 'NAV' && el.querySelector('.breadcrumb'))) {
            const bcRoot = el.classList.contains('breadcrumb') ? el : el.querySelector('.breadcrumb');
            return { id: 'breadcrumb', root: bcRoot, key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BREADCRUMB', fallback: 'Breadcrumb' };
        }
        if (el.classList.contains('pagination') || (el.tagName === 'NAV' && el.querySelector('.pagination'))) {
            const pgRoot = el.classList.contains('pagination') ? el : el.querySelector('.pagination');
            return { id: 'pagination', root: pgRoot, key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_PAGINATION', fallback: 'Pagination' };
        }
        if (el.tagName === 'IMG') {
            return { id: 'image', root: el, key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_IMAGE', fallback: 'Image' };
        }
        return null;
    }

    function detectInTree(startEl, stopEl) {
        let cur = startEl;
        while (cur && cur !== stopEl) {
            const match = detect(cur);
            if (match) {
                return match;
            }
            cur = cur.parentElement;
        }
        return null;
    }

    // -------------------------------------------------------------------------
    // 1. CAROUSEL
    // -------------------------------------------------------------------------
    function renderCarouselAdapter(container, carousel, editor, helpers) {
        const t = helpers.t;
        const doc = editor.getDoc();

        function ensureId() {
            if (!carousel.id) {
                carousel.id = uid('mbCar');
            }
            return carousel.id;
        }

        function getInner() {
            return carousel.querySelector(':scope > .carousel-inner') || carousel.querySelector('.carousel-inner');
        }

        function getSlides() {
            const inner = getInner();
            return inner ? Array.prototype.slice.call(inner.querySelectorAll(':scope > .carousel-item')) : [];
        }

        function syncIndicators() {
            const indicators = carousel.querySelector(':scope > .carousel-indicators');
            if (!indicators) {
                return;
            }
            const carId = ensureId();
            const slides = getSlides();
            let activeIdx = slides.findIndex(function (s) {
                return s.classList.contains('active');
            });
            if (activeIdx < 0 && slides.length) {
                activeIdx = 0;
                slides[0].classList.add('active');
            }
            clearEl(indicators);
            slides.forEach(function (slide, idx) {
                const btn = doc.createElement('button');
                btn.type = 'button';
                btn.setAttribute('data-bs-target', '#' + carId);
                btn.setAttribute('data-bs-slide-to', String(idx));
                btn.setAttribute('aria-label', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_SLIDE', 'Slide') + ' ' + (idx + 1));
                if (idx === activeIdx) {
                    btn.className = 'active';
                    btn.setAttribute('aria-current', 'true');
                }
                indicators.appendChild(btn);
            });
        }

        function setActiveSlide(idx) {
            const slides = getSlides();
            if (!slides.length) {
                return;
            }
            const targetIdx = (idx + slides.length) % slides.length;
            slides.forEach(function (s, i) {
                s.classList.toggle('active', i === targetIdx);
            });
            syncIndicators();
        }

        function redraw() {
            clearEl(container);
            const slides = getSlides();
            let activeIdx = slides.findIndex(function (s) {
                return s.classList.contains('active');
            });
            if (activeIdx < 0 && slides.length) {
                activeIdx = 0;
            }
            const activeSlide = slides[activeIdx] || null;

            const navSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_SLIDE', 'Slide') + ' (' + (slides.length ? (activeIdx + 1) : 0) + '/' + slides.length + ')');
            const navRow = makeRow();
            navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_PREV', 'Previous'), function () {
                commit(editor, helpers, function () {
                    setActiveSlide(activeIdx - 1);
                });
                redraw();
            }, '', 'fa-solid fa-chevron-left'));
            navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_NEXT', 'Next'), function () {
                commit(editor, helpers, function () {
                    setActiveSlide(activeIdx + 1);
                });
                redraw();
            }, '', 'fa-solid fa-chevron-right'));
            navRow.appendChild(makeBtn(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_SLIDE', '+ Slide'), '', function () {
                const inner = getInner();
                if (!inner) {
                    return;
                }
                commit(editor, helpers, function () {
                    const div = doc.createElement('div');
                    div.className = 'carousel-item p-5 text-center bg-body-tertiary';
                    const h3 = doc.createElement('h3');
                    h3.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_SLIDE', 'Slide') + ' ' + (slides.length + 1);
                    const p = doc.createElement('p');
                    p.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_SLIDE_2_DESC', 'Slide content.');
                    div.appendChild(h3);
                    div.appendChild(p);
                    inner.appendChild(div);
                    setActiveSlide(slides.length);
                });
                redraw();
            }));
            navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DUP', 'Duplicate'), function () {
                const inner = getInner();
                if (!inner || !activeSlide) {
                    return;
                }
                commit(editor, helpers, function () {
                    const clone = activeSlide.cloneNode(true);
                    clone.classList.remove('active');
                    inner.insertBefore(clone, activeSlide.nextSibling);
                    setActiveSlide(activeIdx + 1);
                });
                redraw();
            }, '', 'fa-regular fa-clone'));
            if (slides.length > 1 && activeSlide) {
                navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_MOVE_LEFT', 'Move left'), function () {
                    if (activeIdx <= 0) {
                        return;
                    }
                    commit(editor, helpers, function () {
                        activeSlide.parentNode.insertBefore(activeSlide, slides[activeIdx - 1]);
                        syncIndicators();
                    });
                    redraw();
                }, '', 'fa-solid fa-arrow-left'));
                navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_MOVE_RIGHT', 'Move right'), function () {
                    if (activeIdx >= slides.length - 1) {
                        return;
                    }
                    commit(editor, helpers, function () {
                        activeSlide.parentNode.insertBefore(slides[activeIdx + 1], activeSlide);
                        syncIndicators();
                    });
                    redraw();
                }, '', 'fa-solid fa-arrow-right'));
                navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DEL', 'Delete'), function () {
                    commit(editor, helpers, function () {
                        activeSlide.parentNode.removeChild(activeSlide);
                        setActiveSlide(Math.max(0, activeIdx - 1));
                    });
                    redraw();
                }, 'mb-ve-adp-btn-danger', 'fa-solid fa-trash'));
            }
            navSec.appendChild(navRow);
            container.appendChild(navSec);

            if (activeSlide) {
                const slideSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_IMG_URL', 'Image URL'));
                const activeImg = activeSlide.querySelector('img');
                const imgRow = makeRow();
                imgRow.appendChild(makeInput(activeImg ? (activeImg.getAttribute('src') || '') : '', 'images/... or https://...', function (val) {
                    const clean = val.trim();
                    commit(editor, helpers, function () {
                        if (!clean) {
                            if (activeImg && activeImg.parentNode) {
                                activeImg.parentNode.removeChild(activeImg);
                            }
                            return;
                        }
                        let imgEl = activeSlide.querySelector('img');
                        if (!imgEl) {
                            imgEl = doc.createElement('img');
                            imgEl.className = 'd-block w-100';
                            activeSlide.insertBefore(imgEl, activeSlide.firstChild);
                        }
                        imgEl.setAttribute('src', clean);
                    });
                    redraw();
                }));
                slideSec.appendChild(imgRow);

                if (activeImg) {
                    const altRow = makeRow();
                    altRow.appendChild(makeInput(activeImg.getAttribute('alt') || '', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_IMG_ALT', 'Alt text'), function (val) {
                        commit(editor, helpers, function () {
                            activeImg.setAttribute('alt', val);
                        });
                    }));
                    slideSec.appendChild(altRow);
                }

                const capRow = makeRow();
                capRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_CAPTION', 'Caption'), Boolean(activeSlide.querySelector('.carousel-caption')), function () {
                    commit(editor, helpers, function () {
                        const existing = activeSlide.querySelector('.carousel-caption');
                        if (existing && existing.parentNode) {
                            existing.parentNode.removeChild(existing);
                        } else {
                            const cap = doc.createElement('div');
                            cap.className = 'carousel-caption d-none d-md-block';
                            const h5 = doc.createElement('h5');
                            h5.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_SLIDE_1', 'Slide title');
                            const p = doc.createElement('p');
                            p.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_SLIDE_1_DESC', 'Slide description.');
                            cap.appendChild(h5);
                            cap.appendChild(p);
                            activeSlide.appendChild(cap);
                        }
                    });
                    redraw();
                }));
                slideSec.appendChild(capRow);
                container.appendChild(slideSec);
            }

            const optSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_STYLE', 'Options'));
            const optRow = makeRow();
            const hasIndicators = Boolean(carousel.querySelector(':scope > .carousel-indicators'));
            const hasArrows = Boolean(carousel.querySelector(':scope > .carousel-control-prev'));
            const hasAutoplay = carousel.getAttribute('data-bs-ride') === 'carousel';

            optRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_FADE', 'Fade'), carousel.classList.contains('carousel-fade'), function () {
                commit(editor, helpers, function () {
                    carousel.classList.toggle('carousel-fade');
                });
                redraw();
            }));
            optRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DARK', 'Dark'), carousel.classList.contains('carousel-dark'), function () {
                commit(editor, helpers, function () {
                    carousel.classList.toggle('carousel-dark');
                });
                redraw();
            }));
            optRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_INDICATORS', 'Indicators'), hasIndicators, function () {
                commit(editor, helpers, function () {
                    const existing = carousel.querySelector(':scope > .carousel-indicators');
                    if (existing && existing.parentNode) {
                        existing.parentNode.removeChild(existing);
                    } else {
                        const ind = doc.createElement('div');
                        ind.className = 'carousel-indicators';
                        carousel.insertBefore(ind, getInner());
                        syncIndicators();
                    }
                });
                redraw();
            }));
            optRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ARROWS', 'Arrows'), hasArrows, function () {
                commit(editor, helpers, function () {
                    const prev = carousel.querySelector(':scope > .carousel-control-prev');
                    const next = carousel.querySelector(':scope > .carousel-control-next');
                    if (prev || next) {
                        if (prev && prev.parentNode) {
                            prev.parentNode.removeChild(prev);
                        }
                        if (next && next.parentNode) {
                            next.parentNode.removeChild(next);
                        }
                    } else {
                        const carId = ensureId();
                        ['prev', 'next'].forEach(function (dir) {
                            const b = doc.createElement('button');
                            b.className = 'carousel-control-' + dir;
                            b.type = 'button';
                            b.setAttribute('data-bs-target', '#' + carId);
                            b.setAttribute('data-bs-slide', dir);
                            const ic = doc.createElement('span');
                            ic.className = 'carousel-control-' + dir + '-icon';
                            ic.setAttribute('aria-hidden', 'true');
                            const vh = doc.createElement('span');
                            vh.className = 'visually-hidden';
                            vh.textContent = dir === 'prev' ? 'Previous' : 'Next';
                            b.appendChild(ic);
                            b.appendChild(vh);
                            carousel.appendChild(b);
                        });
                    }
                });
                redraw();
            }));
            optRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_AUTOPLAY', 'Autoplay'), hasAutoplay, function () {
                commit(editor, helpers, function () {
                    if (hasAutoplay) {
                        carousel.removeAttribute('data-bs-ride');
                    } else {
                        carousel.setAttribute('data-bs-ride', 'carousel');
                    }
                });
                redraw();
            }));
            optSec.appendChild(optRow);

            const intRow = makeRow();
            intRow.appendChild(makeInput(carousel.getAttribute('data-bs-interval') || '5000', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_INTERVAL', 'Interval (ms)'), function (val) {
                const ms = parseInt(val, 10);
                commit(editor, helpers, function () {
                    if (Number.isFinite(ms) && ms > 0) {
                        carousel.setAttribute('data-bs-interval', String(ms));
                    } else {
                        carousel.removeAttribute('data-bs-interval');
                    }
                });
            }, 'number'));
            optSec.appendChild(intRow);
            container.appendChild(optSec);
        }

        redraw();
    }

    // -------------------------------------------------------------------------
    // 2. TABS & PILLS
    // -------------------------------------------------------------------------
    function renderTabsAdapter(container, nav, editor, helpers) {
        const t = helpers.t;
        const doc = editor.getDoc();

        function getTabLinks() {
            return Array.prototype.slice.call(nav.querySelectorAll('.nav-link'));
        }

        function resolvePaneForLink(link, idx, contentEl) {
            if (!contentEl) {
                return null;
            }
            const target = link.getAttribute('data-bs-target') || link.getAttribute('href') || '';
            if (target.charAt(0) === '#' && target.length > 1) {
                const match = contentEl.querySelector('#' + CSS.escape(target.slice(1)));
                if (match) {
                    return match;
                }
            }
            return contentEl.querySelectorAll(':scope > .tab-pane')[idx] || null;
        }

        function activateTab(idx) {
            const links = getTabLinks();
            const contentEl = findPairedTabContent(nav);
            if (!links.length) {
                return;
            }
            const targetIdx = (idx + links.length) % links.length;
            links.forEach(function (link, i) {
                const active = i === targetIdx;
                link.classList.toggle('active', active);
                link.setAttribute('aria-selected', active ? 'true' : 'false');
                const pane = resolvePaneForLink(link, i, contentEl);
                if (pane) {
                    pane.classList.toggle('active', active);
                    pane.classList.toggle('show', active);
                }
            });
        }

        function redraw() {
            clearEl(container);
            const links = getTabLinks();
            const contentEl = findPairedTabContent(nav);
            let activeIdx = links.findIndex(function (l) {
                return l.classList.contains('active');
            });
            if (activeIdx < 0 && links.length) {
                activeIdx = 0;
            }
            const activeLink = links[activeIdx] || null;

            const navSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_TAB', 'Tab') + ' (' + (links.length ? (activeIdx + 1) : 0) + '/' + links.length + ')');
            const navRow = makeRow();
            navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_PREV', 'Previous'), function () {
                commit(editor, helpers, function () {
                    activateTab(activeIdx - 1);
                });
                redraw();
            }, '', 'fa-solid fa-chevron-left'));
            navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_NEXT', 'Next'), function () {
                commit(editor, helpers, function () {
                    activateTab(activeIdx + 1);
                });
                redraw();
            }, '', 'fa-solid fa-chevron-right'));
            navRow.appendChild(makeBtn(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_TAB', '+ Tab'), '', function () {
                commit(editor, helpers, function () {
                    const paneId = uid('mbTab');
                    const li = doc.createElement('li');
                    li.className = 'nav-item';
                    li.setAttribute('role', 'presentation');
                    const btn = doc.createElement('button');
                    btn.className = 'nav-link';
                    btn.type = 'button';
                    btn.setAttribute('data-bs-toggle', nav.classList.contains('nav-pills') ? 'pill' : 'tab');
                    btn.setAttribute('data-bs-target', '#' + paneId);
                    btn.setAttribute('role', 'tab');
                    btn.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_TAB', 'Tab') + ' ' + (links.length + 1);
                    li.appendChild(btn);
                    nav.appendChild(li);

                    if (contentEl) {
                        const pane = doc.createElement('div');
                        pane.className = 'tab-pane fade';
                        pane.id = paneId;
                        pane.setAttribute('role', 'tabpanel');
                        const p = doc.createElement('p');
                        p.className = 'mb-0';
                        p.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TAB_2_BODY', 'Tab content.');
                        pane.appendChild(p);
                        contentEl.appendChild(pane);
                    }
                    activateTab(links.length);
                });
                redraw();
            }));

            if (links.length > 1 && activeLink) {
                const activeNavItem = activeLink.closest('.nav-item') || activeLink;
                const activePane = resolvePaneForLink(activeLink, activeIdx, contentEl);
                navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_MOVE_LEFT', 'Move left'), function () {
                    if (activeIdx <= 0) {
                        return;
                    }
                    const prevItem = links[activeIdx - 1].closest('.nav-item') || links[activeIdx - 1];
                    const prevPane = resolvePaneForLink(links[activeIdx - 1], activeIdx - 1, contentEl);
                    commit(editor, helpers, function () {
                        nav.insertBefore(activeNavItem, prevItem);
                        if (contentEl && activePane && prevPane) {
                            contentEl.insertBefore(activePane, prevPane);
                        }
                    });
                    redraw();
                }, '', 'fa-solid fa-arrow-left'));
                navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_MOVE_RIGHT', 'Move right'), function () {
                    if (activeIdx >= links.length - 1) {
                        return;
                    }
                    const nextItem = links[activeIdx + 1].closest('.nav-item') || links[activeIdx + 1];
                    const nextPane = resolvePaneForLink(links[activeIdx + 1], activeIdx + 1, contentEl);
                    commit(editor, helpers, function () {
                        nav.insertBefore(nextItem, activeNavItem);
                        if (contentEl && activePane && nextPane) {
                            contentEl.insertBefore(nextPane, activePane);
                        }
                    });
                    redraw();
                }, '', 'fa-solid fa-arrow-right'));
                navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DEL', 'Delete'), function () {
                    commit(editor, helpers, function () {
                        if (activeNavItem.parentNode) {
                            activeNavItem.parentNode.removeChild(activeNavItem);
                        }
                        if (activePane && activePane.parentNode) {
                            activePane.parentNode.removeChild(activePane);
                        }
                        activateTab(Math.max(0, activeIdx - 1));
                    });
                    redraw();
                }, 'mb-ve-adp-btn-danger', 'fa-solid fa-trash'));
            }
            navSec.appendChild(navRow);

            if (activeLink) {
                const titleRow = makeRow();
                titleRow.appendChild(makeInput(activeLink.textContent.trim(), t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_TITLE', 'Title'), function (val) {
                    if (val.trim()) {
                        commit(editor, helpers, function () {
                            activeLink.textContent = val.trim();
                        });
                    }
                }));
                navSec.appendChild(titleRow);
            }
            container.appendChild(navSec);

            const styleSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_STYLE', 'Style'));
            const styleRow = makeRow();
            ['nav-tabs', 'nav-pills', 'nav-underline'].forEach(function (cls) {
                styleRow.appendChild(makeTogglePill(cls.replace('nav-', ''), nav.classList.contains(cls), function () {
                    commit(editor, helpers, function () {
                        nav.classList.remove('nav-tabs', 'nav-pills', 'nav-underline');
                        nav.classList.add(cls);
                        const toggleMode = cls === 'nav-pills' ? 'pill' : 'tab';
                        getTabLinks().forEach(function (l) {
                            l.setAttribute('data-bs-toggle', toggleMode);
                        });
                    });
                    redraw();
                }));
            });
            styleRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_FILL', 'Fill'), nav.classList.contains('nav-fill'), function () {
                commit(editor, helpers, function () {
                    nav.classList.remove('nav-justified');
                    nav.classList.toggle('nav-fill');
                });
                redraw();
            }));
            styleRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_JUSTIFIED', 'Justified'), nav.classList.contains('nav-justified'), function () {
                commit(editor, helpers, function () {
                    nav.classList.remove('nav-fill');
                    nav.classList.toggle('nav-justified');
                });
                redraw();
            }));
            styleRow.appendChild(makeTogglePill('center', nav.classList.contains('justify-content-center'), function () {
                commit(editor, helpers, function () {
                    nav.classList.remove('justify-content-end');
                    nav.classList.toggle('justify-content-center');
                });
                redraw();
            }));
            styleRow.appendChild(makeTogglePill('end', nav.classList.contains('justify-content-end'), function () {
                commit(editor, helpers, function () {
                    nav.classList.remove('justify-content-center');
                    nav.classList.toggle('justify-content-end');
                });
                redraw();
            }));
            styleRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_VERTICAL', 'Vertical'), nav.classList.contains('flex-column'), function () {
                commit(editor, helpers, function () {
                    nav.classList.toggle('flex-column');
                });
                redraw();
            }));
            styleSec.appendChild(styleRow);
            container.appendChild(styleSec);
        }

        redraw();
    }

    // -------------------------------------------------------------------------
    // 3. ACCORDION
    // -------------------------------------------------------------------------
    function renderAccordionAdapter(container, accordion, editor, helpers) {
        const t = helpers.t;
        const doc = editor.getDoc();
        let selectedIdx = 0;

        function ensureAccId() {
            if (!accordion.id) {
                accordion.id = uid('mbAcc');
            }
            return accordion.id;
        }

        function getItems() {
            return Array.prototype.slice.call(accordion.querySelectorAll(':scope > .accordion-item'));
        }

        function isItemOpen(item) {
            const col = item.querySelector('.accordion-collapse');
            return Boolean(col && col.classList.contains('show'));
        }

        function setItemOpen(item, open) {
            const btn = item.querySelector('.accordion-button');
            const col = item.querySelector('.accordion-collapse');
            if (btn) {
                btn.classList.toggle('collapsed', !open);
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
            if (col) {
                col.classList.toggle('show', open);
            }
        }

        function isAlwaysOpen() {
            const first = accordion.querySelector('.accordion-collapse');
            return Boolean(first && !first.hasAttribute('data-bs-parent'));
        }

        function redraw() {
            clearEl(container);
            const items = getItems();
            if (selectedIdx >= items.length) {
                selectedIdx = Math.max(0, items.length - 1);
            }
            const activeItem = items[selectedIdx] || null;

            const itemSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ITEM', 'Item') + ' (' + (items.length ? (selectedIdx + 1) : 0) + '/' + items.length + ')');
            const navRow = makeRow();
            navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_PREV', 'Previous'), function () {
                if (items.length) {
                    selectedIdx = (selectedIdx - 1 + items.length) % items.length;
                    redraw();
                }
            }, '', 'fa-solid fa-chevron-left'));
            navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_NEXT', 'Next'), function () {
                if (items.length) {
                    selectedIdx = (selectedIdx + 1) % items.length;
                    redraw();
                }
            }, '', 'fa-solid fa-chevron-right'));

            if (activeItem) {
                navRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_TOGGLE_OPEN', 'Toggle'), isItemOpen(activeItem), function () {
                    commit(editor, helpers, function () {
                        setItemOpen(activeItem, !isItemOpen(activeItem));
                    });
                    redraw();
                }));
            }

            navRow.appendChild(makeBtn(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_ITEM', '+ Item'), '', function () {
                const accId = ensureAccId();
                const colId = uid('mbAccCol');
                const alwaysOpen = isAlwaysOpen();
                commit(editor, helpers, function () {
                    const item = doc.createElement('div');
                    item.className = 'accordion-item';
                    const h3 = doc.createElement('h3');
                    h3.className = 'accordion-header';
                    const btn = doc.createElement('button');
                    btn.className = 'accordion-button';
                    btn.type = 'button';
                    btn.setAttribute('data-bs-toggle', 'collapse');
                    btn.setAttribute('data-bs-target', '#' + colId);
                    btn.setAttribute('aria-expanded', 'true');
                    btn.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ACC_Q1', 'Accordion item') + ' #' + (items.length + 1);
                    h3.appendChild(btn);

                    const collapse = doc.createElement('div');
                    collapse.id = colId;
                    collapse.className = 'accordion-collapse collapse show';
                    if (!alwaysOpen) {
                        collapse.setAttribute('data-bs-parent', '#' + accId);
                    }
                    const body = doc.createElement('div');
                    body.className = 'accordion-body';
                    const p = doc.createElement('p');
                    p.className = 'mb-0';
                    p.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ACC_A1', 'Accordion content.');
                    body.appendChild(p);
                    collapse.appendChild(body);

                    item.appendChild(h3);
                    item.appendChild(collapse);
                    accordion.appendChild(item);
                    selectedIdx = items.length;
                });
                redraw();
            }));

            if (items.length > 1 && activeItem) {
                navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_MOVE_UP', 'Move up'), function () {
                    if (selectedIdx <= 0) {
                        return;
                    }
                    commit(editor, helpers, function () {
                        accordion.insertBefore(activeItem, items[selectedIdx - 1]);
                    });
                    selectedIdx -= 1;
                    redraw();
                }, '', 'fa-solid fa-arrow-up'));
                navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_MOVE_DOWN', 'Move down'), function () {
                    if (selectedIdx >= items.length - 1) {
                        return;
                    }
                    commit(editor, helpers, function () {
                        accordion.insertBefore(items[selectedIdx + 1], activeItem);
                    });
                    selectedIdx += 1;
                    redraw();
                }, '', 'fa-solid fa-arrow-down'));
                navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DEL', 'Delete'), function () {
                    commit(editor, helpers, function () {
                        accordion.removeChild(activeItem);
                    });
                    selectedIdx = Math.max(0, selectedIdx - 1);
                    redraw();
                }, 'mb-ve-adp-btn-danger', 'fa-solid fa-trash'));
            }
            itemSec.appendChild(navRow);

            if (activeItem) {
                const headerBtn = activeItem.querySelector('.accordion-button');
                if (headerBtn) {
                    const titleRow = makeRow();
                    titleRow.appendChild(makeInput(headerBtn.textContent.trim(), t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_TITLE', 'Title'), function (val) {
                        if (val.trim()) {
                            commit(editor, helpers, function () {
                                headerBtn.textContent = val.trim();
                            });
                        }
                    }));
                    itemSec.appendChild(titleRow);
                }
            }
            container.appendChild(itemSec);

            const optSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_STYLE', 'Options'));
            const optRow = makeRow();
            optRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_FLUSH', 'Flush'), accordion.classList.contains('accordion-flush'), function () {
                commit(editor, helpers, function () {
                    accordion.classList.toggle('accordion-flush');
                });
                redraw();
            }));
            optRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ALWAYS_OPEN', 'Always open'), isAlwaysOpen(), function () {
                const accId = ensureAccId();
                const currentlyAlwaysOpen = isAlwaysOpen();
                commit(editor, helpers, function () {
                    items.forEach(function (item) {
                        const col = item.querySelector('.accordion-collapse');
                        if (!col) {
                            return;
                        }
                        if (currentlyAlwaysOpen) {
                            col.setAttribute('data-bs-parent', '#' + accId);
                        } else {
                            col.removeAttribute('data-bs-parent');
                        }
                    });
                });
                redraw();
            }));
            optRow.appendChild(makeBtn(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_EXPAND_ALL', 'Expand all'), '', function () {
                commit(editor, helpers, function () {
                    items.forEach(function (item) {
                        setItemOpen(item, true);
                    });
                });
                redraw();
            }));
            optRow.appendChild(makeBtn(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_COLLAPSE_ALL', 'Collapse all'), '', function () {
                commit(editor, helpers, function () {
                    items.forEach(function (item) {
                        setItemOpen(item, false);
                    });
                });
                redraw();
            }));
            optSec.appendChild(optRow);
            container.appendChild(optSec);
        }

        redraw();
    }

    // -------------------------------------------------------------------------
    // 4. LIST GROUP
    // -------------------------------------------------------------------------
    function renderListGroupAdapter(container, listGroup, editor, helpers) {
        const t = helpers.t;
        const doc = editor.getDoc();
        let selectedIdx = 0;

        function getItems() {
            return Array.prototype.slice.call(listGroup.querySelectorAll(':scope > .list-group-item'));
        }

        function redraw() {
            clearEl(container);
            const items = getItems();
            if (selectedIdx >= items.length) {
                selectedIdx = Math.max(0, items.length - 1);
            }
            const activeItem = items[selectedIdx] || null;

            const itemSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ITEM', 'Item') + ' (' + (items.length ? (selectedIdx + 1) : 0) + '/' + items.length + ')');
            const navRow = makeRow();
            navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_PREV', 'Previous'), function () {
                if (items.length) {
                    selectedIdx = (selectedIdx - 1 + items.length) % items.length;
                    redraw();
                }
            }, '', 'fa-solid fa-chevron-left'));
            navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_NEXT', 'Next'), function () {
                if (items.length) {
                    selectedIdx = (selectedIdx + 1) % items.length;
                    redraw();
                }
            }, '', 'fa-solid fa-chevron-right'));
            navRow.appendChild(makeBtn(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_ITEM', '+ Item'), '', function () {
                commit(editor, helpers, function () {
                    const tag = listGroup.tagName === 'DIV' ? 'a' : 'li';
                    const newItem = doc.createElement(tag);
                    newItem.className = 'list-group-item' + (tag === 'a' ? ' list-group-item-action' : '');
                    if (tag === 'a') {
                        newItem.setAttribute('href', '#');
                    }
                    newItem.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ITEM', 'Item') + ' ' + (items.length + 1);
                    listGroup.appendChild(newItem);
                    selectedIdx = items.length;
                });
                redraw();
            }));

            if (items.length > 1 && activeItem) {
                navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_MOVE_UP', 'Move up'), function () {
                    if (selectedIdx <= 0) {
                        return;
                    }
                    commit(editor, helpers, function () {
                        listGroup.insertBefore(activeItem, items[selectedIdx - 1]);
                    });
                    selectedIdx -= 1;
                    redraw();
                }, '', 'fa-solid fa-arrow-up'));
                navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_MOVE_DOWN', 'Move down'), function () {
                    if (selectedIdx >= items.length - 1) {
                        return;
                    }
                    commit(editor, helpers, function () {
                        listGroup.insertBefore(items[selectedIdx + 1], activeItem);
                    });
                    selectedIdx += 1;
                    redraw();
                }, '', 'fa-solid fa-arrow-down'));
                navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DEL', 'Delete'), function () {
                    commit(editor, helpers, function () {
                        listGroup.removeChild(activeItem);
                    });
                    selectedIdx = Math.max(0, selectedIdx - 1);
                    redraw();
                }, 'mb-ve-adp-btn-danger', 'fa-solid fa-trash'));
            }
            itemSec.appendChild(navRow);

            if (activeItem) {
                const stateRow = makeRow();
                stateRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ACTIVE', 'Active'), activeItem.classList.contains('active'), function () {
                    commit(editor, helpers, function () {
                        activeItem.classList.toggle('active');
                    });
                    redraw();
                }));
                stateRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DISABLED', 'Disabled'), activeItem.classList.contains('disabled'), function () {
                    commit(editor, helpers, function () {
                        activeItem.classList.toggle('disabled');
                    });
                    redraw();
                }));

                const badgeEl = activeItem.querySelector('.badge');
                stateRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_BADGE', 'Badge'), Boolean(badgeEl), function () {
                    commit(editor, helpers, function () {
                        const existing = activeItem.querySelector('.badge');
                        if (existing && existing.parentNode) {
                            existing.parentNode.removeChild(existing);
                        } else {
                            activeItem.classList.add('d-flex', 'justify-content-between', 'align-items-center');
                            const b = doc.createElement('span');
                            b.className = 'badge text-bg-primary rounded-pill';
                            b.textContent = '1';
                            activeItem.appendChild(b);
                        }
                    });
                    redraw();
                }));
                itemSec.appendChild(stateRow);

                if (badgeEl) {
                    const badgeRow = makeRow();
                    badgeRow.appendChild(makeInput(badgeEl.textContent.trim(), t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_BADGE', 'Badge'), function (val) {
                        commit(editor, helpers, function () {
                            badgeEl.textContent = val;
                        });
                    }));
                    itemSec.appendChild(badgeRow);
                }

                const colorRow = makeRow();
                SEMANTIC_COLORS.forEach(function (clr) {
                    const cls = 'list-group-item-' + clr;
                    colorRow.appendChild(makeTogglePill(clr, activeItem.classList.contains(cls), function () {
                        commit(editor, helpers, function () {
                            const wasActive = activeItem.classList.contains(cls);
                            SEMANTIC_COLORS.forEach(function (c) {
                                activeItem.classList.remove('list-group-item-' + c);
                            });
                            if (!wasActive) {
                                activeItem.classList.add(cls);
                            }
                        });
                        redraw();
                    }));
                });
                itemSec.appendChild(colorRow);
            }
            container.appendChild(itemSec);

            const optSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_STYLE', 'Options'));
            const optRow = makeRow();
            optRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_FLUSH', 'Flush'), listGroup.classList.contains('list-group-flush'), function () {
                commit(editor, helpers, function () {
                    listGroup.classList.toggle('list-group-flush');
                });
                redraw();
            }));
            optRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_NUMBERED', 'Numbered'), listGroup.classList.contains('list-group-numbered'), function () {
                commit(editor, helpers, function () {
                    listGroup.classList.toggle('list-group-numbered');
                });
                redraw();
            }));
            optRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_HORIZONTAL', 'Horizontal'), listGroup.classList.contains('list-group-horizontal-md'), function () {
                commit(editor, helpers, function () {
                    listGroup.classList.toggle('list-group-horizontal-md');
                });
                redraw();
            }));
            optSec.appendChild(optRow);
            container.appendChild(optSec);
        }

        redraw();
    }

    // -------------------------------------------------------------------------
    // 5. CARD
    // -------------------------------------------------------------------------
    function renderCardAdapter(container, card, editor, helpers) {
        const t = helpers.t;
        const doc = editor.getDoc();

        function redraw() {
            clearEl(container);
            const imgTop = card.querySelector(':scope > .card-img-top');
            const header = card.querySelector(':scope > .card-header');
            const footer = card.querySelector(':scope > .card-footer');
            const overlay = card.querySelector(':scope > .card-img-overlay');

            const partSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_STYLE', 'Structure'));
            const partRow = makeRow();
            partRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_IMG_TOP', 'Top image'), Boolean(imgTop), function () {
                commit(editor, helpers, function () {
                    if (imgTop && imgTop.parentNode) {
                        imgTop.parentNode.removeChild(imgTop);
                    } else {
                        const img = doc.createElement('img');
                        img.className = 'card-img-top';
                        img.setAttribute('src', 'https://placehold.co/800x400?text=Image');
                        img.setAttribute('alt', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_CARD_TITLE', 'Card image'));
                        card.insertBefore(img, card.firstChild);
                    }
                });
                redraw();
            }));
            partRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_HEADER', 'Header'), Boolean(header), function () {
                commit(editor, helpers, function () {
                    if (header && header.parentNode) {
                        header.parentNode.removeChild(header);
                    } else {
                        const h = doc.createElement('div');
                        h.className = 'card-header';
                        h.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_HEADER', 'Header');
                        const ref = card.querySelector(':scope > .card-img-top') ? card.querySelector(':scope > .card-img-top').nextSibling : card.firstChild;
                        card.insertBefore(h, ref);
                    }
                });
                redraw();
            }));
            partRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_FOOTER', 'Footer'), Boolean(footer), function () {
                commit(editor, helpers, function () {
                    if (footer && footer.parentNode) {
                        footer.parentNode.removeChild(footer);
                    } else {
                        const f = doc.createElement('div');
                        f.className = 'card-footer text-muted';
                        f.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_FOOTER', 'Footer');
                        card.appendChild(f);
                    }
                });
                redraw();
            }));
            partRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_OVERLAY', 'Overlay'), Boolean(overlay), function () {
                const body = card.querySelector(':scope > .card-body');
                commit(editor, helpers, function () {
                    if (overlay) {
                        overlay.classList.remove('card-img-overlay');
                        overlay.classList.add('card-body');
                    } else if (body) {
                        body.classList.remove('card-body');
                        body.classList.add('card-img-overlay');
                    }
                });
                redraw();
            }));
            partRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_EQUAL_HEIGHT', 'Equal height'), card.classList.contains('h-100'), function () {
                commit(editor, helpers, function () {
                    card.classList.toggle('h-100');
                });
                redraw();
            }));
            partRow.appendChild(makeTogglePill('border-0', card.classList.contains('border-0'), function () {
                commit(editor, helpers, function () {
                    card.classList.toggle('border-0');
                });
                redraw();
            }));
            partRow.appendChild(makeTogglePill('shadow-sm', card.classList.contains('shadow-sm'), function () {
                commit(editor, helpers, function () {
                    card.classList.toggle('shadow-sm');
                });
                redraw();
            }));
            partSec.appendChild(partRow);
            container.appendChild(partSec);

            if (imgTop) {
                const imgSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_IMG_URL', 'Image URL'));
                const r1 = makeRow();
                r1.appendChild(makeInput(imgTop.getAttribute('src') || '', 'images/... or https://...', function (val) {
                    if (val.trim()) {
                        commit(editor, helpers, function () {
                            imgTop.setAttribute('src', val.trim());
                        });
                    }
                }));
                imgSec.appendChild(r1);
                const r2 = makeRow();
                r2.appendChild(makeInput(imgTop.getAttribute('alt') || '', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_IMG_ALT', 'Alt text'), function (val) {
                    commit(editor, helpers, function () {
                        imgTop.setAttribute('alt', val);
                    });
                }));
                imgSec.appendChild(r2);
                container.appendChild(imgSec);
            }

            const clrSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_COLOR', 'Theme'));
            const clrRow = makeRow();
            ['primary', 'secondary', 'success', 'danger', 'warning', 'info', 'dark', 'light'].forEach(function (clr) {
                const cls = 'text-bg-' + clr;
                clrRow.appendChild(makeTogglePill(clr, card.classList.contains(cls), function () {
                    commit(editor, helpers, function () {
                        const was = card.classList.contains(cls);
                        SEMANTIC_COLORS.forEach(function (c) {
                            card.classList.remove('text-bg-' + c);
                        });
                        if (!was) {
                            card.classList.add(cls);
                        }
                    });
                    redraw();
                }));
            });
            clrSec.appendChild(clrRow);
            container.appendChild(clrSec);
        }

        redraw();
    }

    // -------------------------------------------------------------------------
    // 6. BUTTON & BUTTON GROUP
    // -------------------------------------------------------------------------
    function renderButtonAdapter(container, btnEl, editor, helpers) {
        const t = helpers.t;

        function isOutline() {
            return SEMANTIC_COLORS.some(function (c) {
                return btnEl.classList.contains('btn-outline-' + c);
            });
        }

        function redraw() {
            clearEl(container);
            const linkSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_LINK_URL', 'Link URL'));
            const linkRow = makeRow();
            linkRow.appendChild(makeInput(btnEl.getAttribute('href') || '#', 'https://... or #anchor', function (val) {
                commit(editor, helpers, function () {
                    btnEl.setAttribute('href', val.trim() || '#');
                });
            }));
            linkSec.appendChild(linkRow);

            const targetRow = makeRow();
            targetRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_NEW_TAB', 'New tab'), btnEl.getAttribute('target') === '_blank', function () {
                commit(editor, helpers, function () {
                    if (btnEl.getAttribute('target') === '_blank') {
                        btnEl.removeAttribute('target');
                        btnEl.removeAttribute('rel');
                    } else {
                        btnEl.setAttribute('target', '_blank');
                        btnEl.setAttribute('rel', 'noopener noreferrer');
                    }
                });
                redraw();
            }));
            targetRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_OUTLINE', 'Outline'), isOutline(), function () {
                commit(editor, helpers, function () {
                    SEMANTIC_COLORS.forEach(function (c) {
                        if (btnEl.classList.contains('btn-' + c)) {
                            btnEl.classList.remove('btn-' + c);
                            btnEl.classList.add('btn-outline-' + c);
                        } else if (btnEl.classList.contains('btn-outline-' + c)) {
                            btnEl.classList.remove('btn-outline-' + c);
                            btnEl.classList.add('btn-' + c);
                        }
                    });
                });
                redraw();
            }));
            targetRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_PILL', 'Pill'), btnEl.classList.contains('rounded-pill'), function () {
                commit(editor, helpers, function () {
                    btnEl.classList.toggle('rounded-pill');
                });
                redraw();
            }));
            targetRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_FULL_WIDTH', '100%'), btnEl.classList.contains('w-100'), function () {
                commit(editor, helpers, function () {
                    btnEl.classList.toggle('w-100');
                });
                redraw();
            }));
            linkSec.appendChild(targetRow);
            container.appendChild(linkSec);

            const clrSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_COLOR', 'Color'));
            const clrRow = makeRow();
            const prefix = isOutline() ? 'btn-outline-' : 'btn-';
            SEMANTIC_COLORS.forEach(function (clr) {
                const cls = prefix + clr;
                clrRow.appendChild(makeTogglePill(clr, btnEl.classList.contains(cls), function () {
                    commit(editor, helpers, function () {
                        btnEl.classList.add('btn');
                        SEMANTIC_COLORS.forEach(function (c) {
                            btnEl.classList.remove('btn-' + c, 'btn-outline-' + c);
                        });
                        btnEl.classList.add(cls);
                    });
                    redraw();
                }));
            });
            clrSec.appendChild(clrRow);
            container.appendChild(clrSec);

            const szSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_SIZE', 'Size'));
            const szRow = makeRow();
            [
                { cls: 'btn-sm', label: 'sm' },
                { cls: '', label: 'md' },
                { cls: 'btn-lg', label: 'lg' }
            ].forEach(function (sz) {
                const isAct = sz.cls === '' ? (!btnEl.classList.contains('btn-sm') && !btnEl.classList.contains('btn-lg')) : btnEl.classList.contains(sz.cls);
                szRow.appendChild(makeTogglePill(sz.label, isAct, function () {
                    commit(editor, helpers, function () {
                        btnEl.classList.remove('btn-sm', 'btn-lg');
                        if (sz.cls) {
                            btnEl.classList.add(sz.cls);
                        }
                    });
                    redraw();
                }));
            });
            szSec.appendChild(szRow);
            container.appendChild(szSec);
        }

        redraw();
    }

    function renderButtonGroupAdapter(container, groupEl, editor, helpers) {
        const t = helpers.t;
        const doc = editor.getDoc();

        function getButtons() {
            return Array.prototype.slice.call(groupEl.querySelectorAll(':scope > .btn'));
        }

        function redraw() {
            clearEl(container);
            const btns = getButtons();

            const actSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BTN_GROUP', 'Button Group') + ' (' + btns.length + ')');
            const actRow = makeRow();
            actRow.appendChild(makeBtn(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_BTN', '+ Button'), '', function () {
                commit(editor, helpers, function () {
                    const a = doc.createElement('a');
                    a.className = 'btn btn-outline-primary';
                    a.setAttribute('href', '#');
                    a.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BUTTON', 'Button') + ' ' + (btns.length + 1);
                    groupEl.appendChild(a);
                });
                redraw();
            }));
            if (btns.length > 1) {
                actRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DEL', 'Delete'), function () {
                    commit(editor, helpers, function () {
                        groupEl.removeChild(btns[btns.length - 1]);
                    });
                    redraw();
                }, 'mb-ve-adp-btn-danger', 'fa-solid fa-trash'));
            }
            actRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_VERTICAL', 'Vertical'), groupEl.classList.contains('btn-group-vertical'), function () {
                commit(editor, helpers, function () {
                    if (groupEl.classList.contains('btn-group-vertical')) {
                        groupEl.classList.remove('btn-group-vertical');
                        groupEl.classList.add('btn-group');
                    } else {
                        groupEl.classList.remove('btn-group');
                        groupEl.classList.add('btn-group-vertical');
                    }
                });
                redraw();
            }));
            actSec.appendChild(actRow);
            container.appendChild(actSec);

            const szSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_SIZE', 'Size'));
            const szRow = makeRow();
            [
                { cls: 'btn-group-sm', label: 'sm' },
                { cls: '', label: 'md' },
                { cls: 'btn-group-lg', label: 'lg' }
            ].forEach(function (sz) {
                const isAct = sz.cls === '' ? (!groupEl.classList.contains('btn-group-sm') && !groupEl.classList.contains('btn-group-lg')) : groupEl.classList.contains(sz.cls);
                szRow.appendChild(makeTogglePill(sz.label, isAct, function () {
                    commit(editor, helpers, function () {
                        groupEl.classList.remove('btn-group-sm', 'btn-group-lg');
                        if (sz.cls) {
                            groupEl.classList.add(sz.cls);
                        }
                    });
                    redraw();
                }));
            });
            szSec.appendChild(szRow);
            container.appendChild(szSec);
        }

        redraw();
    }

    // -------------------------------------------------------------------------
    // 7. ALERT
    // -------------------------------------------------------------------------
    function renderAlertAdapter(container, alertEl, editor, helpers) {
        const t = helpers.t;
        const doc = editor.getDoc();

        function redraw() {
            clearEl(container);
            const clrSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_COLOR', 'Variant'));
            const clrRow = makeRow();
            SEMANTIC_COLORS.forEach(function (clr) {
                const cls = 'alert-' + clr;
                clrRow.appendChild(makeTogglePill(clr, alertEl.classList.contains(cls), function () {
                    commit(editor, helpers, function () {
                        SEMANTIC_COLORS.forEach(function (c) {
                            alertEl.classList.remove('alert-' + c);
                        });
                        alertEl.classList.add('alert', cls);
                    });
                    redraw();
                }));
            });
            clrSec.appendChild(clrRow);
            container.appendChild(clrSec);

            const optSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_STYLE', 'Options'));
            const optRow = makeRow();
            const isDismissible = Boolean(alertEl.querySelector(':scope > .btn-close'));
            const hasHeading = Boolean(alertEl.querySelector('.alert-heading'));

            optRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DISMISSIBLE', 'Dismissible'), isDismissible, function () {
                commit(editor, helpers, function () {
                    const existing = alertEl.querySelector(':scope > .btn-close');
                    if (existing && existing.parentNode) {
                        existing.parentNode.removeChild(existing);
                        alertEl.classList.remove('alert-dismissible', 'fade', 'show');
                    } else {
                        alertEl.classList.add('alert-dismissible', 'fade', 'show');
                        const closeBtn = doc.createElement('button');
                        closeBtn.type = 'button';
                        closeBtn.className = 'btn-close';
                        closeBtn.setAttribute('data-bs-dismiss', 'alert');
                        closeBtn.setAttribute('aria-label', 'Close');
                        alertEl.appendChild(closeBtn);
                    }
                });
                redraw();
            }));
            optRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_HEADING', 'Heading'), hasHeading, function () {
                commit(editor, helpers, function () {
                    const existing = alertEl.querySelector('.alert-heading');
                    if (existing && existing.parentNode) {
                        existing.parentNode.removeChild(existing);
                    } else {
                        const h4 = doc.createElement('h4');
                        h4.className = 'alert-heading h5 fw-bold mb-1';
                        h4.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_HEADING', 'Notice');
                        alertEl.insertBefore(h4, alertEl.firstChild);
                    }
                });
                redraw();
            }));
            optSec.appendChild(optRow);
            container.appendChild(optSec);
        }

        redraw();
    }

    // -------------------------------------------------------------------------
    // 8. TABLE
    // -------------------------------------------------------------------------
    function renderTableAdapter(container, table, editor, helpers) {
        const t = helpers.t;
        const doc = editor.getDoc();

        function ensureTbody() {
            let tbody = table.querySelector('tbody');
            if (!tbody) {
                tbody = doc.createElement('tbody');
                table.appendChild(tbody);
            }
            return tbody;
        }

        function getColCount() {
            const firstRow = table.querySelector('tr');
            return firstRow ? firstRow.children.length : 3;
        }

        function redraw() {
            clearEl(container);
            const isResp = Boolean(table.parentElement && table.parentElement.classList.contains('table-responsive'));
            const hasThead = Boolean(table.querySelector('thead'));

            const strSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TABLE', 'Table'));
            const strRow = makeRow();
            strRow.appendChild(makeBtn(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_ROW', '+ Row'), '', function () {
                commit(editor, helpers, function () {
                    const tbody = ensureTbody();
                    const tr = doc.createElement('tr');
                    const count = Math.max(1, getColCount());
                    for (let i = 0; i < count; i += 1) {
                        const td = doc.createElement('td');
                        td.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ITEM', 'Cell');
                        tr.appendChild(td);
                    }
                    tbody.appendChild(tr);
                });
                redraw();
            }));
            strRow.appendChild(makeBtn(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DEL_ROW', '- Row'), '', function () {
                const tbody = table.querySelector('tbody');
                const rows = tbody ? tbody.querySelectorAll('tr') : [];
                if (rows.length > 1) {
                    commit(editor, helpers, function () {
                        tbody.removeChild(rows[rows.length - 1]);
                    });
                    redraw();
                }
            }));
            strRow.appendChild(makeBtn(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_COL', '+ Col'), '', function () {
                commit(editor, helpers, function () {
                    table.querySelectorAll('tr').forEach(function (tr) {
                        const isHead = Boolean(tr.closest('thead'));
                        const cell = doc.createElement(isHead ? 'th' : 'td');
                        cell.textContent = isHead ? t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TABLE_COL', 'Column') : t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ITEM', 'Cell');
                        tr.appendChild(cell);
                    });
                });
                redraw();
            }));
            strRow.appendChild(makeBtn(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DEL_COL', '- Col'), '', function () {
                if (getColCount() <= 1) {
                    return;
                }
                commit(editor, helpers, function () {
                    table.querySelectorAll('tr').forEach(function (tr) {
                        if (tr.lastElementChild) {
                            tr.removeChild(tr.lastElementChild);
                        }
                    });
                });
                redraw();
            }));
            strSec.appendChild(strRow);
            container.appendChild(strSec);

            const optSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_STYLE', 'Options'));
            const optRow = makeRow();
            optRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_THEAD', 'Header (thead)'), hasThead, function () {
                commit(editor, helpers, function () {
                    const existing = table.querySelector('thead');
                    if (existing && existing.parentNode) {
                        existing.parentNode.removeChild(existing);
                    } else {
                        const thead = doc.createElement('thead');
                        const tr = doc.createElement('tr');
                        const count = Math.max(1, getColCount());
                        for (let i = 0; i < count; i += 1) {
                            const th = doc.createElement('th');
                            th.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TABLE_COL', 'Column') + ' ' + (i + 1);
                            tr.appendChild(th);
                        }
                        thead.appendChild(tr);
                        table.insertBefore(thead, table.firstChild);
                    }
                });
                redraw();
            }));
            optRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RESPONSIVE', 'Responsive'), isResp, function () {
                commit(editor, helpers, function () {
                    if (isResp) {
                        const wrap = table.parentElement;
                        wrap.parentNode.insertBefore(table, wrap);
                        if (!wrap.children.length) {
                            wrap.parentNode.removeChild(wrap);
                        }
                    } else {
                        const wrap = doc.createElement('div');
                        wrap.className = 'table-responsive mb-3';
                        table.parentNode.insertBefore(wrap, table);
                        wrap.appendChild(table);
                    }
                });
                redraw();
            }));
            [
                { cls: 'table-striped', key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_STRIPED', fallback: 'Striped' },
                { cls: 'table-hover', key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_HOVER', fallback: 'Hover' },
                { cls: 'table-bordered', key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_BORDERED', fallback: 'Bordered' },
                { cls: 'table-sm', key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_COMPACT', fallback: 'Compact' },
                { cls: 'table-dark', key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DARK', fallback: 'Dark' },
                { cls: 'align-middle', key: 'align-middle', fallback: 'align-middle' }
            ].forEach(function (opt) {
                const label = opt.key === 'align-middle' ? 'align-middle' : t(opt.key, opt.fallback);
                optRow.appendChild(makeTogglePill(label, table.classList.contains(opt.cls), function () {
                    commit(editor, helpers, function () {
                        table.classList.toggle(opt.cls);
                    });
                    redraw();
                }));
            });
            optSec.appendChild(optRow);
            container.appendChild(optSec);
        }

        redraw();
    }

    // -------------------------------------------------------------------------
    // 9. PROGRESS BAR / STACKED
    // -------------------------------------------------------------------------
    function renderProgressAdapter(container, progRoot, editor, helpers) {
        const t = helpers.t;
        const doc = editor.getDoc();
        let selectedIdx = 0;

        function getWrappers() {
            if (progRoot.classList.contains('progress-stacked')) {
                return Array.prototype.slice.call(progRoot.querySelectorAll(':scope > .progress'));
            }
            return [progRoot];
        }

        function getBar(wrap) {
            return wrap.querySelector('.progress-bar');
        }

        function getPct(wrap) {
            const val = parseInt(wrap.getAttribute('aria-valuenow') || '50', 10);
            return Number.isFinite(val) ? Math.max(0, Math.min(100, val)) : 50;
        }

        function setPct(wrap, pct) {
            const clamped = Math.max(0, Math.min(100, pct));
            wrap.setAttribute('aria-valuenow', String(clamped));
            const bar = getBar(wrap);
            if (progRoot.classList.contains('progress-stacked')) {
                wrap.style.width = clamped + '%';
                if (bar) {
                    bar.style.width = '100%';
                    bar.textContent = clamped + '%';
                }
            } else if (bar) {
                bar.style.width = clamped + '%';
                bar.textContent = clamped + '%';
            }
        }

        function redraw() {
            clearEl(container);
            const wraps = getWrappers();
            if (selectedIdx >= wraps.length) {
                selectedIdx = Math.max(0, wraps.length - 1);
            }
            const activeWrap = wraps[selectedIdx] || null;
            const activeBar = activeWrap ? getBar(activeWrap) : null;

            const navSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_PROGRESS', 'Progress') + ' (' + (selectedIdx + 1) + '/' + wraps.length + ')');
            const navRow = makeRow();
            navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_PREV', 'Previous'), function () {
                selectedIdx = (selectedIdx - 1 + wraps.length) % wraps.length;
                redraw();
            }, '', 'fa-solid fa-chevron-left'));
            navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_NEXT', 'Next'), function () {
                selectedIdx = (selectedIdx + 1) % wraps.length;
                redraw();
            }, '', 'fa-solid fa-chevron-right'));
            navRow.appendChild(makeBtn(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_BAR', '+ Bar'), '', function () {
                commit(editor, helpers, function () {
                    let targetStack = progRoot;
                    if (!targetStack.classList.contains('progress-stacked')) {
                        const stacked = doc.createElement('div');
                        stacked.className = 'progress-stacked mb-3';
                        targetStack.parentNode.insertBefore(stacked, targetStack);
                        const firstPct = getPct(targetStack);
                        targetStack.style.width = firstPct + '%';
                        const firstBar = getBar(targetStack);
                        if (firstBar) {
                            firstBar.style.width = '100%';
                        }
                        stacked.appendChild(targetStack);
                        progRoot = stacked;
                        targetStack = stacked;
                    }
                    const newWrap = doc.createElement('div');
                    newWrap.className = 'progress';
                    newWrap.setAttribute('role', 'progressbar');
                    newWrap.setAttribute('aria-valuenow', '25');
                    newWrap.setAttribute('aria-valuemin', '0');
                    newWrap.setAttribute('aria-valuemax', '100');
                    newWrap.style.width = '25%';
                    const newBar = doc.createElement('div');
                    newBar.className = 'progress-bar bg-success';
                    newBar.style.width = '100%';
                    newBar.textContent = '25%';
                    newWrap.appendChild(newBar);
                    targetStack.appendChild(newWrap);
                    selectedIdx = wraps.length;
                });
                redraw();
            }));
            if (wraps.length > 1 && activeWrap) {
                navRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DEL', 'Delete'), function () {
                    commit(editor, helpers, function () {
                        progRoot.removeChild(activeWrap);
                    });
                    selectedIdx = Math.max(0, selectedIdx - 1);
                    redraw();
                }, 'mb-ve-adp-btn-danger', 'fa-solid fa-trash'));
            }
            navSec.appendChild(navRow);

            if (activeWrap && activeBar) {
                const currentPct = getPct(activeWrap);
                const pctRow = makeRow();
                pctRow.appendChild(makeInput(currentPct, t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_PERCENT', '%'), function (val) {
                    const num = parseInt(val, 10);
                    if (Number.isFinite(num)) {
                        commit(editor, helpers, function () {
                            setPct(activeWrap, num);
                        });
                        redraw();
                    }
                }, 'number'));
                [25, 50, 75, 100].forEach(function (presetPct) {
                    pctRow.appendChild(makeTogglePill(presetPct + '%', currentPct === presetPct, function () {
                        commit(editor, helpers, function () {
                            setPct(activeWrap, presetPct);
                        });
                        redraw();
                    }));
                });
                navSec.appendChild(pctRow);

                const optRow = makeRow();
                optRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_STRIPED', 'Striped'), activeBar.classList.contains('progress-bar-striped'), function () {
                    commit(editor, helpers, function () {
                        activeBar.classList.toggle('progress-bar-striped');
                    });
                    redraw();
                }));
                optRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ANIMATED', 'Animated'), activeBar.classList.contains('progress-bar-animated'), function () {
                    commit(editor, helpers, function () {
                        if (!activeBar.classList.contains('progress-bar-animated')) {
                            activeBar.classList.add('progress-bar-striped', 'progress-bar-animated');
                        } else {
                            activeBar.classList.remove('progress-bar-animated');
                        }
                    });
                    redraw();
                }));
                navSec.appendChild(optRow);

                const clrRow = makeRow();
                ['primary', 'success', 'info', 'warning', 'danger', 'dark'].forEach(function (clr) {
                    const cls = 'bg-' + clr;
                    clrRow.appendChild(makeTogglePill(clr, activeBar.classList.contains(cls), function () {
                        commit(editor, helpers, function () {
                            SEMANTIC_COLORS.forEach(function (c) {
                                activeBar.classList.remove('bg-' + c);
                            });
                            if (clr !== 'primary') {
                                activeBar.classList.add(cls);
                            }
                        });
                        redraw();
                    }));
                });
                navSec.appendChild(clrRow);
            }
            container.appendChild(navSec);
        }

        redraw();
    }

    // -------------------------------------------------------------------------
    // 10. MODAL & OFFCANVAS
    // -------------------------------------------------------------------------
    function renderModalAdapter(container, modal, editor, helpers) {
        const t = helpers.t;

        function getDialog() {
            return modal.querySelector('.modal-dialog');
        }

        function redraw() {
            clearEl(container);
            if (!modal.id) {
                modal.id = uid('mbModal');
            }
            const dialog = getDialog();

            const idSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_TRIGGER_ID', 'Trigger ID'));
            const idRow = makeRow();
            idRow.appendChild(makeInput('#' + modal.id, '#id', function (val) {
                const clean = val.replace(/^#+/, '').replace(/[^a-zA-Z0-9_-]/g, '');
                if (clean) {
                    commit(editor, helpers, function () {
                        modal.id = clean;
                    });
                    redraw();
                }
            }));
            idSec.appendChild(idRow);
            container.appendChild(idSec);

            if (dialog) {
                const szSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_SIZE', 'Size & Behavior'));
                const szRow = makeRow();
                ['modal-sm', '', 'modal-lg', 'modal-xl', 'modal-fullscreen'].forEach(function (cls) {
                    const label = cls ? cls.replace('modal-', '') : 'default';
                    const isAct = cls === '' ? !dialog.className.match(/\bmodal-(?:sm|lg|xl|fullscreen)\b/) : dialog.classList.contains(cls);
                    szRow.appendChild(makeTogglePill(label, isAct, function () {
                        commit(editor, helpers, function () {
                            dialog.classList.remove('modal-sm', 'modal-lg', 'modal-xl', 'modal-fullscreen');
                            if (cls) {
                                dialog.classList.add(cls);
                            }
                        });
                        redraw();
                    }));
                });
                szRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_CENTERED', 'Centered'), dialog.classList.contains('modal-dialog-centered'), function () {
                    commit(editor, helpers, function () {
                        dialog.classList.toggle('modal-dialog-centered');
                    });
                    redraw();
                }));
                szRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_SCROLLABLE', 'Scrollable'), dialog.classList.contains('modal-dialog-scrollable'), function () {
                    commit(editor, helpers, function () {
                        dialog.classList.toggle('modal-dialog-scrollable');
                    });
                    redraw();
                }));
                szSec.appendChild(szRow);
                container.appendChild(szSec);
            }
        }

        redraw();
    }

    function renderOffcanvasAdapter(container, offcanvas, editor, helpers) {
        const t = helpers.t;

        function redraw() {
            clearEl(container);
            if (!offcanvas.id) {
                offcanvas.id = uid('mbOff');
            }
            const idSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_TRIGGER_ID', 'Trigger ID'));
            const idRow = makeRow();
            idRow.appendChild(makeInput('#' + offcanvas.id, '#id', function (val) {
                const clean = val.replace(/^#+/, '').replace(/[^a-zA-Z0-9_-]/g, '');
                if (clean) {
                    commit(editor, helpers, function () {
                        offcanvas.id = clean;
                    });
                    redraw();
                }
            }));
            idSec.appendChild(idRow);
            container.appendChild(idSec);

            const sideSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_SIDE', 'Placement'));
            const sideRow = makeRow();
            ['start', 'end', 'top', 'bottom'].forEach(function (side) {
                const cls = 'offcanvas-' + side;
                sideRow.appendChild(makeTogglePill(side, offcanvas.classList.contains(cls), function () {
                    commit(editor, helpers, function () {
                        offcanvas.classList.remove('offcanvas-start', 'offcanvas-end', 'offcanvas-top', 'offcanvas-bottom');
                        offcanvas.classList.add(cls);
                    });
                    redraw();
                }));
            });
            sideSec.appendChild(sideRow);
            container.appendChild(sideSec);
        }

        redraw();
    }

    // -------------------------------------------------------------------------
    // 11. IMAGE & RATIO
    // -------------------------------------------------------------------------
    function renderImageAdapter(container, img, editor, helpers) {
        const t = helpers.t;
        const doc = editor.getDoc();

        function redraw() {
            clearEl(container);
            const srcSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_IMG_URL', 'Image URL'));
            const r1 = makeRow();
            r1.appendChild(makeInput(img.getAttribute('src') || '', 'images/... or https://...', function (val) {
                if (val.trim()) {
                    commit(editor, helpers, function () {
                        img.setAttribute('src', val.trim());
                    });
                }
            }));
            srcSec.appendChild(r1);
            const r2 = makeRow();
            r2.appendChild(makeInput(img.getAttribute('alt') || '', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_IMG_ALT', 'Alt text'), function (val) {
                commit(editor, helpers, function () {
                    img.setAttribute('alt', val);
                });
            }));
            srcSec.appendChild(r2);
            container.appendChild(srcSec);

            const stSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_STYLE', 'Style'));
            const stRow = makeRow();
            stRow.appendChild(makeTogglePill('img-fluid', img.classList.contains('img-fluid'), function () {
                commit(editor, helpers, function () {
                    img.classList.toggle('img-fluid');
                });
                redraw();
            }));
            stRow.appendChild(makeTogglePill('img-thumbnail', img.classList.contains('img-thumbnail'), function () {
                commit(editor, helpers, function () {
                    img.classList.toggle('img-thumbnail');
                });
                redraw();
            }));
            stRow.appendChild(makeTogglePill('rounded-3', img.classList.contains('rounded-3'), function () {
                commit(editor, helpers, function () {
                    img.classList.remove('rounded-circle');
                    img.classList.toggle('rounded-3');
                });
                redraw();
            }));
            stRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_CIRCLE', 'Circle'), img.classList.contains('rounded-circle'), function () {
                commit(editor, helpers, function () {
                    img.classList.remove('rounded-3');
                    img.classList.toggle('rounded-circle');
                });
                redraw();
            }));
            const inFigure = Boolean(img.parentElement && img.parentElement.tagName === 'FIGURE');
            stRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_FIGURE', 'Figure'), inFigure, function () {
                commit(editor, helpers, function () {
                    if (inFigure) {
                        const fig = img.parentElement;
                        fig.parentNode.insertBefore(img, fig);
                        fig.parentNode.removeChild(fig);
                    } else {
                        const fig = doc.createElement('figure');
                        fig.className = 'figure mb-3';
                        img.classList.add('figure-img', 'img-fluid', 'rounded');
                        const cap = doc.createElement('figcaption');
                        cap.className = 'figure-caption';
                        cap.textContent = img.getAttribute('alt') || t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_CAPTION', 'Image caption.');
                        img.parentNode.insertBefore(fig, img);
                        fig.appendChild(img);
                        fig.appendChild(cap);
                    }
                });
                redraw();
            }));
            stSec.appendChild(stRow);
            container.appendChild(stSec);
        }

        redraw();
    }

    function parseRatioVideo(rawUrl) {
        let val = (rawUrl || '').trim();
        if (!val) {
            return null;
        }
        let extractedTitle = '';
        if (/<iframe\b/i.test(val)) {
            const tmp = document.createElement('div');
            tmp.innerHTML = val;
            const pastedIfr = tmp.querySelector('iframe');
            if (pastedIfr) {
                val = (pastedIfr.getAttribute('src') || val).trim();
                extractedTitle = (pastedIfr.getAttribute('title') || '').trim();
            }
        }
        const ytMatch = val.match(/(?:youtube\.com\/(?:watch\?.*v=|embed\/|shorts\/|live\/)|youtu\.be\/)([a-zA-Z0-9_-]{6,})/);
        if (ytMatch) {
            return { kind: 'iframe', src: 'https://www.youtube.com/embed/' + ytMatch[1], title: extractedTitle };
        }
        const vmMatch = val.match(/vimeo\.com\/(?:video\/)?(\d+)(?:\/([a-zA-Z0-9]+))?/);
        if (vmMatch) {
            const hash = vmMatch[2] ? '?h=' + vmMatch[2] : '';
            return { kind: 'iframe', src: 'https://player.vimeo.com/video/' + vmMatch[1] + hash, title: extractedTitle };
        }
        if (/\.(mp4|webm|ogg)(\?|#|$)/i.test(val) || val.startsWith('images/') || val.startsWith('/')) {
            return { kind: 'video', src: val, title: extractedTitle };
        }
        return { kind: 'iframe', src: val, title: extractedTitle };
    }

    function parseRatioMap(rawInput, zoomVal) {
        const val = (rawInput || '').trim();
        const zoom = Math.max(2, Math.min(18, parseInt(zoomVal, 10) || 15));
        if (!val) {
            return '';
        }
        const iframeSrcMatch = val.match(/src=["']([^"']+)["']/i);
        if (iframeSrcMatch) {
            return iframeSrcMatch[1];
        }
        const osmHash = val.match(/openstreetmap\.org\/[^#]*#map=(\d+)\/(-?\d+(?:\.\d+)?)\/(-?\d+(?:\.\d+)?)/i);
        if (osmHash) {
            const z = Math.max(2, Math.min(18, parseInt(osmHash[1], 10) || zoom));
            const lat = parseFloat(osmHash[2]);
            const lng = parseFloat(osmHash[3]);
            const delta = Math.max(0.001, Math.min(20, 180 / Math.pow(2, z + 1)));
            const bbox = (lng - delta).toFixed(5) + '%2C' + (lat - delta).toFixed(5) + '%2C' + (lng + delta).toFixed(5) + '%2C' + (lat + delta).toFixed(5);
            return 'https://www.openstreetmap.org/export/embed.html?bbox=' + bbox + '&layer=mapnik&marker=' + lat + '%2C' + lng;
        }
        if (/output=embed|maps\/embed|openstreetmap\.org\/export\/embed/i.test(val)) {
            return val;
        }
        const gmapsAt = val.match(/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/);
        if (/google\.[^/]+\/maps/i.test(val) && gmapsAt) {
            return 'https://maps.google.com/maps?q=' + gmapsAt[1] + ',' + gmapsAt[2] + '&z=' + zoom + '&output=embed';
        }
        return 'https://maps.google.com/maps?q=' + encodeURIComponent(val) + '&z=' + zoom + '&output=embed';
    }

    function detectRatioContentKind(ratioEl) {
        const vid = ratioEl.querySelector('video');
        if (vid) {
            return 'video';
        }
        const img = ratioEl.querySelector('img');
        if (img && !ratioEl.querySelector('iframe')) {
            return 'image';
        }
        const iframe = ratioEl.querySelector('iframe');
        if (iframe) {
            const src = (iframe.getAttribute('src') || '').toLowerCase();
            if (src.includes('youtube') || src.includes('youtu.be') || src.includes('vimeo')) {
                return 'video';
            }
            if (src.includes('maps.google') || src.includes('google.com/maps') || src.includes('openstreetmap')) {
                return 'map';
            }
            return 'iframe';
        }
        return 'custom';
    }

    function renderRatioAdapter(container, ratioEl, editor, helpers) {
        const t = helpers.t;
        const CUSTOM_RATIOS = {
            '9x16': '177.78%',
            '3x2': '66.67%',
            '4x5': '125%'
        };

        function clearRatioClasses() {
            ratioEl.classList.remove('ratio-1x1', 'ratio-4x3', 'ratio-16x9', 'ratio-21x9');
        }

        function replaceInnerChild(newNode) {
            while (ratioEl.firstChild) {
                ratioEl.removeChild(ratioEl.firstChild);
            }
            ratioEl.appendChild(newNode);
        }

        function redraw() {
            clearEl(container);

            // 1. Aspect Ratio Section (Bootstrap 5.3 presets + vertical/photo + custom CSS var)
            const rSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO', 'Aspect Ratio'));
            const rRow = makeRow();
            ['ratio-1x1', 'ratio-4x3', 'ratio-16x9', 'ratio-21x9'].forEach(function (cls) {
                const active = ratioEl.classList.contains(cls) && !ratioEl.style.getPropertyValue('--bs-aspect-ratio');
                rRow.appendChild(makeTogglePill(cls.replace('ratio-', ''), active, function () {
                    commit(editor, helpers, function () {
                        ratioEl.style.removeProperty('--bs-aspect-ratio');
                        clearRatioClasses();
                        ratioEl.classList.add(cls);
                    });
                    redraw();
                }));
            });
            Object.keys(CUSTOM_RATIOS).forEach(function (key) {
                const pct = CUSTOM_RATIOS[key];
                const curCustom = (ratioEl.style.getPropertyValue('--bs-aspect-ratio') || '').trim();
                const active = curCustom === pct;
                rRow.appendChild(makeTogglePill(key, active, function () {
                    commit(editor, helpers, function () {
                        clearRatioClasses();
                        ratioEl.style.setProperty('--bs-aspect-ratio', pct);
                    });
                    redraw();
                }));
            });
            rSec.appendChild(rRow);

            const customVal = (ratioEl.style.getPropertyValue('--bs-aspect-ratio') || '').trim();
            const customRow = makeRow();
            customRow.appendChild(makeInput(customVal, t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_CUSTOM', '--bs-aspect-ratio (ex: 50%)'), function (val) {
                const cleaned = val.trim();
                commit(editor, helpers, function () {
                    if (cleaned === '') {
                        ratioEl.style.removeProperty('--bs-aspect-ratio');
                        if (!ratioEl.classList.contains('ratio-1x1') && !ratioEl.classList.contains('ratio-4x3') && !ratioEl.classList.contains('ratio-16x9') && !ratioEl.classList.contains('ratio-21x9')) {
                            ratioEl.classList.add('ratio-16x9');
                        }
                    } else {
                        clearRatioClasses();
                        ratioEl.style.setProperty('--bs-aspect-ratio', cleaned);
                    }
                });
                redraw();
            }));
            rSec.appendChild(customRow);
            container.appendChild(rSec);

            // 2. Inner Content Type Switcher (Custom HTML, Video, Map, Image, Iframe)
            const currentKind = detectRatioContentKind(ratioEl);
            const cSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_CONTENT', 'Content inside Ratio'));
            const cRow = makeRow();
            const kindDefs = [
                { id: 'custom', key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_TYPE_CUSTOM', fallback: 'Custom HTML' },
                { id: 'video', key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_TYPE_VIDEO', fallback: 'Video' },
                { id: 'map', key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_TYPE_MAP', fallback: 'Map' },
                { id: 'image', key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_TYPE_IMAGE', fallback: 'Image' },
                { id: 'iframe', key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_TYPE_IFRAME', fallback: 'Embed URL' }
            ];

            kindDefs.forEach(function (kd) {
                cRow.appendChild(makeTogglePill(t(kd.key, kd.fallback), currentKind === kd.id, function () {
                    if (currentKind === kd.id) {
                        return;
                    }
                    commit(editor, helpers, function () {
                        const doc = ratioEl.ownerDocument || document;
                        if (kd.id === 'custom') {
                            const box = doc.createElement('div');
                            box.className = 'd-flex flex-column align-items-center justify-content-center p-4 text-center bg-body-tertiary';
                            const h = doc.createElement('h4');
                            h.className = 'mb-2';
                            h.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_CARD_TITLE', 'Section Title');
                            const p = doc.createElement('p');
                            p.className = 'mb-0 text-body-secondary';
                            p.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_CUSTOM_TEXT', 'Edit any text, card, or HTML right here.');
                            box.appendChild(h);
                            box.appendChild(p);
                            replaceInnerChild(box);
                        } else if (kd.id === 'video') {
                            const ifr = doc.createElement('iframe');
                            ifr.setAttribute('width', '1280');
                            ifr.setAttribute('height', '720');
                            ifr.setAttribute('src', 'https://www.youtube.com/embed/aqz-KE-bpKQ');
                            ifr.setAttribute('title', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_TYPE_VIDEO', 'Video'));
                            ifr.setAttribute('frameborder', '0');
                            ifr.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
                            ifr.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
                            ifr.setAttribute('allowfullscreen', '');
                            ifr.setAttribute('loading', 'lazy');
                            replaceInnerChild(ifr);
                        } else if (kd.id === 'map') {
                            const ifr = doc.createElement('iframe');
                            ifr.setAttribute('src', parseRatioMap('Av. Paulista, 1000, Sao Paulo', 15));
                            ifr.setAttribute('title', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_TYPE_MAP', 'Map'));
                            ifr.setAttribute('loading', 'lazy');
                            replaceInnerChild(ifr);
                        } else if (kd.id === 'image') {
                            const img = doc.createElement('img');
                            img.className = 'w-100 h-100 object-fit-cover';
                            img.setAttribute('src', '');
                            img.setAttribute('alt', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_IMAGE', 'Image'));
                            replaceInnerChild(img);
                        } else if (kd.id === 'iframe') {
                            const ifr = doc.createElement('iframe');
                            ifr.setAttribute('src', 'https://');
                            ifr.setAttribute('title', 'Embed');
                            ifr.setAttribute('loading', 'lazy');
                            replaceInnerChild(ifr);
                        }
                    });
                    redraw();
                }));
            });
            cSec.appendChild(cRow);

            // Context-specific inputs for the active child type
            if (currentKind === 'video') {
                const curVid = ratioEl.querySelector('video source, video');
                const curIfr = ratioEl.querySelector('iframe');
                const curSrc = curVid ? (curVid.getAttribute('src') || '') : (curIfr ? (curIfr.getAttribute('src') || '') : '');
                const vRow = makeRow();
                vRow.appendChild(makeInput(curSrc, t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_VIDEO_URL', 'Paste YouTube, Vimeo, or MP4 URL...'), function (val) {
                    const parsed = parseRatioVideo(val);
                    if (!parsed) {
                        return;
                    }
                    commit(editor, helpers, function () {
                        const doc = ratioEl.ownerDocument || document;
                        if (parsed.kind === 'video') {
                            const vid = doc.createElement('video');
                            vid.className = 'w-100 h-100';
                            vid.setAttribute('controls', '');
                            vid.setAttribute('playsinline', '');
                            vid.setAttribute('preload', 'metadata');
                            const srcEl = doc.createElement('source');
                            srcEl.setAttribute('src', parsed.src);
                            vid.appendChild(srcEl);
                            replaceInnerChild(vid);
                        } else {
                            const ifr = doc.createElement('iframe');
                            ifr.setAttribute('width', '1280');
                            ifr.setAttribute('height', '720');
                            ifr.setAttribute('src', parsed.src);
                            ifr.setAttribute('title', parsed.title || t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_TYPE_VIDEO', 'Video'));
                            ifr.setAttribute('frameborder', '0');
                            ifr.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
                            ifr.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
                            ifr.setAttribute('allowfullscreen', '');
                            ifr.setAttribute('loading', 'lazy');
                            replaceInnerChild(ifr);
                        }
                    });
                    redraw();
                }));
                cSec.appendChild(vRow);
            } else if (currentKind === 'map') {
                const curIfr = ratioEl.querySelector('iframe');
                const curSrc = curIfr ? (curIfr.getAttribute('src') || '') : '';
                const mRow = makeRow();
                mRow.appendChild(makeInput(curSrc, t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_MAP_INPUT', 'Address, place name, or Google/OSM link...'), function (val) {
                    const nextSrc = parseRatioMap(val, 15);
                    if (!nextSrc) {
                        return;
                    }
                    commit(editor, helpers, function () {
                        const doc = ratioEl.ownerDocument || document;
                        let target = ratioEl.querySelector('iframe');
                        if (!target) {
                            target = doc.createElement('iframe');
                            target.setAttribute('loading', 'lazy');
                            replaceInnerChild(target);
                        }
                        target.setAttribute('src', nextSrc);
                        target.setAttribute('title', val.trim().slice(0, 80) || t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_TYPE_MAP', 'Map'));
                    });
                    redraw();
                }));
                cSec.appendChild(mRow);
            } else if (currentKind === 'image') {
                const imgEl = ratioEl.querySelector('img');
                if (imgEl) {
                    const iRow1 = makeRow();
                    iRow1.appendChild(makeInput(imgEl.getAttribute('src') || '', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_IMG_URL', 'Image URL'), function (val) {
                        commit(editor, helpers, function () {
                            imgEl.setAttribute('src', val.trim());
                        });
                    }));
                    const iRow2 = makeRow();
                    iRow2.appendChild(makeInput(imgEl.getAttribute('alt') || '', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_IMG_ALT', 'Alt text'), function (val) {
                        commit(editor, helpers, function () {
                            imgEl.setAttribute('alt', val);
                        });
                    }));
                    const fitRow = makeRow();
                    const isContain = imgEl.classList.contains('object-fit-contain');
                    fitRow.appendChild(makeTogglePill('cover', !isContain, function () {
                        commit(editor, helpers, function () {
                            imgEl.classList.remove('object-fit-contain');
                            imgEl.classList.add('object-fit-cover', 'w-100', 'h-100');
                        });
                        redraw();
                    }));
                    fitRow.appendChild(makeTogglePill('contain', isContain, function () {
                        commit(editor, helpers, function () {
                            imgEl.classList.remove('object-fit-cover');
                            imgEl.classList.add('object-fit-contain', 'w-100', 'h-100');
                        });
                        redraw();
                    }));
                    cSec.append(iRow1, iRow2, fitRow);
                }
            } else if (currentKind === 'iframe') {
                const iframeEl = ratioEl.querySelector('iframe');
                if (iframeEl) {
                    const uRow = makeRow();
                    uRow.appendChild(makeInput(iframeEl.getAttribute('src') || '', 'https://...', function (val) {
                        if (val.trim()) {
                            commit(editor, helpers, function () {
                                iframeEl.setAttribute('src', val.trim());
                            });
                        }
                    }));
                    const tRow = makeRow();
                    tRow.appendChild(makeInput(iframeEl.getAttribute('title') || '', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_TITLE', 'Title'), function (val) {
                        commit(editor, helpers, function () {
                            iframeEl.setAttribute('title', val.trim());
                        });
                    }));
                    cSec.append(uRow, tRow);
                }
            }

            container.appendChild(cSec);
        }

        redraw();
    }

    // -------------------------------------------------------------------------
    // 12. DROPDOWN, BREADCRUMB & PAGINATION
    // -------------------------------------------------------------------------
    function renderDropdownAdapter(container, ddEl, editor, helpers) {
        const t = helpers.t;
        const doc = editor.getDoc();

        function getMenu() {
            return ddEl.querySelector('.dropdown-menu');
        }

        function redraw() {
            clearEl(container);
            const menu = getMenu();
            const items = menu ? menu.querySelectorAll('li') : [];

            const actSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_DROPDOWN', 'Dropdown') + ' (' + items.length + ')');
            const actRow = makeRow();
            actRow.appendChild(makeBtn(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_ITEM', '+ Item'), '', function () {
                if (!menu) {
                    return;
                }
                commit(editor, helpers, function () {
                    const li = doc.createElement('li');
                    const a = doc.createElement('a');
                    a.className = 'dropdown-item';
                    a.setAttribute('href', '#');
                    a.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ITEM', 'Action') + ' ' + (items.length + 1);
                    li.appendChild(a);
                    menu.appendChild(li);
                });
                redraw();
            }));
            actRow.appendChild(makeBtn(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_DIVIDER', '+ Divider'), '', function () {
                if (!menu) {
                    return;
                }
                commit(editor, helpers, function () {
                    const li = doc.createElement('li');
                    const hr = doc.createElement('hr');
                    hr.className = 'dropdown-divider';
                    li.appendChild(hr);
                    menu.appendChild(li);
                });
                redraw();
            }));
            if (menu && items.length > 1) {
                actRow.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DEL', 'Delete'), function () {
                    commit(editor, helpers, function () {
                        menu.removeChild(items[items.length - 1]);
                    });
                    redraw();
                }, 'mb-ve-adp-btn-danger', 'fa-solid fa-trash'));
            }
            actSec.appendChild(actRow);

            const optRow = makeRow();
            if (menu) {
                optRow.appendChild(makeTogglePill('menu-dark', menu.classList.contains('dropdown-menu-dark'), function () {
                    commit(editor, helpers, function () {
                        menu.classList.toggle('dropdown-menu-dark');
                    });
                    redraw();
                }));
                optRow.appendChild(makeTogglePill('menu-end', menu.classList.contains('dropdown-menu-end'), function () {
                    commit(editor, helpers, function () {
                        menu.classList.toggle('dropdown-menu-end');
                    });
                    redraw();
                }));
            }
            ['dropdown', 'dropup', 'dropend', 'dropstart'].forEach(function (dir) {
                optRow.appendChild(makeTogglePill(dir, ddEl.classList.contains(dir), function () {
                    commit(editor, helpers, function () {
                        ddEl.classList.remove('dropdown', 'dropup', 'dropend', 'dropstart');
                        ddEl.classList.add(dir);
                    });
                    redraw();
                }));
            });
            actSec.appendChild(optRow);
            container.appendChild(actSec);
        }

        redraw();
    }

    function renderBreadcrumbAdapter(container, bcEl, editor, helpers) {
        const t = helpers.t;
        const doc = editor.getDoc();

        function redraw() {
            clearEl(container);
            const items = Array.prototype.slice.call(bcEl.querySelectorAll(':scope > .breadcrumb-item'));

            const sec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BREADCRUMB', 'Breadcrumb') + ' (' + items.length + ')');
            const row = makeRow();
            row.appendChild(makeBtn(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_ITEM', '+ Item'), '', function () {
                commit(editor, helpers, function () {
                    const last = items[items.length - 1];
                    if (last && last.classList.contains('active')) {
                        const txt = last.textContent.trim();
                        last.classList.remove('active');
                        last.removeAttribute('aria-current');
                        clearEl(last);
                        const a = doc.createElement('a');
                        a.setAttribute('href', '#');
                        a.textContent = txt;
                        last.appendChild(a);
                    }
                    const li = doc.createElement('li');
                    li.className = 'breadcrumb-item active';
                    li.setAttribute('aria-current', 'page');
                    li.textContent = t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ITEM', 'Page') + ' ' + (items.length + 1);
                    bcEl.appendChild(li);
                });
                redraw();
            }));
            if (items.length > 1) {
                row.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DEL', 'Delete'), function () {
                    commit(editor, helpers, function () {
                        bcEl.removeChild(items[items.length - 1]);
                    });
                    redraw();
                }, 'mb-ve-adp-btn-danger', 'fa-solid fa-trash'));
            }
            sec.appendChild(row);
            container.appendChild(sec);
        }

        redraw();
    }

    function renderPaginationAdapter(container, pgEl, editor, helpers) {
        const t = helpers.t;
        const doc = editor.getDoc();

        function redraw() {
            clearEl(container);
            const items = Array.prototype.slice.call(pgEl.querySelectorAll(':scope > .page-item'));

            const sec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_PAGINATION', 'Pagination') + ' (' + items.length + ')');
            const row = makeRow();
            row.appendChild(makeBtn(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_ITEM', '+ Page'), '', function () {
                commit(editor, helpers, function () {
                    const li = doc.createElement('li');
                    li.className = 'page-item';
                    const a = doc.createElement('a');
                    a.className = 'page-link';
                    a.setAttribute('href', '#');
                    a.textContent = String(items.length + 1);
                    li.appendChild(a);
                    pgEl.appendChild(li);
                });
                redraw();
            }));
            if (items.length > 1) {
                row.appendChild(makeBtn('', t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DEL', 'Delete'), function () {
                    commit(editor, helpers, function () {
                        pgEl.removeChild(items[items.length - 1]);
                    });
                    redraw();
                }, 'mb-ve-adp-btn-danger', 'fa-solid fa-trash'));
            }
            ['pagination-sm', '', 'pagination-lg'].forEach(function (cls) {
                const label = cls ? cls.replace('pagination-', '') : 'md';
                const isAct = cls === '' ? (!pgEl.classList.contains('pagination-sm') && !pgEl.classList.contains('pagination-lg')) : pgEl.classList.contains(cls);
                row.appendChild(makeTogglePill(label, isAct, function () {
                    commit(editor, helpers, function () {
                        pgEl.classList.remove('pagination-sm', 'pagination-lg');
                        if (cls) {
                            pgEl.classList.add(cls);
                        }
                    });
                    redraw();
                }));
            });
            row.appendChild(makeTogglePill('center', pgEl.classList.contains('justify-content-center'), function () {
                commit(editor, helpers, function () {
                    pgEl.classList.remove('justify-content-end');
                    pgEl.classList.toggle('justify-content-center');
                });
                redraw();
            }));
            row.appendChild(makeTogglePill('end', pgEl.classList.contains('justify-content-end'), function () {
                commit(editor, helpers, function () {
                    pgEl.classList.remove('justify-content-center');
                    pgEl.classList.toggle('justify-content-end');
                });
                redraw();
            }));
            sec.appendChild(row);
            container.appendChild(sec);
        }

        redraw();
    }

    function renderPanel(container, match, editor, helpers) {
        if (!match || !match.root) {
            return;
        }
        const map = {
            carousel: renderCarouselAdapter,
            tabs: renderTabsAdapter,
            accordion: renderAccordionAdapter,
            listgroup: renderListGroupAdapter,
            card: renderCardAdapter,
            button: renderButtonAdapter,
            btngroup: renderButtonGroupAdapter,
            alert: renderAlertAdapter,
            table: renderTableAdapter,
            progress: renderProgressAdapter,
            modal: renderModalAdapter,
            offcanvas: renderOffcanvasAdapter,
            image: renderImageAdapter,
            ratio: renderRatioAdapter,
            dropdown: renderDropdownAdapter,
            breadcrumb: renderBreadcrumbAdapter,
            pagination: renderPaginationAdapter
        };
        const fn = map[match.id];
        if (fn) {
            fn(container, match.root, editor, helpers);
        }
    }

    window.MinimalistaBsAdapters = {
        detect: detect,
        detectInTree: detectInTree,
        renderPanel: renderPanel
    };
}());
