<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Plugin.EditorsXtd
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Plugin\EditorsXtd\MinimalistaBlocks\Extension;

use Joomla\CMS\Editor\Button\Button;
use Joomla\CMS\Event\Plugin\AjaxEvent;
use Joomla\CMS\Event\Editor\EditorButtonsSetupEvent;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Uri\Uri;
use Joomla\Event\SubscriberInterface;
use Uzielweb\Library\MinimalistaBlocks\Helper\ConfigHelper;
use Uzielweb\Library\MinimalistaBlocks\Helper\ThumbnailHelper;
use Uzielweb\Library\MinimalistaBlocks\Registry\BlockRegistry;
use Uzielweb\Library\MinimalistaBlocks\Registry\BootstrapPresetRegistry;

\defined('_JEXEC') or die;

/**
 * Universal Editor Button Plugin:
 * Inserts 30 pure Bootstrap 5.3 HTML presets, saved component Layouts, or {mblocks}/{mblock} shortcodes.
 */
final class MinimalistaBlocks extends CMSPlugin implements SubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            'onEditorButtonsSetup'     => 'onEditorButtonsSetup',
            'onAjaxMinimalistablocks'  => 'onAjaxMinimalistablocks',
        ];
    }

    public function onEditorButtonsSetup(EditorButtonsSetupEvent $event): void
    {
        $subject  = $event->getButtonsRegistry();
        $disabled = $event->getDisabledButtons();
        if (\in_array('minimalistablocks', $disabled, true)) {
            return;
        }

        $this->loadLanguage();
        $editorName = $event->getEditorId();
        $link       = 'index.php?option=com_ajax&plugin=minimalistablocks&group=editors-xtd&format=html&tmpl=component'
            . '&' . Session::getFormToken() . '=1&editor=' . rawurlencode($editorName);

        $button = new Button(
            'minimalistablocks',
            [
                'action'  => 'modal',
                'link'    => $link,
                'text'    => Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_BUTTON'),
                'icon'    => 'cubes',
                'options' => [
                    'height'     => '520px',
                    'width'      => '920px',
                    'modalWidth' => 85,
                ],
            ]
        );

        $subject->add($button);
    }

    public function onAjaxMinimalistablocks(AjaxEvent $event): void
    {
        if (!Session::checkToken('get')) {
            return;
        }

        $app = $this->getApplication();
        $this->loadLanguage();
        $lang = $app->getLanguage();
        $lang->load('lib_minimalistablocks', JPATH_SITE);
        $lang->load('com_minimalistablocks', JPATH_ADMINISTRATOR . '/components/com_minimalistablocks');
        $lang->load('com_minimalistablocks', JPATH_ADMINISTRATOR);

        $doc = $app->getDocument();
        if (method_exists($doc, 'getWebAssetManager')) {
            $wa = $doc->getWebAssetManager();
            if (is_file(JPATH_ROOT . '/media/pkg_minimalistablocks/joomla.asset.json')) {
                $wa->getRegistry()->addRegistryFile('media/pkg_minimalistablocks/joomla.asset.json');
            }
            $wa->useStyle('pkg_minimalistablocks.admin.builder');
            $wa->useScript('pkg_minimalistablocks.admin.builder');
            $wa->useScript('pkg_minimalistablocks.admin.editorxtd');
        }

        foreach ([
            'COM_MINIMALISTABLOCKS_ADD_BS_COL',
            'COM_MINIMALISTABLOCKS_ADD_BS_ROW',
            'COM_MINIMALISTABLOCKS_COL_CONTENT_PLACEHOLDER',
            'COM_MINIMALISTABLOCKS_COL_RESIZE_HINT',
            'COM_MINIMALISTABLOCKS_DELETE_COL',
            'COM_MINIMALISTABLOCKS_DELETE_ROW',
            'COM_MINIMALISTABLOCKS_DRAG_REORDER',
            'COM_MINIMALISTABLOCKS_INSERT_GRID_HTML',
            'COM_MINIMALISTABLOCKS_PRESETS_LABEL',
            'COM_MINIMALISTABLOCKS_ROW_LABEL',
            'COM_MINIMALISTABLOCKS_ROW_MOVE_DOWN',
            'COM_MINIMALISTABLOCKS_ROW_MOVE_UP',
            'LIB_MBLOCKS_SAMPLE_COL_1',
            'LIB_MBLOCKS_SAMPLE_COL_2',
            'LIB_MBLOCKS_VALIGN_CENTER',
            'LIB_MBLOCKS_VALIGN_END',
            'LIB_MBLOCKS_VALIGN_START',
            'LIB_MBLOCKS_VALIGN_STRETCH',
            'PLG_EDITORSXTD_MINIMALISTABLOCKS_WIZ_PH_MAP',
            'PLG_EDITORSXTD_MINIMALISTABLOCKS_WIZ_PH_VIDEO',
            'PLG_EDITORSXTD_MINIMALISTABLOCKS_WIZ_TITLE_MAP',
            'PLG_EDITORSXTD_MINIMALISTABLOCKS_WIZ_TITLE_VIDEO',
        ] as $jsKey) {
            Text::script($jsKey);
        }

        $editor  = htmlspecialchars((string) $app->getInput()->getString('editor', ''), \ENT_QUOTES, 'UTF-8');
        $presets = BootstrapPresetRegistry::getPresets();
        $layouts = ConfigHelper::getSavedLayouts();
        $blocks  = BlockRegistry::getBlocks();

        $out  = '<div class="container-fluid p-3" data-mb-xtd-root="1" data-mb-editor="' . $editor . '">';
        $out .= '<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">';
        $out .= '<ul class="nav nav-pills">';
        $out .= '<li class="nav-item"><button type="button" class="nav-link active" data-mb-xtd-tab="gridbuilder"><i class="fa-solid fa-table-cells me-1" aria-hidden="true"></i>' . htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_TAB_GRIDBUILDER'), \ENT_QUOTES, 'UTF-8') . '</button></li>';
        $out .= '<li class="nav-item"><button type="button" class="nav-link" data-mb-xtd-tab="bootstrap"><i class="fa-brands fa-bootstrap me-1" aria-hidden="true"></i>' . htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_TAB_BOOTSTRAP'), \ENT_QUOTES, 'UTF-8') . '</button></li>';
        $out .= '<li class="nav-item"><button type="button" class="nav-link" data-mb-xtd-tab="layouts"><i class="fa-solid fa-layer-group me-1" aria-hidden="true"></i>' . htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_TAB_LAYOUTS'), \ENT_QUOTES, 'UTF-8') . '</button></li>';
        $out .= '<li class="nav-item"><button type="button" class="nav-link" data-mb-xtd-tab="shortcodes"><i class="fa-solid fa-cubes me-1" aria-hidden="true"></i>' . htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_TAB_SHORTCODES'), \ENT_QUOTES, 'UTF-8') . '</button></li>';
        $out .= '</ul>';
        $out .= '<input type="search" class="form-control w-auto" data-mb-xtd-search="1" placeholder="' . htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_SEARCH'), \ENT_QUOTES, 'UTF-8') . '">';
        $out .= '</div>';

        // Tab 0: Visual Multi-Row Bootstrap 5.3 Grid Builder
        $out .= '<div data-mb-xtd-pane="gridbuilder"><div data-mb-xtd-grid-stage="1"></div></div>';

        // Tab 1: Pure Bootstrap 5.3 HTML Presets (30)
        $bsCategories = array_values(array_unique(array_column($presets, 'category')));
        $out         .= '<div data-mb-xtd-pane="bootstrap" hidden>';
        $out         .= self::renderCategoryBar($bsCategories);
        $out         .= '<div class="row row-cols-1 row-cols-md-3 g-3">';
        foreach ($presets as $preset) {
            $tplId    = 'mb-tpl-bs-' . preg_replace('/[^a-z0-9_-]/', '', $preset['id']);
            $catAttr  = htmlspecialchars($preset['category'], \ENT_QUOTES, 'UTF-8');
            $haystack = htmlspecialchars($preset['title'] . ' ' . $preset['description'] . ' ' . $preset['category'] . ' ' . $preset['id'], \ENT_QUOTES, 'UTF-8');
            $out     .= '<div class="col" data-mb-xtd-card="' . $haystack . '" data-mb-xtd-cat="' . $catAttr . '">';
            $out     .= '<div class="card h-100 mb-xtd-card">';
            $out     .= '<div class="mb-xtd-thumb">' . $preset['thumbnail'] . '</div>';
            $out     .= '<div class="card-body d-flex flex-column">';
            $out     .= '<div class="small text-muted mb-1">' . $catAttr . '</div>';
            $out     .= '<h2 class="h6 card-title mb-2"><i class="' . htmlspecialchars($preset['icon'], \ENT_QUOTES, 'UTF-8') . ' me-2 text-primary" aria-hidden="true"></i>' . htmlspecialchars($preset['title'], \ENT_QUOTES, 'UTF-8') . '</h2>';
            $out     .= '<p class="mb-xtd-desc small text-body-secondary mb-3">' . htmlspecialchars($preset['description'], \ENT_QUOTES, 'UTF-8') . '</p>';
            $out     .= '<textarea class="d-none" id="' . $tplId . '">' . htmlspecialchars($preset['html'], \ENT_QUOTES, 'UTF-8') . '</textarea>';
            $out     .= '<button type="button" class="btn btn-sm btn-primary mt-auto" data-mb-insert-snippet="' . $tplId . '">' . htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_INSERT'), \ENT_QUOTES, 'UTF-8') . '</button>';
            $out     .= '</div></div></div>';
        }
        $out .= '</div></div>';

        // Tab 2: Saved Component Layouts
        $out .= '<div data-mb-xtd-pane="layouts" hidden>';
        if ($layouts === []) {
            $out .= '<div class="alert alert-info">' . htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_NO_LAYOUTS'), \ENT_QUOTES, 'UTF-8') . '</div>';
        } else {
            $out .= '<div class="row row-cols-1 row-cols-md-3 g-3">';
            foreach ($layouts as $lay) {
                $desc      = trim((string) ($lay->description ?? ''));
                $catName   = trim((string) ($lay->category_title ?? $lay->category ?? ''));
                $haystack  = htmlspecialchars((string) $lay->title . ' ' . $desc . ' ' . $catName . ' ' . (string) $lay->alias, \ENT_QUOTES, 'UTF-8');
                $shortcode = '{mblock_layout id="' . (int) $lay->id . '"}';
                $rawThumb  = trim((string) ($lay->thumbnail ?? ''));
                $cleanThumb = $rawThumb !== '' ? explode('#', $rawThumb)[0] : '';
                if ($cleanThumb !== '' && is_file(JPATH_ROOT . '/' . ltrim($cleanThumb, '/'))) {
                    $thumbHtml = '<img class="mb-xtd-layout-img" src="' . htmlspecialchars(Uri::root(true) . '/' . ltrim($cleanThumb, '/'), \ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars((string) $lay->title, \ENT_QUOTES, 'UTF-8') . '" loading="lazy">';
                } else {
                    $thumbHtml = ThumbnailHelper::render(($lay->mode ?? 'blocks') === 'bootstrap' ? 'bs_grid' : 'bs_row');
                }
                $out      .= '<div class="col" data-mb-xtd-card="' . $haystack . '">';
                $out      .= '<div class="card h-100 mb-xtd-card">';
                $out      .= '<div class="mb-xtd-thumb">' . $thumbHtml . '</div>';
                $out      .= '<div class="card-body d-flex flex-column gap-2">';
                if ($catName !== '') {
                    $out .= '<div class="small text-muted">' . htmlspecialchars($catName, \ENT_QUOTES, 'UTF-8') . '</div>';
                }
                $out      .= '<h2 class="h6 card-title mb-0">' . htmlspecialchars((string) $lay->title, \ENT_QUOTES, 'UTF-8') . '</h2>';
                if ($desc !== '') {
                    $out .= '<p class="mb-xtd-desc small text-body-secondary mb-1">' . htmlspecialchars($desc, \ENT_QUOTES, 'UTF-8') . '</p>';
                }
                $out      .= '<div class="d-flex flex-wrap gap-2 mt-auto pt-2">';
                $out      .= '<button type="button" class="btn btn-sm btn-primary" data-mb-insert-snippet="" data-mb-raw-snippet="' . htmlspecialchars($shortcode, \ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_INSERT_DYNAMIC'), \ENT_QUOTES, 'UTF-8') . '</button>';
                if (($lay->mode ?? 'blocks') === 'bootstrap' && trim((string) ($lay->html_code ?? '')) !== '') {
                    $tplId = 'mb-tpl-lay-' . (int) $lay->id;
                    $out  .= '<textarea class="d-none" id="' . $tplId . '">' . htmlspecialchars((string) $lay->html_code, \ENT_QUOTES, 'UTF-8') . '</textarea>';
                    $out  .= '<button type="button" class="btn btn-sm btn-outline-secondary" data-mb-insert-snippet="' . $tplId . '">' . htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_INSERT_COPY'), \ENT_QUOTES, 'UTF-8') . '</button>';
                }
                $out .= '</div></div></div></div>';
            }
            $out .= '</div>';
        }
        $out .= '</div>';

        // Tab 3: Minimalista Block Shortcodes (54 blocks + {mblocks} marker)
        $scCategories = [];
        foreach ($blocks as $def) {
            $catText = Text::_((string) ($def['categoryLabel'] ?? ''));
            if ($catText !== '' && !\in_array($catText, $scCategories, true)) {
                $scCategories[] = $catText;
            }
        }
        $out .= '<div data-mb-xtd-pane="shortcodes" hidden>';
        $out .= '<div class="card mb-3 border-primary" data-mb-xtd-wizard-box="1" hidden>';
        $out .= '<div class="card-header d-flex justify-content-between align-items-center fw-semibold">';
        $out .= '<span><i class="fa-solid fa-wand-magic-sparkles text-primary me-2" aria-hidden="true"></i><span data-mb-xtd-wiz-heading="1">' . htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_WIZ_TITLE'), \ENT_QUOTES, 'UTF-8') . '</span></span>';
        $out .= '<button type="button" class="btn-close" data-mb-xtd-wiz-close="1" aria-label="' . htmlspecialchars(Text::_('LIB_MBLOCKS_CLOSE'), \ENT_QUOTES, 'UTF-8') . '"></button>';
        $out .= '</div>';
        $out .= '<div class="card-body">';
        $out .= '<div class="row g-2 align-items-end">';
        $out .= '<div class="col-md-5">';
        $out .= '<label class="form-label small fw-semibold" data-mb-xtd-wiz-input-label="1">' . htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_WIZ_INPUT'), \ENT_QUOTES, 'UTF-8') . '</label>';
        $out .= '<input type="text" class="form-control form-control-sm" data-mb-xtd-wiz-input="1" placeholder="' . htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_WIZ_PH_VIDEO'), \ENT_QUOTES, 'UTF-8') . '">';
        $out .= '</div>';
        $out .= '<div class="col-md-3">';
        $out .= '<label class="form-label small fw-semibold">' . htmlspecialchars(Text::_('LIB_MBLOCKS_FIELD_RATIO'), \ENT_QUOTES, 'UTF-8') . '</label>';
        $out .= '<select class="form-select form-select-sm" data-mb-xtd-wiz-ratio="1">';
        $out .= '<option value="16x9">16:9</option>';
        $out .= '<option value="21x9">21:9</option>';
        $out .= '<option value="4x3">4:3</option>';
        $out .= '<option value="1x1">1:1</option>';
        $out .= '<option value="9x16">9:16 (Vertical)</option>';
        $out .= '</select>';
        $out .= '</div>';
        $out .= '<div class="col-md-4">';
        $out .= '<label class="form-label small fw-semibold">' . htmlspecialchars(Text::_('LIB_MBLOCKS_FIELD_REQUIRE_CONSENT'), \ENT_QUOTES, 'UTF-8') . '</label>';
        $out .= '<select class="form-select form-select-sm" data-mb-xtd-wiz-consent="1">';
        $out .= '<option value="0">' . htmlspecialchars(Text::_('LIB_MBLOCKS_OPT_CONSENT_DIRECT'), \ENT_QUOTES, 'UTF-8') . '</option>';
        $out .= '<option value="auto">' . htmlspecialchars(Text::_('LIB_MBLOCKS_OPT_CONSENT_AUTO'), \ENT_QUOTES, 'UTF-8') . '</option>';
        $out .= '<option value="1">' . htmlspecialchars(Text::_('LIB_MBLOCKS_OPT_CONSENT_GATE'), \ENT_QUOTES, 'UTF-8') . '</option>';
        $out .= '</select>';
        $out .= '</div>';
        $out .= '</div>';
        $out .= '<div class="d-flex flex-wrap gap-2 mt-3">';
        $out .= '<button type="button" class="btn btn-sm btn-primary" data-mb-xtd-wiz-insert="html"><i class="fa-brands fa-bootstrap me-1" aria-hidden="true"></i>' . htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_WIZ_INSERT_HTML'), \ENT_QUOTES, 'UTF-8') . '</button>';
        $out .= '<button type="button" class="btn btn-sm btn-outline-primary" data-mb-xtd-wiz-insert="shortcode"><i class="fa-solid fa-code me-1" aria-hidden="true"></i>' . htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_WIZ_INSERT_SC'), \ENT_QUOTES, 'UTF-8') . '</button>';
        $out .= '</div>';
        $out .= '</div></div>';
        $out .= '<div class="card mb-3 border-primary"><div class="card-body d-flex justify-content-between align-items-center">';
        $out .= '<div><strong>{mblocks}</strong> — <span class="text-muted">' . htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_MBLOCKS_DESC'), \ENT_QUOTES, 'UTF-8') . '</span></div>';
        $out .= '<button type="button" class="btn btn-sm btn-primary" data-mb-insert-snippet="" data-mb-raw-snippet="{mblocks}">' . htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_INSERT'), \ENT_QUOTES, 'UTF-8') . '</button>';
        $out .= '</div></div>';
        $out .= self::renderCategoryBar($scCategories);
        $out .= '<div class="row row-cols-1 row-cols-md-3 g-3">';
        foreach ($blocks as $type => $def) {
            $labelKey  = (string) ($def['label'] ?? $type);
            $label     = Text::_($labelKey);
            $desc      = Text::_($labelKey . '_DESC');
            $catLabel  = Text::_((string) ($def['categoryLabel'] ?? ''));
            $catAttr   = htmlspecialchars($catLabel, \ENT_QUOTES, 'UTF-8');
            $shortcode = '{mblock type="' . $type . '" title="' . htmlspecialchars($label, \ENT_QUOTES, 'UTF-8') . '"}{/mblock}';
            $haystack  = htmlspecialchars($label . ' ' . $desc . ' ' . $catLabel . ' ' . $type, \ENT_QUOTES, 'UTF-8');
            $out      .= '<div class="col" data-mb-xtd-card="' . $haystack . '" data-mb-xtd-cat="' . $catAttr . '">';
            $out      .= '<div class="card h-100 mb-xtd-card">';
            $out      .= '<div class="mb-xtd-thumb">' . ThumbnailHelper::render((string) $type) . '</div>';
            $out      .= '<div class="card-body d-flex flex-column">';
            $out      .= '<div class="small text-muted mb-1">' . $catAttr . '</div>';
            $out      .= '<h2 class="h6 card-title mb-2"><i class="' . htmlspecialchars((string) ($def['icon'] ?? 'fa-solid fa-cube'), \ENT_QUOTES, 'UTF-8') . ' me-2 text-primary" aria-hidden="true"></i>' . htmlspecialchars($label, \ENT_QUOTES, 'UTF-8') . '</h2>';
            if ($desc !== $labelKey . '_DESC') {
                $out .= '<p class="mb-xtd-desc small text-body-secondary mb-3">' . htmlspecialchars($desc, \ENT_QUOTES, 'UTF-8') . '</p>';
            }
            if ($type === 'video' || $type === 'map') {
                $out .= '<button type="button" class="btn btn-sm btn-primary mt-auto" data-mb-xtd-wizard="' . htmlspecialchars($type, \ENT_QUOTES, 'UTF-8') . '"><i class="fa-solid fa-wand-magic-sparkles me-1" aria-hidden="true"></i>' . htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_CONFIGURE_INSERT'), \ENT_QUOTES, 'UTF-8') . '</button>';
            } else {
                $out .= '<button type="button" class="btn btn-sm btn-outline-primary mt-auto" data-mb-insert-snippet="" data-mb-raw-snippet="' . htmlspecialchars($shortcode, \ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_INSERT_SHORTCODE'), \ENT_QUOTES, 'UTF-8') . '</button>';
            }
            $out      .= '</div></div></div>';
        }
        $out .= '</div></div></div>';

        $event->addResult($out);
    }

    /**
     * @param   array<int, string>  $categories
     */
    private static function renderCategoryBar(array $categories): string
    {
        if ($categories === []) {
            return '';
        }
        $allLabel = htmlspecialchars(Text::_('PLG_EDITORSXTD_MINIMALISTABLOCKS_ALL_CATEGORIES'), \ENT_QUOTES, 'UTF-8');
        $html     = '<div class="mb-xtd-cat-bar" data-mb-xtd-cat-filter="1">';
        $html    .= '<button type="button" class="mb-xtd-cat-pill active" data-mb-xtd-cat-value="">' . $allLabel . '</button>';
        foreach ($categories as $cat) {
            $safe = htmlspecialchars($cat, \ENT_QUOTES, 'UTF-8');
            $html .= '<button type="button" class="mb-xtd-cat-pill" data-mb-xtd-cat-value="' . $safe . '">' . $safe . '</button>';
        }
        $html .= '</div>';

        return $html;
    }
}
