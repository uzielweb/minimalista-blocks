<?php
declare(strict_types=1);
\defined('_JEXEC') or die;
/** @var array $displayData */
$data    = $displayData['data'] ?? [];
$striped = !empty($data['striped']) && $data['striped'] !== '0';
$items   = \is_array($data['items'] ?? null) ? $data['items'] : [];
if ($items === []) {
    return;
}
?>
<div class="vstack gap-3">
    <?php foreach ($items as $item) : ?>
        <?php
        $pct     = max(0, min(100, (int) ($item['value'] ?? 0)));
        $variant = preg_replace('/[^a-z]/', '', (string) ($item['variant'] ?? 'primary'));
        $label   = trim((string) ($item['label'] ?? ''));
        ?>
        <div>
            <?php if ($label !== '') : ?>
                <div class="d-flex justify-content-between mb-1">
                    <span><?php echo htmlspecialchars($label, \ENT_QUOTES, 'UTF-8'); ?></span>
                    <span><?php echo $pct; ?>%</span>
                </div>
            <?php endif; ?>
            <div class="progress" role="progressbar" aria-label="<?php echo htmlspecialchars($label, \ENT_QUOTES, 'UTF-8'); ?>"
                 aria-valuenow="<?php echo $pct; ?>" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar mblock-progress-bar bg-<?php echo $variant; ?><?php echo $striped ? ' progress-bar-striped' : ''; ?>"
                     style="--mb-pct:<?php echo $pct; ?>%;">
                    <?php echo $pct; ?>%
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
