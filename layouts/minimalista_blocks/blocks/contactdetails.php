<?php
declare(strict_types=1);
use Uzielweb\Library\MinimalistaBlocks\Helper\ConfigHelper;
\defined('_JEXEC') or die;
/** @var array $displayData */
$data    = $displayData['data'] ?? [];
$params  = ConfigHelper::getParams();
$title   = trim((string) ($data['title'] ?? ''));
$address = trim((string) ($data['address'] ?? $params->get('business_address', '')));
$phone   = trim((string) ($data['phone'] ?? $params->get('business_phone', '')));
$email   = trim((string) ($data['email'] ?? $params->get('business_email', '')));
if ($address === '' && $phone === '' && $email === '') {
    return;
}
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<ul class="list-unstyled vstack gap-2 mb-0">
    <?php if ($address !== '') : ?>
        <li><i class="fa-solid fa-location-dot text-primary me-2" aria-hidden="true"></i><?php echo htmlspecialchars($address, \ENT_QUOTES, 'UTF-8'); ?></li>
    <?php endif; ?>
    <?php if ($phone !== '') : ?>
        <li><i class="fa-solid fa-phone text-primary me-2" aria-hidden="true"></i><a href="tel:<?php echo htmlspecialchars(preg_replace('/[^0-9+]/', '', $phone), \ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($phone, \ENT_QUOTES, 'UTF-8'); ?></a></li>
    <?php endif; ?>
    <?php if ($email !== '') : ?>
        <li><i class="fa-solid fa-envelope text-primary me-2" aria-hidden="true"></i><a href="mailto:<?php echo htmlspecialchars($email, \ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($email, \ENT_QUOTES, 'UTF-8'); ?></a></li>
    <?php endif; ?>
</ul>
