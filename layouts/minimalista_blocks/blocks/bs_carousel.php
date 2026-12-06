<?php
declare(strict_types=1);
use Joomla\CMS\Language\Text;
use Uzielweb\Library\MinimalistaBlocks\Media\ImageHelper;
\defined('_JEXEC') or die;
/** @var array $displayData */
$uid        = (string) ($displayData['uid'] ?? 'mb_car');
$data       = $displayData['data'] ?? [];
$indicators = !empty($data['indicators']) && $data['indicators'] !== '0';
$items      = \is_array($data['items'] ?? null) ? $data['items'] : [];
if ($items === []) {
    return;
}
$carId = $uid . '-carousel';
?>
<div id="<?php echo htmlspecialchars($carId, \ENT_QUOTES, 'UTF-8'); ?>" class="carousel slide" data-bs-ride="carousel">
    <?php if ($indicators && \count($items) > 1) : ?>
        <div class="carousel-indicators">
            <?php foreach ($items as $idx => $_) : ?>
                <button type="button" data-bs-target="#<?php echo htmlspecialchars($carId, \ENT_QUOTES, 'UTF-8'); ?>"
                        data-bs-slide-to="<?php echo $idx; ?>" class="<?php echo $idx === 0 ? 'active' : ''; ?>"
                        aria-current="<?php echo $idx === 0 ? 'true' : 'false'; ?>"
                        aria-label="<?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_FIELD_SLIDES') . ' ' . ($idx + 1), \ENT_QUOTES, 'UTF-8'); ?>"></button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="carousel-inner rounded">
        <?php foreach ($items as $idx => $item) : ?>
            <div class="carousel-item<?php echo $idx === 0 ? ' active' : ''; ?>">
                <?php if (!empty($item['image'])) : ?>
                    <img src="<?php echo htmlspecialchars(ImageHelper::resolveUrl((string) $item['image']), \ENT_QUOTES, 'UTF-8'); ?>"
                         class="d-block w-100" alt="<?php echo htmlspecialchars((string) ($item['title'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                <?php endif; ?>
                <?php if (!empty($item['title']) || !empty($item['caption'])) : ?>
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
                        <?php if (!empty($item['title'])) : ?><h5><?php echo htmlspecialchars((string) $item['title'], \ENT_QUOTES, 'UTF-8'); ?></h5><?php endif; ?>
                        <?php if (!empty($item['caption'])) : ?><p class="mb-0"><?php echo htmlspecialchars((string) $item['caption'], \ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <?php if (\count($items) > 1) : ?>
        <button class="carousel-control-prev" type="button" data-bs-target="#<?php echo htmlspecialchars($carId, \ENT_QUOTES, 'UTF-8'); ?>" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden"><?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_PREVIOUS'), \ENT_QUOTES, 'UTF-8'); ?></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#<?php echo htmlspecialchars($carId, \ENT_QUOTES, 'UTF-8'); ?>" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden"><?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_NEXT'), \ENT_QUOTES, 'UTF-8'); ?></span>
        </button>
    <?php endif; ?>
</div>
