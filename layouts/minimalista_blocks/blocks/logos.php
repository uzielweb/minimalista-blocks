<?php
declare(strict_types=1);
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
<?php if ($title !== '') : ?><h2 class="h4 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 g-3 align-items-center">
    <?php foreach ($items as $item) : ?>
        <?php $src = ImageHelper::resolveUrl((string) ($item['image'] ?? ''), true); ?>
        <div class="col">
            <?php if (!empty($item['url'])) : ?>
                <a class="mblock-logo-item text-decoration-none" href="<?php echo htmlspecialchars((string) $item['url'], \ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                    <?php if ($src !== '') : ?><img src="<?php echo htmlspecialchars($src, \ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars((string) ($item['name'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?>" loading="lazy"><?php else : ?><span><?php echo htmlspecialchars((string) ($item['name'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?>
                </a>
            <?php else : ?>
                <div class="mblock-logo-item">
                    <?php if ($src !== '') : ?><img src="<?php echo htmlspecialchars($src, \ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars((string) ($item['name'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?>" loading="lazy"><?php else : ?><span><?php echo htmlspecialchars((string) ($item['name'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
