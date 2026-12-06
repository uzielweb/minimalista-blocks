<?php
declare(strict_types=1);
use Uzielweb\Library\MinimalistaBlocks\Media\ImageHelper;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data     = $displayData['data'] ?? [];
$title    = trim((string) ($data['title'] ?? ''));
$text     = trim((string) ($data['text'] ?? ''));
$image    = trim((string) ($data['image'] ?? ''));
$btnText  = trim((string) ($data['btn_text'] ?? ''));
$btnUrl   = trim((string) ($data['btn_url'] ?? ''));
$btn2Text = trim((string) ($data['btn2_text'] ?? ''));
$btn2Url  = trim((string) ($data['btn2_url'] ?? ''));
if ($title === '' && $text === '') {
    return;
}
?>
<div class="row align-items-center g-4 p-4 p-md-5 rounded-4 bg-body-tertiary border">
    <div class="<?php echo $image !== '' ? 'col-lg-7' : 'col-12'; ?>">
        <?php if ($title !== '') : ?><h2 class="display-6 fw-bold mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
        <?php if ($text !== '') : ?><p class="lead mb-4"><?php echo nl2br(htmlspecialchars($text, \ENT_QUOTES, 'UTF-8')); ?></p><?php endif; ?>
        <div class="d-flex flex-wrap gap-2">
            <?php if ($btnText !== '' && $btnUrl !== '') : ?>
                <a class="btn btn-primary btn-lg mblock-hit-target" href="<?php echo htmlspecialchars($btnUrl, \ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($btnText, \ENT_QUOTES, 'UTF-8'); ?></a>
            <?php endif; ?>
            <?php if ($btn2Text !== '' && $btn2Url !== '') : ?>
                <a class="btn btn-outline-secondary btn-lg mblock-hit-target" href="<?php echo htmlspecialchars($btn2Url, \ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($btn2Text, \ENT_QUOTES, 'UTF-8'); ?></a>
            <?php endif; ?>
        </div>
    </div>
    <?php if ($image !== '') : ?>
        <div class="col-lg-5">
            <img class="img-fluid rounded-3" src="<?php echo htmlspecialchars(ImageHelper::resolveUrl($image, true), \ENT_QUOTES, 'UTF-8'); ?>"
                 alt="<?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
        </div>
    <?php endif; ?>
</div>
