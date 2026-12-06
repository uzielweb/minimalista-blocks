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
<?php if ($title !== '') : ?><h2 class="h4 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<div class="d-flex flex-wrap gap-2">
    <?php foreach ($items as $item) : ?>
        <?php
        $label = trim((string) ($item['label'] ?? ''));
        $icon  = trim((string) ($item['icon'] ?? 'fa-solid fa-share-nodes'));
        $url   = trim((string) ($item['url'] ?? '#'));
        ?>
        <a class="btn btn-outline-secondary mblock-hit-target" href="<?php echo htmlspecialchars($url, \ENT_QUOTES, 'UTF-8'); ?>"
           target="_blank" rel="noopener noreferrer" aria-label="<?php echo htmlspecialchars($label, \ENT_QUOTES, 'UTF-8'); ?>">
            <i class="<?php echo htmlspecialchars($icon, \ENT_QUOTES, 'UTF-8'); ?> me-2" aria-hidden="true"></i>
            <span><?php echo htmlspecialchars($label, \ENT_QUOTES, 'UTF-8'); ?></span>
        </a>
    <?php endforeach; ?>
</div>
