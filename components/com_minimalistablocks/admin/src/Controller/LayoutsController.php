<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Component
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Component\MinimalistaBlocks\Administrator\Controller;

use Joomla\CMS\Application\ApplicationHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\AdminController;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Joomla\Utilities\ArrayHelper;
use Uzielweb\Library\MinimalistaBlocks\Helper\StarterLayoutsHelper;

\defined('_JEXEC') or die;

/**
 * Layouts list admin controller with JSON export/import and starter installation.
 */
class LayoutsController extends AdminController
{
    private const MAX_IMPORT_BYTES = 4194304;
    private const MAX_THUMB_BYTES  = 524288;
    private const ALLOWED_EXTS     = ['webp', 'png', 'jpg', 'jpeg', 'svg'];

    public function getModel($name = 'Layout', $prefix = 'Administrator', $config = ['ignore_request' => true])
    {
        return parent::getModel($name, $prefix, $config);
    }

    /**
     * Export a single layout (?id=X) or selected list items (cid[]) or all layouts as shareable JSON.
     */
    public function export(): void
    {
        if (!Session::checkToken('get') && !Session::checkToken('post')) {
            $this->app->enqueueMessage(Text::_('JINVALID_TOKEN'), 'error');
            $this->setRedirect(Route::_('index.php?option=com_minimalistablocks&view=layouts', false));

            return;
        }

        if (!$this->app->getIdentity()->authorise('core.manage', 'com_minimalistablocks')) {
            $this->app->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'), 'error');
            $this->setRedirect(Route::_('index.php?option=com_minimalistablocks&view=layouts', false));

            return;
        }

        $db    = Factory::getContainer()->get(DatabaseInterface::class);
        $id    = $this->input->getInt('id', 0);
        $cids  = ArrayHelper::toInteger((array) $this->input->get('cid', [], 'array'));
        $cids  = array_values(array_filter($cids, static fn (int $v): bool => $v > 0));
        $query = $db->getQuery(true)
            ->select(['id', 'title', 'alias', 'description', 'thumbnail', 'category', 'mode', 'blocks_json', 'html_code'])
            ->from($db->quoteName('#__mblocks_layouts'))
            ->order($db->quoteName('id') . ' ASC');

        if ($id > 0) {
            $query->where($db->quoteName('id') . ' = :id')->bind(':id', $id, ParameterType::INTEGER);
        } elseif ($cids !== []) {
            $query->whereIn($db->quoteName('id'), $cids);
        }

        $rows = $db->setQuery($query)->loadObjectList() ?: [];
        if ($rows === []) {
            $this->app->enqueueMessage(Text::_('COM_MINIMALISTABLOCKS_EXPORT_EMPTY'), 'warning');
            $this->setRedirect(Route::_('index.php?option=com_minimalistablocks&view=layouts', false));

            return;
        }

        $exported = [];
        foreach ($rows as $row) {
            $item = [
                'title'       => (string) $row->title,
                'alias'       => (string) $row->alias,
                'description' => (string) ($row->description ?? ''),
                'category'    => (string) ($row->category ?? 'general'),
                'mode'        => (string) ($row->mode ?? 'blocks'),
                'blocks_json' => (string) ($row->blocks_json ?? '[]'),
                'html_code'   => (string) ($row->html_code ?? ''),
                'thumbnail'   => (string) ($row->thumbnail ?? ''),
            ];

            $thumbEmbed = self::readSafeThumbnailForExport((string) ($row->thumbnail ?? ''));
            if ($thumbEmbed !== null) {
                $item['thumbnail_ext']  = $thumbEmbed['ext'];
                $item['thumbnail_data'] = $thumbEmbed['data'];
            }

            $exported[] = $item;
        }

        $payload = [
            'schema_version' => 1,
            'generator'      => 'Minimalista Blocks',
            'exported_at'    => Factory::getDate()->toISO8601(),
            'layouts'        => $exported,
        ];

        $slug = \count($rows) === 1
            ? preg_replace('/[^a-z0-9_-]/', '-', strtolower((string) $rows[0]->alias))
            : 'pack-' . Factory::getDate()->format('Ymd-His');
        $filename = 'minimalista-layout-' . ($slug ?: 'export') . '.json';

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-store, no-cache, must-revalidate');

        echo json_encode($payload, \JSON_PRETTY_PRINT | \JSON_UNESCAPED_UNICODE | \JSON_UNESCAPED_SLASHES) ?: '{}';
        $this->app->close();
    }

