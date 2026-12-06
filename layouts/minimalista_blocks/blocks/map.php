<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Layouts
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

use Uzielweb\Library\MinimalistaBlocks\Privacy\ConsentHelper;

\defined('_JEXEC') or die;

/** @var array $displayData */
$data        = \is_array($displayData['data'] ?? null) ? $displayData['data'] : [];
$title       = trim((string) ($data['title'] ?? ''));
$address     = trim((string) ($data['address'] ?? ''));
$mapUrlInput = trim((string) ($data['map_url'] ?? ''));
$provider    = strtolower(trim((string) ($data['provider'] ?? 'gmaps')));
$ratio       = strtolower(trim((string) ($data['ratio'] ?? '16x9')));
$heightPx    = max(200, min(900, (int) ($data['height'] ?? 400)));
$zoom        = max(2, min(18, (int) ($data['zoom'] ?? 15)));
$latRaw      = trim((string) ($data['lat'] ?? ''));
$lngRaw      = trim((string) ($data['lng'] ?? ''));
$consentMode = (string) ($data['require_consent'] ?? 'auto');
$label       = trim((string) ($data['label'] ?? ($address !== '' ? $address : 'Map')));

$mapEmbedUrl = '';
$linkUrl     = '';
$provKey     = $provider === 'osm' ? 'osm' : 'gmaps';
$provName    = $provKey === 'osm' ? 'OpenStreetMap' : 'Google Maps';

// Priority 1: Pasted map link or iframe snippet
if ($mapUrlInput !== '') {
    $rawSrc = $mapUrlInput;
    if (preg_match('/src=["\']([^"\']+)["\']/i', $mapUrlInput, $m)) {
        $rawSrc = trim($m[1]);
    }

    if (preg_match('/openstreetmap\.org\/[^#]*#map=(\d+)\/(-?\d+(?:\.\d+)?)\/(-?\d+(?:\.\d+)?)/i', $rawSrc, $om)) {
        $z           = max(2, min(18, (int) $om[1]));
        $pLat        = (float) $om[2];
        $pLng        = (float) $om[3];
        $delta       = max(0.001, min(20.0, 180.0 / (2 ** ($z + 1))));
        $bbox        = ($pLng - $delta) . '%2C' . ($pLat - $delta) . '%2C' . ($pLng + $delta) . '%2C' . ($pLat + $delta);
        $mapEmbedUrl = 'https://www.openstreetmap.org/export/embed.html?bbox=' . $bbox . '&layer=mapnik&marker=' . $pLat . '%2C' . $pLng;
        $linkUrl     = 'https://www.openstreetmap.org/?mlat=' . $pLat . '&mlon=' . $pLng . '#map=' . $z . '/' . $pLat . '/' . $pLng;
        $provKey     = 'osm';
        $provName    = 'OpenStreetMap';
    } elseif (preg_match('/(output=embed|\/maps\/embed|openstreetmap\.org\/export\/embed)/i', $rawSrc)) {
        $mapEmbedUrl = $rawSrc;
        $linkUrl     = $rawSrc;
        $provKey     = str_contains($rawSrc, 'openstreetmap') ? 'osm' : 'gmaps';
        $provName    = $provKey === 'osm' ? 'OpenStreetMap' : 'Google Maps';
    } elseif (preg_match('/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/', $rawSrc, $gm)) {
        $pLat        = (float) $gm[1];
        $pLng        = (float) $gm[2];
        $mapEmbedUrl = 'https://maps.google.com/maps?q=' . $pLat . ',' . $pLng . '&z=' . $zoom . '&output=embed';
        $linkUrl     = 'https://maps.google.com/?q=' . $pLat . ',' . $pLng;
        $provKey     = 'gmaps';
        $provName    = 'Google Maps';
    }
}

// Priority 2: Plain-language address / place search
if ($mapEmbedUrl === '' && $address !== '') {
    $q           = rawurlencode($address);
    $mapEmbedUrl = 'https://maps.google.com/maps?q=' . $q . '&z=' . $zoom . '&output=embed';
    $linkUrl     = 'https://maps.google.com/?q=' . $q;
    $provKey     = 'gmaps';
    $provName    = 'Google Maps';
}

// Priority 3: Coordinates (either explicit lat/lng or default São Paulo fallback)
if ($mapEmbedUrl === '') {
    $lat = is_numeric($latRaw) ? (float) $latRaw : -23.5505;
    $lng = is_numeric($lngRaw) ? (float) $lngRaw : -46.6333;

    if ($provKey === 'osm') {
        $delta       = max(0.001, min(20.0, 180.0 / (2 ** ($zoom + 1))));
        $bbox        = ($lng - $delta) . '%2C' . ($lat - $delta) . '%2C' . ($lng + $delta) . '%2C' . ($lat + $delta);
        $mapEmbedUrl = 'https://www.openstreetmap.org/export/embed.html?bbox=' . $bbox . '&layer=mapnik&marker=' . $lat . '%2C' . $lng;
        $linkUrl     = 'https://www.openstreetmap.org/?mlat=' . $lat . '&mlon=' . $lng . '#map=' . $zoom . '/' . $lat . '/' . $lng;
    } else {
        $mapEmbedUrl = 'https://maps.google.com/maps?q=' . $lat . ',' . $lng . '&z=' . $zoom . '&output=embed';
        $linkUrl     = 'https://maps.google.com/?q=' . $lat . ',' . $lng;
    }
}

$ratioClass = match ($ratio) {
    '1x1'   => 'ratio ratio-1x1',
    '4x3'   => 'ratio ratio-4x3',
    '21x9'  => 'ratio ratio-21x9',
    'fixed' => '',
    default => 'ratio ratio-16x9',
};

if ($ratioClass !== '') {
    $iframe = '<div class="' . $ratioClass . ' rounded overflow-hidden">'
        . '<iframe src="' . htmlspecialchars($mapEmbedUrl, \ENT_QUOTES, 'UTF-8')
        . '" title="' . htmlspecialchars($label, \ENT_QUOTES, 'UTF-8')
        . '" loading="lazy"></iframe></div>';
} else {
    $heightStep = (int) (round($heightPx / 50) * 50);
    $iframe     = '<div class="ratio mblock-map-fixed mblock-h-' . $heightStep . ' rounded overflow-hidden">'
        . '<iframe src="' . htmlspecialchars($mapEmbedUrl, \ENT_QUOTES, 'UTF-8')
        . '" title="' . htmlspecialchars($label, \ENT_QUOTES, 'UTF-8')
        . '" loading="lazy"></iframe></div>';
}
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<?php
echo ConsentHelper::renderGate(
    $provKey,
    $provName,
    $iframe,
    $linkUrl,
    !ConsentHelper::shouldGate($consentMode)
);
?>
