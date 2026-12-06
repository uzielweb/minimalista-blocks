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
<div class="row row-cols-1 row-cols-md-3 g-4">
    <?php foreach ($items as $item) : ?>
        <div class="col">
            <figure class="card h-100 p-4 mb-0">
                <blockquote class="blockquote flex-grow-1 fs-6">
                    <p><i class="fa-solid fa-quote-left text-primary me-2" aria-hidden="true"></i><?php echo htmlspecialchars((string) ($item['quote'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?></p>
                </blockquote>
                <figcaption class="d-flex align-items-center gap-3 mt-3 pt-3 border-top">
                    <?php if (!empty($item['image'])) : ?>
                        <img class="rounded-circle" width="48" height="48" src="<?php echo htmlspecialchars(ImageHelper::resolveUrl((string) $item['image'], true), \ENT_QUOTES, 'UTF-8'); ?>"
                             alt="<?php echo htmlspecialchars((string) ($item['author'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                    <?php endif; ?>
                    <div>
                        <div class="fw-semibold"><?php echo htmlspecialchars((string) ($item['author'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?></div>
                        <?php if (!empty($item['role'])) : ?><div class="small text-muted"><?php echo htmlspecialchars((string) $item['role'], \ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
                    </div>
                </figcaption>
            </figure>
        </div>
    <?php endforeach; ?>
</div>
