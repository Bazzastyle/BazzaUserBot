<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Encrypted credentials required to decrypt telegram passport data.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/secureCredentialsEncrypted.html
 *
 * @param string $data Encrypted JSON-serialized data with unique user's payload, data hashes and
 *     secrets required for EncryptedPassportElement decryption and authentication,
 *     as described in [decrypting data
 *     »](https://core.telegram.org/passport#decrypting-data)
 * @param string $hash Data hash for data authentication as described in [decrypting data
 *     »](https://core.telegram.org/passport#decrypting-data)
 * @param string $secret Secret, encrypted with the bot's public RSA key, required for data
 *     decryption as described in [decrypting data
 *     »](https://core.telegram.org/passport#decrypting-data)
 */
final readonly class SecureCredentialsEncrypted implements \Bazzastyle\BazzaUserBot\Tl\Type\SecureCredentialsEncrypted
{
    use ConstructorTrait;

    public const TL = 'secureCredentialsEncrypted';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $data,
        public string $hash,
        public string $secret,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            data: (string) ($data['data'] ?? ''),
            hash: (string) ($data['hash'] ?? ''),
            secret: (string) ($data['secret'] ?? ''),
        );
    }
}
