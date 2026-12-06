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
<div class="vstack gap-3">
    <?php foreach ($items as $item) : ?>
        <?php
        $pct   = max(0, min(100, (int) ($item['value'] ?? 0)));
        $label = (string) ($item['label'] ?? '');
        ?>
        <div>
            <div class="d-flex justify-content-between mb-1 fw-semibold">
                <span><?php echo htmlspecialchars($label, \ENT_QUOTES, 'UTF-8'); ?></span>
                <span><?php echo $pct; ?>%</span>
            </div>
            <div class="progress" role="progressbar" aria-label="<?php echo htmlspecialchars($label, \ENT_QUOTES, 'UTF-8'); ?>"
                 aria-valuenow="<?php echo $pct; ?>" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar mblock-progress-bar" style="--mb-pct:<?php echo $pct; ?>%;"></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
