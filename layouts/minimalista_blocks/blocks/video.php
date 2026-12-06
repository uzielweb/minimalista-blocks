<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Layouts
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

use Joomla\CMS\Language\Text;
use Uzielweb\Library\MinimalistaBlocks\Media\ImageHelper;
use Uzielweb\Library\MinimalistaBlocks\Privacy\ConsentHelper;

\defined('_JEXEC') or die;

/** @var array $displayData */
$data        = \is_array($displayData['data'] ?? null) ? $displayData['data'] : [];
$title       = trim((string) ($data['title'] ?? ''));
$provider    = strtolower(trim((string) ($data['provider'] ?? 'auto')));
$url         = trim((string) ($data['url'] ?? ''));
$ratio       = strtolower(trim((string) ($data['ratio'] ?? '16x9')));
$poster      = trim((string) ($data['poster'] ?? ''));
$consentMode = (string) ($data['require_consent'] ?? 'auto');
$transcript  = trim((string) ($data['transcript'] ?? ''));
$iframeTitle = $title;

if ($url !== '' && str_contains(strtolower($url), '<iframe')) {
    if (preg_match('/\bsrc\s*=\s*["\']([^"\']+)["\']/i', $url, $sm)) {
        $url = trim(html_entity_decode($sm[1], \ENT_QUOTES, 'UTF-8'));
    }
    if ($iframeTitle === '' && preg_match('/\btitle\s*=\s*["\']([^"\']+)["\']/i', $url . ' ' . (string) ($data['url'] ?? ''), $tm)) {
        $iframeTitle = trim(html_entity_decode($tm[1], \ENT_QUOTES, 'UTF-8'));
    }
}

$ratioClass = match ($ratio) {
    '1x1'   => 'ratio ratio-1x1',
    '4x3'   => 'ratio ratio-4x3',
    '21x9'  => 'ratio ratio-21x9',
    '9x16'  => 'ratio mblock-ratio-9x16',
    default => 'ratio ratio-16x9',
};

if ($url === '') {
    if ($title === '') {
        return;
    }
    ?>
    <h2 class="h3 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2>
    <div class="alert alert-secondary mb-0">
        <i class="fa-solid fa-video me-2" aria-hidden="true"></i>
        <?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_VIDEO_MISSING_URL'), \ENT_QUOTES, 'UTF-8'); ?>
    </div>
    <?php
    return;
}

if ($provider === '' || $provider === 'auto') {
    if (str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be')) {
        $provider = 'youtube';
    } elseif (str_contains($url, 'vimeo.com')) {
        $provider = 'vimeo';
    } elseif (preg_match('/\.(mp4|webm|ogg)(\?|#|$)/i', $url) || str_starts_with($url, 'images/') || str_starts_with($url, '/')) {
        $provider = 'local';
    }
}

$embedUrl      = $url;
$providerLabel = 'Video';

if ($provider === 'youtube' && preg_match('~(?:youtube\.com/(?:watch\?.*v=|embed/|shorts/|live/)|youtu\.be/)([a-zA-Z0-9_-]{6,})~', $url, $m)) {
    $embedUrl      = 'https://www.youtube.com/embed/' . $m[1];
    $providerLabel = 'YouTube';
} elseif ($provider === 'vimeo' && preg_match('~vimeo\.com/(?:video/)?(\d+)(?:/([a-zA-Z0-9]+))?~', $url, $m)) {
    $embedUrl      = 'https://player.vimeo.com/video/' . $m[1] . (!empty($m[2]) ? '?h=' . $m[2] : '');
    $providerLabel = 'Vimeo';
} elseif ($provider === 'youtube') {
    $providerLabel = 'YouTube';
} elseif ($provider === 'vimeo') {
    $providerLabel = 'Vimeo';
}

?>
<?php if ($title !== '') : ?><h2 class="h3 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<?php if ($provider === 'local') : ?>
    <?php
    $resolvedVideo  = str_starts_with($url, 'http') ? $url : ImageHelper::resolveUrl($url, true);
    $posterAttr     = '';
    if ($poster !== '') {
        $resolvedPoster = str_starts_with($poster, 'http') ? $poster : ImageHelper::resolveUrl($poster, true);
        $posterAttr     = ' poster="' . htmlspecialchars($resolvedPoster, \ENT_QUOTES, 'UTF-8') . '"';
    }
    ?>
    <div class="<?php echo htmlspecialchars($ratioClass, \ENT_QUOTES, 'UTF-8'); ?> rounded overflow-hidden">
        <video class="w-100 h-100" controls playsinline preload="metadata"<?php echo $posterAttr; ?>>
            <source src="<?php echo htmlspecialchars($resolvedVideo, \ENT_QUOTES, 'UTF-8'); ?>">
        </video>
    </div>
<?php else : ?>
    <?php
    $iframe = '<div class="' . htmlspecialchars($ratioClass, \ENT_QUOTES, 'UTF-8') . ' rounded overflow-hidden">'
        . '<iframe width="1280" height="720" src="' . htmlspecialchars($embedUrl, \ENT_QUOTES, 'UTF-8')
        . '" title="' . htmlspecialchars($iframeTitle !== '' ? $iframeTitle : $providerLabel, \ENT_QUOTES, 'UTF-8')
        . '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"'
        . ' referrerpolicy="strict-origin-when-cross-origin" allowfullscreen loading="lazy"></iframe></div>';

    echo ConsentHelper::renderGate(
        $provider,
        $providerLabel,
        $iframe,
        $url,
        !ConsentHelper::shouldGate($consentMode)
    );
    ?>
<?php endif; ?>
<?php if ($transcript !== '') : ?>
    <details class="mblock-accordion-item mt-3">
        <summary class="mblock-accordion-summary"><?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_FIELD_TRANSCRIPT'), \ENT_QUOTES, 'UTF-8'); ?></summary>
        <div class="mblock-accordion-body"><?php echo nl2br(htmlspecialchars($transcript, \ENT_QUOTES, 'UTF-8')); ?></div>
    </details>
<?php endif; ?>
