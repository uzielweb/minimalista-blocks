<?php
declare(strict_types=1);
\defined('_JEXEC') or die;
/** @var array $displayData */
$uid   = (string) ($displayData['uid'] ?? 'mb_tabs');
$data  = $displayData['data'] ?? [];
$title = trim((string) ($data['title'] ?? ''));
$items = \is_array($data['items'] ?? null) ? $data['items'] : [];
if ($items === []) {
    return;
}
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<div data-mb-tabs="1">
    <ul class="nav nav-tabs mb-3" role="tablist">
        <?php foreach ($items as $idx => $item) : ?>
            <?php $pid = $uid . '-t-' . $idx; ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link<?php echo $idx === 0 ? ' active' : ''; ?>" type="button" role="tab"
                        aria-controls="<?php echo $pid; ?>" aria-selected="<?php echo $idx === 0 ? 'true' : 'false'; ?>">
                    <?php echo htmlspecialchars((string) ($item['title'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?>
                </button>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php foreach ($items as $idx => $item) : ?>
        <?php $pid = $uid . '-t-' . $idx; ?>
        <div id="<?php echo $pid; ?>" role="tabpanel" class="p-3 border rounded bg-body-tertiary"<?php echo $idx === 0 ? '' : ' hidden'; ?>>
            <?php echo (string) ($item['content'] ?? ''); ?>
        </div>
    <?php endforeach; ?>
</div>
