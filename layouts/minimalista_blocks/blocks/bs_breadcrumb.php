<?php
declare(strict_types=1);
\defined('_JEXEC') or die;
/** @var array $displayData */
$data  = $displayData['data'] ?? [];
$items = \is_array($data['items'] ?? null) ? $data['items'] : [];
if ($items === []) {
    return;
}
$lastIdx = \count($items) - 1;
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
        <?php foreach ($items as $idx => $item) : ?>
            <?php $isLast = $idx === $lastIdx; ?>
            <li class="breadcrumb-item<?php echo $isLast ? ' active' : ''; ?>"<?php echo $isLast ? ' aria-current="page"' : ''; ?>>
                <?php if (!$isLast && !empty($item['url'])) : ?>
                    <a href="<?php echo htmlspecialchars((string) $item['url'], \ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars((string) ($item['label'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                <?php else : ?>
                    <?php echo htmlspecialchars((string) ($item['label'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
