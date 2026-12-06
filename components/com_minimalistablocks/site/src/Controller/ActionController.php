<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Component
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Component\MinimalistaBlocks\Site\Controller;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Mail\MailerFactoryInterface;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;
use Joomla\CMS\Session\Session;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Uzielweb\Library\MinimalistaBlocks\Helper\ConfigHelper;
use Uzielweb\Library\MinimalistaBlocks\Security\CaptchaHelper;
use Uzielweb\Library\MinimalistaBlocks\Security\CryptoHelper;

\defined('_JEXEC') or die;

/**
 * Frontend AJAX endpoints for contact forms and Mailchimp newsletter subscriptions
 * backed by Joomla MailerFactoryInterface, HMAC metadata signing, and POW/Captcha verification.
 */
class ActionController extends BaseController
{
    public function submitForm(): void
    {
        $lang = $this->app->getLanguage();
        $lang->load('lib_minimalistablocks', JPATH_SITE);
        $lang->load('com_minimalistablocks', JPATH_SITE . '/components/com_minimalistablocks');
        $lang->load('com_minimalistablocks', JPATH_SITE);

        if (!Session::checkToken()) {
            $this->sendJson(false, Text::_('JINVALID_TOKEN'));

            return;
        }

        $input = $this->app->getInput();

        // Honeypot check
        if (trim((string) $input->post->getString('_mb_hp', '')) !== '') {
            $this->sendJson(false, Text::_('LIB_MBLOCKS_FORM_ERROR'));

            return;
        }

        // Minimum submit time check (3 seconds)
        $ts = $input->post->getInt('_mb_ts', 0);
        if ($ts <= 0 || (time() - $ts) < 3) {
            $this->sendJson(false, Text::_('COM_MINIMALISTABLOCKS_ERR_TOO_FAST'));

            return;
        }

        // Rate limit per IP in #__mblocks_cache (max 5 submissions / 10 min)
        if (!$this->checkRateLimit()) {
            $this->sendJson(false, Text::_('COM_MINIMALISTABLOCKS_ERR_RATE_LIMIT'));

            return;
        }

        // Verify native Joomla 6 POW Captcha (powcaptcha) or configured site Captcha provider
        if (!CaptchaHelper::verifyAnswer('mb_captcha')) {
            $this->sendJson(false, Text::_('COM_MINIMALISTABLOCKS_ERR_CAPTCHA'));

            return;
        }

        if ((int) $this->app->get('mailonline', 1) !== 1) {
            $this->sendJson(false, Text::_('COM_MINIMALISTABLOCKS_ERR_MAIL_DISABLED'));

            return;
        }

        // Verify HMAC-signed metadata; never trust unsigned client-supplied recipients
        $metaPayload   = (string) $input->post->getString('_mb_meta', '');
        $metaSig       = (string) $input->post->getString('_mb_sig', '');
        $verifiedMeta  = CaptchaHelper::verifyMeta($metaPayload, $metaSig);
        $rawRecipients = $verifiedMeta !== null ? trim((string) ($verifiedMeta['recipients'] ?? '')) : '';
        $subject       = $verifiedMeta !== null ? trim((string) ($verifiedMeta['subject'] ?? '')) : '';
        $labelMap      = ($verifiedMeta !== null && \is_array($verifiedMeta['labels'] ?? null)) ? $verifiedMeta['labels'] : [];

        $recipients = \array_slice(array_filter(array_map('trim', explode(',', $rawRecipients))), 0, 3);
        if ($recipients === []) {
            $fallback = trim((string) ConfigHelper::getParams()->get('business_email', ''));
            if ($fallback === '') {
                $fallback = trim((string) $this->app->get('mailfrom', ''));
            }
            if ($fallback !== '') {
                $recipients = [$fallback];
            }
        }

        $fields          = $input->post->get('fields', [], 'array');
        $attachments     = $this->collectSafeAttachments();
        $validRecipients = array_values(array_filter($recipients, static fn (string $email): bool => filter_var($email, \FILTER_VALIDATE_EMAIL) !== false));
        if ($validRecipients === [] || ($fields === [] && $attachments === [])) {
            $this->sendJson(false, Text::_('LIB_MBLOCKS_FORM_ERROR'));

            return;
        }

        if ($subject === '') {
            $subject = (string) $this->app->get('sitename', 'Joomla') . ' - ' . Text::_('COM_MINIMALISTABLOCKS_FORM_SUBJECT_DEFAULT');
        }

        $bodyLines = [];
        $replyTo   = '';
        foreach ($fields as $key => $value) {
            $humanLabel = strip_tags((string) ($labelMap[$key] ?? $key));
            if (\is_array($value)) {
                $flat = array_values(array_filter(array_map(
                    static fn (mixed $item): string => trim(strip_tags((string) $item)),
                    $value
                ), static fn (string $s): bool => $s !== ''));
                $cleanVal = implode(', ', $flat);
            } else {
                $cleanVal = trim(strip_tags((string) $value));
            }

            if ($replyTo === '' && filter_var($cleanVal, \FILTER_VALIDATE_EMAIL) !== false) {
                $replyTo = $cleanVal;
            }
            $bodyLines[] = $humanLabel . ': ' . $cleanVal;
        }
        $body = implode("\n", $bodyLines);

        try {
            $mailer = Factory::getContainer()->get(MailerFactoryInterface::class)->createMailer();
            $mailer->setSender([(string) $this->app->get('mailfrom'), (string) $this->app->get('fromname')]);
            if ($replyTo !== '') {
                $mailer->addReplyTo($replyTo);
            }
            foreach ($validRecipients as $to) {
                $mailer->addRecipient($to);
            }
            foreach ($attachments as $att) {
                $mailer->addAttachment($att['tmp'], $att['name']);
            }
            $mailer->setSubject($subject);
            $mailer->isHtml(false);
            $mailer->setBody($body);
            $sent = $mailer->Send();

            if ($sent !== true) {
                $this->sendJson(false, Text::_('LIB_MBLOCKS_FORM_ERROR'));

                return;
            }

            $this->sendJson(true, Text::_('LIB_MBLOCKS_FORM_SUCCESS'));
        } catch (\Throwable) {
            $this->sendJson(false, Text::_('LIB_MBLOCKS_FORM_ERROR'));
        }
    }

