<?php
declare(strict_types=1);
use Uzielweb\Library\MinimalistaBlocks\Media\ImageHelper;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data       = $displayData['data'] ?? [];
$image      = trim((string) ($data['image'] ?? ''));
if ($image === '') {
    return;
}
$resolved   = ImageHelper::resolveUrl($image, true);
$decorative = !empty($data['decorative']) && $data['decorative'] !== '0';
$alt        = $decorative ? '' : trim((string) ($data['alt'] ?? ''));
$caption    = trim((string) ($data['caption'] ?? ''));
$lightbox   = !empty($data['lightbox']) && $data['lightbox'] !== '0';
?>
<figure class="mblock-figure mb-0">
    <?php if ($lightbox) : ?>
        <button type="button" class="mblock-gallery-btn" data-mb-lightbox="single"
                data-mb-src="<?php echo htmlspecialchars($resolved, \ENT_QUOTES, 'UTF-8'); ?>"
                data-mb-alt="<?php echo htmlspecialchars($alt, \ENT_QUOTES, 'UTF-8'); ?>"
                data-mb-caption="<?php echo htmlspecialchars($caption, \ENT_QUOTES, 'UTF-8'); ?>">
            <img src="<?php echo htmlspecialchars($resolved, \ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($alt, \ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
        </button>
    <?php else : ?>
        <img src="<?php echo htmlspecialchars($resolved, \ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($alt, \ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
    <?php endif; ?>
    <?php if ($caption !== '') : ?>
        <figcaption class="small text-muted mt-2"><?php echo htmlspecialchars($caption, \ENT_QUOTES, 'UTF-8'); ?></figcaption>
    <?php endif; ?>
</figure>
