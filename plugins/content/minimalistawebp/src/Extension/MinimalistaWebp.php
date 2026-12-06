<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Plugin.Content.WebP
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Plugin\Content\MinimalistaWebp\Extension;

use Joomla\CMS\Event\Model\AfterSaveEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;
use Uzielweb\Library\MinimalistaBlocks\Helper\ConfigHelper;
use Uzielweb\Library\MinimalistaBlocks\Media\ImageHelper;

\defined('_JEXEC') or die;

/**
 * Generates WebP copies and strips EXIF metadata when content/media images are saved.
 */
final class MinimalistaWebp extends CMSPlugin implements SubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            'onContentAfterSave' => 'onContentAfterSave',
        ];
    }

    public function onContentAfterSave(AfterSaveEvent $event): void
    {
        if ((int) ConfigHelper::getParams()->get('webp_on_upload', 1) !== 1) {
            return;
        }

        $context = $event->getContext();
        $item    = $event->getItem();

        if ($context === 'com_media.file' && \is_object($item) && !empty($item->path)) {
            ImageHelper::ensureWebp((string) $item->path);

            return;
        }

        if ($context === 'com_content.article' && \is_object($item) && !empty($item->images)) {
            $images = json_decode((string) $item->images, true);
            if (\is_array($images)) {
                foreach (['image_intro', 'image_fulltext'] as $key) {
                    if (!empty($images[$key])) {
                        $path = explode('#', (string) $images[$key], 2)[0];
                        ImageHelper::ensureWebp($path);
                    }
                }
            }
        }
    }
}
