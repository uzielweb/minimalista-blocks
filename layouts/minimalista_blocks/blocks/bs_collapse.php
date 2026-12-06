<?php
declare(strict_types=1);
\defined('_JEXEC') or die;
/** @var array $displayData */
$uid     = (string) ($displayData['uid'] ?? 'mb_col');
$data    = $displayData['data'] ?? [];
$btnText = trim((string) ($data['btn_text'] ?? ''));
$variant = preg_replace('/[^a-z]/', '', (string) ($data['variant'] ?? 'primary'));
$content = (string) ($data['content'] ?? '');
if ($btnText === '' && trim($content) === '') {
    return;
}
$cid = $uid . '-collapse';
?>
<p class="mb-2">
    <button class="btn btn-<?php echo $variant; ?>" type="button" data-bs-toggle="collapse"
            data-bs-target="#<?php echo htmlspecialchars($cid, \ENT_QUOTES, 'UTF-8'); ?>" aria-expanded="false"
            aria-controls="<?php echo htmlspecialchars($cid, \ENT_QUOTES, 'UTF-8'); ?>">
        <?php echo htmlspecialchars($btnText, \ENT_QUOTES, 'UTF-8'); ?>
    </button>
</p>
<div class="collapse" id="<?php echo htmlspecialchars($cid, \ENT_QUOTES, 'UTF-8'); ?>">
    <div class="card card-body"><?php echo $content; ?></div>
</div>
