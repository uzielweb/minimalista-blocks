<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Plugin.Privacy
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Plugin\Privacy\MinimalistaBlocks\Extension;

use Joomla\CMS\Language\Text;
use Joomla\Component\Privacy\Administrator\Plugin\PrivacyPlugin;

\defined('_JEXEC') or die;

/**
 * Privacy Plugin reporting Minimalista Blocks privacy posture.
 */
final class MinimalistaBlocks extends PrivacyPlugin
{
    /**
     * @return array<int, string>
     */
    public function onPrivacyCollectAdminCapabilities(): array
    {
        $this->loadLanguage();

        return [
            Text::_('PLG_PRIVACY_MINIMALISTABLOCKS') => [
                Text::_('PLG_PRIVACY_MINIMALISTABLOCKS_CAP_FORMS'),
                Text::_('PLG_PRIVACY_MINIMALISTABLOCKS_CAP_EMBEDS'),
                Text::_('PLG_PRIVACY_MINIMALISTABLOCKS_CAP_THEME'),
            ],
        ];
    }
}
