<?php
declare(strict_types=1);
use Joomla\CMS\Language\Text;
use Uzielweb\Library\MinimalistaBlocks\Media\ImageHelper;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data  = $displayData['data'] ?? [];
$title = trim((string) ($data['title'] ?? ''));
$items = \is_array($data['items'] ?? null) ? $data['items'] : [];
if ($items === []) {
    return;
}
?>
<div class="mblock-carousel-wrap" data-mb-carousel="1">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <?php if ($title !== '') : ?><h2 class="h3 mb-0"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php else : ?><span></span><?php endif; ?>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary mblock-hit-target" data-mb-car-prev="1" aria-label="<?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_PREVIOUS'), \ENT_QUOTES, 'UTF-8'); ?>">
                <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
            </button>
            <button type="button" class="btn btn-outline-secondary mblock-hit-target" data-mb-car-next="1" aria-label="<?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_NEXT'), \ENT_QUOTES, 'UTF-8'); ?>">
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>
    </div>
    <div class="mblock-carousel-track">
        <?php foreach ($items as $item) : ?>
            <article class="card mblock-carousel-item h-100">
                <?php if (!empty($item['image'])) : ?>
                    <img src="<?php echo htmlspecialchars(ImageHelper::resolveUrl((string) $item['image']), \ENT_QUOTES, 'UTF-8'); ?>"
                         class="card-img-top" alt="<?php echo htmlspecialchars((string) ($item['title'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                <?php endif; ?>
                <div class="card-body">
                    <?php if (!empty($item['title'])) : ?><h3 class="h5 card-title"><?php echo htmlspecialchars((string) $item['title'], \ENT_QUOTES, 'UTF-8'); ?></h3><?php endif; ?>
                    <?php if (!empty($item['text'])) : ?><p class="card-text"><?php echo htmlspecialchars((string) $item['text'], \ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
                    <?php if (!empty($item['url'])) : ?>
                        <a class="btn btn-sm btn-outline-primary" href="<?php echo htmlspecialchars((string) $item['url'], \ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_READ_MORE'), \ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</div>
