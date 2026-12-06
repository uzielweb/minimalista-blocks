<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Plugin.Task
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Plugin\Task\MinimalistaBlocks\Extension;

use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Component\Scheduler\Administrator\Event\ExecuteTaskEvent;
use Joomla\Component\Scheduler\Administrator\Task\Status;
use Joomla\Component\Scheduler\Administrator\Traits\TaskPluginTrait;
use Joomla\Database\DatabaseAwareTrait;
use Joomla\Database\ParameterType;
use Joomla\Event\SubscriberInterface;
use Uzielweb\Library\MinimalistaBlocks\Media\ImageHelper;

\defined('_JEXEC') or die;

/**
 * Joomla Task Scheduler plugin to purge expired cache rows and stale optimised WebP files.
 */
final class MinimalistaBlocks extends CMSPlugin implements SubscriberInterface
{
    use DatabaseAwareTrait;
    use TaskPluginTrait;

    private const TASKS_MAP = [
        'minimalistablocks.cleanup' => [
            'langConstPrefix' => 'PLG_TASK_MINIMALISTABLOCKS_CLEANUP',
            'method'          => 'runCleanup',
        ],
    ];

    public static function getSubscribedEvents(): array
    {
        return [
            'onTaskOptionsList' => 'advertiseRoutines',
            'onExecuteTask'     => 'standardRoutineHandler',
        ];
    }

    protected function runCleanup(ExecuteTaskEvent $event): int
    {
        try {
            $db  = $this->getDatabase();
            $now = Factory::getDate()->toSql();
            $del = $db->getQuery(true)
                ->delete($db->quoteName('#__mblocks_cache'))
                ->where($db->quoteName('expires_at') . ' < :now')
                ->bind(':now', $now, ParameterType::STRING);
            $db->setQuery($del)->execute();
        } catch (\Throwable) {
            return Status::KNOCKOUT;
        }

        // Clean cached WebP files older than 90 days
        $dir = JPATH_ROOT . '/' . ImageHelper::OPTIMISED_SUBDIR;
        if (is_dir($dir)) {
            $cutoff = time() - (90 * 86400);
            foreach (glob($dir . '/*.webp') ?: [] as $file) {
                if (is_file($file) && @filemtime($file) < $cutoff) {
                    @unlink($file);
                }
            }
        }

        return Status::OK;
    }
}
