/**
 * Minimalista Blocks - Bootstrap 5.3 Utility Catalog, Presets, Components & Preview CSS
 */
(function () {
    'use strict';

    const TABS = [
        { id: 'context', icon: 'fa-solid fa-wand-magic-sparkles', key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_TAB_CONTEXT', fallback: 'Context' },
        { id: 'spacing', icon: 'fa-solid fa-arrows-left-right-to-line', key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_TAB_SPACING', fallback: 'Spacing' },
        { id: 'colors', icon: 'fa-solid fa-palette', key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_TAB_COLORS', fallback: 'Colors' },
        { id: 'borders', icon: 'fa-regular fa-square', key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_TAB_BORDERS', fallback: 'Borders' },
        { id: 'layout', icon: 'fa-solid fa-border-all', key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_TAB_LAYOUT', fallback: 'Display & Flex' },
        { id: 'typography', icon: 'fa-solid fa-font', key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_TAB_TYPOGRAPHY', fallback: 'Typography' }
    ];

    const TAB_PRESETS = {
        spacing: [
            'p-0', 'p-2', 'p-3', 'p-4', 'p-5',
            'px-3', 'px-4', 'py-3', 'py-4', 'py-5',
            'm-0', 'mb-0', 'mb-2', 'mb-3', 'mb-4',
            'mt-3', 'mt-4', 'mx-auto', 'gap-2', 'gap-3', 'gap-4'
        ],
        colors: [
            'bg-primary', 'bg-secondary', 'bg-success', 'bg-danger', 'bg-warning',
            'bg-info', 'bg-light', 'bg-dark', 'bg-body-tertiary',
            'bg-primary-subtle', 'bg-success-subtle', 'bg-danger-subtle',
            'bg-warning-subtle', 'bg-info-subtle',
            'text-white', 'text-dark', 'text-primary', 'text-secondary', 'text-muted',
            'text-success', 'text-danger', 'text-bg-primary', 'text-bg-dark', 'text-bg-light'
        ],
        borders: [
            'border', 'border-0', 'border-top', 'border-bottom',
            'border-primary', 'border-secondary', 'border-light',
            'rounded', 'rounded-3', 'rounded-4', 'rounded-pill', 'rounded-circle', 'rounded-0',
            'shadow-none', 'shadow-sm', 'shadow', 'shadow-lg'
        ],
        layout: [
            'd-flex', 'd-inline-flex', 'd-grid', 'd-block', 'd-none',
            'd-md-flex', 'd-md-block', 'flex-column', 'flex-row', 'flex-wrap',
            'justify-content-start', 'justify-content-center', 'justify-content-end',
            'justify-content-between', 'justify-content-around',
            'align-items-start', 'align-items-center', 'align-items-end', 'align-items-stretch',
            'w-100', 'h-100'
        ],
        typography: [
            'display-5', 'display-6', 'fs-1', 'fs-2', 'fs-3', 'fs-4', 'fs-5', 'fs-6',
            'fw-bold', 'fw-semibold', 'fw-normal', 'fw-light', 'fst-italic',
            'lead', 'small', 'text-start', 'text-center', 'text-end',
            'text-uppercase', 'text-lowercase', 'text-decoration-none', 'lh-1', 'lh-sm', 'lh-lg'
        ]
    };

    const CONTEXT_PRESETS = {
        section: [
            'container', 'container-fluid', 'py-4', 'py-5', 'my-4',
            'bg-light', 'bg-dark', 'bg-body-tertiary', 'rounded-4',
            'border', 'shadow-sm', 'text-white', 'text-center'
        ],
        row: [
            'g-0', 'g-2', 'g-3', 'g-4', 'g-5', 'gx-4', 'gy-4',
            'row-cols-1', 'row-cols-md-2', 'row-cols-md-3', 'row-cols-md-4',
            'justify-content-center', 'justify-content-between',
            'align-items-center', 'align-items-stretch', 'my-3', 'py-3'
        ],
        col: [
            'col-sm-6', 'col-md-4', 'col-md-6', 'col-lg-4', 'col-lg-6', 'col-xl-3',
            'offset-md-1', 'offset-md-2', 'offset-md-3',
            'order-first', 'order-last', 'order-md-1', 'order-md-2',
            'align-self-center', 'p-3', 'p-4', 'bg-light', 'border', 'rounded-3',
            'shadow-sm', 'd-flex', 'flex-column'
        ],
        a: [
            'btn', 'btn-primary', 'btn-secondary', 'btn-success', 'btn-danger',
            'btn-dark', 'btn-light', 'btn-outline-primary', 'btn-outline-secondary',
            'btn-outline-light', 'btn-sm', 'btn-lg', 'rounded-pill',
            'w-100', 'stretched-link', 'text-decoration-none', 'fw-semibold'
        ],
        img: [
            'img-fluid', 'img-thumbnail', 'rounded', 'rounded-3', 'rounded-4',
            'rounded-circle', 'shadow-sm', 'shadow', 'w-100', 'd-block', 'mx-auto'
        ],
        heading: [
            'display-5', 'display-6', 'h1', 'h2', 'h3', 'h4',
            'fw-bold', 'fw-semibold', 'text-primary', 'text-center', 'text-uppercase',
            'mb-2', 'mb-3', 'mb-4'
        ],
        text: [
            'lead', 'small', 'text-muted', 'text-start', 'text-center', 'text-end',
            'fw-semibold', 'mb-0', 'mb-2', 'mb-3', 'p-3', 'bg-light', 'rounded-3'
        ],
        card: [
            'card', 'card-body', 'border', 'border-0', 'shadow-sm', 'shadow',
            'rounded-3', 'rounded-4', 'h-100', 'bg-light', 'bg-dark', 'text-white', 'p-3', 'p-4'
        ],
        alert: [
            'alert', 'alert-primary', 'alert-secondary', 'alert-success',
            'alert-danger', 'alert-warning', 'alert-info', 'alert-light', 'alert-dark',
            'border-0', 'rounded-3', 'shadow-sm'
        ],
        table: [
            'table', 'table-striped', 'table-hover', 'table-bordered',
            'table-borderless', 'table-sm', 'table-dark', 'align-middle', 'mb-0'
        ],
        list: [
            'list-group', 'list-group-flush', 'list-group-numbered',
            'list-unstyled', 'list-inline', 'ps-3', 'mb-0'
        ],
        generic: [
            'badge', 'text-bg-primary', 'text-bg-secondary', 'text-bg-success',
            'text-bg-danger', 'text-bg-dark', 'rounded-pill', 'p-3', 'mb-3', 'border', 'shadow-sm'
        ]
    };

    const EXTRA_AUTOCOMPLETE = [
        'p-1', 'px-0', 'px-1', 'px-2', 'px-5', 'py-0', 'py-1', 'py-2',
        'pt-0', 'pt-1', 'pt-2', 'pt-3', 'pt-4', 'pt-5',
        'pb-0', 'pb-1', 'pb-2', 'pb-3', 'pb-4', 'pb-5',
        'm-1', 'm-2', 'm-3', 'm-4', 'm-5',
        'mx-0', 'mx-2', 'mx-3', 'my-0', 'my-2', 'my-4', 'my-5',
        'mt-0', 'mt-1', 'mt-2', 'mt-5', 'mb-1', 'mb-5',
        'ms-auto', 'me-auto', 'gap-0', 'gap-1', 'gap-5',
        'g-1', 'gx-0', 'gx-2', 'gx-3', 'gx-5', 'gy-0', 'gy-2', 'gy-3', 'gy-5',
        'col-auto', 'col-sm-3', 'col-sm-4', 'col-sm-12',
        'col-lg-3', 'col-lg-8', 'col-lg-12', 'col-xl-4', 'col-xl-6',
        'offset-md-0', 'offset-md-4', 'offset-md-6',
        'order-0', 'order-1', 'order-2', 'order-3', 'order-4', 'order-5',
        'row-cols-auto', 'row-cols-2', 'row-cols-3', 'row-cols-4',
        'justify-content-evenly', 'align-self-start', 'align-self-end',
        'flex-grow-1', 'flex-shrink-0',
        'btn-warning', 'btn-info', 'btn-outline-success', 'btn-outline-danger', 'btn-outline-dark',
        'text-bg-warning', 'text-bg-info', 'text-bg-success', 'text-bg-danger',
        'badge', 'card-title', 'card-text', 'card-header', 'card-footer',
        'alert-heading', 'accordion', 'list-group-item',
        'w-25', 'w-50', 'w-75', 'w-auto', 'h-auto',
        'rounded-1', 'rounded-2', 'rounded-5', 'text-nowrap', 'text-break'
    ];

    function buildAutocompleteList() {
        const set = Object.create(null);
        Object.keys(TAB_PRESETS).forEach(function (k) {
            TAB_PRESETS[k].forEach(function (c) {
                set[c] = true;
            });
        });
        Object.keys(CONTEXT_PRESETS).forEach(function (k) {
            CONTEXT_PRESETS[k].forEach(function (c) {
                set[c] = true;
            });
        });
        EXTRA_AUTOCOMPLETE.forEach(function (c) {
            set[c] = true;
        });
        return Object.keys(set).sort();
    }

    const AUTOCOMPLETE_CLASSES = buildAutocompleteList();

    let uidCounter = 0;

    function nextUid(prefix) {
        uidCounter += 1;
        return prefix + '-' + Date.now().toString(36) + '-' + uidCounter;
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    const COMPONENTS = [
        {
            id: 'card',
            icon: 'fa-regular fa-id-card',
            key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_CARD',
            fallback: 'Card',
            buildHtml: function (t) {
                const title = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_CARD_TITLE', 'Card title'));
                const body = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_CARD_TEXT', 'Descriptive card content ready to edit.'));
                const btn = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BTN_TEXT', 'Learn more'));
                return '<div class="card shadow-sm rounded-3 mb-3"><div class="card-body p-4"><h4 class="card-title h5 fw-bold mb-2">' +
                    title + '</h4><p class="card-text text-muted mb-3">' +
                    body + '</p><a class="btn btn-primary btn-sm" href="#">' + btn + '</a></div></div>';
            }
        },
        {
            id: 'button',
            icon: 'fa-solid fa-square-arrow-up-right',
            key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BUTTON',
            fallback: 'Button',
            buildHtml: function (t) {
                const btn = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BTN_TEXT', 'Learn more'));
                return '<a class="btn btn-primary rounded-3" href="#">' + btn + '</a>';
            }
        },
        {
            id: 'alert',
            icon: 'fa-solid fa-circle-info',
            key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ALERT',
            fallback: 'Alert',
            buildHtml: function (t) {
                const msg = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ALERT_TEXT', 'Informational notice highlighted with Bootstrap 5.3.'));
                return '<div class="alert alert-info rounded-3 mb-3" role="alert"><p class="mb-0">' + msg + '</p></div>';
            }
        },
        {
            id: 'badge',
            icon: 'fa-solid fa-tag',
            key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BADGE',
            fallback: 'Badge',
            buildHtml: function (t) {
                const label = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BADGE_TEXT', 'New'));
                return '<span class="badge text-bg-primary rounded-pill">' + label + '</span>&nbsp;';
            }
        },
        {
            id: 'accordion',
            icon: 'fa-solid fa-bars-staggered',
            key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ACCORDION',
            fallback: 'Accordion',
            buildHtml: function (t) {
                const accId = nextUid('mbAcc');
                const col1 = accId + '-1';
                const col2 = accId + '-2';
                const q1 = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ACC_Q1', 'Accordion item #1'));
                const a1 = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ACC_A1', 'First collapsible item body content.'));
                const q2 = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ACC_Q2', 'Accordion item #2'));
                const a2 = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ACC_A2', 'Second collapsible item body content.'));
                return '<div class="accordion mb-3" id="' + accId + '">' +
                    '<div class="accordion-item"><h3 class="accordion-header">' +
                    '<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#' + col1 + '" aria-expanded="true">' + q1 + '</button></h3>' +
                    '<div id="' + col1 + '" class="accordion-collapse collapse show" data-bs-parent="#' + accId + '"><div class="accordion-body"><p class="mb-0">' + a1 + '</p></div></div></div>' +
                    '<div class="accordion-item"><h3 class="accordion-header">' +
                    '<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#' + col2 + '" aria-expanded="false">' + q2 + '</button></h3>' +
                    '<div id="' + col2 + '" class="accordion-collapse collapse" data-bs-parent="#' + accId + '"><div class="accordion-body"><p class="mb-0">' + a2 + '</p></div></div></div>' +
                    '</div>';
            }
        },
        {
            id: 'listgroup',
            icon: 'fa-solid fa-list',
            key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_LISTGROUP',
            fallback: 'List Group',
            buildHtml: function (t) {
                const i1 = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_LIST_1', 'First list item'));
                const i2 = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_LIST_2', 'Second list item'));
                const i3 = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_LIST_3', 'Third list item'));
                return '<ul class="list-group mb-3"><li class="list-group-item">' + i1 + '</li><li class="list-group-item">' + i2 + '</li><li class="list-group-item">' + i3 + '</li></ul>';
            }
        },
        {
            id: 'carousel',
            icon: 'fa-solid fa-images',
            key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_CAROUSEL',
            fallback: 'Carousel',
            buildHtml: function (t) {
                const carId = nextUid('mbCar');
                const s1 = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_SLIDE_1', 'First slide'));
                const d1 = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_SLIDE_1_DESC', 'Main carousel highlight ready to edit.'));
                const s2 = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_SLIDE_2', 'Second slide'));
                const d2 = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_SLIDE_2_DESC', 'Second rotating banner with smooth transition.'));
                return '<div id="' + carId + '" class="carousel slide mb-3" data-bs-ride="carousel">' +
                    '<div class="carousel-indicators">' +
                    '<button type="button" data-bs-target="#' + carId + '" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>' +
                    '<button type="button" data-bs-target="#' + carId + '" data-bs-slide-to="1" aria-label="Slide 2"></button>' +
                    '</div><div class="carousel-inner rounded-3">' +
                    '<div class="carousel-item active p-5 text-center bg-body-tertiary"><h3>' + s1 + '</h3><p class="mb-0">' + d1 + '</p></div>' +
                    '<div class="carousel-item p-5 text-center bg-body-tertiary"><h3>' + s2 + '</h3><p class="mb-0">' + d2 + '</p></div>' +
                    '</div>' +
                    '<button class="carousel-control-prev" type="button" data-bs-target="#' + carId + '" data-bs-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Previous</span></button>' +
                    '<button class="carousel-control-next" type="button" data-bs-target="#' + carId + '" data-bs-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Next</span></button>' +
                    '</div>';
            }
        },
        {
            id: 'tabs',
            icon: 'fa-solid fa-folder-tree',
            key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TABS',
            fallback: 'Tabs / Pills',
            buildHtml: function (t) {
                const tabId = nextUid('mbTab');
                const t1 = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TAB_1', 'Tab 1'));
                const b1 = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TAB_1_BODY', 'First tab panel content.'));
                const t2 = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TAB_2', 'Tab 2'));
                const b2 = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TAB_2_BODY', 'Second tab panel content.'));
                return '<ul class="nav nav-tabs mb-0" role="tablist">' +
                    '<li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#' + tabId + '-1" type="button" role="tab" aria-selected="true">' + t1 + '</button></li>' +
                    '<li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#' + tabId + '-2" type="button" role="tab" aria-selected="false">' + t2 + '</button></li>' +
                    '</ul><div class="tab-content border border-top-0 p-3 mb-3">' +
                    '<div id="' + tabId + '-1" class="tab-pane fade show active" role="tabpanel"><p class="mb-0">' + b1 + '</p></div>' +
                    '<div id="' + tabId + '-2" class="tab-pane fade" role="tabpanel"><p class="mb-0">' + b2 + '</p></div>' +
                    '</div>';
            }
        },
        {
            id: 'table',
            icon: 'fa-solid fa-table',
            key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TABLE',
            fallback: 'Table',
            buildHtml: function (t) {
                const col = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TABLE_COL', 'Column'));
                return '<div class="table-responsive mb-3"><table class="table table-striped table-hover align-middle">' +
                    '<thead><tr><th>#</th><th>' + col + ' 1</th><th>' + col + ' 2</th></tr></thead>' +
                    '<tbody><tr><td>1</td><td>' + col + ' A</td><td>' + col + ' B</td></tr>' +
                    '<tr><td>2</td><td>' + col + ' C</td><td>' + col + ' D</td></tr></tbody></table></div>';
            }
        },
        {
            id: 'progress',
            icon: 'fa-solid fa-bars-progress',
            key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_PROGRESS',
            fallback: 'Progress Bar',
            buildHtml: function () {
                return '<div class="progress mb-3" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100">' +
                    '<div class="progress-bar" style="width: 60%;">60%</div></div>';
            }
        },
        {
            id: 'ratio',
            icon: 'fa-solid fa-expand',
            key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_RATIO',
            fallback: '16:9 Ratio',
            buildHtml: function (t) {
                const title = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_RATIO', 'Ratio Container'));
                const bodyText = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_CUSTOM_TEXT', 'Edit any text, card, or HTML right here.'));
                return '<div class="ratio ratio-16x9 rounded-3 border bg-body-tertiary overflow-hidden mb-3">' +
                    '<div class="d-flex flex-column align-items-center justify-content-center p-4 text-center">' +
                    '<h4 class="mb-2">' + title + '</h4><p class="mb-0 text-body-secondary">' + bodyText + '</p>' +
                    '</div></div>';
            }
        },
        {
            id: 'dropdown',
            icon: 'fa-solid fa-caret-down',
            key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_DROPDOWN',
            fallback: 'Dropdown',
            buildHtml: function (t) {
                const btn = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BTN_TEXT', 'Menu'));
                const i1 = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_LIST_1', 'First action'));
                const i2 = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_LIST_2', 'Second action'));
                return '<div class="dropdown mb-3"><button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">' +
                    btn + '</button><ul class="dropdown-menu"><li><a class="dropdown-item" href="#">' + i1 + '</a></li>' +
                    '<li><a class="dropdown-item" href="#">' + i2 + '</a></li></ul></div>';
            }
        },
        {
            id: 'modal',
            icon: 'fa-solid fa-window-maximize',
            key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_MODAL',
            fallback: 'Modal',
            buildHtml: function (t) {
                const id = nextUid('mbModal');
                const btn = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BTN_TEXT', 'Open modal'));
                const title = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_MODAL_TITLE', 'Modal title'));
                const body = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_MODAL_TEXT', 'Bootstrap 5.3 modal dialog content.'));
                return '<p class="mb-2"><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#' + id + '">' + btn + '</button></p>' +
                    '<div class="modal fade" id="' + id + '" tabindex="-1" aria-hidden="true"><div class="modal-dialog"><div class="modal-content">' +
                    '<div class="modal-header"><h5 class="modal-title">' + title + '</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>' +
                    '<div class="modal-body"><p class="mb-0">' + body + '</p></div></div></div></div>';
            }
        },
        {
            id: 'offcanvas',
            icon: 'fa-solid fa-right-from-bracket',
            key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_OFFCANVAS',
            fallback: 'Offcanvas',
            buildHtml: function (t) {
                const id = nextUid('mbOff');
                const btn = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BTN_TEXT', 'Open panel'));
                const title = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_OFFCANVAS_TITLE', 'Offcanvas title'));
                const body = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_MODAL_TEXT', 'Side panel content.'));
                return '<p class="mb-2"><button type="button" class="btn btn-primary" data-bs-toggle="offcanvas" data-bs-target="#' + id + '">' + btn + '</button></p>' +
                    '<div class="offcanvas offcanvas-end" tabindex="-1" id="' + id + '"><div class="offcanvas-header">' +
                    '<h5 class="offcanvas-title">' + title + '</h5><button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button></div>' +
                    '<div class="offcanvas-body"><p class="mb-0">' + body + '</p></div></div>';
            }
        },
        {
            id: 'section',
            icon: 'fa-regular fa-object-group',
            key: 'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_SECTION',
            fallback: 'Section Container',
            buildHtml: function (t) {
                const ph = escapeHtml(t('PLG_SYSTEM_MINIMALISTABLOCKS_VE_COL_PLACEHOLDER', 'Column content'));
                return '<section class="py-4 my-3 bg-body-tertiary rounded-4"><div class="container"><div class="row g-3"><div class="col-12 col-md-6"><p>' + ph + '</p></div><div class="col-12 col-md-6"><p>' + ph + '</p></div></div></div></section><p><br></p>';
            }
        }
    ];

    function buildPreviewCss() {
        const spaceScale = { 0: '0', 1: '0.25rem', 2: '0.5rem', 3: '1rem', 4: '1.5rem', 5: '3rem' };
        const rules = [
            'section, .container, .container-fluid { box-sizing: border-box; }',
            '.container, .container-fluid { width: 100%; margin-left: auto; margin-right: auto; padding-left: 0.75rem; padding-right: 0.75rem; }',
            'section.py-4, section.py-5, .container, .container-fluid { outline: 1px dotted rgba(16, 185, 129, 0.25); outline-offset: -2px; }',
            '.row { display: flex; flex-wrap: wrap; margin: 0; padding: 0; min-height: 1.5rem; outline: 1px solid rgba(128, 128, 128, 0.14); outline-offset: -1px; }',
            '.row + .row { margin-top: 2px; }',
            '.row > * { box-sizing: border-box; flex-shrink: 0; width: 100%; max-width: 100%; }',
            '.row > .col, .row > [class*="col-"] { outline: 1px dashed rgba(128, 128, 128, 0.18); outline-offset: -1px; min-height: 1.75rem; padding: 4px 8px; }',
            '.row > .col > p:first-child, .row > [class*="col-"] > p:first-child { margin-top: 0; }',
            '.row > .col > p:last-child, .row > [class*="col-"] > p:last-child { margin-bottom: 0; }',
            '.col { flex: 1 0 0%; }',
            '.col-auto { flex: 0 0 auto; width: auto; }'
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
        for (let o = 0; o <= 6; o += 1) {
            const pct = ((o / 12) * 100).toFixed(6) + '%';
            rules.push('.offset-md-' + o + ' { margin-left: ' + pct + '; }');
        }
        [1, 2, 3, 4].forEach(function (n) {
            const pct = (100 / n).toFixed(6) + '%';
            rules.push('.row-cols-' + n + ' > *, .row-cols-md-' + n + ' > * { flex: 0 0 auto; width: ' + pct + '; }');
        });
        rules.push('.order-first { order: -1; } .order-last { order: 6; }');
        for (let ord = 0; ord <= 5; ord += 1) {
            rules.push('.order-' + ord + ', .order-md-' + ord + ' { order: ' + ord + '; }');
        }

        Object.keys(spaceScale).forEach(function (k) {
            const v = spaceScale[k];
            rules.push('.p-' + k + ' { padding: ' + v + ' !important; }');
            rules.push('.px-' + k + ' { padding-left: ' + v + ' !important; padding-right: ' + v + ' !important; }');
            rules.push('.py-' + k + ' { padding-top: ' + v + ' !important; padding-bottom: ' + v + ' !important; }');
            rules.push('.pt-' + k + ' { padding-top: ' + v + ' !important; } .pb-' + k + ' { padding-bottom: ' + v + ' !important; }');
            rules.push('.ps-' + k + ' { padding-left: ' + v + ' !important; } .pe-' + k + ' { padding-right: ' + v + ' !important; }');
            rules.push('.m-' + k + ' { margin: ' + v + ' !important; }');
            rules.push('.mx-' + k + ' { margin-left: ' + v + ' !important; margin-right: ' + v + ' !important; }');
            rules.push('.my-' + k + ' { margin-top: ' + v + ' !important; margin-bottom: ' + v + ' !important; }');
            rules.push('.mt-' + k + ' { margin-top: ' + v + ' !important; } .mb-' + k + ' { margin-bottom: ' + v + ' !important; }');
            rules.push('.gap-' + k + ' { gap: ' + v + ' !important; }');
            rules.push('.g-' + k + ' { --mb-gap: ' + v + '; row-gap: ' + v + '; }');
            rules.push('.gx-' + k + ' { column-gap: 0; } .gy-' + k + ' { row-gap: ' + v + '; }');
        });

        rules.push(
            '.mx-auto { margin-left: auto !important; margin-right: auto !important; }',
            '.ms-auto { margin-left: auto !important; } .me-auto { margin-right: auto !important; }',
            '.d-flex, .d-md-flex { display: flex !important; }',
            '.d-inline-flex { display: inline-flex !important; }',
            '.d-grid { display: grid !important; }',
            '.d-block, .d-md-block { display: block !important; }',
            '.d-none { opacity: 0.35; outline: 1px dashed #ef4444; }',
            '.flex-column { flex-direction: column !important; }',
            '.flex-row { flex-direction: row !important; }',
            '.flex-wrap { flex-wrap: wrap !important; }',
            '.justify-content-start { justify-content: flex-start !important; }',
            '.justify-content-center { justify-content: center !important; }',
            '.justify-content-end { justify-content: flex-end !important; }',
            '.justify-content-between { justify-content: space-between !important; }',
            '.justify-content-around { justify-content: space-around !important; }',
            '.justify-content-evenly { justify-content: space-evenly !important; }',
            '.align-items-start { align-items: flex-start !important; }',
            '.align-items-center { align-items: center !important; }',
            '.align-items-end { align-items: flex-end !important; }',
            '.align-items-stretch { align-items: stretch !important; }',
            '.align-self-start { align-self: flex-start !important; }',
            '.align-self-center { align-self: center !important; }',
            '.align-self-end { align-self: flex-end !important; }',
            '.w-25 { width: 25% !important; } .w-50 { width: 50% !important; } .w-75 { width: 75% !important; } .w-100 { width: 100% !important; } .h-100 { height: 100% !important; }',
            '.bg-primary { background-color: #0d6efd !important; color: #fff; }',
            '.bg-secondary { background-color: #6c757d !important; color: #fff; }',
            '.bg-success { background-color: #198754 !important; color: #fff; }',
            '.bg-danger { background-color: #dc3545 !important; color: #fff; }',
            '.bg-warning { background-color: #ffc107 !important; color: #000; }',
            '.bg-info { background-color: #0dcaf0 !important; color: #000; }',
            '.bg-light { background-color: #f8f9fa !important; color: #212529 !important; }',
            '.bg-dark { background-color: #212529 !important; color: #f8f9fa !important; }',
            '.bg-body-tertiary { background-color: rgba(128, 128, 128, 0.12) !important; }',
            '.bg-primary-subtle { background-color: rgba(13, 110, 253, 0.14) !important; }',
            '.bg-success-subtle { background-color: rgba(25, 135, 84, 0.14) !important; }',
            '.bg-danger-subtle { background-color: rgba(220, 53, 69, 0.14) !important; }',
            '.bg-warning-subtle { background-color: rgba(255, 193, 7, 0.18) !important; }',
            '.bg-info-subtle { background-color: rgba(13, 202, 240, 0.16) !important; }',
            '.text-bg-primary { color: #fff !important; background-color: #0d6efd !important; }',
            '.text-bg-secondary { color: #fff !important; background-color: #6c757d !important; }',
            '.text-bg-success { color: #fff !important; background-color: #198754 !important; }',
            '.text-bg-danger { color: #fff !important; background-color: #dc3545 !important; }',
            '.text-bg-warning { color: #000 !important; background-color: #ffc107 !important; }',
            '.text-bg-info { color: #000 !important; background-color: #0dcaf0 !important; }',
            '.text-bg-dark { color: #fff !important; background-color: #212529 !important; }',
            '.text-bg-light { color: #000 !important; background-color: #f8f9fa !important; }',
            '.text-white { color: #ffffff !important; }',
            '.text-dark { color: #212529 !important; }',
            '.text-primary { color: #0d6efd !important; }',
            '.text-secondary { color: #6c757d !important; }',
            '.text-muted { opacity: 0.72 !important; }',
            '.text-success { color: #198754 !important; }',
            '.text-danger { color: #dc3545 !important; }',
            '.border { border: 1px solid rgba(128, 128, 128, 0.4) !important; }',
            '.border-0 { border: 0 !important; }',
            '.border-top { border-top: 1px solid rgba(128, 128, 128, 0.4) !important; }',
            '.border-bottom { border-bottom: 1px solid rgba(128, 128, 128, 0.4) !important; }',
            '.border-primary { border-color: #0d6efd !important; }',
            '.border-secondary { border-color: #6c757d !important; }',
            '.border-light { border-color: #f8f9fa !important; }',
            '.rounded { border-radius: 0.375rem !important; }',
            '.rounded-3 { border-radius: 0.5rem !important; }',
            '.rounded-4 { border-radius: 0.75rem !important; }',
            '.rounded-pill { border-radius: 50rem !important; }',
            '.rounded-circle { border-radius: 50% !important; }',
            '.rounded-0 { border-radius: 0 !important; }',
            '.shadow-none { box-shadow: none !important; }',
            '.shadow-sm { box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.16) !important; }',
            '.shadow { box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.22) !important; }',
            '.shadow-lg { box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.3) !important; }',
            '.display-5 { font-size: 2.5rem; font-weight: 300; line-height: 1.2; }',
            '.display-6 { font-size: 2rem; font-weight: 300; line-height: 1.2; }',
            '.fs-1 { font-size: 2.25rem !important; } .fs-2 { font-size: 1.85rem !important; } .fs-3 { font-size: 1.5rem !important; }',
            '.fs-4 { font-size: 1.25rem !important; } .fs-5 { font-size: 1.1rem !important; } .fs-6 { font-size: 1rem !important; }',
            '.fw-bold { font-weight: 700 !important; } .fw-semibold { font-weight: 600 !important; } .fw-normal { font-weight: 400 !important; } .fw-light { font-weight: 300 !important; }',
            '.fst-italic { font-style: italic !important; }',
            '.lead { font-size: 1.15rem; font-weight: 300; }',
            '.small { font-size: 0.875em; }',
            '.text-start { text-align: left !important; } .text-center { text-align: center !important; } .text-end { text-align: right !important; }',
            '.text-uppercase { text-transform: uppercase !important; } .text-lowercase { text-transform: lowercase !important; }',
            '.text-decoration-none { text-decoration: none !important; }',
            '.lh-1 { line-height: 1 !important; } .lh-sm { line-height: 1.25 !important; } .lh-lg { line-height: 2 !important; }',
            '.btn { display: inline-block; font-weight: 500; text-align: center; text-decoration: none; vertical-align: middle; padding: 0.375rem 0.75rem; font-size: 0.95rem; border-radius: 0.375rem; border: 1px solid transparent; }',
            '.btn-sm { padding: 0.25rem 0.5rem; font-size: 0.85rem; } .btn-lg { padding: 0.5rem 1rem; font-size: 1.15rem; }',
            '.btn-primary { color: #fff; background-color: #0d6efd; border-color: #0d6efd; }',
            '.btn-secondary { color: #fff; background-color: #6c757d; border-color: #6c757d; }',
            '.btn-success { color: #fff; background-color: #198754; border-color: #198754; }',
            '.btn-danger { color: #fff; background-color: #dc3545; border-color: #dc3545; }',
            '.btn-dark { color: #fff; background-color: #212529; border-color: #212529; }',
            '.btn-light { color: #000; background-color: #f8f9fa; border-color: #dee2e6; }',
            '.btn-outline-primary { color: #0d6efd; border-color: #0d6efd; background: transparent; }',
            '.btn-outline-secondary { color: #6c757d; border-color: #6c757d; background: transparent; }',
            '.btn-outline-light { color: #f8f9fa; border-color: #f8f9fa; background: transparent; }',
            '.card { border: 1px solid rgba(128, 128, 128, 0.28); border-radius: 0.375rem; overflow: hidden; }',
            '.card-body { padding: 1rem; }',
            '.alert { padding: 0.85rem 1rem; border: 1px solid transparent; border-radius: 0.375rem; }',
            '.alert-primary { color: #084298; background-color: #cfe2ff; border-color: #b6d4fe; }',
            '.alert-secondary { color: #41464b; background-color: #e2e3e5; border-color: #d3d6d8; }',
            '.alert-success { color: #0f5132; background-color: #d1e7dd; border-color: #badbcc; }',
            '.alert-danger { color: #842029; background-color: #f8d7da; border-color: #f5c2c7; }',
            '.alert-warning { color: #664d03; background-color: #fff3cd; border-color: #ffecb5; }',
            '.alert-info { color: #055160; background-color: #cff4fc; border-color: #b6effb; }',
            '.alert-light { color: #636464; background-color: #fefefe; border-color: #fdfdfe; }',
            '.alert-dark { color: #141619; background-color: #d3d3d4; border-color: #bcbebf; }',
            '.badge { display: inline-block; padding: 0.28em 0.6em; font-size: 0.78em; font-weight: 700; line-height: 1; border-radius: 0.375rem; }',
            '.img-fluid { max-width: 100%; height: auto; }',
            '.img-thumbnail { padding: 0.25rem; border: 1px solid rgba(128, 128, 128, 0.35); border-radius: 0.375rem; max-width: 100%; height: auto; }',
            '.table { width: 100%; border-collapse: collapse; margin-bottom: 1rem; }',
            '.table th, .table td { padding: 0.5rem; border-bottom: 1px solid rgba(128, 128, 128, 0.25); }',
            '.table-bordered th, .table-bordered td { border: 1px solid rgba(128, 128, 128, 0.25); }',
            '.table-striped tbody tr:nth-of-type(odd) { background-color: rgba(128, 128, 128, 0.08); }',
            '.list-group { display: flex; flex-direction: column; padding-left: 0; margin-bottom: 0; border-radius: 0.375rem; }',
            '.list-group-horizontal-md { flex-direction: row; }',
            '.list-group-item { padding: 0.5rem 0.85rem; border: 1px solid rgba(128, 128, 128, 0.25); list-style: none; }',
            '.list-group-flush > .list-group-item { border-width: 0 0 1px; border-radius: 0; }',
            '.list-group-item.active { background-color: #0d6efd; border-color: #0d6efd; color: #fff; }',
            '.list-group-item.disabled { opacity: 0.55; }',
            '.list-group-item-primary { background-color: #cfe2ff; color: #084298; }',
            '.list-group-item-secondary { background-color: #e2e3e5; color: #41464b; }',
            '.list-group-item-success { background-color: #d1e7dd; color: #0f5132; }',
            '.list-group-item-danger { background-color: #f8d7da; color: #842029; }',
            '.list-group-item-warning { background-color: #fff3cd; color: #664d03; }',
            '.list-group-item-info { background-color: #cff4fc; color: #055160; }',
            '.list-group-item-dark { background-color: #d3d3d4; color: #141619; }',
            '.accordion { border: 1px solid rgba(128, 128, 128, 0.28); border-radius: 0.375rem; }',
            '.accordion-item { border-bottom: 1px solid rgba(128, 128, 128, 0.2); padding: 0.5rem 0.85rem; }',
            '.accordion-button { font-weight: 600; background: transparent; border: 0; color: inherit; width: 100%; text-align: left; padding: 0.25rem 0; }',
            '.accordion-collapse:not(.show) { display: none; }',
            '.accordion-collapse.show { display: block; padding-top: 0.35rem; }',
            '.carousel { position: relative; border: 1px solid rgba(128, 128, 128, 0.25); border-radius: 0.375rem; overflow: hidden; }',
            '.carousel-inner { position: relative; width: 100%; overflow: hidden; }',
            '.carousel-item { display: none; position: relative; width: 100%; }',
            '.carousel-item.active { display: block; }',
            '.carousel-caption { background: rgba(0, 0, 0, 0.45); color: #fff; padding: 0.5rem 0.75rem; border-radius: 0.25rem; margin-top: 0.5rem; }',
            '.carousel-indicators { display: flex; justify-content: center; gap: 6px; padding: 0.4rem 0; }',
            '.carousel-indicators button { width: 18px; height: 4px; border: 0; background: rgba(128, 128, 128, 0.45); border-radius: 2px; }',
            '.carousel-indicators button.active { background: #0d6efd; }',
            '.carousel-control-prev, .carousel-control-next { display: none; }',
            '.nav { display: flex; flex-wrap: wrap; list-style: none; padding-left: 0; margin-bottom: 0; gap: 0.25rem; }',
            '.nav-tabs { border-bottom: 1px solid rgba(128, 128, 128, 0.3); }',
            '.nav-fill > .nav-item { flex: 1 1 auto; text-align: center; }',
            '.nav-justified > .nav-item { flex-basis: 0; flex-grow: 1; text-align: center; }',
            '.nav-link { display: block; padding: 0.45rem 0.85rem; border: 1px solid transparent; border-radius: 0.35rem; background: transparent; color: inherit; text-decoration: none; }',
            '.nav-tabs .nav-link.active { border-color: rgba(128, 128, 128, 0.35) rgba(128, 128, 128, 0.35) transparent; font-weight: 600; }',
            '.nav-pills .nav-link.active { background-color: #0d6efd; color: #fff; }',
            '.nav-underline .nav-link.active { border-bottom: 2px solid #0d6efd; font-weight: 600; border-radius: 0; }',
            '.tab-content > .tab-pane { display: none; }',
            '.tab-content > .tab-pane.active { display: block; }',
            '.btn-group, .btn-group-vertical { display: inline-flex; gap: 2px; }',
            '.btn-group-vertical { flex-direction: column; }',
            '.progress { display: flex; height: 1.15rem; overflow: hidden; font-size: 0.75rem; background-color: rgba(128, 128, 128, 0.22); border-radius: 0.375rem; }',
            '.progress-stacked { display: flex; overflow: hidden; height: 1.15rem; background-color: rgba(128, 128, 128, 0.22); border-radius: 0.375rem; }',
            '.progress-bar { display: flex; align-items: center; justify-content: center; background-color: #0d6efd; color: #fff; font-weight: 600; transition: width 0.2s ease; }',
            '.progress-bar-striped { background-image: linear-gradient(45deg, rgba(255,255,255,0.18) 25%, transparent 25%, transparent 50%, rgba(255,255,255,0.18) 50%, rgba(255,255,255,0.18) 75%, transparent 75%, transparent); background-size: 1rem 1rem; }',
            '.modal, .offcanvas { position: static !important; display: block !important; visibility: visible !important; opacity: 1 !important; border: 1px dashed rgba(99, 102, 241, 0.45); border-radius: 0.375rem; padding: 0.5rem; margin: 0.35rem 0; background: rgba(99, 102, 241, 0.04); }',
            '.modal-dialog { max-width: 100%; margin: 0; }',
            '.modal-content { border: 1px solid rgba(128, 128, 128, 0.25); border-radius: 0.375rem; padding: 0.65rem; }',
            '.ratio { position: relative; width: 100%; border: 1px dashed rgba(128, 128, 128, 0.35); min-height: 120px; overflow: hidden; }',
            '.ratio::before { display: block; padding-top: var(--bs-aspect-ratio, 56.25%); content: ""; }',
            '.ratio-1x1 { --bs-aspect-ratio: 100%; } .ratio-4x3 { --bs-aspect-ratio: 75%; } .ratio-16x9 { --bs-aspect-ratio: 56.25%; } .ratio-21x9 { --bs-aspect-ratio: 42.85714%; }',
            '.ratio > *, .ratio .mce-preview-object, .ratio .mce-preview-object > iframe, .ratio iframe, .ratio video, .ratio img { position: absolute !important; top: 0 !important; left: 0 !important; width: 100% !important; height: 100% !important; border: 0; margin: 0 !important; box-sizing: border-box; }',
            '.ratio .mb-ve-yt-poster { position: absolute; inset: 0; z-index: 5; background-size: cover; background-position: center; background-color: #0f172a; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.5rem; pointer-events: none; }',
            '.ratio .mb-ve-yt-play { width: 64px; height: 44px; border-radius: 12px; background: rgba(220, 38, 38, 0.94); display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.45); }',
            '.ratio .mb-ve-yt-play::after { content: ""; border-style: solid; border-width: 9px 0 9px 16px; border-color: transparent transparent transparent #ffffff; margin-left: 3px; }',
            '.ratio .mb-ve-yt-badge { font-family: system-ui, sans-serif; font-size: 12px; font-weight: 600; color: #f8fafc; background: rgba(15, 23, 42, 0.78); padding: 3px 10px; border-radius: 999px; }',
            '.dropdown-menu { display: block; position: static; padding: 0.35rem 0; margin-top: 0.25rem; border: 1px solid rgba(128, 128, 128, 0.3); border-radius: 0.375rem; list-style: none; }',
            '.dropdown-item { display: block; padding: 0.25rem 0.75rem; text-decoration: none; color: inherit; }',
            '.breadcrumb { display: flex; flex-wrap: wrap; list-style: none; padding: 0.4rem 0.75rem; gap: 0.4rem; background: rgba(128, 128, 128, 0.1); border-radius: 0.375rem; }',
            '.breadcrumb-item + .breadcrumb-item::before { content: "/"; margin-right: 0.4rem; opacity: 0.6; }',
            '.pagination { display: flex; list-style: none; padding-left: 0; gap: 0.25rem; }',
            '.page-link { display: block; padding: 0.3rem 0.65rem; border: 1px solid rgba(128, 128, 128, 0.3); border-radius: 0.25rem; text-decoration: none; color: inherit; }'
        );

        return rules.join('\n');
    }

    const MUTUAL_EXCLUSION_GROUPS = [
        /^btn-(?:outline-)?(?:primary|secondary|success|danger|warning|info|light|dark|link)$/,
        /^btn-(?:sm|lg)$/,
        /^alert-(?:primary|secondary|success|danger|warning|info|light|dark)$/,
        /^bg-(?:primary|secondary|success|danger|warning|info|light|dark|body|body-secondary|body-tertiary|white|black|transparent)(?:-subtle)?$/,
        /^text-bg-(?:primary|secondary|success|danger|warning|info|light|dark)$/,
        /^text-(?:primary|secondary|success|danger|warning|info|light|dark|white|black|muted|body|body-secondary|body-tertiary|reset)$/,
        /^text-(?:start|center|end)$/,
        /^text-(?:lowercase|uppercase|capitalize)$/,
        /^border-(?:primary|secondary|success|danger|warning|info|light|dark|white|black)$/,
        /^border(?:-0)?$/,
        /^rounded(?:-[0-5]|-pill|-circle)?$/,
        /^shadow(?:-(?:none|sm|lg))?$/,
        /^(?:fs-[1-6]|display-[1-6]|h[1-6]|lead|small)$/,
        /^fw-(?:bold|bolder|semibold|medium|normal|light|lighter)$/,
        /^lh-(?:1|sm|base|lg)$/,
        /^d-(?:none|inline|inline-block|block|grid|inline-grid|table|table-cell|table-row|flex|inline-flex)$/,
        /^d-md-(?:none|inline|inline-block|block|grid|inline-grid|flex|inline-flex)$/,
        /^flex-(?:row|row-reverse|column|column-reverse)$/,
        /^flex-(?:wrap|nowrap|wrap-reverse)$/,
        /^justify-content-(?:start|end|center|between|around|evenly)$/,
        /^align-items-(?:start|end|center|baseline|stretch)$/,
        /^align-self-(?:auto|start|end|center|baseline|stretch)$/,
        /^w-(?:25|50|75|100|auto)$/,
        /^h-(?:25|50|75|100|auto)$/,
        /^container(?:-fluid|-sm|-md|-lg|-xl|-xxl)?$/,
        /^p-(?:[0-5]|auto)$/,
        /^px-(?:[0-5]|auto)$/,
        /^py-(?:[0-5]|auto)$/,
        /^pt-(?:[0-5]|auto)$/,
        /^pb-(?:[0-5]|auto)$/,
        /^ps-(?:[0-5]|auto)$/,
        /^pe-(?:[0-5]|auto)$/,
        /^m-(?:[0-5]|auto)$/,
        /^mx-(?:[0-5]|auto)$/,
        /^my-(?:[0-5]|auto)$/,
        /^mt-(?:[0-5]|auto)$/,
        /^mb-(?:[0-5]|auto)$/,
        /^ms-(?:[0-5]|auto)$/,
        /^me-(?:[0-5]|auto)$/,
        /^gap-[0-5]$/,
        /^g-[0-5]$/,
        /^gx-[0-5]$/,
        /^gy-[0-5]$/,
        /^row-cols-(?:auto|[1-6])$/,
        /^row-cols-md-(?:auto|[1-6])$/,
        /^col-sm-(?:auto|[1-9]|1[0-2])$/,
        /^col-lg-(?:auto|[1-9]|1[0-2])$/,
        /^col-xl-(?:auto|[1-9]|1[0-2])$/,
        /^col-xxl-(?:auto|[1-9]|1[0-2])$/,
        /^offset-md-(?:[0-9]|1[0-1])$/,
        /^order-(?:first|last|[0-5])$/,
        /^order-md-(?:first|last|[0-5])$/
    ];

    function toggleClassInList(tokens, clsName) {
        const list = Array.isArray(tokens) ? tokens.filter(Boolean) : [];
        const existingIdx = list.indexOf(clsName);
        if (existingIdx !== -1) {
            return list.filter(function (token) {
                return token !== clsName;
            });
        }

        const matchingGroups = MUTUAL_EXCLUSION_GROUPS.filter(function (regex) {
            return regex.test(clsName);
        });

        let result = list.filter(function (token) {
            for (let i = 0; i < matchingGroups.length; i += 1) {
                if (matchingGroups[i].test(token)) {
                    return false;
                }
            }
            return true;
        });

        if (clsName !== 'btn' && /^btn-(?:outline-)?(?:primary|secondary|success|danger|warning|info|light|dark|link)$/.test(clsName) && result.indexOf('btn') === -1) {
            result = ['btn'].concat(result);
        }
        if (clsName !== 'alert' && /^alert-(?:primary|secondary|success|danger|warning|info|light|dark)$/.test(clsName) && result.indexOf('alert') === -1) {
            result = ['alert'].concat(result);
        }

        result.push(clsName);
        return result;
    }

    window.MinimalistaBsCatalog = {
        TABS: TABS,
        TAB_PRESETS: TAB_PRESETS,
        CONTEXT_PRESETS: CONTEXT_PRESETS,
        AUTOCOMPLETE_CLASSES: AUTOCOMPLETE_CLASSES,
        COMPONENTS: COMPONENTS,
        MUTUAL_EXCLUSION_GROUPS: MUTUAL_EXCLUSION_GROUPS,
        toggleClassInList: toggleClassInList,
        buildPreviewCss: buildPreviewCss
    };
}());
