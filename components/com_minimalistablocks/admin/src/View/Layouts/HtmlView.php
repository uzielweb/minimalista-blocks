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
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Session\Session;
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
        HTMLHelper::_('bootstrap.collapse', '#mbImportJsonCard');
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
        if ($user->authorise('core.manage', 'com_minimalistablocks')) {
            $bar->standardButton('export-json', 'COM_MINIMALISTABLOCKS_EXPORT_JSON')
                ->task('layouts.export')
                ->icon('fa-solid fa-file-export')
                ->listCheck(false);
        }
        if ($user->authorise('core.create', 'com_minimalistablocks')) {
            $bar->linkButton('import-json', 'COM_MINIMALISTABLOCKS_IMPORT_JSON_BTN')
                ->url('#mbImportJsonCard')
                ->icon('fa-solid fa-file-import')
                ->attributes(['data-bs-toggle' => 'collapse', 'role' => 'button', 'aria-controls' => 'mbImportJsonCard']);
            $bar->linkButton('install-starters', 'COM_MINIMALISTABLOCKS_INSTALL_STARTERS')
                ->url('index.php?option=com_minimalistablocks&task=layouts.installStarters&' . Session::getFormToken() . '=1')
                ->icon('fa-solid fa-wand-magic-sparkles');
        }
        $bar->linkButton('categories', 'COM_MINIMALISTABLOCKS_MENU_CATEGORIES')
            ->url('index.php?option=com_categories&extension=com_minimalistablocks')
            ->icon('fa-solid fa-folder-open');
    }
}
