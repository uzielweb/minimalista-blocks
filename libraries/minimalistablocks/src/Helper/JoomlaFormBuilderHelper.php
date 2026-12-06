<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Library
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Library\MinimalistaBlocks\Helper;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Language\Text;

\defined('_JEXEC') or die;

/**
 * Dynamically builds a native Joomla 6 Form XML & Form instance from block field definitions
 * using a strict OWASP whitelist of frontend-safe Joomla FormField types.
 */
final class JoomlaFormBuilderHelper
{
    public const ALLOWED_TYPES = [
        'text',
        'textarea',
        'email',
        'tel',
        'url',
        'password',
        'hidden',
        'number',
        'integer',
        'range',
        'meter',
        'calendar',
        'date',
        'time',
        'datetime',
        'timezone',
        'list',
        'radio',
        'checkbox',
        'checkboxes',
        'combo',
        'groupedlist',
        'color',
        'file',
        'note',
        'spacer',
    ];

    public static function isAllowedType(string $type): bool
    {
        return \in_array(strtolower(trim($type)), self::ALLOWED_TYPES, true);
    }

    /**
     * Return i18n-backed field definitions for starter/domain form presets.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getPresetFields(string $preset): array
    {
        $key = strtolower(trim($preset));
        if ($key === '') {
            return [];
        }

        try {
            $lang = Factory::getApplication()->getLanguage();
            $lang->load('lib_minimalistablocks', JPATH_SITE);
        } catch (\Throwable) {
            // Keep running if language service is unavailable in minimal test contexts.
        }

        return match ($key) {
            'contact' => [
                [
                    'label'       => Text::_('LIB_MBLOCKS_FIELD_NAME'),
                    'field_type'  => 'text',
                    'col_width'   => '6',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_NAME_PH'),
                    'required'    => '1',
                ],
                [
                    'label'       => Text::_('LIB_MBLOCKS_FORM_EMAIL'),
                    'field_type'  => 'email',
                    'col_width'   => '6',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_EMAIL_PH'),
                    'required'    => '1',
                ],
                [
                    'label'       => Text::_('LIB_MBLOCKS_FORM_PRESET_PHONE'),
                    'field_type'  => 'tel',
                    'col_width'   => '6',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_PHONE_PH'),
                    'required'    => '0',
                ],
                [
                    'label'       => Text::_('LIB_MBLOCKS_FORM_PRESET_SUBJECT'),
                    'field_type'  => 'text',
                    'col_width'   => '6',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_SUBJECT_PH'),
                    'required'    => '0',
                ],
                [
                    'label'       => Text::_('LIB_MBLOCKS_FIELD_MESSAGE'),
                    'field_type'  => 'textarea',
                    'col_width'   => '12',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_MSG_PH'),
                    'required'    => '1',
                ],
            ],
            'reservation' => [
                [
                    'label'       => Text::_('LIB_MBLOCKS_FIELD_NAME'),
                    'field_type'  => 'text',
                    'col_width'   => '6',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_NAME_PH'),
                    'required'    => '1',
                ],
                [
                    'label'       => Text::_('LIB_MBLOCKS_FORM_EMAIL'),
                    'field_type'  => 'email',
                    'col_width'   => '6',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_EMAIL_PH'),
                    'required'    => '1',
                ],
                [
                    'label'       => Text::_('LIB_MBLOCKS_FORM_PRESET_PHONE'),
                    'field_type'  => 'tel',
                    'col_width'   => '4',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_PHONE_PH'),
                    'required'    => '1',
                ],
                [
                    'label'      => Text::_('LIB_MBLOCKS_FORM_PRESET_DATE'),
                    'field_type' => 'calendar',
                    'col_width'  => '4',
                    'required'   => '1',
                ],
                [
                    'label'      => Text::_('LIB_MBLOCKS_FORM_PRESET_TIME'),
                    'field_type' => 'time',
                    'col_width'  => '4',
                    'required'   => '1',
                ],
                [
                    'label'         => Text::_('LIB_MBLOCKS_FORM_PRESET_GUESTS'),
                    'field_type'    => 'number',
                    'col_width'     => '4',
                    'min_val'       => '1',
                    'max_val'       => '20',
                    'default_value' => '2',
                    'required'      => '1',
                ],
                [
                    'label'       => Text::_('LIB_MBLOCKS_FORM_PRESET_NOTES'),
                    'field_type'  => 'textarea',
                    'col_width'   => '8',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_NOTES_PH'),
                    'required'    => '0',
                ],
            ],
            'appointment' => [
                [
                    'label'       => Text::_('LIB_MBLOCKS_FIELD_NAME'),
                    'field_type'  => 'text',
                    'col_width'   => '6',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_NAME_PH'),
                    'required'    => '1',
                ],
                [
                    'label'       => Text::_('LIB_MBLOCKS_FORM_EMAIL'),
                    'field_type'  => 'email',
                    'col_width'   => '6',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_EMAIL_PH'),
                    'required'    => '1',
                ],
                [
                    'label'       => Text::_('LIB_MBLOCKS_FORM_PRESET_PHONE'),
                    'field_type'  => 'tel',
                    'col_width'   => '6',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_PHONE_PH'),
                    'required'    => '1',
                ],
                [
                    'label'        => Text::_('LIB_MBLOCKS_FORM_PRESET_SPECIALTY'),
                    'field_type'   => 'list',
                    'col_width'    => '6',
                    'options_list' => implode("\n", [
                        'clinic=' . Text::_('LIB_MBLOCKS_FORM_PRESET_SPEC_CLINIC'),
                        'cardiology=' . Text::_('LIB_MBLOCKS_FORM_PRESET_SPEC_CARDIO'),
                        'pediatrics=' . Text::_('LIB_MBLOCKS_FORM_PRESET_SPEC_PEDIATRICS'),
                    ]),
                    'required'     => '1',
                ],
                [
                    'label'      => Text::_('LIB_MBLOCKS_FORM_PRESET_PREF_DATE'),
                    'field_type' => 'calendar',
                    'col_width'  => '6',
                    'required'   => '1',
                ],
                [
                    'label'       => Text::_('LIB_MBLOCKS_FORM_PRESET_NOTES'),
                    'field_type'  => 'textarea',
                    'col_width'   => '12',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_APPT_NOTES_PH'),
                    'required'    => '0',
                ],
            ],
            'property' => [
                [
                    'label'       => Text::_('LIB_MBLOCKS_FIELD_NAME'),
                    'field_type'  => 'text',
                    'col_width'   => '6',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_NAME_PH'),
                    'required'    => '1',
                ],
                [
                    'label'       => Text::_('LIB_MBLOCKS_FORM_EMAIL'),
                    'field_type'  => 'email',
                    'col_width'   => '6',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_EMAIL_PH'),
                    'required'    => '1',
                ],
                [
                    'label'       => Text::_('LIB_MBLOCKS_FORM_PRESET_PHONE'),
                    'field_type'  => 'tel',
                    'col_width'   => '6',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_PHONE_PH'),
                    'required'    => '1',
                ],
                [
                    'label'        => Text::_('LIB_MBLOCKS_FORM_PRESET_UNIT_TYPE'),
                    'field_type'   => 'list',
                    'col_width'    => '6',
                    'options_list' => implode("\n", [
                        '2suites=' . Text::_('LIB_MBLOCKS_FORM_PRESET_UNIT_2SUITES'),
                        '3suites=' . Text::_('LIB_MBLOCKS_FORM_PRESET_UNIT_3SUITES'),
                        'penthouse=' . Text::_('LIB_MBLOCKS_FORM_PRESET_UNIT_PENTHOUSE'),
                    ]),
                    'required'     => '1',
                ],
                [
                    'label'      => Text::_('LIB_MBLOCKS_FORM_PRESET_VISIT_DATE'),
                    'field_type' => 'calendar',
                    'col_width'  => '6',
                    'required'   => '0',
                ],
                [
                    'label'       => Text::_('LIB_MBLOCKS_FIELD_MESSAGE'),
                    'field_type'  => 'textarea',
                    'col_width'   => '12',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_PROP_MSG_PH'),
                    'required'    => '0',
                ],
            ],
            'newsletter' => [
                [
                    'label'       => Text::_('LIB_MBLOCKS_FIELD_NAME'),
                    'field_type'  => 'text',
                    'col_width'   => '12',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_NAME_PH'),
                    'required'    => '1',
                ],
                [
                    'label'       => Text::_('LIB_MBLOCKS_FORM_EMAIL'),
                    'field_type'  => 'email',
                    'col_width'   => '12',
                    'placeholder' => Text::_('LIB_MBLOCKS_FORM_PRESET_EMAIL_PH'),
                    'required'    => '1',
                ],
            ],
            default => [],
        };
    }

    /**
     * Build SimpleXMLElement XML for Joomla Form from normalized field definitions.
     *
     * @param   array<int, array<string, mixed>>  $fields
     * @return  array{xml:\SimpleXMLElement, meta:array<string, array{label:string, col:string, type:string}>}
     */
    public static function buildXml(array $fields): array
    {
        $xml      = new \SimpleXMLElement('<form/>');
        $fieldset = $xml->addChild('fieldset');
        $fieldset->addAttribute('name', 'fields');

        $meta = [];

        foreach (\array_slice($fields, 0, 30) as $idx => $raw) {
            if (!\is_array($raw)) {
                continue;
            }

            $rawType = strtolower(trim((string) ($raw['field_type'] ?? 'text')));
            $type    = self::isAllowedType($rawType) ? $rawType : 'text';
            $name    = 'f_' . $idx;
            $label   = trim((string) ($raw['label'] ?? ''));

            if ($label === '' && !\in_array($type, ['spacer', 'hidden'], true)) {
                $label = 'Field ' . ($idx + 1);
            }

            $colClass = match ((string) ($raw['col_width'] ?? '12')) {
                '6'     => 'col-12 col-md-6',
                '4'     => 'col-12 col-md-4',
                '8'     => 'col-12 col-md-8',
                default => 'col-12',
            };

            $fieldEl = $fieldset->addChild('field');
            $fieldEl->addAttribute('name', $name);
            $fieldEl->addAttribute('type', $type);

            if ($type !== 'spacer' && $label !== '') {
                $fieldEl->addAttribute('label', $label);
            }

            $placeholder  = trim((string) ($raw['placeholder'] ?? ''));
            $defaultValue = (string) ($raw['default_value'] ?? '');
            $required     = !empty($raw['required']) && $raw['required'] !== '0';

            if ($placeholder !== '') {
                $fieldEl->addAttribute('hint', $placeholder);
            }

            if ($defaultValue !== '') {
                $fieldEl->addAttribute('default', $defaultValue);
            }

            if ($required && !\in_array($type, ['note', 'spacer', 'hidden', 'meter'], true)) {
                $fieldEl->addAttribute('required', 'true');
            }

            // Type-specific Joomla FormField attributes & Bootstrap 5.3 CSS classes
            $cssClass = match ($type) {
                'list', 'groupedlist', 'integer', 'timezone' => 'form-select',
                'range'                                      => 'form-range',
                'checkbox'                                   => 'form-check-input',
                'color'                                      => 'form-control form-control-color',
                'note', 'spacer', 'hidden', 'radio', 'checkboxes' => '',
                default                                      => 'form-control',
            };

            if ($cssClass !== '') {
                $fieldEl->addAttribute('class', $cssClass);
            }

            if ($type === 'textarea') {
                $fieldEl->addAttribute('rows', '4');
            } elseif ($type === 'list' && !empty($raw['multiple']) && $raw['multiple'] !== '0') {
                $fieldEl->addAttribute('multiple', 'true');
            } elseif ($type === 'number' || $type === 'range' || $type === 'meter') {
                $minVal  = trim((string) ($raw['min_val'] ?? ''));
                $maxVal  = trim((string) ($raw['max_val'] ?? ''));
                $stepVal = trim((string) ($raw['step_val'] ?? ''));
                if ($minVal !== '' && is_numeric($minVal)) {
                    $fieldEl->addAttribute('min', $minVal);
                }
                if ($maxVal !== '' && is_numeric($maxVal)) {
                    $fieldEl->addAttribute('max', $maxVal);
                }
                if ($stepVal !== '' && is_numeric($stepVal)) {
                    $fieldEl->addAttribute('step', $stepVal);
                }
            } elseif ($type === 'integer') {
                $first = is_numeric($raw['min_val'] ?? '') ? (int) $raw['min_val'] : 1;
                $last  = is_numeric($raw['max_val'] ?? '') ? (int) $raw['max_val'] : 10;
                $step  = is_numeric($raw['step_val'] ?? '') && (int) $raw['step_val'] !== 0 ? (int) $raw['step_val'] : 1;
                $fieldEl->addAttribute('first', (string) $first);
                $fieldEl->addAttribute('last', (string) $last);
                $fieldEl->addAttribute('step', (string) $step);
            } elseif ($type === 'file') {
                $accept = preg_replace('/[^a-zA-Z0-9.,*\/_-]/', '', trim((string) ($raw['accept_ext'] ?? '.pdf,.jpg,.jpeg,.png,.webp,.docx')));
                if ($accept !== '') {
                    $fieldEl->addAttribute('accept', $accept);
                }
            } elseif ($type === 'calendar') {
                $fieldEl->addAttribute('format', '%Y-%m-%d');
                $fieldEl->addAttribute('translateformat', 'true');
                $fieldEl->addAttribute('singleheader', 'true');
                $fieldEl->addAttribute('todaybutton', 'true');
            } elseif ($type === 'note') {
                $fieldEl->addAttribute('heading', 'h4');
                $fieldEl->addAttribute('class', 'alert alert-info mb-0');
                if ($placeholder !== '') {
                    $fieldEl->addAttribute('description', $placeholder);
                }
            } elseif ($type === 'spacer') {
                $fieldEl->addAttribute('hr', 'true');
            }

            if (\in_array($type, ['list', 'radio', 'checkboxes', 'combo', 'groupedlist'], true)) {
                self::populateOptions($fieldEl, $type, (string) ($raw['options_list'] ?? ''));
            }

            $meta[$name] = [
                'label' => $label,
                'col'   => $colClass,
                'type'  => $type,
            ];
        }

        return [
            'xml'  => $xml,
            'meta' => $meta,
        ];
    }

