<?php
declare(strict_types=1);
\defined('_JEXEC') or die;
/** @var array $displayData */
$data  = $displayData['data'] ?? [];
$cols  = (string) ($data['columns'] ?? '2');
$gap   = preg_replace('/[^a-z0-9-]/', '', (string) ($data['gap'] ?? 'g-4'));
$items = \is_array($data['items'] ?? null) ? $data['items'] : [];
if ($items === []) {
    return;
}
$colClasses = match ($cols) {
    '3'   => ['col-md-4'],
    '4'   => ['col-sm-6 col-lg-3'],
    '8-4' => ['col-lg-8', 'col-lg-4'],
    default => ['col-md-6'],
};
?>
<div class="row <?php echo $gap; ?>">
    <?php foreach ($items as $idx => $item) : ?>
        <?php $colClass = $colClasses[$idx] ?? $colClasses[0]; ?>
        <div class="<?php echo $colClass; ?>">
            <?php if (!empty($item['title'])) : ?>
                <h3><?php echo htmlspecialchars((string) $item['title'], \ENT_QUOTES, 'UTF-8'); ?></h3>
            <?php endif; ?>
            <div><?php echo (string) ($item['content'] ?? ''); ?></div>
        </div>
    <?php endforeach; ?>
</div>
