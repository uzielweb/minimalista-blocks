<?php
declare(strict_types=1);
\defined('_JEXEC') or die;
/** @var array $displayData */
$uid   = (string) ($displayData['uid'] ?? 'mb_tab');
$data  = $displayData['data'] ?? [];
$style = \in_array($data['style'] ?? 'nav-tabs', ['nav-tabs', 'nav-pills', 'nav-underline'], true) ? (string) $data['style'] : 'nav-tabs';
$items = \is_array($data['items'] ?? null) ? $data['items'] : [];
if ($items === []) {
    return;
}
?>
<ul class="nav <?php echo $style; ?>" role="tablist">
    <?php foreach ($items as $idx => $item) : ?>
        <?php $pid = $uid . '-pane-' . $idx; ?>
        <li class="nav-item" role="presentation">
            <button class="nav-link<?php echo $idx === 0 ? ' active' : ''; ?>" type="button" role="tab"
                    data-bs-toggle="tab" data-bs-target="#<?php echo $pid; ?>"
                    aria-controls="<?php echo $pid; ?>" aria-selected="<?php echo $idx === 0 ? 'true' : 'false'; ?>">
                <?php echo htmlspecialchars((string) ($item['title'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?>
            </button>
        </li>
    <?php endforeach; ?>
</ul>
<div class="tab-content pt-3">
    <?php foreach ($items as $idx => $item) : ?>
        <?php $pid = $uid . '-pane-' . $idx; ?>
        <div class="tab-pane fade<?php echo $idx === 0 ? ' show active' : ''; ?>" id="<?php echo $pid; ?>" role="tabpanel">
            <?php echo (string) ($item['content'] ?? ''); ?>
        </div>
    <?php endforeach; ?>
</div>
