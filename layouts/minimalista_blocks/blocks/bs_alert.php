<?php
declare(strict_types=1);
use Joomla\CMS\Language\Text;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data        = $displayData['data'] ?? [];
$variant     = preg_replace('/[^a-z]/', '', (string) ($data['variant'] ?? 'primary'));
$title       = trim((string) ($data['title'] ?? ''));
$content     = trim((string) ($data['content'] ?? ''));
$dismissible = !empty($data['dismissible']) && $data['dismissible'] !== '0';
if ($title === '' && $content === '') {
    return;
}
?>
<div class="alert alert-<?php echo $variant; ?><?php echo $dismissible ? ' alert-dismissible fade show' : ''; ?>" role="alert">
    <?php if ($title !== '') : ?>
        <h4 class="alert-heading"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h4>
    <?php endif; ?>
    <div><?php echo $content; ?></div>
    <?php if ($dismissible) : ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="<?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_CLOSE'), \ENT_QUOTES, 'UTF-8'); ?>"></button>
    <?php endif; ?>
</div>
