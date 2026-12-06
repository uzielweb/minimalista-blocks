<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Library
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Library\MinimalistaBlocks\Svg;

\defined('_JEXEC') or die;

/**
 * 7 accessible vector section divider shapes.
 */
final class DividerSvgHelper
{
    public const SHAPES = [
        'soft-wave'    => 'M0,40 C320,100 680,-10 1000,45 C1180,75 1320,55 1440,35 L1440,100 L0,100 Z',
        'gentle-curve' => 'M0,100 Q720,0 1440,100 L1440,100 L0,100 Z',
        'slant'        => 'M0,85 L1440,10 L1440,100 L0,100 Z',
        'steps'        => 'M0,80 L360,80 L360,55 L720,55 L720,30 L1080,30 L1080,10 L1440,10 L1440,100 L0,100 Z',
        'rooftops'     => 'M0,90 L180,25 L360,80 L540,20 L720,75 L900,15 L1080,70 L1260,25 L1440,85 L1440,100 L0,100 Z',
        'leaves'       => 'M0,70 C180,10 360,90 540,45 C720,5 900,85 1080,40 C1220,10 1340,65 1440,35 L1440,100 L0,100 Z',
        'torn-paper'   => 'M0,62 L90,48 L180,70 L280,38 L370,66 L460,42 L560,72 L660,34 L760,64 L860,44 L960,74 L1060,36 L1160,68 L1260,40 L1360,62 L1440,48 L1440,100 L0,100 Z',
    ];

    public static function render(
        string $shape = 'soft-wave',
        string $height = 'md',
        bool $invert = false,
        bool $mirror = false,
        string $color = ''
    ): string {
        $path    = self::SHAPES[$shape] ?? self::SHAPES['soft-wave'];
        $px      = match ($height) {
            'sm' => '36px',
            'lg' => '104px',
            default => '64px',
        };
        $classes = ['mblock-divider-svg'];
        if ($invert) {
            $classes[] = 'mblock-divider-svg--invert';
        }
        if ($mirror) {
            $classes[] = 'mblock-divider-svg--mirror';
        }

        $styleVars = '--mb-divider-height:' . $px . ';';
        if ($color !== '') {
            $styleVars .= '--mb-divider-color:' . htmlspecialchars($color, \ENT_QUOTES, 'UTF-8') . ';';
        }

        return '<div class="' . implode(' ', $classes) . '" style="' . $styleVars . '" aria-hidden="true">'
            . '<svg viewBox="0 0 1440 100" preserveAspectRatio="none" focusable="false">'
            . '<path d="' . $path . '"/>'
            . '</svg></div>';
    }
}
