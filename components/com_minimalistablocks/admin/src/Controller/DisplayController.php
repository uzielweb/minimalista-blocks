<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Component
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Component\MinimalistaBlocks\Administrator\Controller;

use Joomla\CMS\Cache\CacheControllerFactoryInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\Database\DatabaseInterface;

\defined('_JEXEC') or die;

/**
 * Default Administrator Controller for Minimalista Blocks.
 */
class DisplayController extends BaseController
{
    protected $default_view = 'dashboard';

    public function clearCache(): void
    {
        $this->checkToken('get');

        try {
            $container = Factory::getContainer();
            $cache     = $container->get(CacheControllerFactoryInterface::class)->createCacheController(
                'output',
                ['defaultgroup' => '', 'caching' => true]
            );
            $cache->clean();

            $db = $container->get(DatabaseInterface::class);
            $db->setQuery('DELETE FROM ' . $db->quoteName('#__mblocks_cache'))->execute();

            $this->setMessage(Text::_('COM_MINIMALISTABLOCKS_CACHE_CLEARED'), 'success');
        } catch (\Throwable $e) {
            $this->setMessage($e->getMessage(), 'error');
        }

        $this->setRedirect(Route::_('index.php?option=com_minimalistablocks&view=dashboard', false));
    }
}