    /**
     * Collect and strictly validate uploaded attachments from fields[] (max 3 files, max 5 MB each).
     *
     * @return array<int, array{tmp:string,name:string}>
     */
    private function collectSafeAttachments(): array
    {
        $raw = $_FILES['fields'] ?? null;
        if (!\is_array($raw) || !\is_array($raw['tmp_name'] ?? null)) {
            return [];
        }

        $allowedExts = ['pdf', 'jpg', 'jpeg', 'png', 'webp', 'doc', 'docx', 'xls', 'xlsx', 'txt', 'csv'];
        $blockedMime = ['text/x-php', 'application/x-httpd-php', 'text/html', 'application/javascript', 'image/svg+xml', 'application/x-executable', 'application/x-msdownload'];
        $finfo       = \function_exists('finfo_open') ? finfo_open(\FILEINFO_MIME_TYPE) : false;
        $safe        = [];

        foreach ($raw['tmp_name'] as $key => $tmpName) {
            if (\count($safe) >= 3) {
                break;
            }
            $err  = (int) ($raw['error'][$key] ?? \UPLOAD_ERR_NO_FILE);
            $size = (int) ($raw['size'][$key] ?? 0);
            $name = basename((string) ($raw['name'][$key] ?? ''));
            if ($err !== \UPLOAD_ERR_OK || !\is_string($tmpName) || !is_uploaded_file($tmpName) || $size <= 0 || $size > 5242880) {
                continue;
            }

            $ext = strtolower(pathinfo($name, \PATHINFO_EXTENSION));
            if (!\in_array($ext, $allowedExts, true)) {
                continue;
            }

            if ($finfo !== false) {
                $mime = strtolower((string) finfo_file($finfo, $tmpName));
                if (\in_array($mime, $blockedMime, true)) {
                    continue;
                }
            }

            $cleanName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $name) ?: ('attachment.' . $ext);
            $safe[]    = ['tmp' => $tmpName, 'name' => $cleanName];
        }

        if ($finfo !== false) {
            finfo_close($finfo);
        }

