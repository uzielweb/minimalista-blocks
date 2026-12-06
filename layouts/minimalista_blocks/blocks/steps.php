<?php
declare(strict_types=1);
\defined('_JEXEC') or die;
/** @var array $displayData */
$data  = $displayData['data'] ?? [];
$title = trim((string) ($data['title'] ?? ''));
$style = (string) ($data['style'] ?? 'grid');
$items = \is_array($data['items'] ?? null) ? $data['items'] : [];
if ($items === []) {
    return;
}
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-4"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<?php if ($style === 'timeline') : ?>
    <ol class="list-unstyled mblock-timeline mblock-steps mb-0">
        <?php foreach ($items as $idx => $item) : ?>
            <li class="d-flex gap-3 mb-4">
                <span class="mblock-step-badge"><?php echo $idx + 1; ?></span>
                <div>
                    <?php if (!empty($item['title'])) : ?><h3 class="h5 mb-1"><?php echo htmlspecialchars((string) $item['title'], \ENT_QUOTES, 'UTF-8'); ?></h3><?php endif; ?>
                    <?php if (!empty($item['text'])) : ?><p class="text-muted mb-0"><?php echo nl2br(htmlspecialchars((string) $item['text'], \ENT_QUOTES, 'UTF-8')); ?></p><?php endif; ?>
                </div>
            </li>
        <?php endforeach; ?>
    </ol>
<?php else : ?>
    <ol class="row row-cols-1 row-cols-md-3 g-4 list-unstyled mblock-steps mb-0">
        <?php foreach ($items as $idx => $item) : ?>
            <li class="col">
                <div class="h-100 p-4 rounded-3 border bg-body-tertiary">
                    <span class="mblock-step-badge mb-3"><?php echo $idx + 1; ?></span>
                    <?php if (!empty($item['title'])) : ?><h3 class="h5 mb-2"><?php echo htmlspecialchars((string) $item['title'], \ENT_QUOTES, 'UTF-8'); ?></h3><?php endif; ?>
                    <?php if (!empty($item['text'])) : ?><p class="text-muted mb-0"><?php echo nl2br(htmlspecialchars((string) $item['text'], \ENT_QUOTES, 'UTF-8')); ?></p><?php endif; ?>
                </div>
            </li>
        <?php endforeach; ?>
    </ol>
<?php endif; ?>
