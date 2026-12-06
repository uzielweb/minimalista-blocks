<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Library
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Library\MinimalistaBlocks\Helper;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Joomla\Registry\Registry;

\defined('_JEXEC') or die;

/**
 * Shared runtime helper for global component options, articles queries, Flickr cache, and saved layouts.
 */
final class ConfigHelper
{
    public static function getParams(): Registry
    {
        return ComponentHelper::getParams('com_minimalistablocks');
    }

    /**
     * Fetch Joomla articles cleanly via com_content ArticlesModel with explicit params state.
     *
     * @return array<int, object>
     */
    public static function getArticles(int $catId = 0, int $limit = 6, string $ordering = 'a.publish_up', string $direction = 'DESC'): array
    {
        $app = Factory::getApplication();
        /** @var \Joomla\Component\Content\Site\Model\ArticlesModel $model */
        $model = $app->bootComponent('com_content')
            ->getMVCFactory()
            ->createModel('Articles', 'Site', ['ignore_request' => true]);

        $model->setState('params', $app->getParams());
        $model->setState('filter.published', 1);
        $model->setState('list.limit', max(1, min(30, $limit)));
        $model->setState('list.ordering', $ordering);
        $model->setState('list.direction', strtoupper($direction) === 'ASC' ? 'ASC' : 'DESC');

        if ($catId > 0) {
            $model->setState('filter.category_id', $catId);
        }

        return $model->getItems() ?: [];
    }

    /**
     * Fetch public Flickr photos for a user ID and cache locally inside #__mblocks_cache.
     *
     * @return array<int, array{title:string,image:string,link:string}>
     */
    public static function getFlickrPhotos(string $userId, string $tags = '', int $limit = 12): array
    {
        $cleanId = trim($userId);
        if ($cleanId === '') {
            return [];
        }

        $cacheKey = 'flickr_' . md5($cleanId . '|' . $tags . '|' . $limit);
        $db       = Factory::getContainer()->get(DatabaseInterface::class);

        try {
            $now   = Factory::getDate()->toSql();
            $query = $db->getQuery(true)
                ->select($db->quoteName('payload'))
                ->from($db->quoteName('#__mblocks_cache'))
                ->where($db->quoteName('cache_key') . ' = :key')
                ->where($db->quoteName('expires_at') . ' > :now')
                ->bind(':key', $cacheKey, ParameterType::STRING)
                ->bind(':now', $now, ParameterType::STRING);

            $cached = $db->setQuery($query)->loadResult();
            if (\is_string($cached) && $cached !== '') {
                $decoded = json_decode($cached, true);
                if (\is_array($decoded)) {
                    return $decoded;
                }
            }
        } catch (\Throwable) {
            // Table may not exist yet during early boot; continue safely.
        }

        $url = 'https://www.flickr.com/services/feeds/photos_public.gne?format=json&nojsoncallback=1&id=' . rawurlencode($cleanId);
        if (trim($tags) !== '') {
            $url .= '&tags=' . rawurlencode(trim($tags));
        }

        $raw = '';
        if (\function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                \CURLOPT_RETURNTRANSFER => true,
                \CURLOPT_TIMEOUT        => 6,
                \CURLOPT_USERAGENT      => 'MinimalistaBlocks/1.0',
            ]);
            $res = curl_exec($ch);
            curl_close($ch);
            if (\is_string($res)) {
                $raw = $res;
            }
        }

        $photos = [];
        $data   = $raw !== '' ? json_decode($raw, true) : null;
        if (\is_array($data) && !empty($data['items']) && \is_array($data['items'])) {
            foreach (\array_slice($data['items'], 0, max(1, min(30, $limit))) as $item) {
                $img = (string) ($item['media']['m'] ?? '');
                if ($img !== '') {
                    $photos[] = [
                        'title' => (string) ($item['title'] ?? ''),
                        'image' => str_replace('_m.', '_b.', $img),
                        'link'  => (string) ($item['link'] ?? ''),
                    ];
                }
            }
        }

        if ($photos !== []) {
            try {
                $expires = Factory::getDate('+6 hours')->toSql();
                $payload = json_encode($photos, \JSON_UNESCAPED_UNICODE);
                $del     = $db->getQuery(true)
                    ->delete($db->quoteName('#__mblocks_cache'))
                    ->where($db->quoteName('cache_key') . ' = :key')
                    ->bind(':key', $cacheKey, ParameterType::STRING);
                $db->setQuery($del)->execute();

                $ins = $db->getQuery(true)
                    ->insert($db->quoteName('#__mblocks_cache'))
                    ->columns([$db->quoteName('cache_key'), $db->quoteName('payload'), $db->quoteName('expires_at')])
                    ->values(':key, :payload, :exp')
                    ->bind(':key', $cacheKey, ParameterType::STRING)
                    ->bind(':payload', $payload, ParameterType::STRING)
                    ->bind(':exp', $expires, ParameterType::STRING);
                $db->setQuery($ins)->execute();
            } catch (\Throwable) {
                // Ignore cache write errors gracefully.
            }
        }

        return $photos;
    }

    /**
     * Load published reusable layouts from #__mblocks_layouts with native category title.
     *
     * @return array<int, object>
     */
    public static function getSavedLayouts(): array
    {
        try {
            $db    = Factory::getContainer()->get(DatabaseInterface::class);
            $query = $db->getQuery(true)
                ->select([
                    $db->quoteName('a.id'),
                    $db->quoteName('a.title'),
                    $db->quoteName('a.alias'),
                    $db->quoteName('a.description'),
                    $db->quoteName('a.thumbnail'),
                    $db->quoteName('a.catid'),
                    $db->quoteName('c.title', 'category_title'),
                    $db->quoteName('a.category'),
                    $db->quoteName('a.mode'),
                    $db->quoteName('a.blocks_json'),
                    $db->quoteName('a.html_code'),
                ])
                ->from($db->quoteName('#__mblocks_layouts', 'a'))
                ->join('LEFT', $db->quoteName('#__categories', 'c') . ' ON ' . $db->quoteName('c.id') . ' = ' . $db->quoteName('a.catid'))
                ->where($db->quoteName('a.published') . ' = 1')
                ->order($db->quoteName('a.title') . ' ASC');

            return $db->setQuery($query)->loadObjectList() ?: [];
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Load a single published layout by ID or alias.
     */
    public static function getSavedLayout(int $id = 0, string $alias = ''): ?object
    {
        try {
            $db    = Factory::getContainer()->get(DatabaseInterface::class);
            $query = $db->getQuery(true)
                ->select(['id', 'title', 'alias', 'description', 'thumbnail', 'category', 'mode', 'blocks_json', 'html_code'])
                ->from($db->quoteName('#__mblocks_layouts'))
                ->where($db->quoteName('published') . ' = 1');

            if ($id > 0) {
                $query->where($db->quoteName('id') . ' = :id')->bind(':id', $id, ParameterType::INTEGER);
            } elseif ($alias !== '') {
                $query->where($db->quoteName('alias') . ' = :alias')->bind(':alias', $alias, ParameterType::STRING);
            } else {
                return null;
            }

            $row = $db->setQuery($query)->loadObject();

            return \is_object($row) ? $row : null;
        } catch (\Throwable) {
            return null;
        }
    }
}
