<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Component
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

\defined('_JEXEC') or die;

/** @var \Uzielweb\Component\MinimalistaBlocks\Administrator\View\Dashboard\HtmlView $this */
$d      = $this->diagnostics;
$blocks = \is_array($d['blocks'] ?? null) ? $d['blocks'] : [];

$categories = [];
foreach ($blocks as $blk) {
    $catKey = (string) ($blk['category'] ?? '');
    if ($catKey !== '' && !isset($categories[$catKey])) {
        $categories[$catKey] = (string) ($blk['categoryLabel'] ?? $catKey);
    }
}
?>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="mb-kpi-card d-flex justify-content-between align-items-center">
            <div>
                <div class="text-muted small mb-1"><?php echo Text::_('COM_MINIMALISTABLOCKS_STAT_BLOCKS'); ?></div>
                <div class="mb-kpi-value text-primary"><?php echo (int) ($d['block_count'] ?? 0); ?></div>
            </div>
            <i class="fa-solid fa-cubes fa-2x text-primary opacity-50" aria-hidden="true"></i>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-kpi-card d-flex justify-content-between align-items-center">
            <div>
                <div class="text-muted small mb-1"><?php echo Text::_('COM_MINIMALISTABLOCKS_STAT_CONTENT'); ?></div>
                <div class="mb-kpi-value text-success"><?php echo (int) ($d['content_items'] ?? 0); ?></div>
            </div>
            <i class="fa-solid fa-file-lines fa-2x text-success opacity-50" aria-hidden="true"></i>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-kpi-card d-flex justify-content-between align-items-center">
            <div>
                <div class="text-muted small mb-1"><?php echo Text::_('COM_MINIMALISTABLOCKS_STAT_LAYOUTS'); ?></div>
                <div class="mb-kpi-value text-info"><?php echo (int) ($d['saved_layouts'] ?? 0); ?></div>
            </div>
            <a class="btn btn-primary btn-sm" href="<?php echo Route::_('index.php?option=com_minimalistablocks&view=layouts'); ?>">
                <i class="fa-solid fa-layer-group me-1" aria-hidden="true"></i><?php echo Text::_('COM_MINIMALISTABLOCKS_MANAGE_LAYOUTS'); ?>
            </a>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="fw-semibold">
                    <i class="fa-solid fa-cubes me-2 text-primary" aria-hidden="true"></i><?php echo Text::_('COM_MINIMALISTABLOCKS_CATALOG_TITLE'); ?>
                </span>
                <input type="search" class="form-control form-control-sm w-auto" data-mb-dash-search="1"
                       placeholder="<?php echo htmlspecialchars(Text::_('COM_MINIMALISTABLOCKS_PICKER_SEARCH'), \ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2 mb-3" data-mb-dash-cats="1">
                    <button type="button" class="btn btn-sm btn-primary" data-mb-dash-cat-btn="all">
                        <?php echo Text::_('COM_MINIMALISTABLOCKS_CAT_ALL'); ?>
                    </button>
                    <?php foreach ($categories as $catKey => $catLbl) : ?>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-mb-dash-cat-btn="<?php echo htmlspecialchars($catKey, \ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo Text::_($catLbl); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <div class="mb-dash-catalog-grid">
                    <?php foreach ($blocks as $type => $blk) : ?>
                        <?php $lbl = Text::_((string) ($blk['label'] ?? $type)); ?>
                        <div class="mb-dash-block-item"
                             data-mb-dash-cat="<?php echo htmlspecialchars((string) ($blk['category'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?>"
                             data-mb-dash-block="<?php echo htmlspecialchars($lbl . ' ' . $type, \ENT_QUOTES, 'UTF-8'); ?>">
                            <i class="<?php echo htmlspecialchars((string) ($blk['icon'] ?? 'fa-solid fa-cube'), \ENT_QUOTES, 'UTF-8'); ?> text-primary" aria-hidden="true"></i>
                            <span><?php echo htmlspecialchars($lbl, \ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header fw-semibold">
                <i class="fa-solid fa-stethoscope me-2 text-primary" aria-hidden="true"></i><?php echo Text::_('COM_MINIMALISTABLOCKS_DIAGNOSTICS'); ?>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0 align-middle">
                    <tbody>
                        <tr>
                            <td class="ps-3"><?php echo Text::_('COM_MINIMALISTABLOCKS_PHP_VERSION'); ?></td>
                            <td class="pe-3 text-end"><strong><?php echo htmlspecialchars((string) ($d['php_version'] ?? ''), \ENT_QUOTES, 'UTF-8'); ?></strong></td>
                        </tr>
                        <tr>
                            <td class="ps-3"><?php echo Text::_('COM_MINIMALISTABLOCKS_JOOMLA_CACHE'); ?></td>
                            <td class="pe-3 text-end">
                                <span class="badge <?php echo !empty($d['caching']) ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo Text::_(!empty($d['caching']) ? 'JENABLED' : 'JDISABLED'); ?>
                                </span>
                            </td>
                        </tr>
                        <?php foreach (($d['extensions'] ?? []) as $ext => $loaded) : ?>
                            <tr>
                                <td class="ps-3"><?php echo htmlspecialchars(strtoupper((string) $ext), \ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="pe-3 text-end">
                                    <span class="badge <?php echo $loaded ? 'bg-success' : 'bg-warning text-dark'; ?>">
                                        <?php echo Text::_($loaded ? 'JYES' : 'JNO'); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
