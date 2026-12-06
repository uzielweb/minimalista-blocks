<?php
declare(strict_types=1);
use Joomla\CMS\Language\Text;
\defined('_JEXEC') or die;
/** @var array $displayData */
$uid       = (string) ($displayData['uid'] ?? 'mb_off');
$data      = $displayData['data'] ?? [];
$btnText   = trim((string) ($data['btn_text'] ?? ''));
$placement = \in_array($data['placement'] ?? 'offcanvas-start', ['offcanvas-start', 'offcanvas-end', 'offcanvas-top', 'offcanvas-bottom'], true)
    ? (string) $data['placement']
    : 'offcanvas-start';
$title     = trim((string) ($data['title'] ?? ''));
$content   = (string) ($data['content'] ?? '');
if ($btnText === '' && $title === '' && trim($content) === '') {
    return;
}
$oid = $uid . '-offcanvas';
?>
<button type="button" class="btn btn-primary" data-bs-toggle="offcanvas" data-bs-target="#<?php echo htmlspecialchars($oid, \ENT_QUOTES, 'UTF-8'); ?>" aria-controls="<?php echo htmlspecialchars($oid, \ENT_QUOTES, 'UTF-8'); ?>">
    <?php echo htmlspecialchars($btnText !== '' ? $btnText : $title, \ENT_QUOTES, 'UTF-8'); ?>
</button>
<div class="offcanvas <?php echo $placement; ?>" tabindex="-1" id="<?php echo htmlspecialchars($oid, \ENT_QUOTES, 'UTF-8'); ?>">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="<?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_CLOSE'), \ENT_QUOTES, 'UTF-8'); ?>"></button>
    </div>
    <div class="offcanvas-body"><?php echo $content; ?></div>
</div>
