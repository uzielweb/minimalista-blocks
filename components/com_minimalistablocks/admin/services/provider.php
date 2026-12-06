<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Component
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Categories\CategoryFactoryInterface;
use Joomla\CMS\Dispatcher\ComponentDispatcherFactoryInterface;
use Joomla\CMS\Extension\ComponentInterface;
use Joomla\CMS\Extension\Service\Provider\CategoryFactory;
use Joomla\CMS\Extension\Service\Provider\ComponentDispatcherFactory;
use Joomla\CMS\Extension\Service\Provider\MVCFactory;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Uzielweb\Component\MinimalistaBlocks\Administrator\Extension\MinimalistaBlocksComponent;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->registerServiceProvider(new CategoryFactory('\\Uzielweb\\Component\\MinimalistaBlocks'));
        $container->registerServiceProvider(new MVCFactory('\\Uzielweb\\Component\\MinimalistaBlocks'));
        $container->registerServiceProvider(new ComponentDispatcherFactory('\\Uzielweb\\Component\\MinimalistaBlocks'));

        $container->set(
            ComponentInterface::class,
            static function (Container $container): MinimalistaBlocksComponent {
                $component = new MinimalistaBlocksComponent(
                    $container->get(ComponentDispatcherFactoryInterface::class)
                );
                $component->setMVCFactory($container->get(MVCFactoryInterface::class));
                $component->setCategoryFactory($container->get(CategoryFactoryInterface::class));

                return $component;
            }
        );
    }
};
