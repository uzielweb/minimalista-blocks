<?php
declare(strict_types=1);
\defined('_JEXEC') or die;
/** @var array $displayData */
$html = (string) ($displayData['data']['html'] ?? '');
if (trim($html) === '') {
    return;
}
echo $html;
