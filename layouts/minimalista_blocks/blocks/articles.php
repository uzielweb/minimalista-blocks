<?php
declare(strict_types=1);
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\Component\Content\Site\Helper\RouteHelper;
use Uzielweb\Library\MinimalistaBlocks\Helper\ConfigHelper;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data     = $displayData['data'] ?? [];
$title    = trim((string) ($data['title'] ?? ''));
$catId    = max(0, (int) ($data['catid'] ?? 0));
$limit    = max(1, min(24, (int) ($data['limit'] ?? 3)));
$cols     = max(1, min(4, (int) ($data['cols'] ?? 3)));
$articles = ConfigHelper::getArticles($catId, $limit);
if ($articles === []) {
    return;
}
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-4"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<div class="row row-cols-1 row-cols-md-<?php echo $cols; ?> g-4">
    <?php foreach ($articles as $article) : ?>
        <?php
        $slug    = $article->id . ':' . $article->alias;
        $link    = Route::_(RouteHelper::getArticleRoute($slug, $article->catid, $article->language));
        $images  = json_decode((string) ($article->images ?? '{}'), true);
        $introImg = (string) ($images['image_intro'] ?? '');
        $excerpt = HTMLHelper::_('string.truncate', strip_tags((string) ($article->introtext ?? '')), 140);
        ?>
        <div class="col">
            <article class="card h-100">
                <?php if ($introImg !== '') : ?>
                    <img class="card-img-top" src="<?php echo htmlspecialchars($introImg, \ENT_QUOTES, 'UTF-8'); ?>"
                         alt="<?php echo htmlspecialchars((string) $article->title, \ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <h3 class="h5 card-title">
                        <a class="text-decoration-none" href="<?php echo htmlspecialchars($link, \ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars((string) $article->title, \ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </h3>
                    <p class="card-text text-muted flex-grow-1"><?php echo htmlspecialchars($excerpt, \ENT_QUOTES, 'UTF-8'); ?></p>
                    <a class="btn btn-sm btn-outline-primary align-self-start" href="<?php echo htmlspecialchars($link, \ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_READ_MORE'), \ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>
