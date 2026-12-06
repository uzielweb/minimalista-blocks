<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Component
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Component\MinimalistaBlocks\Administrator\View\Layout;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

\defined('_JEXEC') or die;

/**
 * Single Layout edit administrator view.
 */
class HtmlView extends BaseHtmlView
{
    public $form;
    public $item;
    public $state;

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
        Text::script('COM_MINIMALISTABLOCKS_COPIED');

        $this->form  = $this->get('Form');
        $this->item  = $this->get('Item');
        $this->state = $this->get('State');

        $this->addToolbar();
        parent::display($tpl);
    }

    protected function addToolbar(): void
    {
        Factory::getApplication()->getInput()->set('hidemainmenu', true);
        $isNew = empty($this->item->id);
        ToolbarHelper::title(
            Text::_($isNew ? 'COM_MINIMALISTABLOCKS_LAYOUT_NEW' : 'COM_MINIMALISTABLOCKS_LAYOUT_EDIT'),
            'layer-group'
        );

        ToolbarHelper::apply('layout.apply');
        ToolbarHelper::save('layout.save');
        ToolbarHelper::save2new('layout.save2new');
        ToolbarHelper::cancel('layout.cancel', $isNew ? 'JTOOLBAR_CANCEL' : 'JTOOLBAR_CLOSE');
    }
}
