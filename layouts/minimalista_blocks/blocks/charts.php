<?php
declare(strict_types=1);
use Uzielweb\Library\MinimalistaBlocks\Svg\ChartSvgHelper;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data      = $displayData['data'] ?? [];
$title     = trim((string) ($data['title'] ?? ''));
$chartType = (string) ($data['chart_type'] ?? 'bar-vertical');
$csv       = (string) ($data['csv'] ?? '');
$caption   = trim((string) ($data['caption'] ?? ''));
$showTable = !empty($data['show_table']) && $data['show_table'] !== '0';
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<?php echo ChartSvgHelper::render($chartType, $csv, $caption, $showTable); ?>
