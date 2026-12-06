<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Package
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

use Joomla\CMS\Factory;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScript;
use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

\defined('_JEXEC') or die;

/**
 * Package installer script: ensures PHP 8.3+ / Joomla 6+, ensures database tables & catid column exist,
 * creates a default native Joomla Category for com_minimalistablocks, and auto-enables bundled plugins.
 */
class Pkg_MinimalistablocksInstallerScript extends InstallerScript
{
    protected $minimumPhp    = '8.3.0';
    protected $minimumJoomla = '6.0.0';

    public function postflight($type, InstallerAdapter $parent): bool
    {
        if (!\in_array($type, ['install', 'update', 'discover_install'], true)) {
            return true;
        }

        try {
            $db = Factory::getContainer()->get(DatabaseInterface::class);
            $this->ensureTables($db);
            $this->ensureLayoutColumns($db);
            $this->ensureDefaultCategory($db);
            $this->installStarterLayouts($db);

            if (\in_array($type, ['install', 'discover_install'], true)) {
                $this->enablePlugins($db);
            }
        } catch (\Throwable) {
            // Keep installation non-fatal if database container is unavailable.
        }

        return true;
    }

    private function ensureTables(DatabaseInterface $db): void
    {
        $statements = [
            'CREATE TABLE IF NOT EXISTS ' . $db->quoteName('#__mblocks_content_blocks') . ' ('
            . '`context` VARCHAR(120) NOT NULL,'
            . '`item_id` INT UNSIGNED NOT NULL,'
            . '`position` VARCHAR(20) NOT NULL DEFAULT \'after\','
            . '`blocks_json` LONGTEXT NOT NULL,'
            . '`modified` DATETIME NOT NULL,'
            . 'PRIMARY KEY (`context`, `item_id`),'
            . 'KEY `idx_mblocks_item` (`item_id`)'
            . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;',

            'CREATE TABLE IF NOT EXISTS ' . $db->quoteName('#__mblocks_layouts') . ' ('
            . '`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,'
            . '`title` VARCHAR(255) NOT NULL,'
            . '`alias` VARCHAR(255) NOT NULL,'
            . '`description` TEXT NULL,'
            . '`thumbnail` VARCHAR(512) NOT NULL DEFAULT \'\','
            . '`catid` INT UNSIGNED NOT NULL DEFAULT 0,'
            . '`category` VARCHAR(100) NOT NULL DEFAULT \'general\','
            . '`mode` VARCHAR(32) NOT NULL DEFAULT \'blocks\','
            . '`blocks_json` LONGTEXT NOT NULL,'
            . '`html_code` LONGTEXT NOT NULL,'
            . '`published` TINYINT(1) NOT NULL DEFAULT 1,'
            . '`created` DATETIME NOT NULL,'
            . '`modified` DATETIME NOT NULL,'
            . 'PRIMARY KEY (`id`),'
            . 'UNIQUE KEY `idx_mblocks_layout_alias` (`alias`),'
            . 'KEY `idx_mblocks_layout_cat` (`catid`),'
            . 'KEY `idx_mblocks_layout_pub` (`published`, `category`)'
            . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;',

            'CREATE TABLE IF NOT EXISTS ' . $db->quoteName('#__mblocks_cache') . ' ('
            . '`cache_key` VARCHAR(128) NOT NULL,'
            . '`payload` MEDIUMTEXT NOT NULL,'
            . '`expires_at` DATETIME NOT NULL,'
            . 'PRIMARY KEY (`cache_key`),'
            . 'KEY `idx_mblocks_cache_exp` (`expires_at`)'
            . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;',
        ];

        foreach ($statements as $sql) {
            $db->setQuery($sql)->execute();
        }
    }

