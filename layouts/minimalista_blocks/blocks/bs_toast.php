<?php
declare(strict_types=1);
use Joomla\CMS\Language\Text;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data     = $displayData['data'] ?? [];
$title    = trim((string) ($data['title'] ?? ''));
$meta     = trim((string) ($data['meta'] ?? ''));
$content  = (string) ($data['content'] ?? '');
$autoShow = !empty($data['autohide']) && $data['autohide'] !== '0';
if ($title === '' && trim($content) === '') {
    return;
}
?>
<div class="toast<?php echo $autoShow ? ' show' : ''; ?>" role="alert" aria-live="assertive" aria-atomic="true"<?php echo $autoShow ? ' data-mb-auto-toast="1"' : ''; ?>>
    <div class="toast-header">
        <strong class="me-auto"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></strong>
        <?php if ($meta !== '') : ?><small><?php echo htmlspecialchars($meta, \ENT_QUOTES, 'UTF-8'); ?></small><?php endif; ?>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="<?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_CLOSE'), \ENT_QUOTES, 'UTF-8'); ?>"></button>
    </div>
    <div class="toast-body"><?php echo $content; ?></div>
</div>