    /**
     * Import one or many layouts from a shareable JSON file uploaded in administrator.
     */
    public function import(): void
    {
        $redirectUrl = Route::_('index.php?option=com_minimalistablocks&view=layouts', false);

        if (!Session::checkToken('post')) {
            $this->app->enqueueMessage(Text::_('JINVALID_TOKEN'), 'error');
            $this->setRedirect($redirectUrl);

            return;
        }

        if (!$this->app->getIdentity()->authorise('core.create', 'com_minimalistablocks')) {
            $this->app->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'), 'error');
            $this->setRedirect($redirectUrl);

            return;
        }

        $file = $this->input->files->get('jform_import_file', [], 'raw');
        if (!\is_array($file) || ($file['error'] ?? \UPLOAD_ERR_NO_FILE) !== \UPLOAD_ERR_OK || empty($file['tmp_name'])) {
            $this->app->enqueueMessage(Text::_('COM_MINIMALISTABLOCKS_IMPORT_ERR_UPLOAD'), 'error');
            $this->setRedirect($redirectUrl);

            return;
        }

        if ((int) ($file['size'] ?? 0) <= 0 || (int) $file['size'] > self::MAX_IMPORT_BYTES) {
            $this->app->enqueueMessage(Text::_('COM_MINIMALISTABLOCKS_IMPORT_ERR_SIZE'), 'error');
            $this->setRedirect($redirectUrl);

            return;
        }

        $raw     = (string) file_get_contents((string) $file['tmp_name']);
        $decoded = json_decode($raw, true);
        if (!\is_array($decoded)) {
            $this->app->enqueueMessage(Text::_('COM_MINIMALISTABLOCKS_IMPORT_ERR_JSON'), 'error');
            $this->setRedirect($redirectUrl);

            return;
        }

        $items = [];
        if (isset($decoded['layouts']) && \is_array($decoded['layouts'])) {
            $items = $decoded['layouts'];
        } elseif (isset($decoded['title'])) {
            $items = [$decoded];
        }

        if ($items === []) {
            $this->app->enqueueMessage(Text::_('COM_MINIMALISTABLOCKS_IMPORT_ERR_JSON'), 'error');
            $this->setRedirect($redirectUrl);

            return;
        }

        $db       = Factory::getContainer()->get(DatabaseInterface::class);
        $catId    = StarterLayoutsHelper::resolveDefaultCategoryId($db);
        $now      = Factory::getDate()->toSql();
        $imported = 0;

        foreach ($items as $entry) {
            if (!\is_array($entry)) {
                continue;
            }
            $title = trim((string) ($entry['title'] ?? ''));
            if ($title === '') {
                continue;
            }

            $baseAlias = ApplicationHelper::stringURLSafe((string) ($entry['alias'] ?? $title));
            if ($baseAlias === '') {
                $baseAlias = 'layout-' . Factory::getDate()->format('YmdHis');
            }
            $alias = $this->ensureUniqueAlias($db, $baseAlias);

            $mode       = \in_array($entry['mode'] ?? 'blocks', ['blocks', 'bootstrap'], true) ? (string) $entry['mode'] : 'blocks';
            $category   = substr(preg_replace('/[^a-z0-9_-]/i', '', (string) ($entry['category'] ?? 'general')) ?: 'general', 0, 100);
            $desc       = (string) ($entry['description'] ?? '');
            $blocksJson = \is_string($entry['blocks_json'] ?? null) && json_decode($entry['blocks_json'], true) !== null
                ? $entry['blocks_json']
                : '[]';
            $htmlCode   = (string) ($entry['html_code'] ?? '');
            $thumb      = self::restoreSafeThumbnailFromImport($entry, $alias);

            if ($thumb === '' && !empty($entry['thumbnail']) && \is_string($entry['thumbnail'])) {
                $cleanOrig = explode('#', trim($entry['thumbnail']))[0];
                if ($cleanOrig !== '' && str_starts_with(ltrim($cleanOrig, '/'), 'images/') && is_file(JPATH_ROOT . '/' . ltrim($cleanOrig, '/'))) {
                    $thumb = ltrim($cleanOrig, '/');
                }
            }

            $pub   = 1;
            $query = $db->getQuery(true)
                ->insert($db->quoteName('#__mblocks_layouts'))
                ->columns([
                    $db->quoteName('title'),
                    $db->quoteName('alias'),
                    $db->quoteName('description'),
                    $db->quoteName('thumbnail'),
                    $db->quoteName('catid'),
                    $db->quoteName('category'),
                    $db->quoteName('mode'),
                    $db->quoteName('blocks_json'),
                    $db->quoteName('html_code'),
                    $db->quoteName('published'),
                    $db->quoteName('created'),
                    $db->quoteName('modified'),
                ])
                ->values(':title, :alias, :desc, :thumb, :catid, :cat, :mode, :bjson, :html, :pub, :created, :modified')
                ->bind(':title', $title, ParameterType::STRING)
                ->bind(':alias', $alias, ParameterType::STRING)
                ->bind(':desc', $desc, ParameterType::STRING)
                ->bind(':thumb', $thumb, ParameterType::STRING)
                ->bind(':catid', $catId, ParameterType::INTEGER)
                ->bind(':cat', $category, ParameterType::STRING)
                ->bind(':mode', $mode, ParameterType::STRING)
                ->bind(':bjson', $blocksJson, ParameterType::STRING)
                ->bind(':html', $htmlCode, ParameterType::STRING)
                ->bind(':pub', $pub, ParameterType::INTEGER)
                ->bind(':created', $now, ParameterType::STRING)
                ->bind(':modified', $now, ParameterType::STRING);

            $db->setQuery($query)->execute();
            $imported++;
        }

        if ($imported > 0) {
            $this->app->enqueueMessage(Text::sprintf('COM_MINIMALISTABLOCKS_IMPORT_SUCCESS', $imported), 'message');
        } else {
            $this->app->enqueueMessage(Text::_('COM_MINIMALISTABLOCKS_IMPORT_ERR_JSON'), 'warning');
        }

        $this->setRedirect($redirectUrl);
    }

