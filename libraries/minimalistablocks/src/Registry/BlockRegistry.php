<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Library
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Library\MinimalistaBlocks\Registry;

\defined('_JEXEC') or die;

/**
 * Declarative registry of all 53 content blocks (37 full blocks + 16 pure Bootstrap 5.3 blocks).
 */
final class BlockRegistry
{
    /**
     * Return all block definitions keyed by block type.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function getBlocks(): array
    {
        return array_merge(
            self::bootstrapBlocks(),
            self::heroMediaBlocks(),
            self::structureBlocks(),
            self::dataProofBlocks(),
            self::offerContactBlocks()
        );
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private static function bootstrapBlocks(): array
    {
        $cat = 'bootstrap';
        $catLbl = 'LIB_MBLOCKS_CAT_BOOTSTRAP';

        return [
            'bs_row' => self::def($cat, $catLbl, 'fa-solid fa-table-cells', 'LIB_MBLOCKS_BLK_BS_ROW', [
                self::select('gap', 'LIB_MBLOCKS_FIELD_GAP', 'g-4', [
                    ['value' => 'g-0', 'label' => 'LIB_MBLOCKS_OPT_GAP_0'],
                    ['value' => 'g-2', 'label' => 'LIB_MBLOCKS_OPT_GAP_SM'],
                    ['value' => 'g-3', 'label' => 'LIB_MBLOCKS_OPT_GAP_3'],
                    ['value' => 'g-4', 'label' => 'LIB_MBLOCKS_OPT_GAP_MD'],
                    ['value' => 'g-5', 'label' => 'LIB_MBLOCKS_OPT_GAP_LG'],
                ]),
                self::select('valign', 'LIB_MBLOCKS_FIELD_VALIGN', 'align-items-stretch', [
                    ['value' => 'align-items-stretch', 'label' => 'LIB_MBLOCKS_VALIGN_STRETCH'],
                    ['value' => 'align-items-start', 'label' => 'LIB_MBLOCKS_VALIGN_START'],
                    ['value' => 'align-items-center', 'label' => 'LIB_MBLOCKS_VALIGN_CENTER'],
                    ['value' => 'align-items-end', 'label' => 'LIB_MBLOCKS_VALIGN_END'],
                ]),
            ]),
            'bs_grid' => self::def($cat, $catLbl, 'fa-solid fa-table-columns', 'LIB_MBLOCKS_BLK_BS_GRID', [
                self::select('columns', 'LIB_MBLOCKS_FIELD_COLUMNS', '2', [
                    ['value' => '2', 'label' => 'LIB_MBLOCKS_OPT_2_COLS'],
                    ['value' => '3', 'label' => 'LIB_MBLOCKS_OPT_3_COLS'],
                    ['value' => '4', 'label' => 'LIB_MBLOCKS_OPT_4_COLS'],
                    ['value' => '8-4', 'label' => 'LIB_MBLOCKS_OPT_8_4_COLS'],
                ]),
                self::select('gap', 'LIB_MBLOCKS_FIELD_GAP', 'g-4', [
                    ['value' => 'g-2', 'label' => 'LIB_MBLOCKS_OPT_GAP_SM'],
                    ['value' => 'g-4', 'label' => 'LIB_MBLOCKS_OPT_GAP_MD'],
                    ['value' => 'g-5', 'label' => 'LIB_MBLOCKS_OPT_GAP_LG'],
                ]),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_COLUMNS_CONTENT', [
                    self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                    self::textarea('content', 'LIB_MBLOCKS_FIELD_HTML_CONTENT'),
                ]),
            ]),
            'bs_alert' => self::def($cat, $catLbl, 'fa-solid fa-circle-info', 'LIB_MBLOCKS_BLK_BS_ALERT', [
                self::select('variant', 'LIB_MBLOCKS_FIELD_VARIANT', 'primary', self::bsVariants()),
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::textarea('content', 'LIB_MBLOCKS_FIELD_CONTENT'),
                self::checkbox('dismissible', 'LIB_MBLOCKS_FIELD_DISMISSIBLE', '1'),
            ]),
            'bs_cards' => self::def($cat, $catLbl, 'fa-solid fa-id-card', 'LIB_MBLOCKS_BLK_BS_CARDS', [
                self::select('cols', 'LIB_MBLOCKS_FIELD_COLUMNS', '3', [
                    ['value' => '2', 'label' => 'LIB_MBLOCKS_OPT_2_COLS'],
                    ['value' => '3', 'label' => 'LIB_MBLOCKS_OPT_3_COLS'],
                    ['value' => '4', 'label' => 'LIB_MBLOCKS_OPT_4_COLS'],
                ]),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_ITEMS', [
                    self::text('image', 'LIB_MBLOCKS_FIELD_IMAGE'),
                    self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                    self::textarea('text', 'LIB_MBLOCKS_FIELD_TEXT'),
                    self::text('btn_text', 'LIB_MBLOCKS_FIELD_BTN_TEXT'),
                    self::text('btn_url', 'LIB_MBLOCKS_FIELD_BTN_URL'),
                ]),
            ]),
            'bs_accordion' => self::def($cat, $catLbl, 'fa-solid fa-bars-staggered', 'LIB_MBLOCKS_BLK_BS_ACCORDION', [
                self::checkbox('flush', 'LIB_MBLOCKS_FIELD_FLUSH', '0'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_ITEMS', [
                    self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                    self::textarea('content', 'LIB_MBLOCKS_FIELD_CONTENT'),
                ]),
            ]),
            'bs_tabs' => self::def($cat, $catLbl, 'fa-solid fa-folder-tree', 'LIB_MBLOCKS_BLK_BS_TABS', [
                self::select('style', 'LIB_MBLOCKS_FIELD_NAV_STYLE', 'nav-tabs', [
                    ['value' => 'nav-tabs', 'label' => 'LIB_MBLOCKS_OPT_TABS'],
                    ['value' => 'nav-pills', 'label' => 'LIB_MBLOCKS_OPT_PILLS'],
                    ['value' => 'nav-underline', 'label' => 'LIB_MBLOCKS_OPT_UNDERLINE'],
                ]),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_ITEMS', [
                    self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                    self::textarea('content', 'LIB_MBLOCKS_FIELD_CONTENT'),
                ]),
            ]),
            'bs_carousel' => self::def($cat, $catLbl, 'fa-solid fa-images', 'LIB_MBLOCKS_BLK_BS_CAROUSEL', [
                self::checkbox('indicators', 'LIB_MBLOCKS_FIELD_INDICATORS', '1'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_SLIDES', [
                    self::text('image', 'LIB_MBLOCKS_FIELD_IMAGE'),
                    self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                    self::text('caption', 'LIB_MBLOCKS_FIELD_CAPTION'),
                ]),
            ]),
            'bs_collapse' => self::def($cat, $catLbl, 'fa-solid fa-compress', 'LIB_MBLOCKS_BLK_BS_COLLAPSE', [
                self::text('btn_text', 'LIB_MBLOCKS_FIELD_BTN_TEXT'),
                self::select('variant', 'LIB_MBLOCKS_FIELD_VARIANT', 'primary', self::bsVariants()),
                self::textarea('content', 'LIB_MBLOCKS_FIELD_CONTENT'),
            ]),
            'bs_listgroup' => self::def($cat, $catLbl, 'fa-solid fa-list-ul', 'LIB_MBLOCKS_BLK_BS_LISTGROUP', [
                self::checkbox('numbered', 'LIB_MBLOCKS_FIELD_NUMBERED', '0'),
                self::checkbox('flush', 'LIB_MBLOCKS_FIELD_FLUSH', '0'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_ITEMS', [
                    self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                    self::text('badge', 'LIB_MBLOCKS_FIELD_BADGE'),
                    self::text('url', 'LIB_MBLOCKS_FIELD_URL'),
                ]),
            ]),
            'bs_modal' => self::def($cat, $catLbl, 'fa-solid fa-window-maximize', 'LIB_MBLOCKS_BLK_BS_MODAL', [
                self::text('btn_text', 'LIB_MBLOCKS_FIELD_BTN_TEXT'),
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::textarea('content', 'LIB_MBLOCKS_FIELD_CONTENT'),
            ]),
            'bs_offcanvas' => self::def($cat, $catLbl, 'fa-solid fa-right-from-bracket', 'LIB_MBLOCKS_BLK_BS_OFFCANVAS', [
                self::text('btn_text', 'LIB_MBLOCKS_FIELD_BTN_TEXT'),
                self::select('placement', 'LIB_MBLOCKS_FIELD_PLACEMENT', 'offcanvas-start', [
                    ['value' => 'offcanvas-start', 'label' => 'LIB_MBLOCKS_OPT_LEFT'],
                    ['value' => 'offcanvas-end', 'label' => 'LIB_MBLOCKS_OPT_RIGHT'],
                    ['value' => 'offcanvas-top', 'label' => 'LIB_MBLOCKS_OPT_TOP'],
                    ['value' => 'offcanvas-bottom', 'label' => 'LIB_MBLOCKS_OPT_BOTTOM'],
                ]),
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::textarea('content', 'LIB_MBLOCKS_FIELD_CONTENT'),
            ]),
            'bs_toast' => self::def($cat, $catLbl, 'fa-solid fa-bell', 'LIB_MBLOCKS_BLK_BS_TOAST', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::text('meta', 'LIB_MBLOCKS_FIELD_META'),
                self::textarea('content', 'LIB_MBLOCKS_FIELD_CONTENT'),
                self::checkbox('autohide', 'LIB_MBLOCKS_FIELD_AUTO_SHOW', '1'),
            ]),
            'bs_table' => self::def($cat, $catLbl, 'fa-solid fa-table', 'LIB_MBLOCKS_BLK_BS_TABLE', [
                self::checkbox('striped', 'LIB_MBLOCKS_FIELD_STRIPED', '1'),
                self::checkbox('hover', 'LIB_MBLOCKS_FIELD_HOVER', '1'),
                self::textarea('csv', 'LIB_MBLOCKS_FIELD_CSV_DATA'),
            ]),
            'bs_progress' => self::def($cat, $catLbl, 'fa-solid fa-bars-progress', 'LIB_MBLOCKS_BLK_BS_PROGRESS', [
                self::checkbox('striped', 'LIB_MBLOCKS_FIELD_STRIPED', '1'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_ITEMS', [
                    self::text('label', 'LIB_MBLOCKS_FIELD_LABEL'),
                    self::number('value', 'LIB_MBLOCKS_FIELD_PERCENT', '75'),
                    self::select('variant', 'LIB_MBLOCKS_FIELD_VARIANT', 'primary', self::bsVariants()),
                ]),
            ]),
            'bs_breadcrumb' => self::def($cat, $catLbl, 'fa-solid fa-angles-right', 'LIB_MBLOCKS_BLK_BS_BREADCRUMB', [
                self::repeater('items', 'LIB_MBLOCKS_FIELD_ITEMS', [
                    self::text('label', 'LIB_MBLOCKS_FIELD_LABEL'),
                    self::text('url', 'LIB_MBLOCKS_FIELD_URL'),
                ]),
            ]),
            'bs_figure' => self::def($cat, $catLbl, 'fa-solid fa-image', 'LIB_MBLOCKS_BLK_BS_FIGURE', [
                self::text('image', 'LIB_MBLOCKS_FIELD_IMAGE'),
                self::text('alt', 'LIB_MBLOCKS_FIELD_ALT'),
                self::text('caption', 'LIB_MBLOCKS_FIELD_CAPTION'),
                self::textarea('quote', 'LIB_MBLOCKS_FIELD_QUOTE'),
                self::text('cite', 'LIB_MBLOCKS_FIELD_CITE'),
            ]),
            'bs_raw' => self::def($cat, $catLbl, 'fa-brands fa-bootstrap', 'LIB_MBLOCKS_BLK_BS_RAW', [
                self::code('html', 'LIB_MBLOCKS_FIELD_BOOTSTRAP_HTML'),
            ]),
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private static function heroMediaBlocks(): array
    {
        $cat = 'media';
        $catLbl = 'LIB_MBLOCKS_CAT_MEDIA';

        return [
            'slideshow' => self::def($cat, $catLbl, 'fa-solid fa-film', 'LIB_MBLOCKS_BLK_SLIDESHOW', [
                self::number('interval', 'LIB_MBLOCKS_FIELD_INTERVAL_MS', '5000'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_SLIDES', [
                    self::text('image', 'LIB_MBLOCKS_FIELD_IMAGE'),
                    self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                    self::textarea('text', 'LIB_MBLOCKS_FIELD_TEXT'),
                    self::text('btn_text', 'LIB_MBLOCKS_FIELD_BTN_TEXT'),
                    self::text('btn_url', 'LIB_MBLOCKS_FIELD_BTN_URL'),
                ]),
            ]),
            'video' => self::def($cat, $catLbl, 'fa-solid fa-video', 'LIB_MBLOCKS_BLK_VIDEO', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::text('url', 'LIB_MBLOCKS_FIELD_VIDEO_URL'),
                self::select('provider', 'LIB_MBLOCKS_FIELD_PROVIDER', 'auto', [
                    ['value' => 'auto', 'label' => 'LIB_MBLOCKS_OPT_AUTO'],
                    ['value' => 'youtube', 'label' => 'LIB_MBLOCKS_OPT_YOUTUBE'],
                    ['value' => 'vimeo', 'label' => 'LIB_MBLOCKS_OPT_VIMEO'],
                    ['value' => 'local', 'label' => 'LIB_MBLOCKS_OPT_SELF_HOSTED'],
                ]),
                self::select('ratio', 'LIB_MBLOCKS_FIELD_RATIO', '16x9', [
                    ['value' => '16x9', 'label' => '16:9'],
                    ['value' => '21x9', 'label' => '21:9'],
                    ['value' => '4x3', 'label' => '4:3'],
                    ['value' => '1x1', 'label' => '1:1'],
                    ['value' => '9x16', 'label' => '9:16'],
                ]),
                self::text('poster', 'LIB_MBLOCKS_FIELD_POSTER'),
                self::select('require_consent', 'LIB_MBLOCKS_FIELD_REQUIRE_CONSENT', 'auto', [
                    ['value' => 'auto', 'label' => 'LIB_MBLOCKS_OPT_CONSENT_AUTO'],
                    ['value' => '0', 'label' => 'LIB_MBLOCKS_OPT_CONSENT_DIRECT'],
                    ['value' => '1', 'label' => 'LIB_MBLOCKS_OPT_CONSENT_GATE'],
                ]),
                self::textarea('transcript', 'LIB_MBLOCKS_FIELD_TRANSCRIPT'),
            ]),
            'image' => self::def($cat, $catLbl, 'fa-regular fa-image', 'LIB_MBLOCKS_BLK_IMAGE', [
                self::text('image', 'LIB_MBLOCKS_FIELD_IMAGE'),
                self::text('alt', 'LIB_MBLOCKS_FIELD_ALT'),
                self::checkbox('decorative', 'LIB_MBLOCKS_FIELD_DECORATIVE', '0'),
                self::text('caption', 'LIB_MBLOCKS_FIELD_CAPTION'),
                self::checkbox('lightbox', 'LIB_MBLOCKS_FIELD_LIGHTBOX', '1'),
            ]),
            'gallery' => self::def($cat, $catLbl, 'fa-solid fa-grip', 'LIB_MBLOCKS_BLK_GALLERY', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::select('cols', 'LIB_MBLOCKS_FIELD_COLUMNS', '3', [
                    ['value' => '2', 'label' => 'LIB_MBLOCKS_OPT_2_COLS'],
                    ['value' => '3', 'label' => 'LIB_MBLOCKS_OPT_3_COLS'],
                    ['value' => '4', 'label' => 'LIB_MBLOCKS_OPT_4_COLS'],
                ]),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_IMAGES', [
                    self::text('image', 'LIB_MBLOCKS_FIELD_IMAGE'),
                    self::text('alt', 'LIB_MBLOCKS_FIELD_ALT'),
                    self::text('caption', 'LIB_MBLOCKS_FIELD_CAPTION'),
                ]),
            ]),
            'carousel' => self::def($cat, $catLbl, 'fa-solid fa-arrows-left-right', 'LIB_MBLOCKS_BLK_CAROUSEL', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_ITEMS', [
                    self::text('image', 'LIB_MBLOCKS_FIELD_IMAGE'),
                    self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                    self::text('text', 'LIB_MBLOCKS_FIELD_TEXT'),
                    self::text('url', 'LIB_MBLOCKS_FIELD_URL'),
                ]),
            ]),
            'logos' => self::def($cat, $catLbl, 'fa-solid fa-building', 'LIB_MBLOCKS_BLK_LOGOS', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_LOGOS', [
                    self::text('image', 'LIB_MBLOCKS_FIELD_IMAGE'),
                    self::text('name', 'LIB_MBLOCKS_FIELD_ORG_NAME'),
                    self::text('url', 'LIB_MBLOCKS_FIELD_URL'),
                ]),
            ]),
            'marquee' => self::def($cat, $catLbl, 'fa-solid fa-scroll', 'LIB_MBLOCKS_BLK_MARQUEE', [
                self::number('speed', 'LIB_MBLOCKS_FIELD_SPEED_SEC', '28'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_ITEMS', [
                    self::text('text', 'LIB_MBLOCKS_FIELD_TEXT'),
                    self::text('image', 'LIB_MBLOCKS_FIELD_IMAGE'),
                    self::text('url', 'LIB_MBLOCKS_FIELD_URL'),
                ]),
            ]),
            'flickr' => self::def($cat, $catLbl, 'fa-brands fa-flickr', 'LIB_MBLOCKS_BLK_FLICKR', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::text('user_id', 'LIB_MBLOCKS_FIELD_FLICKR_ID'),
                self::text('tags', 'LIB_MBLOCKS_FIELD_TAGS'),
                self::number('limit', 'LIB_MBLOCKS_FIELD_LIMIT', '12'),
            ]),
            'facebook' => self::def($cat, $catLbl, 'fa-brands fa-facebook', 'LIB_MBLOCKS_BLK_FACEBOOK', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::text('page_url', 'LIB_MBLOCKS_FIELD_FACEBOOK_URL'),
                self::text('tabs', 'LIB_MBLOCKS_FIELD_FACEBOOK_TABS', 'timeline'),
                self::checkbox('small_header', 'LIB_MBLOCKS_FIELD_SMALL_HEADER', '0'),
            ]),
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private static function structureBlocks(): array
    {
        $cat = 'structure';
        $catLbl = 'LIB_MBLOCKS_CAT_STRUCTURE';

        return [
            'heading' => self::def($cat, $catLbl, 'fa-solid fa-heading', 'LIB_MBLOCKS_BLK_HEADING', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::select('level', 'LIB_MBLOCKS_FIELD_HEADING_LEVEL', 'h2', self::headingLevels()),
                self::select('look', 'LIB_MBLOCKS_FIELD_VISUAL_LOOK', 'h2', self::headingLooks()),
                self::textarea('subtitle', 'LIB_MBLOCKS_FIELD_SUBTITLE'),
                self::checkbox('decorated', 'LIB_MBLOCKS_FIELD_DECORATED', '0'),
            ]),
            'text' => self::def($cat, $catLbl, 'fa-solid fa-align-left', 'LIB_MBLOCKS_BLK_TEXT', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::textarea('content', 'LIB_MBLOCKS_FIELD_HTML_CONTENT'),
            ]),
            'button' => self::def($cat, $catLbl, 'fa-solid fa-hand-pointer', 'LIB_MBLOCKS_BLK_BUTTON', [
                self::checkbox('collapse_mobile', 'LIB_MBLOCKS_FIELD_ICON_ONLY_MOBILE', '0'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_BUTTONS', [
                    self::text('label', 'LIB_MBLOCKS_FIELD_LABEL'),
                    self::text('url', 'LIB_MBLOCKS_FIELD_URL'),
                    self::text('icon', 'LIB_MBLOCKS_FIELD_ICON_CLASS'),
                    self::select('variant', 'LIB_MBLOCKS_FIELD_VARIANT', 'primary', self::bsVariants()),
                ]),
            ]),
            'divider' => self::def($cat, $catLbl, 'fa-solid fa-minus', 'LIB_MBLOCKS_BLK_DIVIDER', [
                self::select('mode', 'LIB_MBLOCKS_FIELD_DIVIDER_MODE', 'shape', [
                    ['value' => 'line', 'label' => 'LIB_MBLOCKS_OPT_DIVIDER_LINE'],
                    ['value' => 'shape', 'label' => 'LIB_MBLOCKS_OPT_DIVIDER_SHAPE'],
                ]),
                self::select('shape', 'LIB_MBLOCKS_FIELD_SHAPE', 'soft-wave', [
                    ['value' => 'soft-wave', 'label' => 'LIB_MBLOCKS_SHAPE_SOFT_WAVE'],
                    ['value' => 'gentle-curve', 'label' => 'LIB_MBLOCKS_SHAPE_GENTLE_CURVE'],
                    ['value' => 'slant', 'label' => 'LIB_MBLOCKS_SHAPE_SLANT'],
                    ['value' => 'steps', 'label' => 'LIB_MBLOCKS_SHAPE_STEPS'],
                    ['value' => 'rooftops', 'label' => 'LIB_MBLOCKS_SHAPE_ROOFTOPS'],
                    ['value' => 'leaves', 'label' => 'LIB_MBLOCKS_SHAPE_LEAVES'],
                    ['value' => 'torn-paper', 'label' => 'LIB_MBLOCKS_SHAPE_TORN_PAPER'],
                ]),
                self::select('height', 'LIB_MBLOCKS_FIELD_HEIGHT', 'md', [
                    ['value' => 'sm', 'label' => 'LIB_MBLOCKS_OPT_SIZE_SM'],
                    ['value' => 'md', 'label' => 'LIB_MBLOCKS_OPT_SIZE_MD'],
                    ['value' => 'lg', 'label' => 'LIB_MBLOCKS_OPT_SIZE_LG'],
                ]),
                self::text('color', 'LIB_MBLOCKS_FIELD_COLOR'),
                self::checkbox('invert', 'LIB_MBLOCKS_FIELD_INVERT', '0'),
                self::checkbox('mirror', 'LIB_MBLOCKS_FIELD_MIRROR', '0'),
            ]),
            'cta' => self::def($cat, $catLbl, 'fa-solid fa-bullhorn', 'LIB_MBLOCKS_BLK_CTA', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::textarea('text', 'LIB_MBLOCKS_FIELD_TEXT'),
                self::text('image', 'LIB_MBLOCKS_FIELD_IMAGE'),
                self::text('btn_text', 'LIB_MBLOCKS_FIELD_BTN_TEXT'),
                self::text('btn_url', 'LIB_MBLOCKS_FIELD_BTN_URL'),
                self::text('btn2_text', 'LIB_MBLOCKS_FIELD_BTN2_TEXT'),
                self::text('btn2_url', 'LIB_MBLOCKS_FIELD_BTN2_URL'),
            ]),
            'features' => self::def($cat, $catLbl, 'fa-solid fa-star', 'LIB_MBLOCKS_BLK_FEATURES', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::select('cols', 'LIB_MBLOCKS_FIELD_COLUMNS', '3', [
                    ['value' => '2', 'label' => 'LIB_MBLOCKS_OPT_2_COLS'],
                    ['value' => '3', 'label' => 'LIB_MBLOCKS_OPT_3_COLS'],
                    ['value' => '4', 'label' => 'LIB_MBLOCKS_OPT_4_COLS'],
                ]),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_ITEMS', [
                    self::text('icon', 'LIB_MBLOCKS_FIELD_ICON_CLASS'),
                    self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                    self::textarea('text', 'LIB_MBLOCKS_FIELD_TEXT'),
                ]),
            ]),
            'cards' => self::def($cat, $catLbl, 'fa-solid fa-layer-group', 'LIB_MBLOCKS_BLK_CARDS', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::select('cols', 'LIB_MBLOCKS_FIELD_COLUMNS', '3', [
                    ['value' => '2', 'label' => 'LIB_MBLOCKS_OPT_2_COLS'],
                    ['value' => '3', 'label' => 'LIB_MBLOCKS_OPT_3_COLS'],
                    ['value' => '4', 'label' => 'LIB_MBLOCKS_OPT_4_COLS'],
                ]),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_CARDS', [
                    self::text('badge', 'LIB_MBLOCKS_FIELD_BADGE'),
                    self::text('image', 'LIB_MBLOCKS_FIELD_IMAGE'),
                    self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                    self::text('meta', 'LIB_MBLOCKS_FIELD_META'),
                    self::textarea('text', 'LIB_MBLOCKS_FIELD_TEXT'),
                    self::text('url', 'LIB_MBLOCKS_FIELD_URL'),
                ]),
            ]),
            'steps' => self::def($cat, $catLbl, 'fa-solid fa-list-ol', 'LIB_MBLOCKS_BLK_STEPS', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::select('style', 'LIB_MBLOCKS_FIELD_STYLE', 'grid', [
                    ['value' => 'grid', 'label' => 'LIB_MBLOCKS_OPT_GRID'],
                    ['value' => 'timeline', 'label' => 'LIB_MBLOCKS_OPT_TIMELINE'],
                ]),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_STEPS', [
                    self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                    self::textarea('text', 'LIB_MBLOCKS_FIELD_TEXT'),
                ]),
            ]),
            'tabs' => self::def($cat, $catLbl, 'fa-solid fa-folder', 'LIB_MBLOCKS_BLK_TABS', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_TABS', [
                    self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                    self::textarea('content', 'LIB_MBLOCKS_FIELD_CONTENT'),
                ]),
            ]),
            'accordion' => self::def($cat, $catLbl, 'fa-solid fa-circle-question', 'LIB_MBLOCKS_BLK_ACCORDION', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_ITEMS', [
                    self::text('title', 'LIB_MBLOCKS_FIELD_QUESTION'),
                    self::textarea('content', 'LIB_MBLOCKS_FIELD_ANSWER'),
                ]),
            ]),
            'modal' => self::def($cat, $catLbl, 'fa-regular fa-window-restore', 'LIB_MBLOCKS_BLK_MODAL', [
                self::text('btn_text', 'LIB_MBLOCKS_FIELD_BTN_TEXT'),
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::textarea('content', 'LIB_MBLOCKS_FIELD_CONTENT'),
            ]),
            'offcanvas' => self::def($cat, $catLbl, 'fa-solid fa-bars', 'LIB_MBLOCKS_BLK_OFFCANVAS', [
                self::text('btn_text', 'LIB_MBLOCKS_FIELD_BTN_TEXT'),
                self::select('placement', 'LIB_MBLOCKS_FIELD_PLACEMENT', 'offcanvas-end', [
                    ['value' => 'offcanvas-start', 'label' => 'LIB_MBLOCKS_OPT_LEFT'],
                    ['value' => 'offcanvas-end', 'label' => 'LIB_MBLOCKS_OPT_RIGHT'],
                    ['value' => 'offcanvas-top', 'label' => 'LIB_MBLOCKS_OPT_TOP'],
                    ['value' => 'offcanvas-bottom', 'label' => 'LIB_MBLOCKS_OPT_BOTTOM'],
                ]),
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::textarea('content', 'LIB_MBLOCKS_FIELD_CONTENT'),
            ]),
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private static function dataProofBlocks(): array
    {
        $cat = 'data';
        $catLbl = 'LIB_MBLOCKS_CAT_DATA';

        return [
            'counters' => self::def($cat, $catLbl, 'fa-solid fa-arrow-up-9-1', 'LIB_MBLOCKS_BLK_COUNTERS', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_COUNTERS', [
                    self::number('value', 'LIB_MBLOCKS_FIELD_VALUE', '100'),
                    self::text('prefix', 'LIB_MBLOCKS_FIELD_PREFIX'),
                    self::text('suffix', 'LIB_MBLOCKS_FIELD_SUFFIX'),
                    self::text('label', 'LIB_MBLOCKS_FIELD_LABEL'),
                ]),
            ]),
            'progress' => self::def($cat, $catLbl, 'fa-solid fa-percent', 'LIB_MBLOCKS_BLK_PROGRESS', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_ITEMS', [
                    self::text('label', 'LIB_MBLOCKS_FIELD_LABEL'),
                    self::number('value', 'LIB_MBLOCKS_FIELD_PERCENT', '80'),
                ]),
            ]),
            'testimonials' => self::def($cat, $catLbl, 'fa-solid fa-quote-left', 'LIB_MBLOCKS_BLK_TESTIMONIALS', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_ITEMS', [
                    self::textarea('quote', 'LIB_MBLOCKS_FIELD_QUOTE'),
                    self::text('author', 'LIB_MBLOCKS_FIELD_AUTHOR'),
                    self::text('role', 'LIB_MBLOCKS_FIELD_ROLE'),
                    self::text('image', 'LIB_MBLOCKS_FIELD_IMAGE'),
                ]),
            ]),
            'team' => self::def($cat, $catLbl, 'fa-solid fa-users', 'LIB_MBLOCKS_BLK_TEAM', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_MEMBERS', [
                    self::text('image', 'LIB_MBLOCKS_FIELD_IMAGE'),
                    self::text('name', 'LIB_MBLOCKS_FIELD_NAME'),
                    self::text('role', 'LIB_MBLOCKS_FIELD_ROLE'),
                    self::textarea('bio', 'LIB_MBLOCKS_FIELD_BIO'),
                ]),
            ]),
            'articles' => self::def($cat, $catLbl, 'fa-solid fa-newspaper', 'LIB_MBLOCKS_BLK_ARTICLES', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::number('catid', 'LIB_MBLOCKS_FIELD_CATEGORY_ID', '0'),
                self::number('limit', 'LIB_MBLOCKS_FIELD_LIMIT', '3'),
                self::select('cols', 'LIB_MBLOCKS_FIELD_COLUMNS', '3', [
                    ['value' => '2', 'label' => 'LIB_MBLOCKS_OPT_2_COLS'],
                    ['value' => '3', 'label' => 'LIB_MBLOCKS_OPT_3_COLS'],
                    ['value' => '4', 'label' => 'LIB_MBLOCKS_OPT_4_COLS'],
                ]),
            ]),
            'events' => self::def($cat, $catLbl, 'fa-solid fa-calendar-days', 'LIB_MBLOCKS_BLK_EVENTS', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::checkbox('hide_past', 'LIB_MBLOCKS_FIELD_HIDE_PAST', '1'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_EVENTS', [
                    self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                    self::text('date', 'LIB_MBLOCKS_FIELD_EVENT_DATE'),
                    self::text('venue', 'LIB_MBLOCKS_FIELD_VENUE'),
                    self::text('url', 'LIB_MBLOCKS_FIELD_URL'),
                ]),
            ]),
            'charts' => self::def($cat, $catLbl, 'fa-solid fa-chart-column', 'LIB_MBLOCKS_BLK_CHARTS', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::select('chart_type', 'LIB_MBLOCKS_FIELD_CHART_TYPE', 'bar-vertical', [
                    ['value' => 'bar-vertical', 'label' => 'LIB_MBLOCKS_CHART_BAR_V'],
                    ['value' => 'bar-horizontal', 'label' => 'LIB_MBLOCKS_CHART_BAR_H'],
                    ['value' => 'line', 'label' => 'LIB_MBLOCKS_CHART_LINE'],
                    ['value' => 'pie', 'label' => 'LIB_MBLOCKS_CHART_PIE'],
                    ['value' => 'donut', 'label' => 'LIB_MBLOCKS_CHART_DONUT'],
                ]),
                self::textarea('csv', 'LIB_MBLOCKS_FIELD_CHART_DATA'),
                self::text('caption', 'LIB_MBLOCKS_FIELD_CAPTION'),
                self::checkbox('show_table', 'LIB_MBLOCKS_FIELD_SHOW_TABLE', '1'),
            ]),
            'table' => self::def($cat, $catLbl, 'fa-solid fa-table-list', 'LIB_MBLOCKS_BLK_TABLE', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::textarea('csv', 'LIB_MBLOCKS_FIELD_CSV_DATA'),
                self::text('caption', 'LIB_MBLOCKS_FIELD_CAPTION'),
            ]),
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private static function offerContactBlocks(): array
    {
        $cat = 'offers';
        $catLbl = 'LIB_MBLOCKS_CAT_OFFERS';

        return [
            'pricing' => self::def($cat, $catLbl, 'fa-solid fa-tags', 'LIB_MBLOCKS_BLK_PRICING', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_PLANS', [
                    self::text('name', 'LIB_MBLOCKS_FIELD_NAME'),
                    self::text('price', 'LIB_MBLOCKS_FIELD_PRICE'),
                    self::text('period', 'LIB_MBLOCKS_FIELD_PERIOD'),
                    self::textarea('features', 'LIB_MBLOCKS_FIELD_FEATURES_LINES'),
                    self::text('btn_text', 'LIB_MBLOCKS_FIELD_BTN_TEXT'),
                    self::text('btn_url', 'LIB_MBLOCKS_FIELD_BTN_URL'),
                    self::checkbox('featured', 'LIB_MBLOCKS_FIELD_FEATURED', '0'),
                ]),
            ]),
            'countdown' => self::def($cat, $catLbl, 'fa-solid fa-hourglass-half', 'LIB_MBLOCKS_BLK_COUNTDOWN', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::text('target_iso', 'LIB_MBLOCKS_FIELD_TARGET_ISO'),
                self::text('ended_text', 'LIB_MBLOCKS_FIELD_ENDED_TEXT'),
            ]),
            'form' => self::def($cat, $catLbl, 'fa-solid fa-envelope-open-text', 'LIB_MBLOCKS_BLK_FORM', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::text('recipients', 'LIB_MBLOCKS_FIELD_RECIPIENTS'),
                self::text('subject', 'LIB_MBLOCKS_FIELD_SUBJECT'),
                self::text('submit_text', 'LIB_MBLOCKS_FIELD_BTN_TEXT'),
                self::checkbox('privacy_check', 'LIB_MBLOCKS_FIELD_PRIVACY_CHECK', '1'),
                self::repeater('fields', 'LIB_MBLOCKS_FIELD_FORM_FIELDS', [
                    self::text('label', 'LIB_MBLOCKS_FIELD_LABEL'),
                    self::select('field_type', 'LIB_MBLOCKS_FIELD_TYPE', 'text', [
                        ['value' => 'text', 'label' => 'LIB_MBLOCKS_OPT_TEXT'],
                        ['value' => 'textarea', 'label' => 'LIB_MBLOCKS_OPT_TEXTAREA'],
                        ['value' => 'email', 'label' => 'LIB_MBLOCKS_OPT_EMAIL'],
                        ['value' => 'tel', 'label' => 'LIB_MBLOCKS_OPT_TEL'],
                        ['value' => 'url', 'label' => 'LIB_MBLOCKS_OPT_FIELD_URL'],
                        ['value' => 'number', 'label' => 'LIB_MBLOCKS_OPT_FIELD_NUMBER'],
                        ['value' => 'integer', 'label' => 'LIB_MBLOCKS_OPT_FIELD_INTEGER'],
                        ['value' => 'range', 'label' => 'LIB_MBLOCKS_OPT_FIELD_RANGE'],
                        ['value' => 'list', 'label' => 'LIB_MBLOCKS_OPT_FIELD_LIST'],
                        ['value' => 'groupedlist', 'label' => 'LIB_MBLOCKS_OPT_FIELD_GROUPEDLIST'],
                        ['value' => 'combo', 'label' => 'LIB_MBLOCKS_OPT_FIELD_COMBO'],
                        ['value' => 'radio', 'label' => 'LIB_MBLOCKS_OPT_FIELD_RADIO'],
                        ['value' => 'checkbox', 'label' => 'LIB_MBLOCKS_OPT_FIELD_CHECKBOX'],
                        ['value' => 'checkboxes', 'label' => 'LIB_MBLOCKS_OPT_FIELD_CHECKBOXES'],
                        ['value' => 'calendar', 'label' => 'LIB_MBLOCKS_OPT_FIELD_CALENDAR'],
                        ['value' => 'date', 'label' => 'LIB_MBLOCKS_OPT_FIELD_DATE'],
                        ['value' => 'time', 'label' => 'LIB_MBLOCKS_OPT_FIELD_TIME'],
                        ['value' => 'datetime', 'label' => 'LIB_MBLOCKS_OPT_FIELD_DATETIME'],
                        ['value' => 'timezone', 'label' => 'LIB_MBLOCKS_OPT_FIELD_TIMEZONE'],
                        ['value' => 'color', 'label' => 'LIB_MBLOCKS_OPT_FIELD_COLOR'],
                        ['value' => 'file', 'label' => 'LIB_MBLOCKS_OPT_FIELD_FILE'],
                        ['value' => 'password', 'label' => 'LIB_MBLOCKS_OPT_FIELD_PASSWORD'],
                        ['value' => 'hidden', 'label' => 'LIB_MBLOCKS_OPT_FIELD_HIDDEN'],
                        ['value' => 'meter', 'label' => 'LIB_MBLOCKS_OPT_FIELD_METER'],
                        ['value' => 'note', 'label' => 'LIB_MBLOCKS_OPT_FIELD_NOTE'],
                        ['value' => 'spacer', 'label' => 'LIB_MBLOCKS_OPT_FIELD_SPACER'],
                    ]),
                    self::select('col_width', 'LIB_MBLOCKS_FIELD_COL_WIDTH', '12', [
                        ['value' => '12', 'label' => 'LIB_MBLOCKS_OPT_COL_12'],
                        ['value' => '6', 'label' => 'LIB_MBLOCKS_OPT_COL_6'],
                        ['value' => '4', 'label' => 'LIB_MBLOCKS_OPT_COL_4'],
                        ['value' => '8', 'label' => 'LIB_MBLOCKS_OPT_COL_8'],
                    ]),
                    self::text('placeholder', 'LIB_MBLOCKS_FIELD_PLACEHOLDER'),
                    self::text('default_value', 'LIB_MBLOCKS_FIELD_DEFAULT_VALUE'),
                    self::textarea('options_list', 'LIB_MBLOCKS_FIELD_OPTIONS_LIST'),
                    self::text('min_val', 'LIB_MBLOCKS_FIELD_MIN_VAL'),
                    self::text('max_val', 'LIB_MBLOCKS_FIELD_MAX_VAL'),
                    self::text('step_val', 'LIB_MBLOCKS_FIELD_STEP_VAL'),
                    self::text('accept_ext', 'LIB_MBLOCKS_FIELD_ACCEPT_EXT', '.pdf,.jpg,.jpeg,.png,.webp,.docx'),
                    self::checkbox('multiple', 'LIB_MBLOCKS_FIELD_MULTIPLE', '0'),
                    self::checkbox('required', 'LIB_MBLOCKS_FIELD_REQUIRED', '1'),
                ]),
            ]),
            'newsletter' => self::def($cat, $catLbl, 'fa-solid fa-paper-plane', 'LIB_MBLOCKS_BLK_NEWSLETTER', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::textarea('text', 'LIB_MBLOCKS_FIELD_TEXT'),
                self::text('list_id', 'LIB_MBLOCKS_FIELD_MAILCHIMP_LIST'),
                self::text('btn_text', 'LIB_MBLOCKS_FIELD_BTN_TEXT'),
            ]),
            'contactdetails' => self::def($cat, $catLbl, 'fa-solid fa-address-card', 'LIB_MBLOCKS_BLK_CONTACTDETAILS', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::text('address', 'LIB_MBLOCKS_FIELD_ADDRESS'),
                self::text('phone', 'LIB_MBLOCKS_FIELD_PHONE'),
                self::text('email', 'LIB_MBLOCKS_FIELD_EMAIL'),
            ]),
            'hours' => self::def($cat, $catLbl, 'fa-regular fa-clock', 'LIB_MBLOCKS_BLK_HOURS', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::checkbox('show_live', 'LIB_MBLOCKS_FIELD_SHOW_LIVE_BADGE', '1'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_DAYS', [
                    self::select('day', 'LIB_MBLOCKS_FIELD_DAY', '1', [
                        ['value' => '1', 'label' => 'LIB_MBLOCKS_DAY_MON'],
                        ['value' => '2', 'label' => 'LIB_MBLOCKS_DAY_TUE'],
                        ['value' => '3', 'label' => 'LIB_MBLOCKS_DAY_WED'],
                        ['value' => '4', 'label' => 'LIB_MBLOCKS_DAY_THU'],
                        ['value' => '5', 'label' => 'LIB_MBLOCKS_DAY_FRI'],
                        ['value' => '6', 'label' => 'LIB_MBLOCKS_DAY_SAT'],
                        ['value' => '0', 'label' => 'LIB_MBLOCKS_DAY_SUN'],
                    ]),
                    self::text('open', 'LIB_MBLOCKS_FIELD_OPEN_TIME', '09:00'),
                    self::text('close', 'LIB_MBLOCKS_FIELD_CLOSE_TIME', '18:00'),
                ]),
            ]),
            'map' => self::def($cat, $catLbl, 'fa-solid fa-map-location-dot', 'LIB_MBLOCKS_BLK_MAP', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::text('address', 'LIB_MBLOCKS_FIELD_MAP_ADDRESS'),
                self::text('map_url', 'LIB_MBLOCKS_FIELD_MAP_URL'),
                self::select('provider', 'LIB_MBLOCKS_FIELD_PROVIDER', 'gmaps', [
                    ['value' => 'gmaps', 'label' => 'LIB_MBLOCKS_OPT_GMAPS'],
                    ['value' => 'osm', 'label' => 'LIB_MBLOCKS_OPT_OSM'],
                ]),
                self::select('ratio', 'LIB_MBLOCKS_FIELD_RATIO', '16x9', [
                    ['value' => '16x9', 'label' => '16:9'],
                    ['value' => '21x9', 'label' => '21:9'],
                    ['value' => '4x3', 'label' => '4:3'],
                    ['value' => '1x1', 'label' => '1:1'],
                    ['value' => 'fixed', 'label' => 'LIB_MBLOCKS_OPT_RATIO_FIXED'],
                ]),
                self::number('height', 'LIB_MBLOCKS_FIELD_HEIGHT', '400'),
                self::number('zoom', 'LIB_MBLOCKS_FIELD_ZOOM', '15'),
                self::text('lat', 'LIB_MBLOCKS_FIELD_LATITUDE'),
                self::text('lng', 'LIB_MBLOCKS_FIELD_LONGITUDE'),
                self::text('label', 'LIB_MBLOCKS_FIELD_LABEL'),
                self::select('require_consent', 'LIB_MBLOCKS_FIELD_REQUIRE_CONSENT', 'auto', [
                    ['value' => 'auto', 'label' => 'LIB_MBLOCKS_OPT_CONSENT_AUTO'],
                    ['value' => '0', 'label' => 'LIB_MBLOCKS_OPT_CONSENT_DIRECT'],
                    ['value' => '1', 'label' => 'LIB_MBLOCKS_OPT_CONSENT_GATE'],
                ]),
            ]),
            'social' => self::def($cat, $catLbl, 'fa-solid fa-share-nodes', 'LIB_MBLOCKS_BLK_SOCIAL', [
                self::text('title', 'LIB_MBLOCKS_FIELD_TITLE'),
                self::repeater('items', 'LIB_MBLOCKS_FIELD_LINKS', [
                    self::text('label', 'LIB_MBLOCKS_FIELD_LABEL'),
                    self::text('icon', 'LIB_MBLOCKS_FIELD_ICON_CLASS', 'fa-brands fa-instagram'),
                    self::text('url', 'LIB_MBLOCKS_FIELD_URL'),
                ]),
            ]),
        ];
    }

    /**
     * @param array<int, array<string, mixed>> $fields
     * @return array<string, mixed>
     */
    private static function def(string $category, string $categoryLabel, string $icon, string $label, array $fields): array
    {
        return [
            'category'      => $category,
            'categoryLabel' => $categoryLabel,
            'icon'          => $icon,
            'label'         => $label,
            'fields'        => $fields,
        ];
    }

