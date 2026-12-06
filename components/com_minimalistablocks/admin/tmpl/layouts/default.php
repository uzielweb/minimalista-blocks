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
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Uri\Uri;
use Uzielweb\Library\MinimalistaBlocks\Helper\ThumbnailHelper;

\defined('_JEXEC') or die;

/** @var \Uzielweb\Component\MinimalistaBlocks\Administrator\View\Layouts\HtmlView $this */
$listOrder = $this->escape($this->state->get('list.ordering', 'a.id'));
$listDirn  = $this->escape($this->state->get('list.direction', 'DESC'));
$token     = Session::getFormToken();
?>
<div class="card mb-3 collapse" id="mbImportJsonCard">
    <div class="card-header fw-semibold d-flex justify-content-between align-items-center">
        <span><i class="fa-solid fa-file-import text-primary me-2" aria-hidden="true"></i><?php echo Text::_('COM_MINIMALISTABLOCKS_IMPORT_JSON_TITLE'); ?></span>
        <button type="button" class="btn-close" data-bs-toggle="collapse" data-bs-target="#mbImportJsonCard" aria-label="<?php echo Text::_('LIB_MBLOCKS_CLOSE'); ?>"></button>
    </div>
    <div class="card-body">
        <form action="<?php echo Route::_('index.php?option=com_minimalistablocks&task=layouts.import'); ?>"
              method="post" enctype="multipart/form-data" class="row g-3 align-items-end">
            <div class="col-md-8">
                <label class="form-label fw-semibold" for="mbImportFile"><?php echo Text::_('COM_MINIMALISTABLOCKS_IMPORT_JSON_LABEL'); ?></label>
                <input type="file" class="form-control" id="mbImportFile" name="jform_import_file" accept=".json,application/json" required>
                <div class="form-text"><?php echo Text::_('COM_MINIMALISTABLOCKS_IMPORT_JSON_HELP'); ?></div>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fa-solid fa-upload me-1" aria-hidden="true"></i><?php echo Text::_('COM_MINIMALISTABLOCKS_IMPORT_JSON_SUBMIT'); ?>
                </button>
            </div>
            <?php echo HTMLHelper::_('form.token'); ?>
        </form>
    </div>
</div>

