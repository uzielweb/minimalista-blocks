<?php
declare(strict_types=1);
use Joomla\CMS\Language\Text;
use Uzielweb\Library\MinimalistaBlocks\Media\ImageHelper;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data     = $displayData['data'] ?? [];
$interval = max(0, (int) ($data['interval'] ?? 5000));
$items    = \is_array($data['items'] ?? null) ? $data['items'] : [];
if ($items === []) {
    return;
}
?>
<div class="mblock-slideshow" data-mb-slideshow="1" data-mb-interval="<?php echo $interval; ?>">
    <?php foreach ($items as $idx => $slide) : ?>
        <div class="mblock-slide<?php echo $idx === 0 ? ' is-active' : ''; ?>">
            <?php if (!empty($slide['image'])) : ?>
                <img class="mblock-slide-media" src="<?php echo htmlspecialchars(ImageHelper::resolveUrl((string) $slide['image']), \ENT_QUOTES, 'UTF-8'); ?>"
                     alt="<?php echo htmlspecialchars((string) ($slide['title'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?>"
                     loading="<?php echo $idx === 0 ? 'eager' : 'lazy'; ?>">
            <?php endif; ?>
            <div class="p-4 bg-body-tertiary rounded-bottom">
                <?php if (!empty($slide['title'])) : ?><h2 class="h3 mb-2"><?php echo htmlspecialchars((string) $slide['title'], \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
                <?php if (!empty($slide['text'])) : ?><p class="mb-3"><?php echo htmlspecialchars((string) $slide['text'], \ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
                <?php if (!empty($slide['btn_text']) && !empty($slide['btn_url'])) : ?>
                    <a class="btn btn-primary mblock-hit-target" href="<?php echo htmlspecialchars((string) $slide['btn_url'], \ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars((string) $slide['btn_text'], \ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (\count($items) > 1) : ?>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <button type="button" class="btn btn-outline-secondary mblock-hit-target" data-mb-slide-prev="1" aria-label="<?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_PREVIOUS'), \ENT_QUOTES, 'UTF-8'); ?>">
                <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
            </button>
            <div class="d-flex gap-2">
                <?php foreach ($items as $idx => $_) : ?>
                    <button type="button" class="btn btn-sm btn-outline-primary<?php echo $idx === 0 ? ' active' : ''; ?>"
                            data-mb-slide-dot="<?php echo $idx; ?>" aria-current="<?php echo $idx === 0 ? 'true' : 'false'; ?>">
                        <?php echo $idx + 1; ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-outline-secondary mblock-hit-target" data-mb-slide-next="1" aria-label="<?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_NEXT'), \ENT_QUOTES, 'UTF-8'); ?>">
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>
    <?php endif; ?>
</div>
