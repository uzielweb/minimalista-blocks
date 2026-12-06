<?php
declare(strict_types=1);
use Uzielweb\Library\MinimalistaBlocks\Svg\DividerSvgHelper;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data   = $displayData['data'] ?? [];
$mode   = (string) ($data['mode'] ?? 'shape');
$color  = trim((string) ($data['color'] ?? ''));
if ($mode === 'line') {
    $style = $color !== '' ? ' style="--mb-divider-color:' . htmlspecialchars($color, \ENT_QUOTES, 'UTF-8') . ';"' : '';
    echo '<hr class="mblock-divider-line"' . $style . '>';
    return;
}
echo DividerSvgHelper::render(
    (string) ($data['shape'] ?? 'soft-wave'),
    (string) ($data['height'] ?? 'md'),
    !empty($data['invert']) && $data['invert'] !== '0',
    !empty($data['mirror']) && $data['mirror'] !== '0',
    $color
);
