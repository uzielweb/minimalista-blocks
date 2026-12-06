<?php
declare(strict_types=1);
\defined('_JEXEC') or die;
/** @var array $displayData */
$data     = $displayData['data'] ?? [];
$numbered = !empty($data['numbered']) && $data['numbered'] !== '0';
$flush    = !empty($data['flush']) && $data['flush'] !== '0';
$items    = \is_array($data['items'] ?? null) ? $data['items'] : [];
if ($items === []) {
    return;
}
$tag = $numbered ? 'ol' : 'ul';
?>
<<?php echo $tag; ?> class="list-group<?php echo $numbered ? ' list-group-numbered' : ''; ?><?php echo $flush ? ' list-group-flush' : ''; ?>">
    <?php foreach ($items as $item) : ?>
        <?php $hasUrl = !empty($item['url']); ?>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <?php if ($hasUrl) : ?>
                <a class="text-decoration-none stretched-link" href="<?php echo htmlspecialchars((string) $item['url'], \ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo htmlspecialchars((string) ($item['title'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?>
                </a>
            <?php else : ?>
                <span><?php echo htmlspecialchars((string) ($item['title'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
            <?php if (!empty($item['badge'])) : ?>
                <span class="badge text-bg-primary rounded-pill"><?php echo htmlspecialchars((string) $item['badge'], \ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</<?php echo $tag; ?>>
