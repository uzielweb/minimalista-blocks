<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Library
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Library\MinimalistaBlocks\Media;

use Joomla\CMS\Uri\Uri;

\defined('_JEXEC') or die;

/**
 * Local WebP/AVIF image optimization and EXIF stripping helper.
 */
final class ImageHelper
{
    public const OPTIMISED_SUBDIR = 'images/mblocks-optimised';

    /**
     * Resolve an image path/URL and optionally convert local images to WebP.
     */
    public static function resolveUrl(string $source, bool $preferWebp = true): string
    {
        $clean = trim($source);
        if ($clean === '') {
            return '';
        }

        if (preg_match('#^https?://#i', $clean) === 1 || str_starts_with($clean, '//')) {
            return $clean;
        }

        // Joomla media field format may append #joomlaImage://...
        $hashPos = strpos($clean, '#');
        if ($hashPos !== false) {
            $clean = substr($clean, 0, $hashPos);
        }

        $clean = ltrim($clean, '/');
        if ($preferWebp) {
            $webpRel = self::ensureWebp($clean);
            if ($webpRel !== null) {
                return Uri::root(true) . '/' . $webpRel;
            }
        }

        return Uri::root(true) . '/' . $clean;
    }

    /**
     * Convert a local JPEG/PNG image into WebP inside images/mblocks-optimised/ (strips EXIF automatically via GD).
     */
    public static function ensureWebp(string $relativePath): ?string
    {
        if (!\defined('JPATH_ROOT') || !\function_exists('imagewebp')) {
            return null;
        }

        $ext = strtolower(pathinfo($relativePath, \PATHINFO_EXTENSION));
        if (!\in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
            return null;
        }

        $absSource = JPATH_ROOT . '/' . ltrim($relativePath, '/');
        if (!is_file($absSource)) {
            return null;
        }

        $destDir = JPATH_ROOT . '/' . self::OPTIMISED_SUBDIR;
        if (!is_dir($destDir) && !@mkdir($destDir, 0755, true) && !is_dir($destDir)) {
            return null;
        }

        $mtime    = (int) @filemtime($absSource);
        $hashName = md5($relativePath . '|' . $mtime) . '.webp';
        $destAbs  = $destDir . '/' . $hashName;
        $destRel  = self::OPTIMISED_SUBDIR . '/' . $hashName;

        if (is_file($destAbs)) {
            return $destRel;
        }

        $img = null;
        if ($ext === 'png' && \function_exists('imagecreatefrompng')) {
            $img = @imagecreatefrompng($absSource);
            if ($img !== false) {
                imagepalettetotruecolor($img);
                imagealphablending($img, true);
                imagesavealpha($img, true);
            }
        } elseif (\function_exists('imagecreatefromjpeg')) {
            $img = @imagecreatefromjpeg($absSource);
            if ($img !== false && \function_exists('exif_read_data')) {
                $img = self::applyExifOrientation($img, $absSource);
            }
        }

        if ($img === false || $img === null) {
            return null;
        }

        $ok = @imagewebp($img, $destAbs, 84);
        imagedestroy($img);

        return $ok ? $destRel : null;
    }

    private static function applyExifOrientation(\GdImage $img, string $filePath): \GdImage
    {
        $exif = @exif_read_data($filePath);
        if (!\is_array($exif) || empty($exif['Orientation'])) {
            return $img;
        }

        return match ((int) $exif['Orientation']) {
            3 => imagerotate($img, 180, 0) ?: $img,
            6 => imagerotate($img, -90, 0) ?: $img,
            8 => imagerotate($img, 90, 0) ?: $img,
            default => $img,
        };
    }
}
