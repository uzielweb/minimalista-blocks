<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Component
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Component\MinimalistaBlocks\Administrator\View\Dashboard;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Uzielweb\Component\MinimalistaBlocks\Administrator\Model\DashboardModel;

\defined('_JEXEC') or die;

/**
 * Dashboard administrator view.
 */
class HtmlView extends BaseHtmlView
{
    /** @var array<string, mixed> */
    public array $diagnostics = [];

    public function display($tpl = null): void
    {
        $app = Factory::getApplication();
        $app->getLanguage()->load('lib_minimalistablocks', JPATH_SITE);

        $wa = $this->getDocument()->getWebAssetManager();
        if (is_file(JPATH_ROOT . '/media/pkg_minimalistablocks/joomla.asset.json')) {
            $wa->getRegistry()->addRegistryFile('media/pkg_minimalistablocks/joomla.asset.json');
        }
        $wa->useStyle('pkg_minimalistablocks.admin.builder');
        $wa->useScript('pkg_minimalistablocks.admin.builder');

        /** @var DashboardModel $model */
        $model             = $this->getModel();
        $this->diagnostics = $model->getDiagnostics();

        $this->addToolbar();
        parent::display($tpl);
    }

    protected function addToolbar(): void
    {
        ToolbarHelper::title(Text::_('COM_MINIMALISTABLOCKS_DASHBOARD_TITLE'), 'cubes');

        $token = Session::getFormToken();
        $bar   = $this->getDocument()->getToolbar();
        $bar->linkButton('newlayout', 'COM_MINIMALISTABLOCKS_NEW_LAYOUT')
            ->url('index.php?option=com_minimalistablocks&task=layout.add')
            ->icon('fa-solid fa-plus');
        $bar->linkButton('layouts', 'COM_MINIMALISTABLOCKS_MANAGE_LAYOUTS')
            ->url('index.php?option=com_minimalistablocks&view=layouts')
            ->icon('fa-solid fa-layer-group');
        $bar->linkButton('categories', 'COM_MINIMALISTABLOCKS_MENU_CATEGORIES')
            ->url('index.php?option=com_categories&extension=com_minimalistablocks')
            ->icon('fa-solid fa-folder-open');
        $bar->linkButton('clearcache', 'COM_MINIMALISTABLOCKS_CLEAR_CACHE')
            ->url('index.php?option=com_minimalistablocks&task=display.clearCache&' . $token . '=1')
            ->icon('fa-solid fa-broom');

        if (Factory::getApplication()->getIdentity()->authorise('core.admin', 'com_minimalistablocks')) {
            ToolbarHelper::preferences('com_minimalistablocks');
        }
    }
}
