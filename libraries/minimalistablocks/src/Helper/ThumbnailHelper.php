<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Library
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Library\MinimalistaBlocks\Helper;

\defined('_JEXEC') or die;

/**
 * Generates lightweight theme-adaptive SVG wireframe thumbnails for Bootstrap presets and block types.
 */
final class ThumbnailHelper
{
    public static function render(string $id): string
    {
        $shapes = self::resolveShapes(strtolower(trim($id)));

        return '<svg viewBox="0 0 220 96" class="mb-xtd-thumb-svg" role="img" aria-hidden="true">' . $shapes . '</svg>';
    }

    private static function resolveShapes(string $id): string
    {
        return match ($id) {
            'grid-2', 'bs_row' => self::box(14, 14, 92, 68, 'card') . self::line(24, 28, 60) . self::line(24, 42, 70) .
                self::box(114, 14, 92, 68, 'card') . self::line(124, 28, 60) . self::line(124, 42, 70),

            'grid-3' => self::box(14, 14, 58, 68, 'card') . self::line(22, 30, 40) .
                self::box(81, 14, 58, 68, 'card') . self::line(89, 30, 40) .
                self::box(148, 14, 58, 68, 'card') . self::line(156, 30, 40),

            'grid-4', 'bs_grid', 'logos', 'gallery', 'flickr' => self::box(14, 16, 42, 64, 'card') .
                self::box(64, 16, 42, 64, 'card') .
                self::box(114, 16, 42, 64, 'card') .
                self::box(164, 16, 42, 64, 'card'),

            'grid-8-4' => self::box(14, 14, 126, 68, 'card') . self::line(26, 30, 88) . self::line(26, 44, 100) .
                self::box(148, 14, 58, 68, 'accent') . self::line(156, 30, 40),

            'stacks', 'features', 'steps' => self::box(24, 12, 172, 22, 'card') .
                self::box(24, 40, 82, 42, 'card') .
                self::box(114, 40, 82, 42, 'accent'),

            'ratio-16x9', 'map', 'video', 'facebook' => self::box(26, 12, 168, 72, 'card') .
                '<polygon points="98,34 98,62 126,48" class="mb-svg-accent"/>',

            'hero', 'cta', 'slideshow' => self::box(14, 10, 192, 76, 'card') .
                self::line(30, 28, 110, true) . self::line(30, 44, 140) . self::box(30, 58, 56, 16, 'accent'),

            'accordion', 'bs_accordion' => self::box(20, 10, 180, 34, 'card') .
                self::line(30, 22, 95, true) . self::line(30, 34, 130) .
                self::box(20, 48, 180, 16, 'card') . self::line(30, 56, 85) .
                self::box(20, 68, 180, 16, 'card') . self::line(30, 76, 75),

            'alert', 'bs_alert' => self::box(18, 22, 184, 52, 'card') .
                self::box(28, 34, 12, 12, 'accent') . self::line(48, 40, 95, true) . self::line(28, 56, 140) .
                self::line(184, 34, 8),

            'badges' => self::box(22, 34, 42, 24, 'accent') .
                self::box(72, 34, 42, 24, 'card') .
                self::box(122, 34, 36, 24, 'accent') .
                self::box(164, 34, 34, 24, 'card'),

            'breadcrumb', 'bs_breadcrumb' => self::box(18, 30, 184, 36, 'card') .
                self::box(28, 42, 34, 12, 'accent') . self::line(70, 48, 8) .
                self::box(86, 42, 38, 12, 'card') . self::line(132, 48, 8) .
                self::box(148, 42, 40, 12, 'card'),

            'button-group', 'button' => self::box(28, 32, 54, 32, 'accent') .
                self::box(84, 32, 54, 32, 'card') .
                self::box(140, 32, 54, 32, 'card'),

            'cards-grid', 'bs_cards', 'cards', 'team', 'testimonials', 'pricing', 'articles' =>
                self::box(14, 12, 58, 72, 'card') . self::box(20, 18, 46, 22, 'soft') . self::line(20, 50, 40) . self::box(20, 64, 36, 12, 'accent') .
                self::box(81, 12, 58, 72, 'card') . self::box(87, 18, 46, 22, 'soft') . self::line(87, 50, 40) . self::box(87, 64, 36, 12, 'accent') .
                self::box(148, 12, 58, 72, 'card') . self::box(154, 18, 46, 22, 'soft') . self::line(154, 50, 40) . self::box(154, 64, 36, 12, 'accent'),

            'card-horizontal' => self::box(18, 16, 184, 64, 'card') .
                self::box(24, 22, 58, 52, 'soft') .
                self::line(92, 34, 86, true) . self::line(92, 48, 96) . self::box(92, 58, 46, 14, 'accent'),

            'card-overlay', 'image', 'bs_figure' => self::box(18, 12, 184, 72, 'soft') .
                '<circle cx="164" cy="30" r="9" class="mb-svg-accent"/>' .
                '<polyline points="26,76 74,44 114,68 148,50 194,76" class="mb-svg-stroke"/>' .
                self::line(28, 28, 84, true),

            'carousel', 'bs_carousel', 'marquee' => self::box(24, 12, 172, 62, 'card') .
                '<polyline points="38,38 30,43 38,48" class="mb-svg-stroke"/>' .
                '<polyline points="182,38 190,43 182,48" class="mb-svg-stroke"/>' .
                self::line(64, 38, 92, true) . self::line(78, 52, 64) .
                '<circle cx="98" cy="84" r="3.5" class="mb-svg-accent"/><circle cx="110" cy="84" r="3" class="mb-svg-soft"/><circle cx="122" cy="84" r="3" class="mb-svg-soft"/>',

            'collapse', 'bs_collapse' => self::box(24, 14, 68, 22, 'accent') .
                self::box(24, 42, 172, 42, 'card') . self::line(36, 56, 130) . self::line(36, 68, 100),

            'dropdown' => self::box(28, 12, 76, 22, 'accent') .
                self::box(28, 38, 118, 48, 'card') . self::line(38, 50, 82) . self::line(38, 62, 72) . self::line(38, 74, 90),

            'list-group', 'bs_listgroup', 'events', 'hours', 'contactdetails', 'social' =>
                self::box(20, 12, 180, 22, 'card') . self::line(30, 23, 95) . self::box(170, 17, 20, 12, 'accent') .
                self::box(20, 36, 180, 22, 'card') . self::line(30, 47, 80) . self::box(170, 41, 20, 12, 'accent') .
                self::box(20, 60, 180, 22, 'card') . self::line(30, 71, 105) . self::box(170, 65, 20, 12, 'accent'),

            'modal', 'bs_modal' => self::box(14, 10, 192, 76, 'soft') .
                self::box(46, 18, 128, 60, 'card') .
                self::line(58, 30, 70, true) . self::line(58, 46, 98) . self::box(122, 58, 42, 14, 'accent'),

            'navbar' => self::box(14, 24, 192, 48, 'card') .
                self::box(24, 38, 34, 20, 'accent') .
                self::line(72, 48, 32) . self::line(114, 48, 32) . self::line(156, 48, 32),

            'nav-tabs', 'bs_tabs', 'tabs' => self::box(20, 12, 50, 18, 'accent') .
                self::box(74, 14, 50, 16, 'card') . self::box(128, 14, 50, 16, 'card') .
                self::box(20, 30, 180, 54, 'card') . self::line(32, 46, 130) . self::line(32, 60, 105),

            'nav-pills' => self::box(20, 12, 52, 18, 'accent') .
                self::box(78, 12, 52, 18, 'card') . self::box(136, 12, 52, 18, 'card') .
                self::box(20, 36, 180, 48, 'card') . self::line(32, 52, 120) . self::line(32, 66, 95),

            'offcanvas', 'bs_offcanvas' => self::box(14, 10, 192, 76, 'soft') .
                self::box(122, 10, 84, 76, 'card') .
                self::line(132, 26, 54, true) . self::line(132, 42, 62) . self::line(132, 56, 52),

            'pagination' => self::box(38, 34, 28, 28, 'card') .
                self::box(68, 34, 28, 28, 'card') .
                self::box(98, 34, 28, 28, 'accent') .
                self::box(128, 34, 28, 28, 'card') .
                self::box(158, 34, 28, 28, 'card'),

            'placeholders' => self::box(20, 16, 180, 64, 'card') .
                self::box(32, 28, 95, 10, 'soft') . self::box(32, 46, 140, 8, 'soft') . self::box(32, 60, 110, 8, 'soft'),

            'popover-tooltip' => self::box(24, 14, 118, 34, 'card') .
                self::line(34, 26, 80, true) . self::line(34, 38, 96) .
                self::box(48, 56, 72, 24, 'accent'),

            'progress', 'bs_progress' => self::box(22, 24, 176, 16, 'soft') .
                self::box(22, 24, 112, 16, 'accent') .
                self::box(22, 52, 176, 16, 'soft') .
                self::box(22, 52, 78, 16, 'accent'),

            'spinners-toast', 'bs_toast' => '<circle cx="44" cy="48" r="16" class="mb-svg-stroke"/>' .
                self::box(78, 22, 122, 52, 'card') . self::line(88, 36, 75, true) . self::line(88, 54, 96),

            'table-figure', 'bs_table', 'table' => self::box(18, 12, 184, 72, 'card') .
                self::box(18, 12, 184, 20, 'accent') .
                '<line x1="18" y1="50" x2="202" y2="50" class="mb-svg-stroke"/>' .
                '<line x1="18" y1="68" x2="202" y2="68" class="mb-svg-stroke"/>' .
                '<line x1="80" y1="12" x2="80" y2="84" class="mb-svg-stroke"/>' .
                '<line x1="142" y1="12" x2="142" y2="84" class="mb-svg-stroke"/>',

            'charts', 'counters', 'countdown' => self::box(18, 14, 184, 68, 'card') .
                self::box(38, 44, 24, 28, 'accent') .
                self::box(78, 28, 24, 44, 'accent') .
                self::box(118, 36, 24, 36, 'accent') .
                self::box(158, 22, 24, 50, 'accent'),

            'form', 'newsletter' => self::box(20, 10, 180, 76, 'card') .
                self::box(32, 20, 156, 16, 'soft') .
                self::box(32, 42, 156, 16, 'soft') .
                self::box(32, 64, 68, 14, 'accent'),

            'heading', 'text', 'bs_raw' => self::box(18, 14, 184, 68, 'card') .
                self::line(30, 30, 118, true) . self::line(30, 48, 152) . self::line(30, 62, 126),

            'divider' => '<line x1="20" y1="48" x2="200" y2="48" class="mb-svg-stroke"/>' .
                '<circle cx="110" cy="48" r="10" class="mb-svg-accent"/>',

            default => self::box(22, 14, 176, 68, 'card') .
                self::box(34, 26, 36, 44, 'accent') .
                self::line(82, 34, 96, true) . self::line(82, 50, 84) . self::line(82, 62, 64),
        };
    }

    private static function box(int $x, int $y, int $w, int $h, string $variant): string
    {
        $cls = match ($variant) {
            'accent' => 'mb-svg-accent',
            'soft'   => 'mb-svg-soft',
            default  => 'mb-svg-card',
        };

        return '<rect x="' . $x . '" y="' . $y . '" width="' . $w . '" height="' . $h . '" rx="4" class="' . $cls . '"/>';
    }

    private static function line(int $x, int $y, int $w, bool $bold = false): string
    {
        $h   = $bold ? 6 : 4;
        $cls = $bold ? 'mb-svg-text-strong' : 'mb-svg-text';

        return '<rect x="' . $x . '" y="' . $y . '" width="' . $w . '" height="' . $h . '" rx="2" class="' . $cls . '"/>';
    }
}
