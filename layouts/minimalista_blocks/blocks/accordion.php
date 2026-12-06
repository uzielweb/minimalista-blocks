<?php
declare(strict_types=1);
\defined('_JEXEC') or die;
/** @var array $displayData */
$data  = $displayData['data'] ?? [];
$title = trim((string) ($data['title'] ?? ''));
$items = \is_array($data['items'] ?? null) ? $data['items'] : [];
if ($items === []) {
    return;
}
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<div class="mblock-accordion">
    <?php foreach ($items as $idx => $item) : ?>
        <details class="mblock-accordion-item"<?php echo $idx === 0 ? ' open' : ''; ?>>
            <summary class="mblock-accordion-summary">
                <span><?php echo htmlspecialchars((string) ($item['title'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?></span>
                <i class="fa-solid fa-chevron-down mblock-accordion-chevron" aria-hidden="true"></i>
            </summary>
            <div class="mblock-accordion-body">
                <?php echo (string) ($item['content'] ?? ''); ?>
            </div>
        </details>
    <?php endforeach; ?>
</div>
