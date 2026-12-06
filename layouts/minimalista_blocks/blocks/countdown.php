<?php
declare(strict_types=1);
use Joomla\CMS\Language\Text;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data   = $displayData['data'] ?? [];
$title  = trim((string) ($data['title'] ?? ''));
$target = trim((string) ($data['target_iso'] ?? ''));
if ($target === '') {
    return;
}
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<div class="row row-cols-2 row-cols-sm-4 g-3 text-center" data-mb-countdown="<?php echo htmlspecialchars($target, \ENT_QUOTES, 'UTF-8'); ?>">
    <div class="col"><div class="p-3 rounded bg-body-tertiary border"><div class="display-5 fw-bold" data-mb-cd="d">00</div><div class="small text-muted"><?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_DAYS'), \ENT_QUOTES, 'UTF-8'); ?></div></div></div>
    <div class="col"><div class="p-3 rounded bg-body-tertiary border"><div class="display-5 fw-bold" data-mb-cd="h">00</div><div class="small text-muted"><?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_HOURS'), \ENT_QUOTES, 'UTF-8'); ?></div></div></div>
    <div class="col"><div class="p-3 rounded bg-body-tertiary border"><div class="display-5 fw-bold" data-mb-cd="m">00</div><div class="small text-muted"><?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_MINUTES'), \ENT_QUOTES, 'UTF-8'); ?></div></div></div>
    <div class="col"><div class="p-3 rounded bg-body-tertiary border"><div class="display-5 fw-bold" data-mb-cd="s">00</div><div class="small text-muted"><?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_SECONDS'), \ENT_QUOTES, 'UTF-8'); ?></div></div></div>
    <span class="visually-hidden" aria-live="polite" data-mb-cd-sr="1"></span>
</div>