    private function ensureLayoutColumns(DatabaseInterface $db): void
    {
        $cols = $db->getTableColumns('#__mblocks_layouts', false);
        if (!isset($cols['description'])) {
            $db->setQuery(
                'ALTER TABLE ' . $db->quoteName('#__mblocks_layouts')
                . ' ADD COLUMN `description` TEXT NULL AFTER `alias`'
            )->execute();
        }
        if (!isset($cols['thumbnail'])) {
            $db->setQuery(
                'ALTER TABLE ' . $db->quoteName('#__mblocks_layouts')
                . ' ADD COLUMN `thumbnail` VARCHAR(512) NOT NULL DEFAULT \'\' AFTER `description`'
            )->execute();
        }
        if (!isset($cols['catid'])) {
            $db->setQuery(
                'ALTER TABLE ' . $db->quoteName('#__mblocks_layouts')
                . ' ADD COLUMN `catid` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `thumbnail`,'
                . ' ADD KEY `idx_mblocks_layout_cat` (`catid`)'
            )->execute();
        }
    }

    private function installStarterLayouts(DatabaseInterface $db): void
    {
        $class = \Uzielweb\Library\MinimalistaBlocks\Helper\StarterLayoutsHelper::class;
        if (!class_exists($class)) {
            $helperFile = JPATH_LIBRARIES . '/minimalistablocks/src/Helper/StarterLayoutsHelper.php';
            if (is_file($helperFile)) {
                require_once $helperFile;
            }
        }
        if (class_exists($class)) {
            $class::installDefaults($db);
        }
    }

    private function ensureDefaultCategory(DatabaseInterface $db): void
    {
        $ext   = 'com_minimalistablocks';
        $count = (int) $db->setQuery(
            $db->getQuery(true)
                ->select('COUNT(*)')
                ->from($db->quoteName('#__categories'))
                ->where($db->quoteName('extension') . ' = :ext')
                ->bind(':ext', $ext, ParameterType::STRING)
        )->loadResult();

        if ($count > 0) {
            return;
        }

        $app = Factory::getApplication();
        $lang = $app->getLanguage();
        $lang->load('com_minimalistablocks', JPATH_ADMINISTRATOR . '/components/com_minimalistablocks');
        $lang->load('com_minimalistablocks', JPATH_ADMINISTRATOR);
        $catTitle = Text::_('COM_MINIMALISTABLOCKS_DEFAULT_CATEGORY');
        if ($catTitle === 'COM_MINIMALISTABLOCKS_DEFAULT_CATEGORY') {
            $catTitle = 'General';
        }

        /** @var \Joomla\Component\Categories\Administrator\Model\CategoryModel $model */
        $model = $app->bootComponent('com_categories')
            ->getMVCFactory()
            ->createModel('Category', 'Administrator', ['ignore_request' => true]);

        $model->save([
            'id'        => 0,
            'parent_id' => 1,
            'extension' => $ext,
            'title'     => $catTitle,
            'alias'     => 'geral',
            'published' => 1,
            'access'    => 1,
            'language'  => '*',
            'params'    => [],
        ]);
    }

    private function enablePlugins(DatabaseInterface $db): void
    {
        $plugins = [
            ['content', 'minimalistablocks'],
            ['editors-xtd', 'minimalistablocks'],
            ['system', 'minimalistablocks'],
            ['content', 'minimalistawebp'],
            ['task', 'minimalistablocks'],
            ['privacy', 'minimalistablocks'],
        ];

        foreach ($plugins as [$folder, $element]) {
            $q = $db->getQuery(true)
                ->update($db->quoteName('#__extensions'))
                ->set($db->quoteName('enabled') . ' = 1')
                ->where($db->quoteName('type') . ' = ' . $db->quote('plugin'))
                ->where($db->quoteName('folder') . ' = :folder')
                ->where($db->quoteName('element') . ' = :element')
                ->bind(':folder', $folder, ParameterType::STRING)
                ->bind(':element', $element, ParameterType::STRING);
            $db->setQuery($q)->execute();
        }
    }
}
