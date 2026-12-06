/**
 * Minimalista Blocks - Inline Bootstrap 5.3 Component Adapters
 * Live structural & visual editors for Carousel, Tabs/Pills, Accordion, and List Group inside TinyMCE.
 */
(function () {
    'use strict';

    let uidSeq = 0;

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

    function makeInput(value, placeholder, onChange) {
        const input = document.createElement('input');
        input.type = 'text';
        input.className = 'mb-ve-adp-input';
        input.value = value || '';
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

    // -------------------------------------------------------------------------
    // Component Detection & Root Resolution
    // -------------------------------------------------------------------------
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
            return {
                id: 'carousel',
                root: el,
                key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_CAROUSEL',
                fallback: 'Carousel'
            };
        }
        if (el.classList.contains('nav-tabs') || el.classList.contains('nav-pills') || el.classList.contains('nav-underline')) {
            return {
                id: 'tabs',
                root: el,
                key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TABS',
                fallback: 'Tabs / Pills'
            };
        }
        if (el.classList.contains('tab-content')) {
            const paired = findPairedTabNav(el);
            if (paired) {
                return {
                    id: 'tabs',
                    root: paired,
                    key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TABS',
                    fallback: 'Tabs / Pills'
                };
            }
        }
        if (el.classList.contains('accordion')) {
            return {
                id: 'accordion',
                root: el,
                key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ACCORDION',
                fallback: 'Accordion'
            };
        }
        if (el.classList.contains('list-group')) {
            return {
                id: 'listgroup',
                root: el,
                key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_LISTGROUP',
                fallback: 'List Group'
            };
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
    // 1. CAROUSEL ADAPTER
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
            let inner = carousel.querySelector(':scope > .carousel-inner');
            if (!inner) {
                inner = carousel.querySelector('.carousel-inner');
            }
            return inner;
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

            // Slide navigator + actions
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

            // Active slide image + caption
            if (activeSlide) {
                const slideSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_IMG_URL', 'Image URL'));
                const activeImg = activeSlide.querySelector('img');
                const srcInput = makeInput(activeImg ? (activeImg.getAttribute('src') || '') : '', 'images/... or https://...', function (val) {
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
                });
                const imgRow = makeRow();
                imgRow.appendChild(srcInput);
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

                const hasCaption = Boolean(activeSlide.querySelector('.carousel-caption'));
                const capRow = makeRow();
                capRow.appendChild(makeTogglePill(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_CAPTION', 'Caption'), hasCaption, function () {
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

            // Carousel global options
            const optSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_BTN', 'Component options'));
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
                        const makeArrow = function (dir) {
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
                            return b;
                        };
                        carousel.appendChild(makeArrow('prev'));
                        carousel.appendChild(makeArrow('next'));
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
            }));
            optSec.appendChild(intRow);
            container.appendChild(optSec);
        }

        redraw();
    }

    // -------------------------------------------------------------------------
    // 2. TABS & PILLS ADAPTER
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
            const panes = contentEl.querySelectorAll(':scope > .tab-pane');
            return panes[idx] || null;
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
                    if (!val.trim()) {
                        return;
                    }
                    commit(editor, helpers, function () {
                        activeLink.textContent = val.trim();
                    });
                }));
                navSec.appendChild(titleRow);
            }
            container.appendChild(navSec);

            // Style & Layout toggles
            const styleSec = makeSection(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_STYLE', 'Style'));
            const styleRow = makeRow();
            ['nav-tabs', 'nav-pills', 'nav-underline'].forEach(function (cls) {
                const label = cls.replace('nav-', '');
                styleRow.appendChild(makeTogglePill(label, nav.classList.contains(cls), function () {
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
    // 3. ACCORDION ADAPTER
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
                        if (!val.trim()) {
                            return;
                        }
                        commit(editor, helpers, function () {
                            headerBtn.textContent = val.trim();
                        });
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
    // 4. LIST GROUP ADAPTER
    // -------------------------------------------------------------------------
    function renderListGroupAdapter(container, listGroup, editor, helpers) {
        const t = helpers.t;
        const doc = editor.getDoc();
        let selectedIdx = 0;

        const ITEM_COLORS = ['primary', 'secondary', 'success', 'danger', 'warning', 'info', 'dark'];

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
                ITEM_COLORS.forEach(function (clr) {
                    const cls = 'list-group-item-' + clr;
                    colorRow.appendChild(makeTogglePill(clr, activeItem.classList.contains(cls), function () {
                        commit(editor, helpers, function () {
                            const wasActive = activeItem.classList.contains(cls);
                            ITEM_COLORS.forEach(function (c) {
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

    function renderPanel(container, match, editor, helpers) {
        if (!match || !match.root) {
            return;
        }
        switch (match.id) {
            case 'carousel':
                renderCarouselAdapter(container, match.root, editor, helpers);
                break;
            case 'tabs':
                renderTabsAdapter(container, match.root, editor, helpers);
                break;
            case 'accordion':
                renderAccordionAdapter(container, match.root, editor, helpers);
                break;
            case 'listgroup':
                renderListGroupAdapter(container, match.root, editor, helpers);
                break;
            default:
                break;
        }
    }

    window.MinimalistaBsAdapters = {
        detect: detect,
        detectInTree: detectInTree,
        renderPanel: renderPanel
    };
}());
