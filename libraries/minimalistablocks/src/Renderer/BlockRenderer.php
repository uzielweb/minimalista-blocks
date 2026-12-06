<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Library
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Library\MinimalistaBlocks\Renderer;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Layout\FileLayout;
use Uzielweb\Library\MinimalistaBlocks\Accessibility\ContrastHelper;
use Uzielweb\Library\MinimalistaBlocks\Media\ImageHelper;

\defined('_JEXEC') or die;

/**
 * Semantic block & pure Bootstrap 5.3 renderer using overridable Joomla Layouts.
 */
final class BlockRenderer
{
    private const BOOTSTRAP_WIDGET_MAP = [
        'bs_accordion' => ['collapse'],
        'bs_collapse'  => ['collapse'],
        'bs_tabs'      => ['tab'],
        'bs_carousel'  => ['carousel'],
        'bs_modal'     => ['modal'],
        'bs_offcanvas' => ['offcanvas'],
        'bs_toast'     => ['toast'],
        'bs_alert'     => ['alert'],
        'accordion'    => ['collapse'],
        'modal'        => ['modal'],
        'offcanvas'    => ['offcanvas'],
        'tabs'         => ['tab'],
    ];

    /**
     * Render an array of block payloads.
     *
     * @param array<int, array<string, mixed>> $blocks
     */
    public static function renderStack(array $blocks): string
    {
        if ($blocks === []) {
            return '';
        }

        self::loadFrontendAssets($blocks);

        $output = '';
        foreach ($blocks as $index => $block) {
            if (\is_array($block) && !empty($block['type'])) {
                $output .= self::renderBlock($block, (int) $index);
            }
        }

        return $output;
    }

    /**
     * Render a single block via Joomla Layout (layouts/minimalista_blocks/blocks/<type>.php).
     *
     * @param array<string, mixed> $block
     */
    public static function renderBlock(array $block, int $index = 0): string
    {
        $type = preg_replace('/[^a-z0-9_]/', '', strtolower((string) ($block['type'] ?? '')));
        if ($type === '') {
            return '';
        }

        $data      = \is_array($block['data'] ?? null) ? $block['data'] : [];
        $layoutCfg = \is_array($block['layout'] ?? null) ? $block['layout'] : [];
        $animCfg   = \is_array($block['animation'] ?? null) ? $block['animation'] : [];
        $uid       = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($block['uid'] ?? 'mb_' . $index));

        $layoutPath = \defined('JPATH_SITE') ? JPATH_SITE . '/layouts' : '';
        $blockLayout = new FileLayout('minimalista_blocks.blocks.' . $type, $layoutPath ?: null);
        $innerHtml   = $blockLayout->render([
            'uid'    => $uid,
            'index'  => $index,
            'type'   => $type,
            'data'   => $data,
            'layout' => $layoutCfg,
        ]);

        if (trim($innerHtml) === '') {
            return '';
        }

        // Bare mode renders inline inside cards/columns without outer <section><div class="container">
        if (!empty($layoutCfg['bare']) && $layoutCfg['bare'] !== '0') {
            return '<div class="mblock-inline mblock-type-' . $type . '">' . $innerHtml . '</div>';
        }

        // Pure Bootstrap mode omits proprietary wrapper unless user wants semantic framing
        $isPureBootstrap = !empty($layoutCfg['pure_bootstrap']) && $layoutCfg['pure_bootstrap'] !== '0';
        if ($isPureBootstrap) {
            $classes = ['my-3'];
            $py      = (string) ($layoutCfg['py'] ?? '');
            if ($py !== '' && ctype_digit($py)) {
                $classes[] = 'py-' . $py;
            }
            if (!empty($layoutCfg['custom_class'])) {
                $classes[] = htmlspecialchars((string) $layoutCfg['custom_class'], \ENT_QUOTES, 'UTF-8');
            }
            $idAttr = !empty($layoutCfg['element_id'])
                ? ' id="' . htmlspecialchars((string) $layoutCfg['element_id'], \ENT_QUOTES, 'UTF-8') . '"'
                : '';

            return '<div' . $idAttr . ' class="' . implode(' ', $classes) . '">' . $innerHtml . '</div>';
        }

        $wrapperLayout = new FileLayout('minimalista_blocks.wrapper', $layoutPath ?: null);

