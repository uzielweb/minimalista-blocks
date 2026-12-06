<?php
declare(strict_types=1);
use Uzielweb\Library\MinimalistaBlocks\Media\ImageHelper;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data    = $displayData['data'] ?? [];
$image   = trim((string) ($data['image'] ?? ''));
$alt     = trim((string) ($data['alt'] ?? ''));
$caption = trim((string) ($data['caption'] ?? ''));
$quote   = trim((string) ($data['quote'] ?? ''));
$cite    = trim((string) ($data['cite'] ?? ''));
if ($image === '' && $quote === '') {
    return;
}
?>
<figure class="figure w-100">
    <?php if ($image !== '') : ?>
        <img src="<?php echo htmlspecialchars(ImageHelper::resolveUrl($image), \ENT_QUOTES, 'UTF-8'); ?>"
             class="figure-img img-fluid rounded" alt="<?php echo htmlspecialchars($alt, \ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
    <?php endif; ?>
    <?php if ($quote !== '') : ?>
        <blockquote class="blockquote"><p><?php echo htmlspecialchars($quote, \ENT_QUOTES, 'UTF-8'); ?></p></blockquote>
    <?php endif; ?>
    <?php if ($caption !== '' || $cite !== '') : ?>
        <figcaption class="figure-caption<?php echo $quote !== '' ? ' blockquote-footer' : ''; ?>">
            <?php echo htmlspecialchars($cite !== '' ? $cite : $caption, \ENT_QUOTES, 'UTF-8'); ?>
        </figcaption>
    <?php endif; ?>
</figure>