<form action="<?php echo Route::_('index.php?option=com_minimalistablocks&view=layouts'); ?>" method="post" name="adminForm" id="adminForm">
    <?php echo LayoutHelper::render('joomla.searchtools.default', ['view' => $this]); ?>
    <?php if (empty($this->items)) : ?>
        <div class="alert alert-info d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <span class="icon-info-circle me-2" aria-hidden="true"></span>
                <?php echo Text::_('JGLOBAL_NO_MATCHING_RESULTS'); ?>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-primary btn-sm" href="<?php echo Route::_('index.php?option=com_minimalistablocks&task=layouts.installStarters&' . $token . '=1'); ?>">
                    <i class="fa-solid fa-wand-magic-sparkles me-1" aria-hidden="true"></i><?php echo Text::_('COM_MINIMALISTABLOCKS_INSTALL_STARTERS'); ?>
                </a>
                <a class="btn btn-primary btn-sm" href="<?php echo Route::_('index.php?option=com_minimalistablocks&task=layout.add'); ?>">
                    <i class="fa-solid fa-plus me-1" aria-hidden="true"></i><?php echo Text::_('COM_MINIMALISTABLOCKS_NEW_LAYOUT'); ?>
                </a>
            </div>
        </div>
    <?php else : ?>
        <table class="table itemList align-middle" id="layoutsList">
            <thead>
                <tr>
                    <td class="w-1 text-center"><?php echo HTMLHelper::_('grid.checkall'); ?></td>
                    <th scope="col" class="w-5 text-center"><?php echo Text::_('JSTATUS'); ?></th>
                    <th scope="col" style="width:110px;"><?php echo Text::_('COM_MINIMALISTABLOCKS_FIELD_THUMBNAIL'); ?></th>
                    <th scope="col"><?php echo HTMLHelper::_('searchtools.sort', 'JGLOBAL_TITLE', 'a.title', $listDirn, $listOrder); ?></th>
                    <th scope="col" class="w-15"><?php echo HTMLHelper::_('searchtools.sort', 'JCATEGORY', 'category_title', $listDirn, $listOrder); ?></th>
                    <th scope="col" class="w-10"><?php echo Text::_('COM_MINIMALISTABLOCKS_LAYOUT_MODE'); ?></th>
                    <th scope="col" class="w-25"><?php echo Text::_('COM_MINIMALISTABLOCKS_SHORTCODE'); ?></th>
                    <th scope="col" class="w-5 text-center"><?php echo Text::_('COM_MINIMALISTABLOCKS_EXPORT_JSON'); ?></th>
                    <th scope="col" class="w-5 text-end"><?php echo HTMLHelper::_('searchtools.sort', 'JGRID_HEADING_ID', 'a.id', $listDirn, $listOrder); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($this->items as $i => $item) : ?>
                    <?php
                    $shortcode  = '{mblock_layout id="' . (int) $item->id . '"}';
                    $rawThumb   = trim((string) ($item->thumbnail ?? ''));
                    $cleanThumb = $rawThumb !== '' ? explode('#', $rawThumb)[0] : '';
                    $hasThumb   = $cleanThumb !== '' && is_file(JPATH_ROOT . '/' . ltrim($cleanThumb, '/'));
                    ?>
                    <tr>
                        <td class="text-center"><?php echo HTMLHelper::_('grid.id', $i, $item->id); ?></td>
                        <td class="text-center"><?php echo HTMLHelper::_('jgrid.published', $item->published, $i, 'layouts.', true); ?></td>
                        <td>
                            <div class="mb-layout-thumb-box">
                                <?php if ($hasThumb) : ?>
                                    <img src="<?php echo htmlspecialchars(Uri::root(true) . '/' . ltrim($cleanThumb, '/'), \ENT_QUOTES, 'UTF-8'); ?>"
                                         alt="<?php echo $this->escape($item->title); ?>" loading="lazy">
                                <?php else : ?>
                                    <?php echo ThumbnailHelper::render(($item->mode ?? 'blocks') === 'bootstrap' ? 'bs_grid' : 'bs_row'); ?>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <a href="<?php echo Route::_('index.php?option=com_minimalistablocks&task=layout.edit&id=' . (int) $item->id); ?>">
                                <strong><?php echo $this->escape($item->title); ?></strong>
                            </a>
                            <?php if (!empty($item->description)) : ?>
                                <div class="small text-body-secondary"><?php echo $this->escape((string) $item->description); ?></div>
                            <?php endif; ?>
                            <div class="small text-muted font-monospace"><?php echo $this->escape($item->alias); ?></div>
                        </td>
                        <td>
                            <?php echo !empty($item->category_title) ? $this->escape($item->category_title) : Text::_('JNONE'); ?>
                        </td>
                        <td>
                            <span class="badge <?php echo $item->mode === 'bootstrap' ? 'bg-primary' : 'bg-secondary'; ?>">
                                <?php echo Text::_($item->mode === 'bootstrap' ? 'COM_MINIMALISTABLOCKS_MODE_BOOTSTRAP' : 'COM_MINIMALISTABLOCKS_MODE_BLOCKS'); ?>
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <code><?php echo htmlspecialchars($shortcode, \ENT_QUOTES, 'UTF-8'); ?></code>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2"
                                        data-mb-copy="<?php echo htmlspecialchars($shortcode, \ENT_QUOTES, 'UTF-8'); ?>">
                                    <i class="fa-regular fa-copy me-1" aria-hidden="true"></i><?php echo Text::_('COM_MINIMALISTABLOCKS_COPY'); ?>
                                </button>
                            </div>
                        </td>
                        <td class="text-center">
                            <a class="btn btn-sm btn-outline-primary"
                               title="<?php echo Text::_('COM_MINIMALISTABLOCKS_EXPORT_JSON'); ?>"
                               href="<?php echo Route::_('index.php?option=com_minimalistablocks&task=layouts.export&id=' . (int) $item->id . '&' . $token . '=1'); ?>">
                                <i class="fa-solid fa-file-export" aria-hidden="true"></i>
                            </a>
                        </td>
                        <td class="text-end"><?php echo (int) $item->id; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php echo $this->pagination->getListFooter(); ?>
    <?php endif; ?>
    <input type="hidden" name="task" value="">
    <input type="hidden" name="boxchecked" value="0">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
