<?php
declare(strict_types=1);
use Uzielweb\Library\MinimalistaBlocks\Media\ImageHelper;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data  = $displayData['data'] ?? [];
$speed = max(5, min(120, (int) ($data['speed'] ?? 28)));
$items = \array_slice(\is_array($data['items'] ?? null) ? $data['items'] : [], 0, 30);
if ($items === []) {
    return;
}
$loop = array_merge($items, $items);
?>
<div class="mblock-marquee py-2" style="--mb-marquee-speed:<?php echo $speed; ?>s;">
    <div class="mblock-marquee-track">
        <?php foreach ($loop as $idx => $item) : ?>
            <span class="d-inline-flex align-items-center gap-2 fw-semibold"<?php echo $idx >= \count($items) ? ' aria-hidden="true"' : ''; ?>>
                <?php if (!empty($item['image'])) : ?>
                    <img src="<?php echo htmlspecialchars(ImageHelper::resolveUrl((string) $item['image']), \ENT_QUOTES, 'UTF-8'); ?>" alt="" height="28" loading="lazy">
                <?php endif; ?>
                <?php if (!empty($item['url'])) : ?>
                    <a class="text-decoration-none" href="<?php echo htmlspecialchars((string) $item['url'], \ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars((string) ($item['text'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                <?php else : ?>
                    <span><?php echo htmlspecialchars((string) ($item['text'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
            </span>
        <?php endforeach; ?>
    </div>
</div>
