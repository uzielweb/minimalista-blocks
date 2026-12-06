<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Plugin.System
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Plugin\System\MinimalistaBlocks\Extension;

use Joomla\CMS\Event\Application\AfterRenderEvent;
use Joomla\CMS\Event\Application\BeforeCompileHeadEvent;
use Joomla\CMS\Event\Model\BeforeSaveEvent;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;
use Joomla\Registry\Registry;
use Uzielweb\Library\MinimalistaBlocks\Helper\ConfigHelper;
use Uzielweb\Library\MinimalistaBlocks\Security\CryptoHelper;

\defined('_JEXEC') or die;

/**
 * System Plugin:
 * - Registers pkg_minimalistablocks Web Asset Manager registry
 * - Exports frontend JS i18n keys
 * - Renders accessible LGPD/GDPR consent banner when enabled
 * - Encrypts Mailchimp API key via sodium before saving component options.
 */
final class MinimalistaBlocks extends CMSPlugin implements SubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            'onBeforeCompileHead'   => 'onBeforeCompileHead',
            'onAfterRender'         => 'onAfterRender',
            'onExtensionBeforeSave' => 'onExtensionBeforeSave',
        ];
    }

    public function onBeforeCompileHead(BeforeCompileHeadEvent $event): void
    {
        $app     = $this->getApplication();
        $isSite  = $app->isClient('site');
        $isAdmin = $app->isClient('administrator');

        if (!$isSite && !$isAdmin) {
            return;
        }

        $doc = $app->getDocument();
        if (!method_exists($doc, 'getWebAssetManager')) {
            return;
        }

        $wa        = $doc->getWebAssetManager();
        $assetJson = JPATH_ROOT . '/media/pkg_minimalistablocks/joomla.asset.json';
        if (is_file($assetJson)) {
            $wa->getRegistry()->addRegistryFile('media/pkg_minimalistablocks/joomla.asset.json');
        }

        if ($isSite) {
            $app->getLanguage()->load('lib_minimalistablocks', JPATH_SITE);
            foreach ([
                'LIB_MBLOCKS_LIGHTBOX_LABEL',
                'LIB_MBLOCKS_CLOSE',
                'LIB_MBLOCKS_PREVIOUS',
                'LIB_MBLOCKS_NEXT',
                'LIB_MBLOCKS_DAYS',
                'LIB_MBLOCKS_HOURS',
                'LIB_MBLOCKS_MINUTES',
                'LIB_MBLOCKS_OPEN_NOW',
                'LIB_MBLOCKS_CLOSED_NOW',
                'LIB_MBLOCKS_FORM_SUCCESS',
                'LIB_MBLOCKS_FORM_ERROR',
            ] as $key) {
                Text::script($key);
            }

            if ((int) ConfigHelper::getParams()->get('consent_banner_enabled', 1) === 1) {
                $wa->useStyle('pkg_minimalistablocks.core');
                $wa->useScript('pkg_minimalistablocks.core');
            }
        }

        $hasTinyMce = false;
        if ($isAdmin || ($isSite && !$app->getIdentity()->guest)) {
            foreach (array_keys($wa->getAssets('script', true)) as $assetName) {
                if (str_contains(strtolower((string) $assetName), 'tinymce')) {
                    $hasTinyMce = true;
                    break;
                }
            }
        }

        if ($hasTinyMce) {
            $this->loadLanguage();
            foreach ([
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_QUICKBAR_LABEL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_PRESET_12',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_PRESET_6_6',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_PRESET_4_4_4',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_PRESET_3_3_3_3',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_PRESET_8_4',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ROW_LABEL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADD_COL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADD_COL_AFTER',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADD_ROW_ABOVE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_EQUALIZE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_EQUALIZE_TITLE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADD_ROW_BELOW',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_APPLY',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_CLOSE_INSPECTOR',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_DEL_ROW',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_DEL_ITEM',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COL_CLASSES',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COL_CLASSES_PLACEHOLDER',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ROW_CLASSES',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ITEM_CLASSES',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_INSERT_BS',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COL_DEC',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COL_INC',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COL_LEFT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COL_RIGHT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_DEL_COL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_DRAG_COL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_DRAG_RESIZE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COL_PLACEHOLDER',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_TAB_CONTEXT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_TAB_SPACING',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_TAB_COLORS',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_TAB_BORDERS',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_TAB_LAYOUT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_TAB_TYPOGRAPHY',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_CARD',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_CARD_TITLE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_CARD_TEXT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BTN_TEXT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BUTTON',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ALERT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ALERT_TEXT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BADGE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BADGE_TEXT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ACCORDION',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ACC_Q1',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ACC_A1',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ACC_Q2',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_ACC_A2',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_LISTGROUP',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_LIST_1',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_LIST_2',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_LIST_3',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_SECTION',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_CAROUSEL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_SLIDE_1',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_SLIDE_1_DESC',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_SLIDE_2',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_SLIDE_2_DESC',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TABS',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TAB_1',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TAB_1_BODY',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TAB_2',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TAB_2_BODY',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ACTIVE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_ITEM',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_SLIDE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_TAB',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ALWAYS_OPEN',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ARROWS',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_AUTOPLAY',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_BADGE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_BTN',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_CAPTION',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_COLLAPSE_ALL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DARK',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DEL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DISABLED',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DUP',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_EXPAND_ALL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_FADE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_FILL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_FLUSH',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_HORIZONTAL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_IMG_ALT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_IMG_URL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_INDICATORS',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_INTERVAL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ITEM',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_JUSTIFIED',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_MOVE_DOWN',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_MOVE_LEFT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_MOVE_RIGHT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_MOVE_UP',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_NEXT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_NUMBERED',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_PREV',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_SLIDE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_STYLE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_TAB',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_TITLE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_TOGGLE_OPEN',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_VERTICAL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TABLE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_TABLE_COL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_PROGRESS',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_RATIO',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_MODAL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_MODAL_TEXT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_MODAL_TITLE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_OFFCANVAS',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_OFFCANVAS_TITLE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_DROPDOWN',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BTN_GROUP',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_IMAGE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_BREADCRUMB',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_COMP_PAGINATION',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_HEADER',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_FOOTER',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_IMG_TOP',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_OVERLAY',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_EQUAL_HEIGHT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_LINK_URL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_NEW_TAB',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_OUTLINE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_PILL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_FULL_WIDTH',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_BTN',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DISMISSIBLE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_HEADING',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_ROW',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DEL_ROW',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_COL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_DEL_COL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_THEAD',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RESPONSIVE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_STRIPED',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_HOVER',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_BORDERED',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_COMPACT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_PERCENT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ANIMATED',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_BAR',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_TRIGGER_ID',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_CENTERED',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_SCROLLABLE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_SIDE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_FIGURE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_CIRCLE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_ADD_DIVIDER',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_SIZE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_CUSTOM',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_CONTENT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_TYPE_CUSTOM',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_TYPE_VIDEO',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_TYPE_MAP',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_TYPE_IMAGE',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_TYPE_IFRAME',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_CUSTOM_TEXT',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_VIDEO_URL',
                'PLG_SYSTEM_MINIMALISTABLOCKS_VE_ADP_RATIO_MAP_INPUT',
            ] as $key) {
                Text::script($key);
            }

            $wa->useStyle('pkg_minimalistablocks.admin.editorvisual');
            $wa->useScript('pkg_minimalistablocks.admin.editorvisual');
        }
    }

    public function onAfterRender(AfterRenderEvent $event): void
    {
        $app = $this->getApplication();
        if (!$app->isClient('site')) {
            return;
        }

        $params = ConfigHelper::getParams();
        if ((int) $params->get('consent_banner_enabled', 1) !== 1) {
            return;
        }

        $body = $app->getBody();
        if (!str_contains($body, '</body>')) {
            return;
        }

        $this->loadLanguage();
        $customText = trim((string) $params->get('consent_banner_text', ''));
        $message    = $customText !== ''
            ? htmlspecialchars($customText, \ENT_QUOTES, 'UTF-8')
            : htmlspecialchars(Text::_('PLG_SYSTEM_MINIMALISTABLOCKS_CONSENT_DEFAULT'), \ENT_QUOTES, 'UTF-8');

        $banner = '<div id="mblock-consent-banner" class="mblock-consent-banner" role="dialog" aria-label="'
            . htmlspecialchars(Text::_('PLG_SYSTEM_MINIMALISTABLOCKS_CONSENT_TITLE'), \ENT_QUOTES, 'UTF-8') . '">'
            . '<p class="mb-3 small">' . $message . '</p>'
            . '<div class="d-flex flex-wrap gap-2 justify-content-end">'
            . '<button type="button" class="btn btn-sm btn-outline-secondary mblock-hit-target" data-mb-consent-reject="1">'
            . htmlspecialchars(Text::_('PLG_SYSTEM_MINIMALISTABLOCKS_CONSENT_REJECT'), \ENT_QUOTES, 'UTF-8') . '</button>'
            . '<button type="button" class="btn btn-sm btn-primary mblock-hit-target" data-mb-consent-accept="all">'
            . htmlspecialchars(Text::_('PLG_SYSTEM_MINIMALISTABLOCKS_CONSENT_ACCEPT'), \ENT_QUOTES, 'UTF-8') . '</button>'
            . '</div></div>';

        $app->setBody(str_replace('</body>', $banner . '</body>', $body));
    }

    public function onExtensionBeforeSave(BeforeSaveEvent $event): void
    {
        $context = $event->getContext();
        $table   = $event->getData();
        if ($context !== 'com_config.component' || !\is_object($table) || ($table->element ?? '') !== 'com_minimalistablocks') {
            return;
        }

        $params = new Registry($table->params ?? '{}');
        $key    = trim((string) $params->get('mailchimp_api_key', ''));
        if ($key !== '' && !str_starts_with($key, 'mbenc:')) {
            $params->set('mailchimp_api_key', CryptoHelper::encrypt($key));
            $table->params = $params->toString();
        }
    }
}
