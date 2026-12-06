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
<?php if ($title !== '') : ?><h2 class="h3 mb-4"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
    <?php foreach ($items as $item) : ?>
        <div class="col">
            <article class="card h-100 text-center">
                <?php if (!empty($item['image'])) : ?>
                    <img class="card-img-top" src="<?php echo htmlspecialchars(ImageHelper::resolveUrl((string) $item['image'], true), \ENT_QUOTES, 'UTF-8'); ?>"
                         alt="<?php echo htmlspecialchars((string) ($item['name'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                <?php endif; ?>
                <div class="card-body">
                    <?php if (!empty($item['name'])) : ?><h3 class="h5 card-title mb-1"><?php echo htmlspecialchars((string) $item['name'], \ENT_QUOTES, 'UTF-8'); ?></h3><?php endif; ?>
                    <?php if (!empty($item['role'])) : ?><div class="small text-primary fw-semibold mb-2"><?php echo htmlspecialchars((string) $item['role'], \ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
                    <?php if (!empty($item['bio'])) : ?><p class="small text-muted mb-0"><?php echo htmlspecialchars((string) $item['bio'], \ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>
