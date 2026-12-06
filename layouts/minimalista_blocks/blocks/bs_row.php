<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Layouts
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

use Uzielweb\Library\MinimalistaBlocks\Renderer\BlockRenderer;

\defined('_JEXEC') or die;

/** @var array $displayData */
$data   = $displayData['data'] ?? [];
$gap    = preg_replace('/[^a-z0-9-]/', '', (string) ($data['gap'] ?? 'g-4'));
$valign = \in_array(
    $data['valign'] ?? 'align-items-stretch',
    ['align-items-stretch', 'align-items-start', 'align-items-center', 'align-items-end'],
    true
) ? (string) $data['valign'] : 'align-items-stretch';

$cols = \is_array($data['cols'] ?? null) ? $data['cols'] : [];
if ($cols === []) {
    return;
}
?>
<div class="row <?php echo $gap; ?> <?php echo $valign; ?>">
    <?php foreach ($cols as $col) : ?>
        <?php
        $size    = max(1, min(12, (int) ($col['size'] ?? 6)));
        $content = (string) ($col['content'] ?? '');
        $nested  = \is_array($col['blocks'] ?? null) ? $col['blocks'] : [];
        ?>
        <div class="col-12 col-md-<?php echo $size; ?>">
            <?php if (trim($content) !== '') : ?>
                <div class="mb-row-col-html"><?php echo $content; ?></div>
            <?php endif; ?>
            <?php if ($nested !== []) : ?>
                <?php echo BlockRenderer::renderStack($nested); ?>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