        return $wrapperLayout->render(self::buildWrapperContext($uid, $type, $data, $layoutCfg, $animCfg, $innerHtml));
    }

    /**
     * Load Web Asset Manager styles/scripts and Bootstrap 5.3 native JS widgets on demand.
     *
     * @param array<int, array<string, mixed>> $blocks
     */
    public static function loadFrontendAssets(array $blocks): void
    {
        try {
            $app = Factory::getApplication();
            $doc = $app->getDocument();
            if (!method_exists($doc, 'getWebAssetManager')) {
                return;
            }

            $wa       = $doc->getWebAssetManager();
            $registry = $wa->getRegistry();
            $assetJson = JPATH_ROOT . '/media/pkg_minimalistablocks/joomla.asset.json';
            if (is_file($assetJson)) {
                $registry->addRegistryFile('media/pkg_minimalistablocks/joomla.asset.json');
            }

            $wa->useStyle('pkg_minimalistablocks.core');
            $wa->useStyle('pkg_minimalistablocks.blocks');
            $wa->useStyle('pkg_minimalistablocks.animations');
            $wa->useScript('pkg_minimalistablocks.core');
            $wa->useScript('pkg_minimalistablocks.interactive');

            foreach ($blocks as $block) {
                $type = (string) ($block['type'] ?? '');
                foreach (self::BOOTSTRAP_WIDGET_MAP[$type] ?? [] as $bsWidget) {
                    HTMLHelper::_('bootstrap.' . $bsWidget);
                }
            }
        } catch (\Throwable) {
            // Skip in CLI or unit contexts without document.
        }
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $layoutCfg
     * @param array<string, mixed> $animCfg
     * @return array<string, mixed>
     */
    private static function buildWrapperContext(
        string $uid,
        string $type,
        array $data,
        array $layoutCfg,
        array $animCfg,
        string $innerHtml
    ): array {
        $rawWrapper = (string) ($layoutCfg['wrapper'] ?? 'section');
        $tag        = \in_array($rawWrapper, ['section', 'aside', 'div', 'article'], true)
            ? $rawWrapper
            : 'section';

        $classes = ['mblock-section', 'mblock-type-' . $type];
        if (($layoutCfg['width'] ?? 'container') === 'full') {
            $classes[] = 'mblock-section--full';
        }
        $scheme = (string) ($layoutCfg['scheme'] ?? 'inherit');
        if ($scheme === 'light' || $scheme === 'dark') {
            $classes[] = 'mblock-scheme-' . $scheme;
        }

        $py = (string) ($layoutCfg['py'] ?? '4');
        if (ctype_digit($py) && (int) $py <= 5) {
            $classes[] = 'py-' . $py;
        }
        $align = (string) ($layoutCfg['align'] ?? 'start');
        if (\in_array($align, ['start', 'center', 'end'], true)) {
            $classes[] = 'text-' . $align;
        }
        if (!empty($layoutCfg['custom_class'])) {
            $classes[] = (string) $layoutCfg['custom_class'];
        }

        $cssVars = [];
        $bgColor = trim((string) ($layoutCfg['bg_color'] ?? ''));
        $bgImage = trim((string) ($layoutCfg['bg_image'] ?? ''));
        $txtCol  = trim((string) ($layoutCfg['text_color'] ?? ''));

        if ($bgColor !== '' || $bgImage !== '') {
            $classes[] = 'mblock-section--has-bg';
        }
        if ($bgColor !== '') {
            $cssVars[] = '--mb-bg-color:' . htmlspecialchars($bgColor, \ENT_QUOTES, 'UTF-8');
        }
        if ($bgImage !== '') {
            $resolved  = ImageHelper::resolveUrl($bgImage, true);
            $cssVars[] = '--mb-bg-image:url(\'' . htmlspecialchars($resolved, \ENT_QUOTES, 'UTF-8') . '\')';
            $classes[] = 'mblock-section--has-overlay';
            $opacity   = (float) ($layoutCfg['overlay_opacity'] ?? 0.45);
            $cssVars[] = '--mb-overlay-opacity:' . max(0.0, min(1.0, $opacity));
        }

        if ($bgColor !== '' || $txtCol !== '') {
            $enforced = ContrastHelper::enforceAccessibleText($bgColor, $txtCol);
            if ($enforced !== '') {
                $classes[] = 'mblock-section--custom-text';
                $cssVars[] = '--mb-custom-text:' . htmlspecialchars($enforced, \ENT_QUOTES, 'UTF-8');
            }
        }

        $attrs = [];
        if (!empty($layoutCfg['element_id'])) {
            $attrs['id'] = (string) $layoutCfg['element_id'];
        } else {
            $attrs['id'] = $uid;
        }

        $effect = trim((string) ($animCfg['effect'] ?? ''));
        if ($effect !== '') {
            $attrs['data-mb-anim']         = $effect;
            $attrs['data-mb-anim-trigger'] = (string) ($animCfg['trigger'] ?? 'once');
            $cssVars[]                     = '--mb-anim-duration:' . max(100, (int) ($animCfg['duration'] ?? 600)) . 'ms';
            $cssVars[]                     = '--mb-anim-delay:' . max(0, (int) ($animCfg['delay'] ?? 0)) . 'ms';
        }

        $parallax = trim((string) ($animCfg['parallax'] ?? ''));
        if ($parallax !== '') {
            $attrs['data-mb-parallax'] = $parallax;
        }

        if ($cssVars !== []) {
            $attrs['style'] = implode(';', $cssVars) . ';';
        }

        $innerClasses = [($layoutCfg['width'] ?? 'container') === 'full' ? 'container-fluid px-3 px-md-5' : 'container', 'mblock-inner'];
        $maxWidth     = (string) ($layoutCfg['max_width'] ?? '');
        if (\in_array($maxWidth, ['30', '45', '60', '75'], true)) {
            $innerClasses[] = 'mblock-max-' . $maxWidth;
        }

        return [
            'uid'          => $uid,
            'tag'          => $tag,
            'classes'      => implode(' ', $classes),
            'innerClasses' => implode(' ', $innerClasses),
            'attrs'        => $attrs,
            'data'         => $data,
            'innerHtml'    => $innerHtml,
        ];
    }
}
