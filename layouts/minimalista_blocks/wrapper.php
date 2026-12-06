<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Layouts
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

\defined('_JEXEC') or die;

/** @var array $displayData */
$rawTag       = (string) ($displayData['tag'] ?? 'section');
$tag          = \in_array($rawTag, ['section', 'aside', 'div', 'article'], true) ? $rawTag : 'section';
$classes      = (string) ($displayData['classes'] ?? 'mblock-section');
$innerClasses = (string) ($displayData['innerClasses'] ?? 'container mblock-inner');
$attrs        = \is_array($displayData['attrs'] ?? null) ? $displayData['attrs'] : [];
$innerHtml    = (string) ($displayData['innerHtml'] ?? '');

$attrStr = '';
foreach ($attrs as $k => $v) {
    if ($v !== '') {
        $attrStr .= ' ' . preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $k)
            . '="' . htmlspecialchars((string) $v, \ENT_QUOTES, 'UTF-8') . '"';
    }
}
?>
<<?php echo $tag; ?> class="<?php echo htmlspecialchars($classes, \ENT_QUOTES, 'UTF-8'); ?>"<?php echo $attrStr; ?>>
    <div class="<?php echo htmlspecialchars($innerClasses, \ENT_QUOTES, 'UTF-8'); ?>">
        <?php echo $innerHtml; ?>
    </div>
</<?php echo $tag; ?>>
