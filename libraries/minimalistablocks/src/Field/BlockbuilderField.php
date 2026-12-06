<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Library
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Library\MinimalistaBlocks\Field;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\FormField;
use Joomla\CMS\Language\Text;
use Uzielweb\Library\MinimalistaBlocks\Helper\ConfigHelper;
use Uzielweb\Library\MinimalistaBlocks\Helper\ThumbnailHelper;
use Uzielweb\Library\MinimalistaBlocks\Registry\BlockRegistry;

\defined('_JEXEC') or die;

/**
 * Global Joomla 6 visual block builder field (autoloaded via lib_minimalistablocks across all extensions).
 */
class BlockbuilderField extends FormField
{
    protected $type = 'Blockbuilder';

    protected function getInput(): string
    {
        $app = Factory::getApplication();
        $doc = $app->getDocument();

        $lang = $app->getLanguage();
        $lang->load('lib_minimalistablocks', JPATH_SITE);
        $lang->load('com_minimalistablocks', JPATH_ADMINISTRATOR . '/components/com_minimalistablocks');
        $lang->load('com_minimalistablocks', JPATH_ADMINISTRATOR);

        if (method_exists($doc, 'getWebAssetManager')) {
            $wa       = $doc->getWebAssetManager();
            $registry = $wa->getRegistry();
            if (is_file(JPATH_ROOT . '/media/pkg_minimalistablocks/joomla.asset.json')) {
                $registry->addRegistryFile('media/pkg_minimalistablocks/joomla.asset.json');
            }
            $wa->useStyle('pkg_minimalistablocks.admin.builder');
            $wa->useScript('pkg_minimalistablocks.admin.builder');
        }

        $catalog = BlockRegistry::getBlocks();
        self::registerJsStrings($catalog);

        foreach ($catalog as $type => &$def) {
            $labelKey          = (string) ($def['label'] ?? $type);
            $descKey           = $labelKey . '_DESC';
            $descText          = Text::_($descKey);
            $def['description'] = $descText !== $descKey ? $descText : '';
            $def['thumbnail']   = ThumbnailHelper::render((string) $type);
        }
        unset($def);

        $rawValue = \is_string($this->value) ? $this->value : json_encode($this->value ?: [], \JSON_UNESCAPED_UNICODE);
        if (!\is_string($rawValue) || trim($rawValue) === '' || $rawValue === 'null') {
            $rawValue = '[]';
        }

        $catalogJson = json_encode($catalog, \JSON_UNESCAPED_UNICODE) ?: '{}';
        $layouts     = ConfigHelper::getSavedLayouts();

        $categories = [];
        foreach ($catalog as $def) {
            $catKey = (string) ($def['category'] ?? '');
            if ($catKey !== '' && !isset($categories[$catKey])) {
                $categories[$catKey] = (string) ($def['categoryLabel'] ?? $catKey);
            }
        }

        $catTabsHtml = '<button type="button" class="btn btn-sm btn-primary" data-mb-picker-cat="all">'
            . htmlspecialchars(Text::_('COM_MINIMALISTABLOCKS_CAT_ALL'), \ENT_QUOTES, 'UTF-8')
            . '</button>';
        foreach ($categories as $catKey => $catLabel) {
            $catTabsHtml .= '<button type="button" class="btn btn-sm btn-outline-secondary" data-mb-picker-cat="'
                . htmlspecialchars($catKey, \ENT_QUOTES, 'UTF-8') . '">'
                . htmlspecialchars(Text::_($catLabel), \ENT_QUOTES, 'UTF-8')
                . '</button>';
        }

        $layoutOptions = '<option value="">' . htmlspecialchars(Text::_('COM_MINIMALISTABLOCKS_SELECT_SAVED_LAYOUT'), \ENT_QUOTES, 'UTF-8') . '</option>';
        foreach ($layouts as $lay) {
            if (($lay->mode ?? 'blocks') === 'blocks' && !empty($lay->blocks_json)) {
                $layoutOptions .= '<option value="' . htmlspecialchars((string) $lay->blocks_json, \ENT_QUOTES, 'UTF-8') . '">'
                    . htmlspecialchars((string) $lay->title, \ENT_QUOTES, 'UTF-8') . '</option>';
            }
        }

        $countInit = \count(json_decode($rawValue, true) ?: []);

        return '<div class="mb-builder-root" data-mb-builder="1">'
            . '<script type="application/json" data-mb-catalog-json="1">' . str_replace('</script>', '<\/script>', $catalogJson) . '</script>'
            . '<div class="mb-builder-toolbar">'
            . '<div class="d-flex align-items-center gap-2 flex-wrap">'
            . '<button type="button" class="btn btn-primary" data-mb-add-block="1">'
            . '<i class="fa-solid fa-plus me-2" aria-hidden="true"></i>' . htmlspecialchars(Text::_('COM_MINIMALISTABLOCKS_ADD_BLOCK'), \ENT_QUOTES, 'UTF-8')
            . '</button>'
            . '<button type="button" class="btn btn-outline-primary" data-mb-add-row="1">'
            . '<i class="fa-solid fa-table-cells me-2" aria-hidden="true"></i>' . htmlspecialchars(Text::_('COM_MINIMALISTABLOCKS_ADD_BS_ROW'), \ENT_QUOTES, 'UTF-8')
            . '</button>'
            . '<button type="button" class="btn btn-sm btn-outline-secondary" data-mb-expand-all="1">'
            . '<i class="fa-solid fa-angles-down me-1" aria-hidden="true"></i>' . htmlspecialchars(Text::_('COM_MINIMALISTABLOCKS_EXPAND_ALL'), \ENT_QUOTES, 'UTF-8')
            . '</button>'
            . '<button type="button" class="btn btn-sm btn-outline-secondary" data-mb-collapse-all="1">'
            . '<i class="fa-solid fa-angles-up me-1" aria-hidden="true"></i>' . htmlspecialchars(Text::_('COM_MINIMALISTABLOCKS_COLLAPSE_ALL'), \ENT_QUOTES, 'UTF-8')
            . '</button>'
            . '<span class="badge bg-secondary-subtle text-body border" data-mb-count="1">' . $countInit . '</span>'
            . '</div>'
            . '<div class="d-flex gap-2 align-items-center flex-wrap">'
            . '<select class="form-select form-select-sm w-auto" data-mb-load-layout="1" aria-label="' . htmlspecialchars(Text::_('COM_MINIMALISTABLOCKS_SELECT_SAVED_LAYOUT'), \ENT_QUOTES, 'UTF-8') . '">' . $layoutOptions . '</select>'
            . '<button type="button" class="btn btn-sm btn-outline-secondary" data-mb-load-layout-btn="1">'
            . '<i class="fa-solid fa-file-import me-1" aria-hidden="true"></i>' . htmlspecialchars(Text::_('COM_MINIMALISTABLOCKS_LOAD_LAYOUT'), \ENT_QUOTES, 'UTF-8')
            . '</button>'
            . '</div>'
            . '</div>'
            . '<div class="mb-builder-empty" data-mb-builder-empty="1"' . ($countInit > 0 ? ' hidden' : '') . '>'
            . '<i class="fa-solid fa-cubes fa-lg me-2 text-primary" aria-hidden="true"></i>'
            . '<span>' . htmlspecialchars(Text::_('COM_MINIMALISTABLOCKS_NO_BLOCKS_YET'), \ENT_QUOTES, 'UTF-8') . '</span>'
            . '</div>'
            . '<div class="mb-builder-list" data-mb-builder-list="1"></div>'
            . '<textarea class="d-none" name="' . htmlspecialchars($this->name, \ENT_QUOTES, 'UTF-8') . '" id="' . htmlspecialchars($this->id, \ENT_QUOTES, 'UTF-8') . '" data-mb-builder-input="1">'
            . htmlspecialchars($rawValue, \ENT_QUOTES, 'UTF-8')
            . '</textarea>'
            . '<div class="mb-picker-backdrop" data-mb-picker="1" hidden>'
            . '<div class="mb-picker-dialog" role="dialog" aria-modal="true" aria-label="' . htmlspecialchars(Text::_('COM_MINIMALISTABLOCKS_PICKER_TITLE'), \ENT_QUOTES, 'UTF-8') . '">'
            . '<div class="d-flex justify-content-between align-items-center mb-3">'
            . '<h3 class="h5 mb-0"><i class="fa-solid fa-cubes me-2 text-primary" aria-hidden="true"></i>' . htmlspecialchars(Text::_('COM_MINIMALISTABLOCKS_PICKER_TITLE'), \ENT_QUOTES, 'UTF-8') . '</h3>'
            . '<button type="button" class="btn btn-sm btn-outline-secondary" data-mb-picker-close="1" aria-label="' . htmlspecialchars(Text::_('LIB_MBLOCKS_CLOSE'), \ENT_QUOTES, 'UTF-8') . '">'
            . '<i class="fa-solid fa-xmark" aria-hidden="true"></i>'
            . '</button>'
            . '</div>'
            . '<div class="mb-picker-cats d-flex flex-wrap gap-2 mb-3" data-mb-picker-cats="1">' . $catTabsHtml . '</div>'
            . '<input type="search" class="form-control mb-3" data-mb-picker-search="1" placeholder="' . htmlspecialchars(Text::_('COM_MINIMALISTABLOCKS_PICKER_SEARCH'), \ENT_QUOTES, 'UTF-8') . '">'
            . '<div class="mb-picker-grid" data-mb-picker-grid="1"></div>'
            . '</div>'
            . '</div>'
            . '</div>';
    }

