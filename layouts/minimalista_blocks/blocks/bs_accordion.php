<?php
declare(strict_types=1);
\defined('_JEXEC') or die;
/** @var array $displayData */
$uid   = (string) ($displayData['uid'] ?? 'mb_acc');
$data  = $displayData['data'] ?? [];
$flush = !empty($data['flush']) && $data['flush'] !== '0';
$items = \is_array($data['items'] ?? null) ? $data['items'] : [];
if ($items === []) {
    return;
}
$accId = $uid . '-acc';
?>
<div class="accordion<?php echo $flush ? ' accordion-flush' : ''; ?>" id="<?php echo htmlspecialchars($accId, \ENT_QUOTES, 'UTF-8'); ?>">
    <?php foreach ($items as $idx => $item) : ?>
        <?php $cid = $accId . '-item-' . $idx; ?>
        <div class="accordion-item">
            <h3 class="accordion-header">
                <button class="accordion-button<?php echo $idx === 0 ? '' : ' collapsed'; ?>" type="button"
                        data-bs-toggle="collapse" data-bs-target="#<?php echo $cid; ?>"
                        aria-expanded="<?php echo $idx === 0 ? 'true' : 'false'; ?>" aria-controls="<?php echo $cid; ?>">
                    <?php echo htmlspecialchars((string) ($item['title'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?>
                </button>
            </h3>
            <div id="<?php echo $cid; ?>" class="accordion-collapse collapse<?php echo $idx === 0 ? ' show' : ''; ?>"
                 data-bs-parent="#<?php echo htmlspecialchars($accId, \ENT_QUOTES, 'UTF-8'); ?>">
                <div class="accordion-body"><?php echo (string) ($item['content'] ?? ''); ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
