<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Library
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Library\MinimalistaBlocks\Privacy;

use Joomla\CMS\Language\Text;
use Uzielweb\Library\MinimalistaBlocks\Helper\ConfigHelper;

\defined('_JEXEC') or die;

/**
 * LGPD/GDPR Consent Gate wrapper for third-party embeds (YouTube, Vimeo, OSM, Google Maps, Facebook).
 */
final class ConsentHelper
{
    /**
     * Determine whether an embed should pause behind the click-to-load consent gate.
     *
     * @param string $blockMode 'auto' (follow global component setting), '0'/'no'/'off' (load direct), '1'/'yes'/'on' (always gate)
     */
    public static function shouldGate(string $blockMode = 'auto'): bool
    {
        $norm = strtolower(trim($blockMode));
        if (\in_array($norm, ['0', 'no', 'off', 'false', 'direct'], true)) {
            return false;
        }
        if (\in_array($norm, ['1', 'yes', 'on', 'true', 'gate'], true)) {
            return true;
        }

        try {
            return (int) ConfigHelper::getParams()->get('consent_banner_enabled', 1) === 1;
        } catch (\Throwable) {
            return false;
        }
    }

    public static function renderGate(
        string $provider,
        string $providerLabel,
        string $embedHtml,
        string $fallbackUrl = '',
        bool $bypassConsent = false
    ): string {
        if ($bypassConsent) {
            return $embedHtml;
        }

        $safeProvider = htmlspecialchars($provider, \ENT_QUOTES, 'UTF-8');
        $notice       = sprintf(Text::_('LIB_MBLOCKS_CONSENT_GATE_NOTICE'), htmlspecialchars($providerLabel, \ENT_QUOTES, 'UTF-8'));
        $loadBtnLabel = sprintf(Text::_('LIB_MBLOCKS_CONSENT_LOAD_PROVIDER'), htmlspecialchars($providerLabel, \ENT_QUOTES, 'UTF-8'));

        $fallbackLink = '';
        if ($fallbackUrl !== '') {
            $safeUrl      = htmlspecialchars($fallbackUrl, \ENT_QUOTES, 'UTF-8');
            $fallbackLink = '<a class="btn btn-outline-secondary mblock-hit-target" href="' . $safeUrl . '" target="_blank" rel="noopener noreferrer">'
                . '<i class="fa-solid fa-arrow-up-right-from-square me-2" aria-hidden="true"></i>'
                . htmlspecialchars(Text::_('LIB_MBLOCKS_CONSENT_OPEN_EXTERNAL'), \ENT_QUOTES, 'UTF-8')
                . '</a>';
        }

        return '<div class="mblock-consent-box" data-mb-consent-provider="' . $safeProvider . '">'
            . '<p class="mb-3"><i class="fa-solid fa-shield-halved me-2" aria-hidden="true"></i>' . $notice . '</p>'
            . '<div class="d-flex flex-wrap justify-content-center gap-2">'
            . '<button type="button" class="btn btn-primary mblock-hit-target" data-mb-consent-accept="' . $safeProvider . '">'
            . '<i class="fa-solid fa-check me-2" aria-hidden="true"></i>' . $loadBtnLabel
            . '</button>'
            . $fallbackLink
            . '</div>'
            . '<template data-mb-consent-tpl="1">' . $embedHtml . '</template>'
            . '</div>';
    }
}