    private static function text(string $name, string $label, string $default = ''): array
    {
        return ['name' => $name, 'type' => 'text', 'label' => $label, 'default' => $default];
    }

    private static function textarea(string $name, string $label, string $default = ''): array
    {
        return ['name' => $name, 'type' => 'textarea', 'label' => $label, 'default' => $default];
    }

    private static function code(string $name, string $label, string $default = ''): array
    {
        return ['name' => $name, 'type' => 'code', 'label' => $label, 'default' => $default, 'rows' => 7];
    }

    private static function number(string $name, string $label, string $default = '0'): array
    {
        return ['name' => $name, 'type' => 'number', 'label' => $label, 'default' => $default];
    }

    private static function checkbox(string $name, string $label, string $default = '0'): array
    {
        return ['name' => $name, 'type' => 'checkbox', 'label' => $label, 'default' => $default];
    }

    /**
     * @param array<int, array{value:string,label:string}> $options
     */
    private static function select(string $name, string $label, string $default, array $options): array
    {
        return ['name' => $name, 'type' => 'select', 'label' => $label, 'default' => $default, 'options' => $options];
    }

    /**
     * @param array<int, array<string, mixed>> $fields
     */
    private static function repeater(string $name, string $label, array $fields): array
    {
        return ['name' => $name, 'type' => 'repeater', 'label' => $label, 'fields' => $fields];
    }

