<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Library
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Library\MinimalistaBlocks\Registry;

use Joomla\CMS\Language\Text;
use Uzielweb\Library\MinimalistaBlocks\Helper\ThumbnailHelper;

\defined('_JEXEC') or die;

/**
 * 30 pure Bootstrap 5.3 HTML presets (zero proprietary layout syntax or runtime dependency).
 */
final class BootstrapPresetRegistry
{
    /**
     * @return array<int, array{id:string,title:string,description:string,category:string,icon:string,thumbnail:string,html:string}>
     */
    public static function getPresets(): array
    {
        $title   = htmlspecialchars(Text::_('LIB_MBLOCKS_SAMPLE_TITLE'), \ENT_QUOTES, 'UTF-8');
        $text    = htmlspecialchars(Text::_('LIB_MBLOCKS_SAMPLE_TEXT'), \ENT_QUOTES, 'UTF-8');
        $action  = htmlspecialchars(Text::_('LIB_MBLOCKS_SAMPLE_ACTION'), \ENT_QUOTES, 'UTF-8');
        $colA    = htmlspecialchars(Text::_('LIB_MBLOCKS_SAMPLE_COL_1'), \ENT_QUOTES, 'UTF-8');
        $colB    = htmlspecialchars(Text::_('LIB_MBLOCKS_SAMPLE_COL_2'), \ENT_QUOTES, 'UTF-8');
        $colC    = htmlspecialchars(Text::_('LIB_MBLOCKS_SAMPLE_COL_3'), \ENT_QUOTES, 'UTF-8');
        $colD    = htmlspecialchars(Text::_('LIB_MBLOCKS_SAMPLE_COL_4'), \ENT_QUOTES, 'UTF-8');
        $uid     = 'bs-' . substr(md5((string) microtime(true)), 0, 6);

        return [
            self::item('grid-2', 'LIB_MBLOCKS_BS_GRID_2', 'LIB_MBLOCKS_BS_CAT_LAYOUT', 'fa-solid fa-table-columns',
                "<div class=\"row g-4 my-3\">\n  <div class=\"col-md-6\">\n    <h3>{$colA}</h3>\n    <p>{$text}</p>\n  </div>\n  <div class=\"col-md-6\">\n    <h3>{$colB}</h3>\n    <p>{$text}</p>\n  </div>\n</div>"),
            self::item('grid-3', 'LIB_MBLOCKS_BS_GRID_3', 'LIB_MBLOCKS_BS_CAT_LAYOUT', 'fa-solid fa-grip',
                "<div class=\"row g-4 my-3\">\n  <div class=\"col-md-4\"><h3>{$colA}</h3><p>{$text}</p></div>\n  <div class=\"col-md-4\"><h3>{$colB}</h3><p>{$text}</p></div>\n  <div class=\"col-md-4\"><h3>{$colC}</h3><p>{$text}</p></div>\n</div>"),
            self::item('grid-4', 'LIB_MBLOCKS_BS_GRID_4', 'LIB_MBLOCKS_BS_CAT_LAYOUT', 'fa-solid fa-border-all',
                "<div class=\"row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 my-3\">\n  <div class=\"col\"><h4>{$colA}</h4><p>{$text}</p></div>\n  <div class=\"col\"><h4>{$colB}</h4><p>{$text}</p></div>\n  <div class=\"col\"><h4>{$colC}</h4><p>{$text}</p></div>\n  <div class=\"col\"><h4>{$colD}</h4><p>{$text}</p></div>\n</div>"),
            self::item('grid-8-4', 'LIB_MBLOCKS_BS_GRID_8_4', 'LIB_MBLOCKS_BS_CAT_LAYOUT', 'fa-solid fa-sidebar',
                "<div class=\"row g-4 my-3\">\n  <div class=\"col-lg-8\">\n    <h2>{$title}</h2>\n    <p>{$text}</p>\n  </div>\n  <aside class=\"col-lg-4\">\n    <div class=\"p-4 bg-body-tertiary rounded-3 border\">\n      <h4>{$colB}</h4>\n      <p class=\"mb-0\">{$text}</p>\n    </div>\n  </aside>\n</div>"),
            self::item('stacks', 'LIB_MBLOCKS_BS_STACKS', 'LIB_MBLOCKS_BS_CAT_LAYOUT', 'fa-solid fa-layer-group',
                "<div class=\"vstack gap-3 my-3\">\n  <div class=\"p-3 bg-body-tertiary border rounded\">{$colA}</div>\n  <div class=\"hstack gap-3\">\n    <div class=\"p-3 bg-body-tertiary border rounded\">{$colB}</div>\n    <div class=\"vr\"></div>\n    <div class=\"p-3 bg-body-tertiary border rounded ms-auto\">{$colC}</div>\n  </div>\n</div>"),
            self::item('ratio-16x9', 'LIB_MBLOCKS_BS_RATIO', 'LIB_MBLOCKS_BS_CAT_LAYOUT', 'fa-solid fa-expand',
                "<div class=\"ratio ratio-16x9 my-3 rounded border bg-body-tertiary overflow-hidden\">\n  <div class=\"d-flex flex-column align-items-center justify-content-center p-4 text-center\">\n    <h4 class=\"mb-2\">{$title}</h4>\n    <p class=\"mb-0 text-body-secondary\">{$text}</p>\n  </div>\n</div>"),
            self::item('hero', 'LIB_MBLOCKS_BS_HERO', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-star',
                "<div class=\"p-5 mb-4 bg-body-tertiary rounded-3 border\">\n  <div class=\"container-fluid py-3\">\n    <h1 class=\"display-5 fw-bold\">{$title}</h1>\n    <p class=\"col-md-8 fs-4\">{$text}</p>\n    <a class=\"btn btn-primary btn-lg\" href=\"#\">{$action}</a>\n  </div>\n</div>"),
            self::item('accordion', 'LIB_MBLOCKS_BS_ACCORDION', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-bars-staggered',
                "<div class=\"accordion my-3\" id=\"{$uid}-acc\">\n  <div class=\"accordion-item\">\n    <h2 class=\"accordion-header\"><button class=\"accordion-button\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#{$uid}-c1\" aria-expanded=\"true\">{$colA}</button></h2>\n    <div id=\"{$uid}-c1\" class=\"accordion-collapse collapse show\" data-bs-parent=\"#{$uid}-acc\"><div class=\"accordion-body\">{$text}</div></div>\n  </div>\n  <div class=\"accordion-item\">\n    <h2 class=\"accordion-header\"><button class=\"accordion-button collapsed\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#{$uid}-c2\" aria-expanded=\"false\">{$colB}</button></h2>\n    <div id=\"{$uid}-c2\" class=\"accordion-collapse collapse\" data-bs-parent=\"#{$uid}-acc\"><div class=\"accordion-body\">{$text}</div></div>\n  </div>\n</div>"),
            self::item('alert', 'LIB_MBLOCKS_BS_ALERT', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-circle-info',
                "<div class=\"alert alert-primary alert-dismissible fade show my-3\" role=\"alert\">\n  <h4 class=\"alert-heading\">{$title}</h4>\n  <p class=\"mb-0\">{$text}</p>\n  <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>\n</div>"),
            self::item('badges', 'LIB_MBLOCKS_BS_BADGES', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-tag',
                "<div class=\"d-flex flex-wrap gap-2 my-3\">\n  <span class=\"badge text-bg-primary\">{$colA}</span>\n  <span class=\"badge text-bg-secondary\">{$colB}</span>\n  <span class=\"badge rounded-pill text-bg-success\">{$colC}</span>\n  <span class=\"badge rounded-pill text-bg-info\">{$colD}</span>\n</div>"),
            self::item('breadcrumb', 'LIB_MBLOCKS_BS_BREADCRUMB', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-angles-right',
                "<nav aria-label=\"breadcrumb\" class=\"my-3\">\n  <ol class=\"breadcrumb\">\n    <li class=\"breadcrumb-item\"><a href=\"#\">{$colA}</a></li>\n    <li class=\"breadcrumb-item\"><a href=\"#\">{$colB}</a></li>\n    <li class=\"breadcrumb-item active\" aria-current=\"page\">{$colC}</li>\n  </ol>\n</nav>"),
            self::item('button-group', 'LIB_MBLOCKS_BS_BUTTON_GROUP', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-hand-pointer',
                "<div class=\"btn-group my-3\" role=\"group\" aria-label=\"{$title}\">\n  <button type=\"button\" class=\"btn btn-primary\">{$colA}</button>\n  <button type=\"button\" class=\"btn btn-outline-primary\">{$colB}</button>\n  <button type=\"button\" class=\"btn btn-outline-primary\">{$colC}</button>\n</div>"),
            self::item('cards-grid', 'LIB_MBLOCKS_BS_CARDS_GRID', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-id-card',
                "<div class=\"row row-cols-1 row-cols-md-3 g-4 my-3\">\n  <div class=\"col\"><div class=\"card h-100\"><div class=\"card-body\"><h5 class=\"card-title\">{$colA}</h5><p class=\"card-text\">{$text}</p><a href=\"#\" class=\"btn btn-primary\">{$action}</a></div></div></div>\n  <div class=\"col\"><div class=\"card h-100\"><div class=\"card-body\"><h5 class=\"card-title\">{$colB}</h5><p class=\"card-text\">{$text}</p><a href=\"#\" class=\"btn btn-primary\">{$action}</a></div></div></div>\n  <div class=\"col\"><div class=\"card h-100\"><div class=\"card-body\"><h5 class=\"card-title\">{$colC}</h5><p class=\"card-text\">{$text}</p><a href=\"#\" class=\"btn btn-primary\">{$action}</a></div></div></div>\n</div>"),
            self::item('card-horizontal', 'LIB_MBLOCKS_BS_CARD_HORIZONTAL', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-regular fa-address-card',
                "<div class=\"card my-3\">\n  <div class=\"row g-0\">\n    <div class=\"col-md-4 bg-body-secondary d-flex align-items-center justify-content-center p-4\"><i class=\"fa-regular fa-image fa-3x text-muted\" aria-hidden=\"true\"></i></div>\n    <div class=\"col-md-8\"><div class=\"card-body\"><h5 class=\"card-title\">{$title}</h5><p class=\"card-text\">{$text}</p><a href=\"#\" class=\"btn btn-outline-primary\">{$action}</a></div></div>\n  </div>\n</div>"),
            self::item('card-overlay', 'LIB_MBLOCKS_BS_CARD_OVERLAY', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-panorama',
                "<div class=\"card text-bg-dark my-3\">\n  <div class=\"card-body p-5\">\n    <h3 class=\"card-title\">{$title}</h3>\n    <p class=\"card-text\">{$text}</p>\n    <a href=\"#\" class=\"btn btn-light\">{$action}</a>\n  </div>\n</div>"),
            self::item('carousel', 'LIB_MBLOCKS_BS_CAROUSEL', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-images',
                "<div id=\"{$uid}-car\" class=\"carousel slide my-3\" data-bs-ride=\"carousel\">\n  <div class=\"carousel-inner rounded-3\">\n    <div class=\"carousel-item active bg-body-secondary p-5 text-center\"><h3>{$colA}</h3><p>{$text}</p></div>\n    <div class=\"carousel-item bg-body-tertiary p-5 text-center\"><h3>{$colB}</h3><p>{$text}</p></div>\n  </div>\n  <button class=\"carousel-control-prev\" type=\"button\" data-bs-target=\"#{$uid}-car\" data-bs-slide=\"prev\"><span class=\"carousel-control-prev-icon\" aria-hidden=\"true\"></span><span class=\"visually-hidden\">Previous</span></button>\n  <button class=\"carousel-control-next\" type=\"button\" data-bs-target=\"#{$uid}-car\" data-bs-slide=\"next\"><span class=\"carousel-control-next-icon\" aria-hidden=\"true\"></span><span class=\"visually-hidden\">Next</span></button>\n</div>"),
            self::item('collapse', 'LIB_MBLOCKS_BS_COLLAPSE', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-compress',
                "<p class=\"my-3\"><button class=\"btn btn-primary\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#{$uid}-col\" aria-expanded=\"false\">{$action}</button></p>\n<div class=\"collapse\" id=\"{$uid}-col\"><div class=\"card card-body\">{$text}</div></div>"),
            self::item('dropdown', 'LIB_MBLOCKS_BS_DROPDOWN', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-caret-down',
                "<div class=\"dropdown my-3\">\n  <button class=\"btn btn-secondary dropdown-toggle\" type=\"button\" data-bs-toggle=\"dropdown\" aria-expanded=\"false\">{$action}</button>\n  <ul class=\"dropdown-menu\">\n    <li><a class=\"dropdown-item\" href=\"#\">{$colA}</a></li>\n    <li><a class=\"dropdown-item\" href=\"#\">{$colB}</a></li>\n    <li><hr class=\"dropdown-divider\"></li>\n    <li><a class=\"dropdown-item\" href=\"#\">{$colC}</a></li>\n  </ul>\n</div>"),
            self::item('list-group', 'LIB_MBLOCKS_BS_LISTGROUP', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-list-ul',
                "<ul class=\"list-group my-3\">\n  <li class=\"list-group-item d-flex justify-content-between align-items-center\">{$colA}<span class=\"badge text-bg-primary rounded-pill\">14</span></li>\n  <li class=\"list-group-item d-flex justify-content-between align-items-center\">{$colB}<span class=\"badge text-bg-primary rounded-pill\">8</span></li>\n  <li class=\"list-group-item d-flex justify-content-between align-items-center\">{$colC}<span class=\"badge text-bg-primary rounded-pill\">3</span></li>\n</ul>"),
            self::item('modal', 'LIB_MBLOCKS_BS_MODAL', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-window-maximize',
                "<button type=\"button\" class=\"btn btn-primary my-3\" data-bs-toggle=\"modal\" data-bs-target=\"#{$uid}-mod\">{$action}</button>\n<div class=\"modal fade\" id=\"{$uid}-mod\" tabindex=\"-1\" aria-hidden=\"true\"><div class=\"modal-dialog\"><div class=\"modal-content\"><div class=\"modal-header\"><h5 class=\"modal-title\">{$title}</h5><button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"modal\" aria-label=\"Close\"></button></div><div class=\"modal-body\">{$text}</div><div class=\"modal-footer\"><button type=\"button\" class=\"btn btn-secondary\" data-bs-dismiss=\"modal\">Close</button></div></div></div></div>"),
            self::item('navbar', 'LIB_MBLOCKS_BS_NAVBAR', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-bars',
                "<nav class=\"navbar navbar-expand-lg bg-body-tertiary rounded my-3\">\n  <div class=\"container-fluid\">\n    <a class=\"navbar-brand\" href=\"#\">{$title}</a>\n    <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#{$uid}-nav\" aria-expanded=\"false\"><span class=\"navbar-toggler-icon\"></span></button>\n    <div class=\"collapse navbar-collapse\" id=\"{$uid}-nav\"><ul class=\"navbar-nav me-auto mb-2 mb-lg-0\"><li class=\"nav-item\"><a class=\"nav-link active\" href=\"#\">{$colA}</a></li><li class=\"nav-item\"><a class=\"nav-link\" href=\"#\">{$colB}</a></li></ul></div>\n  </div>\n</nav>"),
            self::item('nav-tabs', 'LIB_MBLOCKS_BS_TABS', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-folder-tree',
                "<ul class=\"nav nav-tabs my-3\" role=\"tablist\">\n  <li class=\"nav-item\" role=\"presentation\"><button class=\"nav-link active\" data-bs-toggle=\"tab\" data-bs-target=\"#{$uid}-t1\" type=\"button\" role=\"tab\">{$colA}</button></li>\n  <li class=\"nav-item\" role=\"presentation\"><button class=\"nav-link\" data-bs-toggle=\"tab\" data-bs-target=\"#{$uid}-t2\" type=\"button\" role=\"tab\">{$colB}</button></li>\n</ul>\n<div class=\"tab-content border border-top-0 p-3\">\n  <div class=\"tab-pane fade show active\" id=\"{$uid}-t1\" role=\"tabpanel\">{$text}</div>\n  <div class=\"tab-pane fade\" id=\"{$uid}-t2\" role=\"tabpanel\">{$text}</div>\n</div>"),
            self::item('nav-pills', 'LIB_MBLOCKS_BS_PILLS', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-pills',
                "<ul class=\"nav nav-pills mb-3\" role=\"tablist\">\n  <li class=\"nav-item\" role=\"presentation\"><button class=\"nav-link active\" data-bs-toggle=\"pill\" data-bs-target=\"#{$uid}-p1\" type=\"button\" role=\"tab\">{$colA}</button></li>\n  <li class=\"nav-item\" role=\"presentation\"><button class=\"nav-link\" data-bs-toggle=\"pill\" data-bs-target=\"#{$uid}-p2\" type=\"button\" role=\"tab\">{$colB}</button></li>\n</ul>\n<div class=\"tab-content\">\n  <div class=\"tab-pane fade show active\" id=\"{$uid}-p1\" role=\"tabpanel\">{$text}</div>\n  <div class=\"tab-pane fade\" id=\"{$uid}-p2\" role=\"tabpanel\">{$text}</div>\n</div>"),
            self::item('offcanvas', 'LIB_MBLOCKS_BS_OFFCANVAS', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-right-from-bracket',
                "<button class=\"btn btn-primary my-3\" type=\"button\" data-bs-toggle=\"offcanvas\" data-bs-target=\"#{$uid}-off\">{$action}</button>\n<div class=\"offcanvas offcanvas-end\" tabindex=\"-1\" id=\"{$uid}-off\"><div class=\"offcanvas-header\"><h5 class=\"offcanvas-title\">{$title}</h5><button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"offcanvas\" aria-label=\"Close\"></button></div><div class=\"offcanvas-body\"><p>{$text}</p></div></div>"),
            self::item('pagination', 'LIB_MBLOCKS_BS_PAGINATION', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-ellipsis',
                "<nav aria-label=\"Page navigation\" class=\"my-3\">\n  <ul class=\"pagination\">\n    <li class=\"page-item disabled\"><a class=\"page-link\" href=\"#\">1</a></li>\n    <li class=\"page-item active\"><a class=\"page-link\" href=\"#\">2</a></li>\n    <li class=\"page-item\"><a class=\"page-link\" href=\"#\">3</a></li>\n  </ul>\n</nav>"),
            self::item('placeholders', 'LIB_MBLOCKS_BS_PLACEHOLDERS', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-square',
                "<div class=\"card my-3\"><div class=\"card-body\"><h5 class=\"card-title placeholder-glow\"><span class=\"placeholder col-6\"></span></h5><p class=\"card-text placeholder-glow\"><span class=\"placeholder col-7\"></span> <span class=\"placeholder col-4\"></span></p></div></div>"),
            self::item('popover-tooltip', 'LIB_MBLOCKS_BS_POPOVER_TOOLTIP', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-comment-dots',
                "<div class=\"d-flex gap-2 my-3\">\n  <button type=\"button\" class=\"btn btn-secondary\" data-bs-toggle=\"tooltip\" data-bs-title=\"{$title}\">{$colA}</button>\n  <button type=\"button\" class=\"btn btn-primary\" data-bs-toggle=\"popover\" data-bs-title=\"{$title}\" data-bs-content=\"{$text}\">{$colB}</button>\n</div>"),
            self::item('progress', 'LIB_MBLOCKS_BS_PROGRESS', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-bars-progress',
                "<div class=\"progress-stacked my-3\">\n  <div class=\"progress w-50\" role=\"progressbar\" aria-valuenow=\"50\" aria-valuemin=\"0\" aria-valuemax=\"100\"><div class=\"progress-bar\">50%</div></div>\n  <div class=\"progress w-25\" role=\"progressbar\" aria-valuenow=\"25\" aria-valuemin=\"0\" aria-valuemax=\"100\"><div class=\"progress-bar bg-success\">25%</div></div>\n</div>"),
            self::item('spinners-toast', 'LIB_MBLOCKS_BS_SPINNERS_TOAST', 'LIB_MBLOCKS_BS_CAT_COMPONENTS', 'fa-solid fa-spinner',
                "<div class=\"d-flex align-items-center gap-3 my-3\">\n  <div class=\"spinner-border text-primary\" role=\"status\"><span class=\"visually-hidden\">Loading...</span></div>\n  <div class=\"toast show\" role=\"alert\"><div class=\"toast-header\"><strong class=\"me-auto\">{$title}</strong><button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"toast\" aria-label=\"Close\"></button></div><div class=\"toast-body\">{$text}</div></div>\n</div>"),
            self::item('table-figure', 'LIB_MBLOCKS_BS_TABLE_FIGURE', 'LIB_MBLOCKS_BS_CAT_CONTENT', 'fa-solid fa-table',
                "<div class=\"table-responsive my-3\">\n  <table class=\"table table-striped table-hover align-middle\">\n    <thead><tr><th>#</th><th>{$colA}</th><th>{$colB}</th></tr></thead>\n    <tbody><tr><td>1</td><td>{$colC}</td><td>{$colD}</td></tr></tbody>\n  </table>\n</div>\n<figure class=\"figure my-3\">\n  <blockquote class=\"blockquote\"><p>{$text}</p></blockquote>\n  <figcaption class=\"blockquote-footer\">{$title}</figcaption>\n</figure>"),
        ];
    }

    /**
     * @return array{id:string,title:string,description:string,category:string,icon:string,thumbnail:string,html:string}
     */
    private static function item(string $id, string $titleKey, string $categoryKey, string $icon, string $html): array
    {
        return [
            'id'          => $id,
            'title'       => Text::_($titleKey),
            'description' => Text::_($titleKey . '_DESC'),
            'category'    => Text::_($categoryKey),
            'icon'        => $icon,
            'thumbnail'   => ThumbnailHelper::render($id),
            'html'        => $html,
        ];
    }
}
