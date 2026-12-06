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
<?php if ($title !== '') : ?><h2 class="h3 mb-4"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<div class="row row-cols-2 row-cols-md-4 g-4 text-center">
    <?php foreach ($items as $item) : ?>
        <?php
        $val    = (float) ($item['value'] ?? 0);
        $prefix = (string) ($item['prefix'] ?? '');
        $suffix = (string) ($item['suffix'] ?? '');
        $label  = (string) ($item['label'] ?? '');
        ?>
        <div class="col">
            <div class="p-4 rounded-3 bg-body-tertiary border h-100">
                <div class="mblock-counter-value"
                     data-mb-counter="<?php echo htmlspecialchars((string) $val, \ENT_QUOTES, 'UTF-8'); ?>"
                     data-mb-prefix="<?php echo htmlspecialchars($prefix, \ENT_QUOTES, 'UTF-8'); ?>"
                     data-mb-suffix="<?php echo htmlspecialchars($suffix, \ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo htmlspecialchars($prefix . $val . $suffix, \ENT_QUOTES, 'UTF-8'); ?>
                </div>
                <?php if ($label !== '') : ?><div class="text-muted mt-2"><?php echo htmlspecialchars($label, \ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
