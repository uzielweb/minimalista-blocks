<?php
declare(strict_types=1);
\defined('_JEXEC') or die;
/** @var array $displayData */
$data      = $displayData['data'] ?? [];
$title     = trim((string) ($data['title'] ?? ''));
$level     = \in_array($data['level'] ?? 'h2', ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p'], true) ? (string) $data['level'] : 'h2';
$look      = \in_array($data['look'] ?? 'h2', ['display-4', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? (string) $data['look'] : 'h2';
$subtitle  = trim((string) ($data['subtitle'] ?? ''));
$decorated = !empty($data['decorated']) && $data['decorated'] !== '0';
if ($title === '' && $subtitle === '') {
    return;
}
?>
<div class="mblock-header mb-0">
    <?php if ($title !== '') : ?>
        <<?php echo $level; ?> class="mblock-title <?php echo $look; ?><?php echo $decorated ? ' mblock-title-decorated' : ''; ?>">
            <?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?>
        </<?php echo $level; ?>>
    <?php endif; ?>
    <?php if ($subtitle !== '') : ?>
        <p class="mblock-subtitle lead text-muted mt-2 mb-0"><?php echo nl2br(htmlspecialchars($subtitle, \ENT_QUOTES, 'UTF-8')); ?></p>
    <?php endif; ?>
</div>
