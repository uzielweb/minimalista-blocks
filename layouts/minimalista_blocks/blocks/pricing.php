<?php
declare(strict_types=1);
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
<div class="row row-cols-1 row-cols-md-<?php echo min(4, max(1, \count($items))); ?> g-4">
    <?php foreach ($items as $plan) : ?>
        <?php
        $featured = !empty($plan['featured']) && $plan['featured'] !== '0';
        $lines    = array_filter(preg_split('/\r\n|\r|\n/', (string) ($plan['features'] ?? '')) ?: [], static fn (string $l): bool => trim($l) !== '');
        ?>
        <div class="col">
            <div class="card p-4 mblock-pricing-card<?php echo $featured ? ' mblock-pricing-card--featured' : ''; ?>">
                <div class="card-body d-flex flex-column">
                    <?php if (!empty($plan['name'])) : ?><h3 class="h5 mb-2"><?php echo htmlspecialchars((string) $plan['name'], \ENT_QUOTES, 'UTF-8'); ?></h3><?php endif; ?>
                    <div class="display-6 fw-bold mb-3">
                        <?php echo htmlspecialchars((string) ($plan['price'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?>
                        <?php if (!empty($plan['period'])) : ?><small class="fs-6 text-muted fw-normal"><?php echo htmlspecialchars((string) $plan['period'], \ENT_QUOTES, 'UTF-8'); ?></small><?php endif; ?>
                    </div>
                    <?php if ($lines !== []) : ?>
                        <ul class="list-unstyled vstack gap-2 flex-grow-1 mb-4">
                            <?php foreach ($lines as $line) : ?>
                                <li><i class="fa-solid fa-check text-success me-2" aria-hidden="true"></i><?php echo htmlspecialchars(trim($line), \ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <?php if (!empty($plan['btn_text']) && !empty($plan['btn_url'])) : ?>
                        <a class="btn <?php echo $featured ? 'btn-primary' : 'btn-outline-primary'; ?> w-100 mblock-hit-target"
                           href="<?php echo htmlspecialchars((string) $plan['btn_url'], \ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars((string) $plan['btn_text'], \ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
