<?php
declare(strict_types=1);
use Uzielweb\Library\MinimalistaBlocks\Privacy\ConsentHelper;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data     = $displayData['data'] ?? [];
$title    = trim((string) ($data['title'] ?? ''));
$provider = (string) ($data['provider'] ?? 'osm');
$lat      = (float) ($data['lat'] ?? -23.5505);
$lng      = (float) ($data['lng'] ?? -46.6333);
$zoom     = max(2, min(18, (int) ($data['zoom'] ?? 14)));
$label    = trim((string) ($data['label'] ?? 'Map'));

if ($provider === 'gmaps') {
    $mapUrl   = 'https://maps.google.com/maps?q=' . $lat . ',' . $lng . '&z=' . $zoom . '&output=embed';
    $linkUrl  = 'https://maps.google.com/?q=' . $lat . ',' . $lng;
    $provName = 'Google Maps';
} else {
    $delta    = 0.015;
    $bbox     = ($lng - $delta) . '%2C' . ($lat - $delta) . '%2C' . ($lng + $delta) . '%2C' . ($lat + $delta);
    $mapUrl   = 'https://www.openstreetmap.org/export/embed.html?bbox=' . $bbox . '&layer=mapnik&marker=' . $lat . '%2C' . $lng;
    $linkUrl  = 'https://www.openstreetmap.org/?mlat=' . $lat . '&mlon=' . $lng . '#map=' . $zoom . '/' . $lat . '/' . $lng;
    $provName = 'OpenStreetMap';
}
$iframe = '<iframe class="mblock-map-frame" src="' . htmlspecialchars($mapUrl, \ENT_QUOTES, 'UTF-8') . '" title="' . htmlspecialchars($label, \ENT_QUOTES, 'UTF-8') . '" loading="lazy"></iframe>';
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<?php echo ConsentHelper::renderGate($provider, $provName, $iframe, $linkUrl); ?>
