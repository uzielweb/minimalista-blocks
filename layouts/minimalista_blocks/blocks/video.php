<?php
declare(strict_types=1);
use Uzielweb\Library\MinimalistaBlocks\Privacy\ConsentHelper;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data       = $displayData['data'] ?? [];
$title      = trim((string) ($data['title'] ?? ''));
$provider   = (string) ($data['provider'] ?? 'youtube');
$url        = trim((string) ($data['url'] ?? ''));
$transcript = trim((string) ($data['transcript'] ?? ''));
if ($url === '') {
    return;
}
$embedUrl = $url;
if ($provider === 'youtube' && preg_match('~(?:v=|youtu\.be/)([a-zA-Z0-9_-]{6,})~', $url, $m)) {
    $embedUrl = 'https://www.youtube-nocookie.com/embed/' . $m[1];
} elseif ($provider === 'vimeo' && preg_match('~vimeo\.com/(\d+)~', $url, $m)) {
    $embedUrl = 'https://player.vimeo.com/video/' . $m[1];
}
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<?php if ($provider === 'local') : ?>
    <video class="w-100 rounded" controls preload="metadata">
        <source src="<?php echo htmlspecialchars($url, \ENT_QUOTES, 'UTF-8'); ?>">
    </video>
<?php else : ?>
    <?php
    $iframe = '<div class="ratio ratio-16x9"><iframe src="' . htmlspecialchars($embedUrl, \ENT_QUOTES, 'UTF-8')
        . '" title="' . htmlspecialchars($title !== '' ? $title : $provider, \ENT_QUOTES, 'UTF-8')
        . '" allowfullscreen loading="lazy"></iframe></div>';
    echo ConsentHelper::renderGate($provider, strtoupper($provider), $iframe, $url);
    ?>
<?php endif; ?>
<?php if ($transcript !== '') : ?>
    <details class="mblock-accordion-item mt-3">
        <summary class="mblock-accordion-summary"><?php echo htmlspecialchars(\Joomla\CMS\Language\Text::_('LIB_MBLOCKS_FIELD_TRANSCRIPT'), \ENT_QUOTES, 'UTF-8'); ?></summary>
        <div class="mblock-accordion-body"><?php echo nl2br(htmlspecialchars($transcript, \ENT_QUOTES, 'UTF-8')); ?></div>
    </details>
<?php endif; ?>
