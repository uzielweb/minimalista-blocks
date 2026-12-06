<?php
declare(strict_types=1);
use Uzielweb\Library\MinimalistaBlocks\Media\ImageHelper;
\defined('_JEXEC') or die;
/** @var array $displayData */
$uid   = (string) ($displayData['uid'] ?? 'mb_gal');
$data  = $displayData['data'] ?? [];
$title = trim((string) ($data['title'] ?? ''));
$cols  = max(1, min(4, (int) ($data['cols'] ?? 3)));
$items = \is_array($data['items'] ?? null) ? $data['items'] : [];
if ($items === []) {
    return;
}
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<div class="row row-cols-1 row-cols-md-<?php echo $cols; ?> g-3">
    <?php foreach ($items as $item) : ?>
        <?php
        $src = ImageHelper::resolveUrl((string) ($item['image'] ?? ''), true);
        if ($src === '') {
            continue;
        }
        $alt = (string) ($item['alt'] ?? '');
        $cap = (string) ($item['caption'] ?? '');
        ?>
        <figure class="col mblock-gallery-item mb-0">
            <button type="button" class="mblock-gallery-btn" data-mb-lightbox="<?php echo htmlspecialchars($uid, \ENT_QUOTES, 'UTF-8'); ?>"
                    data-mb-src="<?php echo htmlspecialchars($src, \ENT_QUOTES, 'UTF-8'); ?>"
                    data-mb-alt="<?php echo htmlspecialchars($alt, \ENT_QUOTES, 'UTF-8'); ?>"
                    data-mb-caption="<?php echo htmlspecialchars($cap, \ENT_QUOTES, 'UTF-8'); ?>">
                <img src="<?php echo htmlspecialchars($src, \ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($alt, \ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
            </button>
            <?php if ($cap !== '') : ?>
                <figcaption class="small text-muted mt-1"><?php echo htmlspecialchars($cap, \ENT_QUOTES, 'UTF-8'); ?></figcaption>
            <?php endif; ?>
        </figure>
    <?php endforeach; ?>
</div>
