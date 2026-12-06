<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Plugin.Content
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\Database\DatabaseInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;
use Uzielweb\Plugin\Content\MinimalistaBlocks\Extension\MinimalistaBlocks;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            static function (Container $container): MinimalistaBlocks {
                $plugin = new MinimalistaBlocks(
                    $container->get(DispatcherInterface::class),
                    (array) PluginHelper::getPlugin('content', 'minimalistablocks')
                );
                $plugin->setApplication(Factory::getApplication());
                $plugin->setDatabase($container->get(DatabaseInterface::class));

                return $plugin;
            }
        );
    }
};
