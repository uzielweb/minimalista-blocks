<?php
declare(strict_types=1);
use Joomla\CMS\Language\Text;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data     = $displayData['data'] ?? [];
$title    = trim((string) ($data['title'] ?? ''));
$hidePast = !empty($data['hide_past']) && $data['hide_past'] !== '0';
$items    = \is_array($data['items'] ?? null) ? $data['items'] : [];
$nowTs    = time();
$filtered = array_values(array_filter($items, static function (array $item) use ($hidePast, $nowTs): bool {
    if (!$hidePast || empty($item['date'])) {
        return true;
    }
    $ts = strtotime((string) $item['date']);

    return $ts === false || $ts >= $nowTs;
}));
usort($filtered, static fn (array $a, array $b): int => strcmp((string) ($a['date'] ?? ''), (string) ($b['date'] ?? '')));
if ($filtered === []) {
    return;
}
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-4"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<div class="vstack gap-3">
    <?php foreach ($filtered as $ev) : ?>
        <article class="p-3 p-md-4 border rounded-3 bg-body-tertiary d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <?php if (!empty($ev['date'])) : ?>
                    <div class="small text-primary fw-semibold mb-1">
                        <i class="fa-regular fa-calendar me-1" aria-hidden="true"></i><?php echo htmlspecialchars((string) $ev['date'], \ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>
                <h3 class="h5 mb-1"><?php echo htmlspecialchars((string) ($ev['title'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?></h3>
                <?php if (!empty($ev['venue'])) : ?>
                    <div class="small text-muted"><i class="fa-solid fa-location-dot me-1" aria-hidden="true"></i><?php echo htmlspecialchars((string) $ev['venue'], \ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
            </div>
            <?php if (!empty($ev['url'])) : ?>
                <a class="btn btn-outline-primary mblock-hit-target" href="<?php echo htmlspecialchars((string) $ev['url'], \ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_READ_MORE'), \ENT_QUOTES, 'UTF-8'); ?>
                </a>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</div>