    /**
     * Export all translation keys used by admin-builder.js into Joomla.Text.
     *
     * @param array<string, array<string, mixed>> $catalog
     */
    private static function registerJsStrings(array $catalog): void
    {
        static $loaded = false;
        if ($loaded) {
            return;
        }
        $loaded = true;

        $keys = [
            'COM_MINIMALISTABLOCKS_ADD_BLOCK',
            'COM_MINIMALISTABLOCKS_ADD_BS_COL',
            'COM_MINIMALISTABLOCKS_ADD_BS_ROW',
            'COM_MINIMALISTABLOCKS_BLOCKS_COUNT',
            'COM_MINIMALISTABLOCKS_COL_CONTENT_PLACEHOLDER',
            'COM_MINIMALISTABLOCKS_COL_RESIZE_HINT',
            'COM_MINIMALISTABLOCKS_COPIED',
            'COM_MINIMALISTABLOCKS_DELETE_COL',
            'COM_MINIMALISTABLOCKS_DELETE_ROW',
            'COM_MINIMALISTABLOCKS_DRAG_REORDER',
            'COM_MINIMALISTABLOCKS_INSERT_GRID_HTML',
            'COM_MINIMALISTABLOCKS_NESTED_BLOCKS',
            'COM_MINIMALISTABLOCKS_PRESETS_LABEL',
            'COM_MINIMALISTABLOCKS_ROW_LABEL',
            'COM_MINIMALISTABLOCKS_ROW_MOVE_DOWN',
            'COM_MINIMALISTABLOCKS_ROW_MOVE_UP',
            'LIB_MBLOCKS_ADD_ITEM',
            'LIB_MBLOCKS_ALIGN',
            'LIB_MBLOCKS_ALIGN_CENTER',
            'LIB_MBLOCKS_ALIGN_END',
            'LIB_MBLOCKS_ALIGN_START',
            'LIB_MBLOCKS_ANIM_DELAY',
            'LIB_MBLOCKS_ANIM_DURATION',
            'LIB_MBLOCKS_ANIM_EFFECT',
            'LIB_MBLOCKS_ANIM_EVERY',
            'LIB_MBLOCKS_ANIM_FADE',
            'LIB_MBLOCKS_ANIM_GROW',
            'LIB_MBLOCKS_ANIM_LOAD',
            'LIB_MBLOCKS_ANIM_ONCE',
            'LIB_MBLOCKS_ANIM_SHRINK',
            'LIB_MBLOCKS_ANIM_SLIDE_DOWN',
            'LIB_MBLOCKS_ANIM_SLIDE_LEFT',
            'LIB_MBLOCKS_ANIM_SLIDE_RIGHT',
            'LIB_MBLOCKS_ANIM_SLIDE_UP',
            'LIB_MBLOCKS_ANIM_TRIGGER',
            'LIB_MBLOCKS_ANIM_ZOOM',
            'LIB_MBLOCKS_BG_COLOR',
            'LIB_MBLOCKS_BG_IMAGE',
            'LIB_MBLOCKS_CLOSE',
            'LIB_MBLOCKS_COLOUR_SCHEME',
            'LIB_MBLOCKS_CSS_CLASS',
            'LIB_MBLOCKS_DUPLICATE',
            'LIB_MBLOCKS_ELEMENT_ID',
            'LIB_MBLOCKS_MOVE_DOWN',
            'LIB_MBLOCKS_MOVE_UP',
            'LIB_MBLOCKS_NONE',
            'LIB_MBLOCKS_PADDING_Y',
            'LIB_MBLOCKS_PARALLAX',
            'LIB_MBLOCKS_PARALLAX_FADE',
            'LIB_MBLOCKS_PARALLAX_ROTATE',
            'LIB_MBLOCKS_PARALLAX_SCALE',
            'LIB_MBLOCKS_PARALLAX_X',
            'LIB_MBLOCKS_PARALLAX_Y',
            'LIB_MBLOCKS_PURE_BOOTSTRAP',
            'LIB_MBLOCKS_REMOVE',
            'LIB_MBLOCKS_SCHEME_DARK',
            'LIB_MBLOCKS_SCHEME_INHERIT',
            'LIB_MBLOCKS_SCHEME_LIGHT',
            'LIB_MBLOCKS_SPACE_0',
            'LIB_MBLOCKS_SPACE_1',
            'LIB_MBLOCKS_SPACE_2',
            'LIB_MBLOCKS_SPACE_3',
            'LIB_MBLOCKS_SPACE_4',
            'LIB_MBLOCKS_SPACE_5',
            'LIB_MBLOCKS_TAB_ANIMATION',
            'LIB_MBLOCKS_TAB_CONTENT',
            'LIB_MBLOCKS_TAB_LAYOUT',
            'LIB_MBLOCKS_TEXT_COLOR',
            'LIB_MBLOCKS_TOGGLE',
            'LIB_MBLOCKS_WIDTH',
            'LIB_MBLOCKS_WIDTH_CONTAINER',
            'LIB_MBLOCKS_WIDTH_FULL',
            'LIB_MBLOCKS_WRAPPER',
            'LIB_MBLOCKS_WRAPPER_ASIDE',
            'LIB_MBLOCKS_WRAPPER_DIV',
            'LIB_MBLOCKS_WRAPPER_SECTION',
        ];

        foreach ($catalog as $def) {
            $keys[] = (string) ($def['label'] ?? '');
            $keys[] = (string) ($def['categoryLabel'] ?? '');
            foreach ($def['fields'] ?? [] as $field) {
                $keys[] = (string) ($field['label'] ?? '');
                foreach ($field['options'] ?? [] as $opt) {
                    $keys[] = (string) ($opt['label'] ?? '');
                }
                foreach ($field['fields'] ?? [] as $subField) {
                    $keys[] = (string) ($subField['label'] ?? '');
                    foreach ($subField['options'] ?? [] as $subOpt) {
                        $keys[] = (string) ($subOpt['label'] ?? '');
                    }
                }
            }
        }

        foreach (array_unique(array_filter($keys)) as $key) {
            Text::script($key);
        }
    }
}
