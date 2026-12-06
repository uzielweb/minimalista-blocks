<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Library
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Library\MinimalistaBlocks\Security;

use Joomla\CMS\Captcha\CaptchaProviderInterface;
use Joomla\CMS\Captcha\CaptchaRegistry;
use Joomla\CMS\Event\Captcha\CaptchaSetupEvent;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;

\defined('_JEXEC') or die;

/**
 * Native Joomla 6 Captcha (POWCaptcha / Altcha & configured providers) and HMAC metadata helper.
 */
final class CaptchaHelper
{
    private static bool $setupDispatched = false;

    /**
     * Resolve active Joomla Captcha provider (explicit global config, or native powcaptcha fallback).
     */
    public static function resolveProvider(): ?CaptchaProviderInterface
    {
        try {
            $app       = Factory::getApplication();
            $container = Factory::getContainer();
            if (!$container->has(CaptchaRegistry::class)) {
                return null;
            }

            /** @var CaptchaRegistry $registry */
            $registry = $container->get(CaptchaRegistry::class);

            if (!self::$setupDispatched) {
                self::$setupDispatched = true;
                PluginHelper::importPlugin('captcha');
                $app->getDispatcher()->dispatch(
                    'onCaptchaSetup',
                    new CaptchaSetupEvent('onCaptchaSetup', ['subject' => $registry])
                );
            }

            $configured = trim((string) $app->get('captcha', ''));
            if ($configured !== '' && $configured !== '0' && $registry->has($configured)) {
                return $registry->get($configured);
            }

            if ($registry->has('powcaptcha')) {
                return $registry->get('powcaptcha');
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }

    /**
     * Render native Captcha widget HTML (Altcha / POWCaptcha or configured provider).
     */
    public static function renderWidget(string $fieldName = 'mb_captcha', string $id = 'mb-captcha'): string
    {
        $provider = self::resolveProvider();
        if ($provider === null) {
            return '';
        }

        try {
            return (string) $provider->display($fieldName, [
                'id'    => $id,
                'class' => 'mb-captcha-field',
            ]);
        } catch (\Throwable) {
            return '';
        }
    }

    /**
     * Validate the submitted Captcha challenge answer against Joomla's active Captcha provider.
     */
    public static function verifyAnswer(string $fieldName = 'mb_captcha'): bool
    {
        $provider = self::resolveProvider();
        if ($provider === null) {
            return true;
        }

        try {
            $code = (string) Factory::getApplication()->getInput()->post->getString($fieldName, '');

            return $provider->checkAnswer($code);
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Sign hidden form configuration metadata using Joomla's application secret (prevents recipient tampering).
     *
     * @param   array<string, mixed>  $meta
     * @return  array{payload:string,sig:string}
     */
    public static function signMeta(array $meta): array
    {
        $json    = json_encode($meta, \JSON_UNESCAPED_UNICODE | \JSON_UNESCAPED_SLASHES) ?: '{}';
        $payload = base64_encode($json);
        $sig     = hash_hmac('sha256', $payload, self::getSigningKey());

        return [
            'payload' => $payload,
            'sig'     => $sig,
        ];
    }

    /**
     * Verify HMAC signature and decode signed form metadata.
     *
     * @return  array<string, mixed>|null
     */
    public static function verifyMeta(string $payload, string $sig): ?array
    {
        if ($payload === '' || $sig === '') {
            return null;
        }

        $expected = hash_hmac('sha256', $payload, self::getSigningKey());
        if (!hash_equals($expected, $sig)) {
            return null;
        }

        $raw = base64_decode($payload, true);
        if ($raw === false) {
            return null;
        }

        $decoded = json_decode($raw, true);

        return \is_array($decoded) ? $decoded : null;
    }

    private static function getSigningKey(): string
    {
        try {
            $secret = (string) Factory::getApplication()->get('secret', '');
            if ($secret !== '') {
                return $secret;
            }
        } catch (\Throwable) {
            // Fallback in isolated CLI unit contexts without booted CMS application.
        }

        return hash('sha256', __FILE__);
    }
}