    /**
     * @return array<int, array{value:string,label:string}>
     */
    private static function bsVariants(): array
    {
        return [
            ['value' => 'primary', 'label' => 'LIB_MBLOCKS_VAR_PRIMARY'],
            ['value' => 'secondary', 'label' => 'LIB_MBLOCKS_VAR_SECONDARY'],
            ['value' => 'success', 'label' => 'LIB_MBLOCKS_VAR_SUCCESS'],
            ['value' => 'danger', 'label' => 'LIB_MBLOCKS_VAR_DANGER'],
            ['value' => 'warning', 'label' => 'LIB_MBLOCKS_VAR_WARNING'],
            ['value' => 'info', 'label' => 'LIB_MBLOCKS_VAR_INFO'],
            ['value' => 'light', 'label' => 'LIB_MBLOCKS_VAR_LIGHT'],
            ['value' => 'dark', 'label' => 'LIB_MBLOCKS_VAR_DARK'],
        ];
    }

    /**
     * @return array<int, array{value:string,label:string}>
     */
    private static function headingLevels(): array
    {
        return [
            ['value' => 'h1', 'label' => 'LIB_MBLOCKS_H1'],
            ['value' => 'h2', 'label' => 'LIB_MBLOCKS_H2'],
            ['value' => 'h3', 'label' => 'LIB_MBLOCKS_H3'],
            ['value' => 'h4', 'label' => 'LIB_MBLOCKS_H4'],
            ['value' => 'h5', 'label' => 'LIB_MBLOCKS_H5'],
            ['value' => 'h6', 'label' => 'LIB_MBLOCKS_H6'],
            ['value' => 'p', 'label' => 'LIB_MBLOCKS_PLAIN_TEXT'],
        ];
    }

    /**
     * @return array<int, array{value:string,label:string}>
     */
    private static function headingLooks(): array
    {
        return [
            ['value' => 'display-4', 'label' => 'LIB_MBLOCKS_LOOK_DISPLAY'],
            ['value' => 'h1', 'label' => 'LIB_MBLOCKS_H1'],
            ['value' => 'h2', 'label' => 'LIB_MBLOCKS_H2'],
            ['value' => 'h3', 'label' => 'LIB_MBLOCKS_H3'],
            ['value' => 'h4', 'label' => 'LIB_MBLOCKS_H4'],
            ['value' => 'h5', 'label' => 'LIB_MBLOCKS_H5'],
            ['value' => 'h6', 'label' => 'LIB_MBLOCKS_H6'],
        ];
    }
}
