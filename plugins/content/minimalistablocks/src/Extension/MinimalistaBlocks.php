<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Plugin.Content
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Plugin\Content\MinimalistaBlocks\Extension;

use Joomla\CMS\Event\Model\AfterDeleteEvent;
use Joomla\CMS\Event\Model\AfterSaveEvent;
use Joomla\CMS\Event\Content\ContentPrepareEvent;
use Joomla\CMS\Event\Model\PrepareDataEvent;
use Joomla\CMS\Event\Model\PrepareFormEvent;
use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Database\DatabaseAwareTrait;
use Joomla\Database\ParameterType;
use Joomla\Event\SubscriberInterface;
use Uzielweb\Library\MinimalistaBlocks\Helper\ConfigHelper;
use Uzielweb\Library\MinimalistaBlocks\Renderer\BlockRenderer;

\defined('_JEXEC') or die;

/**
 * Universal Content Plugin:
 * - Adds "Minimalista Blocks" tab to any configured or editor-enabled item form
 * - Renders saved blocks + {mblocks} + {mblock} + {mblock_layout} in any extension supporting content plugins.
 */
final class MinimalistaBlocks extends CMSPlugin implements SubscriberInterface
{
    use DatabaseAwareTrait;

    private const CONTEXT_ALIASES = [
        'com_content.featured'      => 'com_content.article',
        'com_content.category'      => 'com_content.article',
        'com_categories.categories' => 'com_categories.category',
        'mod_custom.content'        => 'com_modules.module',
    ];

    public static function getSubscribedEvents(): array
    {
        return [
            'onContentPrepareForm' => 'onContentPrepareForm',
            'onContentPrepareData' => 'onContentPrepareData',
            'onContentAfterSave'   => 'onContentAfterSave',
            'onContentAfterDelete' => 'onContentAfterDelete',
            'onContentPrepare'     => 'onContentPrepare',
        ];
    }

    public function onContentPrepareForm(PrepareFormEvent $event): void
    {
        $form = $event->getForm();
        if (!$form instanceof Form) {
            return;
        }

        $context = $this->normalizeContext($form->getName());
        if (!$this->isFormSupported($context, $form)) {
            return;
        }

        $this->loadLanguage();
        Form::addFormPath(\dirname(__DIR__, 2) . '/forms');
        $form->loadFile('content_blocks', false);
    }

    public function onContentPrepareData(PrepareDataEvent $event): void
    {
        $context = $this->normalizeContext($event->getContext());
        if ($context === 'com_minimalistablocks.layout') {
            return;
        }

        $data   = $event->getData();
        $itemId = $this->extractItemId($data);
        if ($itemId <= 0) {
            return;
        }

        $record = $this->loadRecord($context, $itemId);
        if ($record === null) {
            return;
        }

        if (\is_object($data)) {
            $data->minimalistablocks = [
                'mblocks_position' => $record->position,
                'mblocks_json'     => $record->blocks_json,
            ];
        } elseif (\is_array($data)) {
            $data['minimalistablocks'] = [
                'mblocks_position' => $record->position,
                'mblocks_json'     => $record->blocks_json,
            ];
            $event->setData($data);
        }
    }

    public function onContentAfterSave(AfterSaveEvent $event): void
    {
        $context = $this->normalizeContext($event->getContext());
        if ($context === 'com_minimalistablocks.layout') {
            return;
        }

        $item   = $event->getItem();
        $itemId = $this->extractItemId($item);
        if ($itemId <= 0) {
            return;
        }

        $jform = $this->getApplication()->getInput()->post->get('jform', [], 'array');
        $mb    = $jform['minimalistablocks'] ?? null;
        if (!\is_array($mb)) {
            return;
        }

        $position = \in_array($mb['mblocks_position'] ?? 'after', ['after', 'before', 'replace', 'shortcode'], true)
            ? (string) $mb['mblocks_position']
            : 'after';
        $rawJson  = (string) ($mb['mblocks_json'] ?? '[]');
        $decoded  = json_decode($rawJson, true);
        if (!\is_array($decoded)) {
            $decoded = [];
        }

        $db = $this->getDatabase();
        if ($decoded === []) {
            $this->deleteRecord($context, $itemId);

            return;
        }

        $cleanJson = json_encode($decoded, \JSON_UNESCAPED_UNICODE) ?: '[]';
        $now       = Factory::getDate()->toSql();

        $this->deleteRecord($context, $itemId);

        $ins = $db->getQuery(true)
            ->insert($db->quoteName('#__mblocks_content_blocks'))
            ->columns([
                $db->quoteName('context'),
                $db->quoteName('item_id'),
                $db->quoteName('position'),
                $db->quoteName('blocks_json'),
                $db->quoteName('modified'),
            ])
            ->values(':ctx, :id, :pos, :json, :mod')
            ->bind(':ctx', $context, ParameterType::STRING)
            ->bind(':id', $itemId, ParameterType::INTEGER)
            ->bind(':pos', $position, ParameterType::STRING)
            ->bind(':json', $cleanJson, ParameterType::STRING)
            ->bind(':mod', $now, ParameterType::STRING);
        $db->setQuery($ins)->execute();
    }

