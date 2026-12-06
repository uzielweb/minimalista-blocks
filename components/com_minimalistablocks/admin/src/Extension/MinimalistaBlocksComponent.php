<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Component
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Component\MinimalistaBlocks\Administrator\Extension;

use Joomla\CMS\Categories\CategoryServiceInterface;
use Joomla\CMS\Categories\CategoryServiceTrait;
use Joomla\CMS\Extension\MVCComponent;

\defined('_JEXEC') or die;

/**
 * Main Extension class for Minimalista Blocks Component with native Joomla Categories support.
 */
class MinimalistaBlocksComponent extends MVCComponent implements CategoryServiceInterface
{
    use CategoryServiceTrait;

    protected function getTableNameForSection(?string $section = null)
    {
        return 'mblocks_layouts';
    }

    protected function getStateColumnForSection(?string $section = null)
    {
        return 'published';
    }
}
