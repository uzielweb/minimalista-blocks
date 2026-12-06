<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Library
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Library\MinimalistaBlocks\Svg;

use Joomla\CMS\Language\Text;

\defined('_JEXEC') or die;

/**
 * Server-side accessible SVG chart generator (zero external JS chart libraries).
 */
final class ChartSvgHelper
{
    private const PALETTE = ['#0d6efd', '#198754', '#dc3545', '#fd7e14', '#6f42c1', '#0dcaf0'];

    /**
     * Parse lines formatted as "Label, Value" or "Label; Value".
     *
     * @return array<int, array{label:string,value:float}>
     */
    public static function parseTabularData(string $raw): array
    {
        $rows  = [];
        $lines = preg_split('/\r\n|\r|\n/', trim($raw)) ?: [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = str_contains($line, ';') ? explode(';', $line, 2) : explode(',', $line, 2);
            $label = trim($parts[0] ?? '');
            $val   = (float) str_replace(',', '.', trim($parts[1] ?? '0'));
            if ($label !== '') {
                $rows[] = ['label' => $label, 'value' => $val];
            }
        }

        return $rows;
    }

    public static function render(string $type, string $rawData, string $caption = '', bool $showTable = true): string
    {
        $rows = self::parseTabularData($rawData);
        if ($rows === []) {
            return '<p class="text-muted">' . htmlspecialchars(Text::_('LIB_MBLOCKS_NO_DATA'), \ENT_QUOTES, 'UTF-8') . '</p>';
        }

        $svg = match ($type) {
            'bar-horizontal' => self::renderHorizontalBars($rows, $caption),
            'line'           => self::renderLine($rows, $caption),
            'pie', 'donut'   => self::renderPie($rows, $caption, $type === 'donut'),
            default          => self::renderVerticalBars($rows, $caption),
        };

        $out = '<figure class="mblock-chart-figure mb-0">' . $svg;
        if ($caption !== '') {
            $out .= '<figcaption class="small text-muted mt-2">' . htmlspecialchars($caption, \ENT_QUOTES, 'UTF-8') . '</figcaption>';
        }
        $out .= '</figure>';

        if ($showTable) {
            $out .= self::renderAccessibleTable($rows, $caption);
        }

        return $out;
    }

    /**
     * @param array<int, array{label:string,value:float}> $rows
     */
    private static function renderVerticalBars(array $rows, string $caption): string
    {
        $max   = max(1.0, max(array_column($rows, 'value')));
        $count = \count($rows);
        $w     = 640;
        $h     = 300;
        $pad   = 44;
        $slot  = ($w - $pad * 2) / max(1, $count);
        $barW  = max(14.0, $slot * 0.62);

        $shapes = '';
        foreach ($rows as $i => $row) {
            $color  = self::PALETTE[$i % \count(self::PALETTE)];
            $barH   = ($row['value'] / $max) * ($h - $pad * 2);
            $x      = $pad + $i * $slot + ($slot - $barW) / 2;
            $y      = ($h - $pad) - $barH;
            $label  = htmlspecialchars($row['label'], \ENT_QUOTES, 'UTF-8');
            $valStr = htmlspecialchars((string) $row['value'], \ENT_QUOTES, 'UTF-8');

            $shapes .= '<rect x="' . round($x, 1) . '" y="' . round($y, 1) . '" width="' . round($barW, 1) . '" height="' . round($barH, 1) . '" rx="4" fill="' . $color . '"/>';
            $shapes .= '<text x="' . round($x + $barW / 2, 1) . '" y="' . round($y - 6, 1) . '" text-anchor="middle" font-size="12" fill="currentColor">' . $valStr . '</text>';
            $shapes .= '<text x="' . round($x + $barW / 2, 1) . '" y="' . ($h - 18) . '" text-anchor="middle" font-size="12" fill="currentColor">' . $label . '</text>';
        }

        return self::wrapSvg($w, $h, $caption, $shapes);
    }

    /**
     * @param array<int, array{label:string,value:float}> $rows
     */
    private static function renderHorizontalBars(array $rows, string $caption): string
    {
        $max    = max(1.0, max(array_column($rows, 'value')));
        $rowH   = 40;
        $w      = 640;
        $h      = max(120, \count($rows) * $rowH + 30);
        $labelW = 150;
        $barMax = $w - $labelW - 70;

        $shapes = '';
        foreach ($rows as $i => $row) {
            $color  = self::PALETTE[$i % \count(self::PALETTE)];
            $barW   = ($row['value'] / $max) * $barMax;
            $y      = 20 + $i * $rowH;
            $label  = htmlspecialchars($row['label'], \ENT_QUOTES, 'UTF-8');
            $valStr = htmlspecialchars((string) $row['value'], \ENT_QUOTES, 'UTF-8');

            $shapes .= '<text x="10" y="' . ($y + 18) . '" font-size="13" fill="currentColor">' . $label . '</text>';
            $shapes .= '<rect x="' . $labelW . '" y="' . $y . '" width="' . round($barW, 1) . '" height="24" rx="4" fill="' . $color . '"/>';
            $shapes .= '<text x="' . round($labelW + $barW + 8, 1) . '" y="' . ($y + 18) . '" font-size="12" fill="currentColor">' . $valStr . '</text>';
        }

        return self::wrapSvg($w, $h, $caption, $shapes);
    }

