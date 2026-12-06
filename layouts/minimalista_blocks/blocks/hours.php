<?php
declare(strict_types=1);
use Joomla\CMS\Language\Text;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data     = $displayData['data'] ?? [];
$title    = trim((string) ($data['title'] ?? ''));
$showLive = !empty($data['show_live']) && $data['show_live'] !== '0';
$items    = \is_array($data['items'] ?? null) ? $data['items'] : [];
if ($items === []) {
    return;
}
$dayMap = [
    '1' => 'LIB_MBLOCKS_DAY_MON',
    '2' => 'LIB_MBLOCKS_DAY_TUE',
    '3' => 'LIB_MBLOCKS_DAY_WED',
    '4' => 'LIB_MBLOCKS_DAY_THU',
    '5' => 'LIB_MBLOCKS_DAY_FRI',
    '6' => 'LIB_MBLOCKS_DAY_SAT',
    '0' => 'LIB_MBLOCKS_DAY_SUN',
];
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <?php if ($title !== '') : ?><h2 class="h3 mb-0"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php else : ?><span></span><?php endif; ?>
    <?php if ($showLive) : ?>
        <span class="badge text-bg-secondary" data-mb-hours-live="<?php echo htmlspecialchars(json_encode($items, \JSON_UNESCAPED_UNICODE), \ENT_QUOTES, 'UTF-8'); ?>">...</span>
    <?php endif; ?>
</div>
<dl class="row mb-0">
    <?php foreach ($items as $item) : ?>
        <?php
        $dayKey = $dayMap[(string) ($item['day'] ?? '1')] ?? 'LIB_MBLOCKS_DAY_MON';
        $open   = trim((string) ($item['open'] ?? ''));
        $close  = trim((string) ($item['close'] ?? ''));
        ?>
        <dt class="col-sm-5 py-1 border-bottom"><?php echo htmlspecialchars(Text::_($dayKey), \ENT_QUOTES, 'UTF-8'); ?></dt>
        <dd class="col-sm-7 py-1 border-bottom mb-0 text-sm-end"><?php echo htmlspecialchars(trim($open . ' - ' . $close, ' -'), \ENT_QUOTES, 'UTF-8'); ?></dd>
    <?php endforeach; ?>
</dl>
