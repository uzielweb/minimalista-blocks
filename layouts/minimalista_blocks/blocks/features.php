<?php
declare(strict_types=1);
\defined('_JEXEC') or die;
/** @var array $displayData */
$data  = $displayData['data'] ?? [];
$title = trim((string) ($data['title'] ?? ''));
$cols  = max(1, min(4, (int) ($data['cols'] ?? 3)));
$items = \is_array($data['items'] ?? null) ? $data['items'] : [];
if ($items === []) {
    return;
}
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-4"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<div class="row row-cols-1 row-cols-md-<?php echo $cols; ?> g-4">
    <?php foreach ($items as $item) : ?>
        <div class="col">
            <div class="h-100 p-4 rounded-3 border bg-body-tertiary">
                <?php if (!empty($item['icon'])) : ?>
                    <div class="fs-2 text-primary mb-3"><i class="<?php echo htmlspecialchars((string) $item['icon'], \ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></i></div>
                <?php endif; ?>
                <?php if (!empty($item['title'])) : ?><h3 class="h5 mb-2"><?php echo htmlspecialchars((string) $item['title'], \ENT_QUOTES, 'UTF-8'); ?></h3><?php endif; ?>
                <?php if (!empty($item['text'])) : ?><p class="text-muted mb-0"><?php echo nl2br(htmlspecialchars((string) $item['text'], \ENT_QUOTES, 'UTF-8')); ?></p><?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