    public function onContentAfterDelete(AfterDeleteEvent $event): void
    {
        $context = $this->normalizeContext($event->getContext());
        $itemId  = $this->extractItemId($event->getItem());
        if ($itemId > 0) {
            $this->deleteRecord($context, $itemId);
        }
    }

    public function onContentPrepare(ContentPrepareEvent $event): void
    {
        $item = $event->getItem();
        if (!\is_object($item) || !isset($item->text) || !\is_string($item->text)) {
            return;
        }

        $context = $this->normalizeContext($event->getContext());

        // 0. Strip TinyMCE's empty sandbox="" attribute on trusted video & map embeds
        if (str_contains($item->text, '<iframe') && stripos($item->text, 'sandbox') !== false) {
            $item->text = $this->stripTrustedEmptySandbox($item->text);
        }

        // 1. Process dynamic saved layout shortcodes: {mblock_layout id="X"} or {mblock_layout alias="foo"}
        if (str_contains($item->text, '{mblock_layout')) {
            $item->text = $this->processLayoutShortcodes($item->text);
        }

        // 2. Process inline single-block shortcodes: {mblock type="cta" ...}...{/mblock}
        if (str_contains($item->text, '{mblock ')) {
            $item->text = $this->processInlineBlockShortcodes($item->text);
        }

        // 3. Render persisted visual-builder blocks for this (context, item_id)
        $itemId = $this->extractItemId($item);
        $record = $itemId > 0 ? $this->loadRecord($context, $itemId) : null;

        if ($record === null) {
            if (str_contains($item->text, '{mblocks}')) {
                $item->text = str_replace('{mblocks}', '', $item->text);
            }

            return;
        }

        $blocks = json_decode((string) $record->blocks_json, true);
        $html   = \is_array($blocks) && $blocks !== [] ? BlockRenderer::renderStack($blocks) : '';

        if ($record->position === 'shortcode' || str_contains($item->text, '{mblocks}')) {
            $item->text = str_contains($item->text, '{mblocks}')
                ? str_replace('{mblocks}', $html, $item->text)
                : $item->text . $html;

            return;
        }

        if ($html === '') {
            return;
        }

        $item->text = match ($record->position) {
            'before'  => $html . $item->text,
            'replace' => $html,
            default   => $item->text . $html,
        };
    }

    private function stripTrustedEmptySandbox(string $html): string
    {
        return preg_replace_callback(
            '/<iframe\b[^>]*>/i',
            static function (array $matches): string {
                $tag = $matches[0];
                if (!preg_match('/\bsrc\s*=\s*["\']([^"\']+)["\']/i', $tag, $srcMatch)) {
                    return $tag;
                }

                $src = $srcMatch[1];
                if (!preg_match('~^https://(?:www\.youtube\.com/embed/|player\.vimeo\.com/video/|maps\.google\.com/maps|www\.google\.com/maps|www\.openstreetmap\.org/export/embed\.html)~i', $src)) {
                    return $tag;
                }

                return preg_replace('/\s+sandbox(?:\s*=\s*(?:""|\'\'))?(?=[\s>])/i', '', $tag) ?? $tag;
            },
            $html
        ) ?? $html;
    }

    private function processLayoutShortcodes(string $text): string
    {
        return preg_replace_callback(
            '/\{mblock_layout\s+([^}]+)\}/i',
            static function (array $matches): string {
                $attrs = self::parseAttributes($matches[1]);
                $id    = (int) ($attrs['id'] ?? 0);
                $alias = (string) ($attrs['alias'] ?? '');

                $layout = ConfigHelper::getSavedLayout($id, $alias);
                if ($layout === null) {
                    return '';
                }

                if (($layout->mode ?? 'blocks') === 'bootstrap') {
                    return (string) ($layout->html_code ?? '');
                }

                $blocks = json_decode((string) ($layout->blocks_json ?? '[]'), true);

                return \is_array($blocks) && $blocks !== [] ? BlockRenderer::renderStack($blocks) : '';
            },
            $text
        ) ?? $text;
    }

