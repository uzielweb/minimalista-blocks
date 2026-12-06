<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Layouts
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Uzielweb\Library\MinimalistaBlocks\Helper\JoomlaFormBuilderHelper;
use Uzielweb\Library\MinimalistaBlocks\Security\CaptchaHelper;

\defined('_JEXEC') or die;

try {
    Factory::getApplication()->getLanguage()->load('lib_minimalistablocks', JPATH_SITE);
} catch (\Throwable) {
    // Ignore in unit contexts.
}

/** @var array $displayData */
$uid          = (string) ($displayData['uid'] ?? 'mb_form');
$data         = \is_array($displayData['data'] ?? null) ? $displayData['data'] : [];
$title        = trim((string) ($data['title'] ?? ''));
$recipients   = trim((string) ($data['recipients'] ?? ''));
$subject      = trim((string) ($data['subject'] ?? ''));
$submitText   = trim((string) ($data['submit_text'] ?? ''));
$privacyCheck = !isset($data['privacy_check']) || (!empty($data['privacy_check']) && $data['privacy_check'] !== '0');
$fields       = \array_slice(\is_array($data['fields'] ?? null) ? $data['fields'] : [], 0, 30);

if ($fields === []) {
    $preset = trim((string) ($data['preset'] ?? ''));
    if ($preset !== '') {
        $fields = JoomlaFormBuilderHelper::getPresetFields($preset);
    }
}

if ($fields === []) {
    $fields = [
        ['label' => Text::_('LIB_MBLOCKS_FIELD_NAME'), 'field_type' => 'text', 'col_width' => '6', 'required' => '1'],
        ['label' => Text::_('LIB_MBLOCKS_FORM_EMAIL'), 'field_type' => 'email', 'col_width' => '6', 'required' => '1'],
        ['label' => Text::_('LIB_MBLOCKS_FIELD_MESSAGE'), 'field_type' => 'textarea', 'col_width' => '12', 'required' => '1'],
    ];
}

$joomlaForm = null;
$fieldMeta  = [];
$labelMap   = [];

if (class_exists(\Joomla\CMS\Form\Form::class)) {
    try {
        $built      = JoomlaFormBuilderHelper::buildForm($uid, $fields);
        $joomlaForm = $built['form'];
        $fieldMeta  = $built['meta'];
    } catch (\Throwable) {
        $joomlaForm = null;
    }
}

if ($fieldMeta === []) {
    $fallbackMeta = JoomlaFormBuilderHelper::buildXml($fields);
    $fieldMeta    = $fallbackMeta['meta'];
}

foreach ($fieldMeta as $fName => $fInfo) {
    $labelMap[$fName] = $fInfo['label'];
}

$actionUrl  = Route::_('index.php?option=com_minimalistablocks&task=action.submitForm&format=json');
$signedMeta = CaptchaHelper::signMeta([
    'recipients' => $recipients,
    'subject'    => $subject,
    'labels'     => $labelMap,
]);
$captchaHtml = CaptchaHelper::renderWidget('mb_captcha', $uid . '-captcha');
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<form action="<?php echo htmlspecialchars($actionUrl, \ENT_QUOTES, 'UTF-8'); ?>" method="post" enctype="multipart/form-data" class="vstack gap-3" data-mb-ajax-form="1">
    <div class="row g-3">
        <?php if ($joomlaForm !== null) : ?>
            <?php foreach ($fieldMeta as $fName => $fInfo) : ?>
                <?php if ($fInfo['type'] === 'hidden') : ?>
                    <?php echo $joomlaForm->getInput($fName); ?>
                <?php else : ?>
                    <div class="<?php echo htmlspecialchars($fInfo['col'], \ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo $joomlaForm->renderField($fName); ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php else : ?>
            <?php foreach ($fields as $idx => $field) : ?>
                <?php
                $fName    = 'f_' . $idx;
                $fid      = $uid . '-' . $fName;
                $info     = $fieldMeta[$fName] ?? ['label' => trim((string) ($field['label'] ?? '')), 'col' => 'col-12', 'type' => 'text'];
                $ftype    = \in_array($info['type'], ['text', 'email', 'tel', 'url', 'number', 'date', 'time', 'color', 'file', 'password'], true) ? $info['type'] : 'text';
                $required = !empty($field['required']) && $field['required'] !== '0';
                ?>
                <div class="<?php echo htmlspecialchars($info['col'], \ENT_QUOTES, 'UTF-8'); ?>">
                    <label class="form-label fw-semibold" for="<?php echo htmlspecialchars($fid, \ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars($info['label'], \ENT_QUOTES, 'UTF-8'); ?><?php echo $required ? ' *' : ''; ?>
                    </label>
                    <?php if ($info['type'] === 'textarea') : ?>
                        <textarea class="form-control" id="<?php echo htmlspecialchars($fid, \ENT_QUOTES, 'UTF-8'); ?>"
                                  name="fields[<?php echo htmlspecialchars($fName, \ENT_QUOTES, 'UTF-8'); ?>]" rows="4"<?php echo $required ? ' required' : ''; ?>></textarea>
                    <?php else : ?>
                        <input class="form-control" type="<?php echo $ftype; ?>" id="<?php echo htmlspecialchars($fid, \ENT_QUOTES, 'UTF-8'); ?>"
                               name="fields[<?php echo htmlspecialchars($fName, \ENT_QUOTES, 'UTF-8'); ?>]"<?php echo $required ? ' required' : ''; ?>>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="mblock-hp-wrap" aria-hidden="true">
        <label for="<?php echo htmlspecialchars($uid . '-hp', \ENT_QUOTES, 'UTF-8'); ?>">Website</label>
        <input type="text" id="<?php echo htmlspecialchars($uid . '-hp', \ENT_QUOTES, 'UTF-8'); ?>" name="_mb_hp" value="" tabindex="-1" autocomplete="off">
    </div>

    <?php if ($privacyCheck) : ?>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="1" id="<?php echo htmlspecialchars($uid . '-priv', \ENT_QUOTES, 'UTF-8'); ?>" name="_mb_privacy" required>
            <label class="form-check-label" for="<?php echo htmlspecialchars($uid . '-priv', \ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_FORM_PRIVACY_ACCEPT'), \ENT_QUOTES, 'UTF-8'); ?>
            </label>
        </div>
    <?php endif; ?>

    <?php if ($captchaHtml !== '') : ?>
        <div class="mblock-captcha-wrap"><?php echo $captchaHtml; ?></div>
    <?php endif; ?>

    <input type="hidden" name="_mb_ts" value="<?php echo time(); ?>">
    <input type="hidden" name="_mb_meta" value="<?php echo htmlspecialchars($signedMeta['payload'], \ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="_mb_sig" value="<?php echo htmlspecialchars($signedMeta['sig'], \ENT_QUOTES, 'UTF-8'); ?>">
    <?php echo HTMLHelper::_('form.token'); ?>

    <div>
        <button type="submit" class="btn btn-primary mblock-hit-target">
            <i class="fa-solid fa-paper-plane me-2" aria-hidden="true"></i>
            <?php echo htmlspecialchars($submitText !== '' ? $submitText : Text::_('LIB_MBLOCKS_SAMPLE_ACTION'), \ENT_QUOTES, 'UTF-8'); ?>
        </button>
    </div>
    <div data-mb-form-status="1" role="status" aria-live="polite" hidden></div>
</form>
