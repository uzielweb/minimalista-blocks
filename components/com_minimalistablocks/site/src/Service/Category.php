<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Component
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Component\MinimalistaBlocks\Site\Service;

use Joomla\CMS\Categories\Categories;

\defined('_JEXEC') or die;

/**
 * Component Category tree helper.
 */
class Category extends Categories
{
    public function __construct($options = [])
    {
        $options['table']      = '#__mblocks_layouts';
        $options['extension']  = 'com_minimalistablocks';
        $options['statefield'] = 'published';

        parent::__construct($options);
    }
}
