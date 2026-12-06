<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Component
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Component\MinimalistaBlocks\Administrator\Model;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\ParameterType;

\defined('_JEXEC') or die;

/**
 * Layouts list model with native Joomla Categories join & filter.
 */
class LayoutsModel extends ListModel
{
    public function __construct($config = [])
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = [
                'id',
                'a.id',
                'title',
                'a.title',
                'catid',
                'a.catid',
                'category_id',
                'category_title',
                'mode',
                'a.mode',
                'published',
                'a.published',
            ];
        }

        parent::__construct($config);
    }

    protected function getListQuery()
    {
        $db    = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select(['a.*', $db->quoteName('c.title', 'category_title')])
            ->from($db->quoteName('#__mblocks_layouts', 'a'))
            ->join('LEFT', $db->quoteName('#__categories', 'c') . ' ON ' . $db->quoteName('c.id') . ' = ' . $db->quoteName('a.catid'));

        $search = trim((string) $this->getState('filter.search', ''));
        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where('(' . $db->quoteName('a.title') . ' LIKE :s1 OR ' . $db->quoteName('a.alias') . ' LIKE :s2 OR ' . $db->quoteName('a.description') . ' LIKE :s3)')
                ->bind(':s1', $like, ParameterType::STRING)
                ->bind(':s2', $like, ParameterType::STRING)
                ->bind(':s3', $like, ParameterType::STRING);
        }

        $categoryId = $this->getState('filter.category_id', '');
        if (is_numeric($categoryId) && (int) $categoryId > 0) {
            $catInt = (int) $categoryId;
            $query->where($db->quoteName('a.catid') . ' = :catid')
                ->bind(':catid', $catInt, ParameterType::INTEGER);
        }

        $published = $this->getState('filter.published', '');
        if (is_numeric($published)) {
            $pubInt = (int) $published;
            $query->where($db->quoteName('a.published') . ' = :pub')
                ->bind(':pub', $pubInt, ParameterType::INTEGER);
        }

        $orderCol  = $this->state->get('list.ordering', 'a.id');
        $orderDirn = $this->state->get('list.direction', 'DESC');
        $query->order($db->escape($orderCol) . ' ' . $db->escape($orderDirn));

        return $query;
    }
}