    /**
     * Build a ready-to-render native Joomla Form object.
     *
     * @param   array<int, array<string, mixed>>  $fields
     * @return  array{form:Form, meta:array<string, array{label:string, col:string, type:string}>}
     */
    public static function buildForm(string $uid, array $fields): array
    {
        $built     = self::buildXml($fields);
        $cleanUid  = preg_replace('/[^a-zA-Z0-9_]/', '_', $uid) ?: 'mb_form';
        $form      = new Form('com_minimalistablocks.' . $cleanUid, ['control' => 'fields']);
        $xmlString = $built['xml']->asXML();

        if (\is_string($xmlString) && $xmlString !== '') {
            $form->load($xmlString);
        }

        return [
            'form' => $form,
            'meta' => $built['meta'],
        ];
    }

    private static function populateOptions(\SimpleXMLElement $fieldEl, string $type, string $rawOptions): void
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($rawOptions)) ?: [];
        $lines = array_values(array_filter(array_map('trim', $lines), static fn (string $l): bool => $l !== ''));

        if ($lines === []) {
            return;
        }

        if ($type === 'groupedlist') {
            /** @var array<string, \SimpleXMLElement> $groups */
            $groups = [];
            foreach ($lines as $line) {
                if (str_contains($line, '::')) {
                    [$groupName, $rest] = array_map('trim', explode('::', $line, 2));
                } else {
                    $groupName = '';
                    $rest      = $line;
                }

                if ($groupName !== '') {
                    if (!isset($groups[$groupName])) {
                        $grp = $fieldEl->addChild('group');
                        $grp->addAttribute('label', $groupName);
                        $groups[$groupName] = $grp;
                    }
                    $parent = $groups[$groupName];
                } else {
                    $parent = $fieldEl;
                }

                self::appendOption($parent, $rest);
            }

            return;
        }

        foreach ($lines as $line) {
            self::appendOption($fieldEl, $line);
        }
    }

    private static function appendOption(\SimpleXMLElement $parent, string $line): void
    {
        if (str_contains($line, '=')) {
            [$val, $text] = array_map('trim', explode('=', $line, 2));
        } else {
            $val  = $line;
            $text = $line;
        }

        $opt = $parent->addChild('option', htmlspecialchars($text, \ENT_XML1 | \ENT_COMPAT, 'UTF-8'));
        $opt->addAttribute('value', $val);
    }
}
