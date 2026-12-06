<?php
declare(strict_types=1);
use Joomla\CMS\Language\Text;
use Uzielweb\Library\MinimalistaBlocks\Media\ImageHelper;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data  = $displayData['data'] ?? [];
$title = trim((string) ($data['title'] ?? ''));
$cols  = max(1, min(4, (int) ($data['cols'] ?? 3)));
$items = \array_slice(\is_array($data['items'] ?? null) ? $data['items'] : [], 0, 12);
if ($items === []) {
    return;
}
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-4"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<div class="row row-cols-1 row-cols-md-<?php echo $cols; ?> g-4">
    <?php foreach ($items as $item) : ?>
        <div class="col">
            <article class="card h-100">
                <?php if (!empty($item['image'])) : ?>
                    <img class="card-img-top" src="<?php echo htmlspecialchars(ImageHelper::resolveUrl((string) $item['image'], true), \ENT_QUOTES, 'UTF-8'); ?>"
                         alt="<?php echo htmlspecialchars((string) ($item['title'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <?php if (!empty($item['badge'])) : ?>
                        <span class="badge text-bg-primary align-self-start mb-2"><?php echo htmlspecialchars((string) $item['badge'], \ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php endif; ?>
                    <?php if (!empty($item['title'])) : ?><h3 class="h5 card-title"><?php echo htmlspecialchars((string) $item['title'], \ENT_QUOTES, 'UTF-8'); ?></h3><?php endif; ?>
                    <?php if (!empty($item['meta'])) : ?><div class="small text-muted mb-2"><?php echo htmlspecialchars((string) $item['meta'], \ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
                    <?php if (!empty($item['text'])) : ?><p class="card-text flex-grow-1"><?php echo htmlspecialchars((string) $item['text'], \ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
                    <?php if (!empty($item['url'])) : ?>
                        <a class="btn btn-outline-primary mt-2 align-self-start" href="<?php echo htmlspecialchars((string) $item['url'], \ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_READ_MORE'), \ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>
