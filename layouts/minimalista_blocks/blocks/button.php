<?php
declare(strict_types=1);
\defined('_JEXEC') or die;
/** @var array $displayData */
$data            = $displayData['data'] ?? [];
$collapseMobile  = !empty($data['collapse_mobile']) && $data['collapse_mobile'] !== '0';
$items           = \array_slice(\is_array($data['items'] ?? null) ? $data['items'] : [], 0, 6);
if ($items === []) {
    return;
}
?>
<div class="d-flex flex-wrap gap-2<?php echo $collapseMobile ? ' mblock-btn-collapse-label' : ''; ?>">
    <?php foreach ($items as $item) : ?>
        <?php
        $variant = preg_replace('/[^a-z]/', '', (string) ($item['variant'] ?? 'primary'));
        $label   = trim((string) ($item['label'] ?? ''));
        $url     = trim((string) ($item['url'] ?? '#'));
        $icon    = trim((string) ($item['icon'] ?? ''));
        ?>
        <a class="btn btn-<?php echo $variant; ?> mblock-hit-target" href="<?php echo htmlspecialchars($url, \ENT_QUOTES, 'UTF-8'); ?>"
           aria-label="<?php echo htmlspecialchars($label, \ENT_QUOTES, 'UTF-8'); ?>">
            <?php if ($icon !== '') : ?><i class="<?php echo htmlspecialchars($icon, \ENT_QUOTES, 'UTF-8'); ?> me-2" aria-hidden="true"></i><?php endif; ?>
            <span class="mblock-btn-label"><?php echo htmlspecialchars($label, \ENT_QUOTES, 'UTF-8'); ?></span>
        </a>
    <?php endforeach; ?>
</div>