    private function processInlineBlockShortcodes(string $text): string
    {
        // Unwrap standalone <p>{mblock ...}{/mblock}</p> added by WYSIWYG editors to avoid invalid nested block markup
        $text = preg_replace('/<p(?:\s[^>]*)?>\s*(\{mblock\s+[^}]+\}.*?\{\/mblock\})\s*<\/p>/is', '$1', $text) ?? $text;

        return preg_replace_callback(
            '/\{mblock\s+([^}]+)\}(.*?)\{\/mblock\}/is',
            static function (array $matches): string {
                $attrs = self::parseAttributes($matches[1]);
                $type  = preg_replace('/[^a-z0-9_]/', '', strtolower((string) ($attrs['type'] ?? '')));
                if ($type === '') {
                    return '';
                }

                $bare = !empty($attrs['bare']) && $attrs['bare'] !== '0';
                unset($attrs['type'], $attrs['bare']);
                $body = trim($matches[2]);
                if ($body !== '' && !isset($attrs['content']) && !isset($attrs['text']) && !isset($attrs['html'])) {
                    $attrs['content'] = $body;
                    $attrs['text']    = $body;
                    $attrs['html']    = $body;
                }

                $block = [
                    'uid'       => 'mb_sc_' . substr(md5($matches[0]), 0, 8),
                    'type'      => $type,
                    'data'      => $attrs,
                    'animation' => [],
                    'layout'    => [
                        'wrapper'        => 'section',
                        'pure_bootstrap' => str_starts_with($type, 'bs_') ? '1' : '0',
                        'bare'           => $bare ? '1' : '0',
                    ],
                ];

                BlockRenderer::loadFrontendAssets([$block]);

                return BlockRenderer::renderBlock($block);
            },
            $text
        ) ?? $text;
    }

    /**
     * @return array<string, string>
     */
    private static function parseAttributes(string $attrString): array
    {
        $attrs = [];
        if (preg_match_all('/([a-zA-Z0-9_]+)\s*=\s*"([^"]*)"/', $attrString, $m, \PREG_SET_ORDER)) {
            foreach ($m as $pair) {
                $attrs[$pair[1]] = html_entity_decode($pair[2], \ENT_QUOTES, 'UTF-8');
            }
        }

        return $attrs;
    }

    private function normalizeContext(string $context): string
    {
        return self::CONTEXT_ALIASES[$context] ?? $context;
    }

    private function isFormSupported(string $context, Form $form): bool
    {
        if ($context === 'com_minimalistablocks.layout' || str_starts_with($context, 'com_config.')) {
            return false;
        }

        $params  = ConfigHelper::getParams();
        $rawList = (string) $params->get('enabled_contexts', "com_content.article\ncom_categories.category\ncom_contact.contact\ncom_modules.module");
        $list    = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $rawList) ?: []));

        if (\in_array($context, $list, true)) {
            return true;
        }

        if ((int) $params->get('enable_all_editor_forms', 1) !== 1) {
            return false;
        }

        // Universal detection: any extension item form having an 'id' field and an editor field
        if ($form->getField('id') === false) {
            return false;
        }

        foreach ($form->getFieldset() as $field) {
            if (strtolower((string) $field->type) === 'editor') {
                return true;
            }
        }

        return false;
    }

    private function extractItemId(mixed $item): int
    {
        if (\is_object($item) && isset($item->id)) {
            return (int) $item->id;
        }
        if (\is_array($item) && isset($item['id'])) {
            return (int) $item['id'];
        }

        return 0;
    }

    private function loadRecord(string $context, int $itemId): ?object
    {
        try {
            $db    = $this->getDatabase();
            $query = $db->getQuery(true)
                ->select(['position', 'blocks_json'])
                ->from($db->quoteName('#__mblocks_content_blocks'))
                ->where($db->quoteName('context') . ' = :ctx')
                ->where($db->quoteName('item_id') . ' = :id')
                ->bind(':ctx', $context, ParameterType::STRING)
                ->bind(':id', $itemId, ParameterType::INTEGER);

            $row = $db->setQuery($query)->loadObject();

            return \is_object($row) ? $row : null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function deleteRecord(string $context, int $itemId): void
    {
        try {
            $db  = $this->getDatabase();
            $del = $db->getQuery(true)
                ->delete($db->quoteName('#__mblocks_content_blocks'))
                ->where($db->quoteName('context') . ' = :ctx')
                ->where($db->quoteName('item_id') . ' = :id')
                ->bind(':ctx', $context, ParameterType::STRING)
                ->bind(':id', $itemId, ParameterType::INTEGER);
            $db->setQuery($del)->execute();
        } catch (\Throwable) {
            // Ignore gracefully if table missing.
        }
    }
}
