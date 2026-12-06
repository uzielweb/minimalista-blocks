<?php
declare(strict_types=1);
use Uzielweb\Library\MinimalistaBlocks\Media\ImageHelper;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data  = $displayData['data'] ?? [];
$cols  = max(1, min(4, (int) ($data['cols'] ?? 3)));
$items = \is_array($data['items'] ?? null) ? $data['items'] : [];
if ($items === []) {
    return;
}
?>
<div class="row row-cols-1 row-cols-md-<?php echo $cols; ?> g-4">
    <?php foreach ($items as $item) : ?>
        <div class="col">
            <div class="card h-100">
                <?php if (!empty($item['image'])) : ?>
                    <img src="<?php echo htmlspecialchars(ImageHelper::resolveUrl((string) $item['image']), \ENT_QUOTES, 'UTF-8'); ?>"
                         class="card-img-top" alt="<?php echo htmlspecialchars((string) ($item['title'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                <?php endif; ?>
                <div class="card-body">
                    <?php if (!empty($item['title'])) : ?>
                        <h5 class="card-title"><?php echo htmlspecialchars((string) $item['title'], \ENT_QUOTES, 'UTF-8'); ?></h5>
                    <?php endif; ?>
                    <?php if (!empty($item['text'])) : ?>
                        <p class="card-text"><?php echo htmlspecialchars((string) $item['text'], \ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endif; ?>
                    <?php if (!empty($item['btn_text']) && !empty($item['btn_url'])) : ?>
                        <a href="<?php echo htmlspecialchars((string) $item['btn_url'], \ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-primary">
                            <?php echo htmlspecialchars((string) $item['btn_text'], \ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
