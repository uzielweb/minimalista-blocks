<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Component
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Component\MinimalistaBlocks\Administrator\Controller;

use Joomla\CMS\MVC\Controller\AdminController;

\defined('_JEXEC') or die;

/**
 * Layouts list admin controller.
 */
class LayoutsController extends AdminController
{
    public function getModel($name = 'Layout', $prefix = 'Administrator', $config = ['ignore_request' => true])
    {
        return parent::getModel($name, $prefix, $config);
    }
}
