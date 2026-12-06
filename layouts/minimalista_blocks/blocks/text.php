<?php
declare(strict_types=1);
\defined('_JEXEC') or die;
/** @var array $displayData */
$data    = $displayData['data'] ?? [];
$title   = trim((string) ($data['title'] ?? ''));
$content = (string) ($data['content'] ?? '');
if ($title === '' && trim($content) === '') {
    return;
}
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<div class="mblock-richtext"><?php echo $content; ?></div>
