<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Component
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;
use Uzielweb\Library\MinimalistaBlocks\Registry\BootstrapPresetRegistry;

\defined('_JEXEC') or die;

/** @var \Uzielweb\Component\MinimalistaBlocks\Administrator\View\Layout\HtmlView $this */
$wa = $this->document->getWebAssetManager();
$wa->useScript('keepalive');
$wa->useScript('form.validate');
$wa->useScript('showon');

$presets   = BootstrapPresetRegistry::getPresets();
$shortcode = !empty($this->item->id) ? '{mblock_layout id="' . (int) $this->item->id . '"}' : '';
?>
<form action="<?php echo Route::_('index.php?option=com_minimalistablocks&layout=edit&id=' . (int) $this->item->id); ?>"
      method="post" name="adminForm" id="layout-form" class="form-validate">

    <div class="row title-alias form-vertical mb-3">
        <div class="col-12 col-md-6">
            <?php echo $this->form->renderField('title'); ?>
        </div>
        <div class="col-12 col-md-6">
            <?php echo $this->form->renderField('alias'); ?>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-9">
            <div class="main-card p-3 mb-3">
                <?php echo $this->form->renderField('blocks_json'); ?>

                <div data-mb-bs-studio="1" data-showon='[{"field":"jform[mode]","values":["bootstrap"],"sign":"=","op":""}]'>
                    <div class="mb-bs-studio-bar">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="fw-semibold small">
                                <i class="fa-brands fa-bootstrap text-primary me-1" aria-hidden="true"></i>
                                <?php echo Text::_('COM_MINIMALISTABLOCKS_BS_STUDIO_PRESETS'); ?>
                            </span>
                            <select class="form-select form-select-sm w-auto" data-mb-bs-preset-select="1">
                                <option value=""><?php echo Text::_('COM_MINIMALISTABLOCKS_SELECT_BS_PRESET'); ?></option>
                                <?php foreach ($presets as $preset) : ?>
                                    <option value="<?php echo htmlspecialchars($preset['html'], \ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($preset['category'] . ' — ' . $preset['title'], \ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="button" class="btn btn-sm btn-primary" data-mb-bs-preset-insert="1">
                                <i class="fa-solid fa-plus me-1" aria-hidden="true"></i><?php echo Text::_('COM_MINIMALISTABLOCKS_INSERT_PRESET'); ?>
                            </button>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-primary" data-mb-bs-grid-btn="1">
                                <i class="fa-solid fa-table-cells me-1" aria-hidden="true"></i><?php echo Text::_('COM_MINIMALISTABLOCKS_OPEN_GRID_BUILDER'); ?>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-mb-bs-preview-btn="1">
                                <i class="fa-regular fa-eye me-1" aria-hidden="true"></i><?php echo Text::_('COM_MINIMALISTABLOCKS_TOGGLE_PREVIEW'); ?>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3" data-mb-bs-grid-stage="1" hidden></div>

                    <?php echo $this->form->renderField('html_code'); ?>

                    <div class="mb-bs-preview-stage" data-mb-bs-preview-stage="1" hidden></div>
                </div>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="card">
                <div class="card-body form-vertical">
                    <?php echo $this->form->renderField('mode'); ?>
                    <?php echo $this->form->renderField('catid'); ?>
                    <?php echo $this->form->renderField('thumbnail'); ?>
                    <?php echo $this->form->renderField('description'); ?>
                    <?php echo $this->form->renderField('published'); ?>
                    <?php echo $this->form->renderField('id'); ?>

                    <?php if ($shortcode !== '') : ?>
                        <div class="mt-3 pt-3 border-top">
                            <label class="form-label fw-semibold small"><?php echo Text::_('COM_MINIMALISTABLOCKS_SHORTCODE'); ?></label>
                            <div class="input-group input-group-sm mb-3">
                                <input type="text" class="form-control font-monospace" readonly value="<?php echo htmlspecialchars($shortcode, \ENT_QUOTES, 'UTF-8'); ?>">
                                <button type="button" class="btn btn-outline-primary" data-mb-copy="<?php echo htmlspecialchars($shortcode, \ENT_QUOTES, 'UTF-8'); ?>">
                                    <i class="fa-regular fa-copy" aria-hidden="true"></i>
                                </button>
                            </div>
                            <a class="btn btn-sm btn-outline-primary w-100"
                               href="<?php echo Route::_('index.php?option=com_minimalistablocks&task=layouts.export&id=' . (int) $this->item->id . '&' . Session::getFormToken() . '=1'); ?>">
                                <i class="fa-solid fa-file-export me-1" aria-hidden="true"></i><?php echo Text::_('COM_MINIMALISTABLOCKS_EXPORT_JSON'); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="task" value="">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
