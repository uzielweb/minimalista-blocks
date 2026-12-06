<?php
declare(strict_types=1);
use Uzielweb\Library\MinimalistaBlocks\Privacy\ConsentHelper;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data    = $displayData['data'] ?? [];
$title   = trim((string) ($data['title'] ?? ''));
$pageUrl = trim((string) ($data['page_url'] ?? ''));
$tabs    = trim((string) ($data['tabs'] ?? 'timeline'));
$small   = !empty($data['small_header']) && $data['small_header'] !== '0' ? 'true' : 'false';
if ($pageUrl === '') {
    return;
}
$pluginUrl = 'https://www.facebook.com/plugins/page.php?href=' . rawurlencode($pageUrl)
    . '&tabs=' . rawurlencode($tabs) . '&small_header=' . $small . '&adapt_container_width=true&hide_cover=false&show_facepile=true';
$iframe = '<iframe class="w-100 border-0 rounded" height="460" src="' . htmlspecialchars($pluginUrl, \ENT_QUOTES, 'UTF-8')
    . '" title="Facebook" loading="lazy"></iframe>';
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<?php echo ConsentHelper::renderGate('facebook', 'Facebook', $iframe, $pageUrl); ?>
