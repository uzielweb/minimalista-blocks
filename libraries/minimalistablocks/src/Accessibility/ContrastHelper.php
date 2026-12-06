<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Library
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Library\MinimalistaBlocks\Accessibility;

\defined('_JEXEC') or die;

/**
 * WCAG 2.2 AA contrast ratio helper.
 */
final class ContrastHelper
{
    /**
     * Parse a hex color (#RGB or #RRGGBB) into RGB tuple.
     *
     * @return array{0:int,1:int,2:int}|null
     */
    public static function parseHex(string $hex): ?array
    {
        $clean = ltrim(trim($hex), '#');
        if (\strlen($clean) === 3 && ctype_xdigit($clean)) {
            $clean = $clean[0] . $clean[0] . $clean[1] . $clean[1] . $clean[2] . $clean[2];
        }
        if (\strlen($clean) !== 6 || !ctype_xdigit($clean)) {
            return null;
        }

        return [
            hexdec(substr($clean, 0, 2)),
            hexdec(substr($clean, 2, 2)),
            hexdec(substr($clean, 4, 2)),
        ];
    }

    /**
     * Calculate relative luminance according to WCAG 2.2.
     */
    public static function relativeLuminance(string $hex): ?float
    {
        $rgb = self::parseHex($hex);
        if ($rgb === null) {
            return null;
        }

        $channels = array_map(static function (int $channel): float {
            $srgb = $channel / 255.0;

            return $srgb <= 0.03928 ? $srgb / 12.92 : (($srgb + 0.055) / 1.055) ** 2.4;
        }, $rgb);

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }

    /**
     * Calculate contrast ratio between two hex colors.
     */
    public static function contrastRatio(string $hexA, string $hexB): float
    {
        $lumA = self::relativeLuminance($hexA);
        $lumB = self::relativeLuminance($hexB);
        if ($lumA === null || $lumB === null) {
            return 21.0;
        }

        $lighter = max($lumA, $lumB);
        $darker  = min($lumA, $lumB);

        return ($lighter + 0.05) / ($darker + 0.05);
    }

    /**
     * Pick accessible foreground (#111111 or #ffffff) against a background hex color.
     */
    public static function pickReadableText(string $bgHex): string
    {
        $darkRatio  = self::contrastRatio($bgHex, '#111111');
        $lightRatio = self::contrastRatio($bgHex, '#ffffff');

        return $lightRatio >= $darkRatio ? '#ffffff' : '#111111';
    }

    /**
     * Ensure chosen foreground color meets WCAG AA (4.5:1), otherwise return auto-readable color.
     */
    public static function enforceAccessibleText(string $bgHex, string $fgHex, float $minRatio = 4.5): string
    {
        if (self::parseHex($bgHex) === null) {
            return self::parseHex($fgHex) !== null ? $fgHex : '';
        }

        if (self::parseHex($fgHex) !== null && self::contrastRatio($bgHex, $fgHex) >= $minRatio) {
            return $fgHex;
        }

        return self::pickReadableText($bgHex);
    }
}