        return $safe;
    }

    public function subscribe(): void
    {
        $lang = $this->app->getLanguage();
        $lang->load('lib_minimalistablocks', JPATH_SITE);
        $lang->load('com_minimalistablocks', JPATH_SITE . '/components/com_minimalistablocks');
        $lang->load('com_minimalistablocks', JPATH_SITE);

        if (!Session::checkToken()) {
            $this->sendJson(false, Text::_('JINVALID_TOKEN'));

            return;
        }

        $input = $this->app->getInput();

        if (trim((string) $input->post->getString('_mb_hp', '')) !== '') {
            $this->sendJson(false, Text::_('LIB_MBLOCKS_FORM_ERROR'));

            return;
        }

        if (!$this->checkRateLimit()) {
            $this->sendJson(false, Text::_('COM_MINIMALISTABLOCKS_ERR_RATE_LIMIT'));

            return;
        }

        if (!CaptchaHelper::verifyAnswer('mb_captcha')) {
            $this->sendJson(false, Text::_('COM_MINIMALISTABLOCKS_ERR_CAPTCHA'));

            return;
        }

        $email  = trim($input->post->getString('email', ''));
        $listId = preg_replace('/[^a-zA-Z0-9_-]/', '', $input->post->getString('list_id', ''));

        if (filter_var($email, \FILTER_VALIDATE_EMAIL) === false || $listId === '') {
            $this->sendJson(false, Text::_('COM_MINIMALISTABLOCKS_ERR_INVALID_EMAIL'));

            return;
        }

        $rawKey = (string) ConfigHelper::getParams()->get('mailchimp_api_key', '');
        $apiKey = CryptoHelper::decrypt($rawKey);
        if ($apiKey === '' || !str_contains($apiKey, '-') || !\function_exists('curl_init')) {
            $this->sendJson(false, Text::_('COM_MINIMALISTABLOCKS_ERR_MAILCHIMP_CFG'));

            return;
        }

        [, $dc]   = explode('-', $apiKey, 2);
        $endpoint = 'https://' . preg_replace('/[^a-z0-9]/i', '', $dc) . '.api.mailchimp.com/3.0/lists/' . $listId . '/members';

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            \CURLOPT_RETURNTRANSFER => true,
            \CURLOPT_POST           => true,
            \CURLOPT_TIMEOUT        => 8,
            \CURLOPT_USERPWD        => 'anystring:' . $apiKey,
            \CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            \CURLOPT_POSTFIELDS     => json_encode(['email_address' => $email, 'status' => 'pending']),
        ]);
        $res  = curl_exec($ch);
        $code = (int) curl_getinfo($ch, \CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($code >= 200 && $code < 300) {
            $this->sendJson(true, Text::_('COM_MINIMALISTABLOCKS_NEWSLETTER_OK'));

            return;
        }

        $decoded = \is_string($res) ? json_decode($res, true) : null;
        $detail  = \is_array($decoded) && !empty($decoded['title']) ? (string) $decoded['title'] : Text::_('LIB_MBLOCKS_FORM_ERROR');
        $this->sendJson(false, $detail);
    }

    private function checkRateLimit(): bool
    {
        $ip       = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
        $cacheKey = 'ratelimit_' . md5($ip);

        try {
            $db  = Factory::getContainer()->get(DatabaseInterface::class);
            $now = Factory::getDate()->toSql();
            $q   = $db->getQuery(true)
                ->select($db->quoteName('payload'))
                ->from($db->quoteName('#__mblocks_cache'))
                ->where($db->quoteName('cache_key') . ' = :key')
                ->where($db->quoteName('expires_at') . ' > :now')
                ->bind(':key', $cacheKey, ParameterType::STRING)
                ->bind(':now', $now, ParameterType::STRING);

            $count = (int) $db->setQuery($q)->loadResult();
            if ($count >= 5) {
                return false;
            }

            $next    = (string) ($count + 1);
            $expires = Factory::getDate('+10 minutes')->toSql();
            $del     = $db->getQuery(true)
                ->delete($db->quoteName('#__mblocks_cache'))
                ->where($db->quoteName('cache_key') . ' = :key')
                ->bind(':key', $cacheKey, ParameterType::STRING);
            $db->setQuery($del)->execute();

            $ins = $db->getQuery(true)
                ->insert($db->quoteName('#__mblocks_cache'))
                ->columns([$db->quoteName('cache_key'), $db->quoteName('payload'), $db->quoteName('expires_at')])
                ->values(':key, :payload, :exp')
                ->bind(':key', $cacheKey, ParameterType::STRING)
                ->bind(':payload', $next, ParameterType::STRING)
                ->bind(':exp', $expires, ParameterType::STRING);
            $db->setQuery($ins)->execute();
        } catch (\Throwable) {
            return true;
        }

        return true;
    }

    private function sendJson(bool $success, string $message): void
    {
        echo new JsonResponse(['success' => $success, 'message' => $message], $message, !$success);
        $this->app->close();
    }
}
