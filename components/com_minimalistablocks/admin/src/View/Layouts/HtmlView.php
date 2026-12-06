<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Component
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Component\MinimalistaBlocks\Administrator\View\Layouts;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

\defined('_JEXEC') or die;

/**
 * Layouts list administrator view.
 */
class HtmlView extends BaseHtmlView
{
    public $items;
    public $pagination;
    public $state;
    public $filterForm;
    public $activeFilters;

    public function display($tpl = null): void
    {
        $wa = $this->getDocument()->getWebAssetManager();
        if (is_file(JPATH_ROOT . '/media/pkg_minimalistablocks/joomla.asset.json')) {
            $wa->getRegistry()->addRegistryFile('media/pkg_minimalistablocks/joomla.asset.json');
        }
        $wa->useStyle('pkg_minimalistablocks.admin.builder');
        $wa->useScript('pkg_minimalistablocks.admin.builder');
        Text::script('COM_MINIMALISTABLOCKS_COPIED');

        $this->items         = $this->get('Items');
        $this->pagination    = $this->get('Pagination');
        $this->state         = $this->get('State');
        $this->filterForm    = $this->get('FilterForm');
        $this->activeFilters = $this->get('ActiveFilters');

        $this->addToolbar();
        parent::display($tpl);
    }

    protected function addToolbar(): void
    {
        ToolbarHelper::title(Text::_('COM_MINIMALISTABLOCKS_LAYOUTS_TITLE'), 'layer-group');

        $user = Factory::getApplication()->getIdentity();
        if ($user->authorise('core.create', 'com_minimalistablocks')) {
            ToolbarHelper::addNew('layout.add');
        }
        if ($user->authorise('core.edit.state', 'com_minimalistablocks')) {
            ToolbarHelper::publish('layouts.publish', 'JTOOLBAR_PUBLISH', true);
            ToolbarHelper::unpublish('layouts.unpublish', 'JTOOLBAR_UNPUBLISH', true);
        }
        if ($user->authorise('core.delete', 'com_minimalistablocks')) {
            ToolbarHelper::deleteList('JGLOBAL_CONFIRM_DELETE', 'layouts.delete', 'JTOOLBAR_DELETE');
        }

        $bar = $this->getDocument()->getToolbar();
        $bar->linkButton('categories', 'COM_MINIMALISTABLOCKS_MENU_CATEGORIES')
            ->url('index.php?option=com_categories&extension=com_minimalistablocks')
            ->icon('fa-solid fa-folder-open');
    }
}