    /**
     * Install the 20 bundled starter layouts on demand from the toolbar.
     */
    public function installStarters(): void
    {
        $redirectUrl = Route::_('index.php?option=com_minimalistablocks&view=layouts', false);

        if (!Session::checkToken('get') && !Session::checkToken('post')) {
            $this->app->enqueueMessage(Text::_('JINVALID_TOKEN'), 'error');
            $this->setRedirect($redirectUrl);

            return;
        }

        if (!$this->app->getIdentity()->authorise('core.create', 'com_minimalistablocks')) {
            $this->app->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'), 'error');
            $this->setRedirect($redirectUrl);

            return;
        }

        $db    = Factory::getContainer()->get(DatabaseInterface::class);
        $count = StarterLayoutsHelper::installDefaults($db);

        if ($count > 0) {
            $this->app->enqueueMessage(Text::sprintf('COM_MINIMALISTABLOCKS_STARTERS_INSTALLED', $count), 'message');
        } else {
            $this->app->enqueueMessage(Text::_('COM_MINIMALISTABLOCKS_STARTERS_ALREADY_INSTALLED'), 'info');
        }

        $this->setRedirect($redirectUrl);
    }

    private function ensureUniqueAlias(DatabaseInterface $db, string $baseAlias): string
    {
        $candidate = $baseAlias;
        $suffix    = 2;
        while ($suffix < 500) {
            $exists = (int) $db->setQuery(
                $db->getQuery(true)
                    ->select('COUNT(*)')
                    ->from($db->quoteName('#__mblocks_layouts'))
                    ->where($db->quoteName('alias') . ' = :alias')
                    ->bind(':alias', $candidate, ParameterType::STRING)
            )->loadResult();

            if ($exists === 0) {
                return $candidate;
            }

            $candidate = $baseAlias . '-' . $suffix;
            $suffix++;
        }

        return $baseAlias . '-' . time();
    }

    /**
     * @return array{ext:string,data:string}|null
     */
    private static function readSafeThumbnailForExport(string $rawThumb): ?array
    {
        $clean = ltrim(explode('#', trim($rawThumb))[0], '/');
        if ($clean === '' || !str_starts_with($clean, 'images/')) {
            return null;
        }

        $ext = strtolower(pathinfo($clean, \PATHINFO_EXTENSION));
        if (!\in_array($ext, self::ALLOWED_EXTS, true)) {
            return null;
        }

        $rootImages = realpath(JPATH_ROOT . '/images');
        $fullPath   = realpath(JPATH_ROOT . '/' . $clean);
        if ($rootImages === false || $fullPath === false || !str_starts_with($fullPath, $rootImages)) {
            return null;
        }

        $size = filesize($fullPath);
        if ($size === false || $size <= 0 || $size > self::MAX_THUMB_BYTES) {
            return null;
        }

        $bin = file_get_contents($fullPath);
        if ($bin === false) {
            return null;
        }

        return [
            'ext'  => $ext,
            'data' => base64_encode($bin),
        ];
    }

    /**
     * @param array<string, mixed> $entry
     */
    private static function restoreSafeThumbnailFromImport(array $entry, string $alias): string
    {
        $rawData = $entry['thumbnail_data'] ?? '';
        $ext     = strtolower((string) ($entry['thumbnail_ext'] ?? ''));
        if (!\is_string($rawData) || $rawData === '' || !\in_array($ext, self::ALLOWED_EXTS, true)) {
            return '';
        }

        $bin = base64_decode($rawData, true);
        if ($bin === false || \strlen($bin) === 0 || \strlen($bin) > self::MAX_THUMB_BYTES) {
            return '';
        }

        if ($ext === 'svg') {
            $bin = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $bin) ?? '';
            $bin = preg_replace('/\son[a-z]+\s*=\s*(["\']).*?\1/is', '', $bin) ?? '';
            if (!str_contains(strtolower($bin), '<svg')) {
                return '';
            }
        } elseif (@getimagesizefromstring($bin) === false) {
            return '';
        }

        $relDir  = 'images/minimalista_blocks/layouts';
        $absDir  = JPATH_ROOT . '/' . $relDir;
        if (!is_dir($absDir) && !mkdir($absDir, 0755, true) && !is_dir($absDir)) {
            return '';
        }

        $safeFile = preg_replace('/[^a-z0-9_-]/', '-', $alias) . '.' . $ext;
        $absPath  = $absDir . '/' . $safeFile;

        return file_put_contents($absPath, $bin) !== false ? $relDir . '/' . $safeFile : '';
    }
}
