<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Component
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Component\MinimalistaBlocks\Administrator\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Uzielweb\Library\MinimalistaBlocks\Registry\BlockRegistry;

\defined('_JEXEC') or die;

/**
 * Dashboard diagnostics & statistics model.
 */
class DashboardModel extends BaseDatabaseModel
{
    /**
     * @return array<string, mixed>
     */
    public function getDiagnostics(): array
    {
        $db = $this->getDatabase();

        $contentCount = 0;
        $layoutsCount = 0;

        try {
            $contentCount = (int) $db->setQuery(
                $db->getQuery(true)->select('COUNT(*)')->from($db->quoteName('#__mblocks_content_blocks'))
            )->loadResult();

            $layoutsCount = (int) $db->setQuery(
                $db->getQuery(true)->select('COUNT(*)')->from($db->quoteName('#__mblocks_layouts'))
            )->loadResult();
        } catch (\Throwable) {
            // Keep zeroes if database tables are pending.
        }

        $app = Factory::getApplication();

        return [
            'content_items' => $contentCount,
            'saved_layouts' => $layoutsCount,
            'block_count'   => \count(BlockRegistry::getBlocks()),
            'blocks'        => BlockRegistry::getBlocks(),
            'php_version'   => \PHP_VERSION,
            'caching'       => (int) $app->get('caching', 0),
            'extensions'    => [
                'gd'       => \extension_loaded('gd'),
                'webp'     => \function_exists('imagewebp'),
                'curl'     => \extension_loaded('curl'),
                'sodium'   => \extension_loaded('sodium'),
                'mbstring' => \extension_loaded('mbstring'),
                'dom'      => \extension_loaded('dom'),
            ],
        ];
    }
}
