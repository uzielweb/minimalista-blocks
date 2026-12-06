<?php
declare(strict_types=1);
use Joomla\CMS\Captcha\Captcha;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
\defined('_JEXEC') or die;
/** @var array $displayData */
$uid          = (string) ($displayData['uid'] ?? 'mb_form');
$data         = $displayData['data'] ?? [];
$title        = trim((string) ($data['title'] ?? ''));
$recipients   = trim((string) ($data['recipients'] ?? ''));
$subject      = trim((string) ($data['subject'] ?? ''));
$submitText   = trim((string) ($data['submit_text'] ?? ''));
$privacyCheck = !empty($data['privacy_check']) && $data['privacy_check'] !== '0';
$fields       = \array_slice(\is_array($data['fields'] ?? null) ? $data['fields'] : [], 0, 20);
if ($fields === []) {
    return;
}
$actionUrl = Route::_('index.php?option=com_minimalistablocks&task=action.submitForm&format=json');
?>
<?php if ($title !== '') : ?><h2 class="h3 mb-3"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
<form action="<?php echo htmlspecialchars($actionUrl, \ENT_QUOTES, 'UTF-8'); ?>" method="post" class="vstack gap-3" data-mb-ajax-form="1">
    <?php foreach ($fields as $idx => $field) : ?>
        <?php
        $fid      = $uid . '-f-' . $idx;
        $label    = trim((string) ($field['label'] ?? ''));
        $ftype    = \in_array($field['field_type'] ?? 'text', ['text', 'email', 'tel', 'textarea'], true) ? (string) $field['field_type'] : 'text';
        $required = !empty($field['required']) && $field['required'] !== '0';
        ?>
        <div>
            <label class="form-label fw-semibold" for="<?php echo htmlspecialchars($fid, \ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo htmlspecialchars($label, \ENT_QUOTES, 'UTF-8'); ?><?php echo $required ? ' *' : ''; ?>
            </label>
            <?php if ($ftype === 'textarea') : ?>
                <textarea class="form-control" id="<?php echo htmlspecialchars($fid, \ENT_QUOTES, 'UTF-8'); ?>"
                          name="fields[<?php echo htmlspecialchars($label, \ENT_QUOTES, 'UTF-8'); ?>]" rows="4"<?php echo $required ? ' required' : ''; ?>></textarea>
            <?php else : ?>
                <input class="form-control" type="<?php echo $ftype; ?>" id="<?php echo htmlspecialchars($fid, \ENT_QUOTES, 'UTF-8'); ?>"
                       name="fields[<?php echo htmlspecialchars($label, \ENT_QUOTES, 'UTF-8'); ?>]"<?php echo $required ? ' required' : ''; ?>>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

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

    <?php
    try {
        $pow = Captcha::getInstance('pow');
        if ($pow !== null) {
            echo $pow->display($uid . '_pow', $uid . '-pow', '');
        }
    } catch (\Throwable) {
        // POW Captcha optional if disabled in site configuration.
    }
    ?>

    <input type="hidden" name="_mb_ts" value="<?php echo time(); ?>">
    <input type="hidden" name="_mb_recipients" value="<?php echo htmlspecialchars(base64_encode($recipients), \ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="_mb_subject" value="<?php echo htmlspecialchars($subject, \ENT_QUOTES, 'UTF-8'); ?>">
    <?php echo HTMLHelper::_('form.token'); ?>

    <div>
        <button type="submit" class="btn btn-primary mblock-hit-target">
            <i class="fa-solid fa-paper-plane me-2" aria-hidden="true"></i>
            <?php echo htmlspecialchars($submitText !== '' ? $submitText : Text::_('LIB_MBLOCKS_SAMPLE_ACTION'), \ENT_QUOTES, 'UTF-8'); ?>
        </button>
    </div>
    <div data-mb-form-status="1" role="status" aria-live="polite" hidden></div>
</form>
