<?php
declare(strict_types=1);
use Joomla\CMS\Language\Text;
\defined('_JEXEC') or die;
/** @var array $displayData */
$uid     = (string) ($displayData['uid'] ?? 'mb_mod');
$data    = $displayData['data'] ?? [];
$btnText = trim((string) ($data['btn_text'] ?? ''));
$title   = trim((string) ($data['title'] ?? ''));
$content = (string) ($data['content'] ?? '');
if ($btnText === '' && $title === '' && trim($content) === '') {
    return;
}
$mid = $uid . '-dlg';
?>
<button type="button" class="btn btn-primary mblock-hit-target" data-bs-toggle="modal" data-bs-target="#<?php echo htmlspecialchars($mid, \ENT_QUOTES, 'UTF-8'); ?>">
    <?php echo htmlspecialchars($btnText !== '' ? $btnText : $title, \ENT_QUOTES, 'UTF-8'); ?>
</button>
<div class="modal fade" id="<?php echo htmlspecialchars($mid, \ENT_QUOTES, 'UTF-8'); ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="h5 modal-title"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_CLOSE'), \ENT_QUOTES, 'UTF-8'); ?>"></button>
            </div>
            <div class="modal-body"><?php echo $content; ?></div>
        </div>
    </div>
</div>
