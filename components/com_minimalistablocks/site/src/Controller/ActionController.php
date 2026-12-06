<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Component
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Component\MinimalistaBlocks\Site\Controller;

use Joomla\CMS\Captcha\Captcha;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Mail\MailerFactoryInterface;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;
use Joomla\CMS\Session\Session;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Uzielweb\Library\MinimalistaBlocks\Helper\ConfigHelper;
use Uzielweb\Library\MinimalistaBlocks\Security\CryptoHelper;

\defined('_JEXEC') or die;

/**
 * Frontend AJAX endpoints for contact forms and Mailchimp newsletter subscriptions.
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

        // Verify native Joomla 6 POW Captcha if enabled
        try {
            $pow = Captcha::getInstance('pow');
            if ($pow !== null && !$pow->checkAnswer('')) {
                $this->sendJson(false, Text::_('COM_MINIMALISTABLOCKS_ERR_CAPTCHA'));

                return;
            }
        } catch (\Throwable) {
            // Optional if POW captcha plugin is disabled.
        }

        $fields         = $input->post->get('fields', [], 'array');
        $rawRecipients  = base64_decode((string) $input->post->getString('_mb_recipients', ''), true) ?: '';
        $recipients     = \array_slice(array_filter(array_map('trim', explode(',', $rawRecipients))), 0, 3);
        if ($recipients === []) {
            $fallback = trim((string) ConfigHelper::getParams()->get('business_email', $this->app->get('mailfrom', '')));
            if ($fallback !== '') {
                $recipients = [$fallback];
            }
        }

        $validRecipients = array_values(array_filter($recipients, static fn (string $email): bool => filter_var($email, \FILTER_VALIDATE_EMAIL) !== false));
        if ($validRecipients === [] || $fields === []) {
            $this->sendJson(false, Text::_('LIB_MBLOCKS_FORM_ERROR'));

            return;
        }

        $subject = trim((string) $input->post->getString('_mb_subject', ''));
        if ($subject === '') {
            $subject = (string) $this->app->get('sitename', 'Joomla') . ' - ' . Text::_('COM_MINIMALISTABLOCKS_FORM_SUBJECT_DEFAULT');
        }

        $bodyLines = [];
        foreach ($fields as $label => $value) {
            $bodyLines[] = strip_tags((string) $label) . ': ' . strip_tags((string) $value);
        }
        $body = implode("\n", $bodyLines);

        try {
            $mailer = Factory::getContainer()->get(MailerFactoryInterface::class)->createMailer();
            $mailer->setSender([$this->app->get('mailfrom'), $this->app->get('fromname')]);
            foreach ($validRecipients as $to) {
                $mailer->addRecipient($to);
            }
            $mailer->setSubject($subject);
            $mailer->isHtml(false);
            $mailer->setBody($body);
            $mailer->Send();

            $this->sendJson(true, Text::_('LIB_MBLOCKS_FORM_SUCCESS'));
        } catch (\Throwable) {
            $this->sendJson(false, Text::_('LIB_MBLOCKS_FORM_ERROR'));
        }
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

        $input  = $this->app->getInput();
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
        echo new JsonResponse(['success' => $success, 'message' => $message]);
        $this->app->close();
    }
}
