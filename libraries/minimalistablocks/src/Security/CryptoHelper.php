<?php
/**
 * @package     MinimalistaBlocks
 * @subpackage  Library
 * @copyright   Copyright (C) 2026 UzielWeb
 * @license     GNU General Public License version 3 or later
 */

declare(strict_types=1);

namespace Uzielweb\Library\MinimalistaBlocks\Security;

use Joomla\CMS\Factory;

\defined('_JEXEC') or die;

/**
 * Sodium-based encryption helper for API keys stored in block parameters.
 */
final class CryptoHelper
{
    private const PREFIX = 'mbenc:';

    public static function encrypt(string $plaintext): string
    {
        if ($plaintext === '' || str_starts_with($plaintext, self::PREFIX)) {
            return $plaintext;
        }

        if (!\function_exists('sodium_crypto_secretbox')) {
            return $plaintext;
        }

        $key   = self::deriveKey();
        $nonce = random_bytes(\SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $box   = sodium_crypto_secretbox($plaintext, $nonce, $key);

        return self::PREFIX . base64_encode($nonce . $box);
    }

    public static function decrypt(string $ciphertext): string
    {
        if ($ciphertext === '' || !str_starts_with($ciphertext, self::PREFIX)) {
            return $ciphertext;
        }

        if (!\function_exists('sodium_crypto_secretbox_open')) {
            return '';
        }

        $raw = base64_decode(substr($ciphertext, \strlen(self::PREFIX)), true);
        if ($raw === false || \strlen($raw) <= \SODIUM_CRYPTO_SECRETBOX_NONCEBYTES) {
            return '';
        }

        $nonce = substr($raw, 0, \SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $box   = substr($raw, \SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $plain = sodium_crypto_secretbox_open($box, $nonce, self::deriveKey());

        return $plain === false ? '' : $plain;
    }

    private static function deriveKey(): string
    {
        $secret = (string) Factory::getApplication()->get('secret', 'minimalista-blocks-fallback-secret');

        return hash('sha256', $secret, true);
    }
}
