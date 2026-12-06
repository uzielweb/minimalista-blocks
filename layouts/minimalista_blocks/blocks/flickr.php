<?php
declare(strict_types=1);
use Joomla\CMS\Language\Text;
use Uzielweb\Library\MinimalistaBlocks\Helper\ConfigHelper;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data   = $displayData['data'] ?? [];
$title  = trim((string) ($data['title'] ?? ''));
$userId = trim((string) ($data['user_id'] ?? ''));
$tags   = trim((string) ($data['tags'] ?? ''));
$limit  = max(1, min(30, (int) ($data['limit'] ?? 12)));
$photos = ConfigHelper::getFlickrPhotos($userId, $tags, $limit);
if ($photos === []) {
    echo '<p class="text-muted">' . htmlspecialchars(Text::_('LIB_MBLOCKS_NO_DATA'), \ENT_QUOTES, 'UTF-8') . '</p>';
    return;
}
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<div class="row row-cols-2 row-cols-md-4 g-3">
    <?php foreach ($photos as $photo) : ?>
        <div class="col">
            <a class="d-block overflow-hidden rounded" href="<?php echo htmlspecialchars($photo['link'], \ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                <img class="w-100 rounded" src="<?php echo htmlspecialchars($photo['image'], \ENT_QUOTES, 'UTF-8'); ?>"
                     alt="<?php echo htmlspecialchars($photo['title'], \ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
            </a>
        </div>
    <?php endforeach; ?>
</div>
