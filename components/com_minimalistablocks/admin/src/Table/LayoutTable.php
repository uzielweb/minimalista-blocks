<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Component
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Component\MinimalistaBlocks\Administrator\Table;

use Joomla\CMS\Application\ApplicationHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseInterface;

\defined('_JEXEC') or die;

/**
 * Reusable layouts database table (#__mblocks_layouts).
 */
class LayoutTable extends Table
{
    public function __construct(DatabaseInterface $db)
    {
        parent::__construct('#__mblocks_layouts', 'id', $db);
    }

    public function check(): bool
    {
        if (trim((string) $this->title) === '') {
            $this->setError(Text::_('COM_MINIMALISTABLOCKS_ERR_TITLE_REQUIRED'));

            return false;
        }

        if (trim((string) $this->alias) === '') {
            $this->alias = $this->title;
        }
        $this->alias = ApplicationHelper::stringURLSafe((string) $this->alias);
        if ($this->alias === '') {
            $this->alias = 'layout-' . Factory::getDate()->format('YmdHis');
        }

        $this->catid = max(0, (int) ($this->catid ?? 0));

        $now = Factory::getDate()->toSql();
        if (empty($this->id)) {
            $this->created = $now;
        }
        $this->modified = $now;

        if (empty($this->blocks_json)) {
            $this->blocks_json = '[]';
        }
        if ($this->html_code === null) {
            $this->html_code = '';
        }
        if ($this->description === null) {
            $this->description = '';
        }
        $this->thumbnail = trim((string) ($this->thumbnail ?? ''));

        return true;
    }
}