    /**
     * @param array<int, array{label:string,value:float}> $rows
     */
    private static function renderLine(array $rows, string $caption): string
    {
        $max   = max(1.0, max(array_column($rows, 'value')));
        $w     = 640;
        $h     = 280;
        $pad   = 44;
        $count = \count($rows);
        $step  = $count > 1 ? ($w - $pad * 2) / ($count - 1) : 0;

        $points = [];
        $dots   = '';
        foreach ($rows as $i => $row) {
            $x      = $pad + $i * $step;
            $y      = ($h - $pad) - (($row['value'] / $max) * ($h - $pad * 2));
            $points[] = round($x, 1) . ',' . round($y, 1);
            $label  = htmlspecialchars($row['label'], \ENT_QUOTES, 'UTF-8');
            $dots  .= '<circle cx="' . round($x, 1) . '" cy="' . round($y, 1) . '" r="5" fill="' . self::PALETTE[0] . '"/>';
            $dots  .= '<text x="' . round($x, 1) . '" y="' . ($h - 14) . '" text-anchor="middle" font-size="12" fill="currentColor">' . $label . '</text>';
        }

        $polyline = '<polyline fill="none" stroke="' . self::PALETTE[0] . '" stroke-width="3" points="' . implode(' ', $points) . '"/>';

        return self::wrapSvg($w, $h, $caption, $polyline . $dots);
    }

    /**
     * @param array<int, array{label:string,value:float}> $rows
     */
    private static function renderPie(array $rows, string $caption, bool $donut): string
    {
        $total = max(0.001, array_sum(array_map(static fn (array $r): float => max(0.0, $r['value']), $rows)));
        $w     = 520;
        $h     = 260;
        $cx    = 130;
        $cy    = 130;
        $r     = 96;
        $angle = -M_PI / 2;

        $shapes = '';
        foreach ($rows as $i => $row) {
            $val    = max(0.0, $row['value']);
            $slice  = ($val / $total) * 2 * M_PI;
            $x1     = $cx + $r * cos($angle);
            $y1     = $cy + $r * sin($angle);
            $angle += $slice;
            $x2     = $cx + $r * cos($angle);
            $y2     = $cy + $r * sin($angle);
            $large  = $slice > M_PI ? 1 : 0;
            $color  = self::PALETTE[$i % \count(self::PALETTE)];

            $d = sprintf(
                'M %.2f %.2f L %.2f %.2f A %.2f %.2f 0 %d 1 %.2f %.2f Z',
                $cx,
                $cy,
                $x1,
                $y1,
                $r,
                $r,
                $large,
                $x2,
                $y2
            );
            $shapes .= '<path d="' . $d . '" fill="' . $color . '"/>';

            $ly      = 36 + $i * 26;
            $label   = htmlspecialchars($row['label'] . ' (' . $val . ')', \ENT_QUOTES, 'UTF-8');
            $shapes .= '<rect x="265" y="' . ($ly - 12) . '" width="14" height="14" rx="2" fill="' . $color . '"/>';
            $shapes .= '<text x="288" y="' . $ly . '" font-size="13" fill="currentColor">' . $label . '</text>';
        }

        if ($donut) {
            $shapes .= '<circle cx="' . $cx . '" cy="' . $cy . '" r="48" fill="var(--mb-surface, #ffffff)"/>';
        }

        return self::wrapSvg($w, $h, $caption, $shapes);
    }

    private static function wrapSvg(int $w, int $h, string $caption, string $inner): string
    {
        $title = $caption !== '' ? htmlspecialchars($caption, \ENT_QUOTES, 'UTF-8') : htmlspecialchars(Text::_('LIB_MBLOCKS_CHART_LABEL'), \ENT_QUOTES, 'UTF-8');

        return '<svg class="mblock-chart-svg" viewBox="0 0 ' . $w . ' ' . $h . '" role="img" aria-label="' . $title . '">'
            . '<title>' . $title . '</title>'
            . $inner
            . '</svg>';
    }

    /**
     * @param array<int, array{label:string,value:float}> $rows
     */
    private static function renderAccessibleTable(array $rows, string $caption): string
    {
        $html = '<div class="table-responsive mt-3"><table class="table table-sm table-striped mb-0">';
        if ($caption !== '') {
            $html .= '<caption class="visually-hidden">' . htmlspecialchars($caption, \ENT_QUOTES, 'UTF-8') . '</caption>';
        }
        $html .= '<thead><tr><th>' . htmlspecialchars(Text::_('LIB_MBLOCKS_CHART_COL_LABEL'), \ENT_QUOTES, 'UTF-8') . '</th>'
            . '<th class="text-end">' . htmlspecialchars(Text::_('LIB_MBLOCKS_CHART_COL_VALUE'), \ENT_QUOTES, 'UTF-8') . '</th></tr></thead><tbody>';

        foreach ($rows as $row) {
            $html .= '<tr><td>' . htmlspecialchars($row['label'], \ENT_QUOTES, 'UTF-8') . '</td>'
                . '<td class="text-end">' . htmlspecialchars((string) $row['value'], \ENT_QUOTES, 'UTF-8') . '</td></tr>';
        }

        return $html . '</tbody></table></div>';
    }
}
