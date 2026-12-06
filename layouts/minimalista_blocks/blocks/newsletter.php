<?php
declare(strict_types=1);
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
\defined('_JEXEC') or die;
/** @var array $displayData */
$uid     = (string) ($displayData['uid'] ?? 'mb_news');
$data    = $displayData['data'] ?? [];
$title   = trim((string) ($data['title'] ?? ''));
$text    = trim((string) ($data['text'] ?? ''));
$listId  = trim((string) ($data['list_id'] ?? ''));
$btnText = trim((string) ($data['btn_text'] ?? ''));
$action  = Route::_('index.php?option=com_minimalistablocks&task=action.subscribe&format=json');
?>
<div class="p-4 rounded-4 bg-body-tertiary border">
    <?php if ($title !== '') : ?><h2 class="h3 mb-2"><?php echo htmlspecialchars($title, \ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
    <?php if ($text !== '') : ?><p class="text-muted mb-3"><?php echo htmlspecialchars($text, \ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
    <form action="<?php echo htmlspecialchars($action, \ENT_QUOTES, 'UTF-8'); ?>" method="post" class="row g-2 align-items-center" data-mb-ajax-form="1">
        <div class="col-sm">
            <label class="visually-hidden" for="<?php echo htmlspecialchars($uid . '-email', \ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_FORM_EMAIL'), \ENT_QUOTES, 'UTF-8'); ?></label>
            <input type="email" class="form-control" id="<?php echo htmlspecialchars($uid . '-email', \ENT_QUOTES, 'UTF-8'); ?>" name="email"
                   placeholder="<?php echo htmlspecialchars(Text::_('LIB_MBLOCKS_FORM_EMAIL'), \ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>
        <div class="col-sm-auto">
            <button type="submit" class="btn btn-primary mblock-hit-target">
                <i class="fa-solid fa-envelope me-2" aria-hidden="true"></i>
                <?php echo htmlspecialchars($btnText !== '' ? $btnText : Text::_('LIB_MBLOCKS_SAMPLE_ACTION'), \ENT_QUOTES, 'UTF-8'); ?>
            </button>
        </div>
        <input type="hidden" name="list_id" value="<?php echo htmlspecialchars($listId, \ENT_QUOTES, 'UTF-8'); ?>">
        <?php echo HTMLHelper::_('form.token'); ?>
        <div class="col-12" data-mb-form-status="1" role="status" aria-live="polite" hidden></div>
    </form>
</div>
