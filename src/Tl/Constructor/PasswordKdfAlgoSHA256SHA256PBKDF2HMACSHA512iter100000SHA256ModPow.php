<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * This key derivation algorithm defines that SRP 2FA login must be used
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000SHA256ModPow.html
 *
 * @param string $salt1 One of two salts used by the derivation function (see [SRP 2FA
 *     login](https://core.telegram.org/api/srp))
 * @param string $salt2 One of two salts used by the derivation function (see [SRP 2FA
 *     login](https://core.telegram.org/api/srp))
 * @param int $g Base (see [SRP 2FA login](https://core.telegram.org/api/srp))
 * @param string $p 2048-bit modulus (see [SRP 2FA login](https://core.telegram.org/api/srp))
 */
final readonly class PasswordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000SHA256ModPow implements \Bazzastyle\BazzaUserBot\Tl\Type\PasswordKdfAlgo
{
    use ConstructorTrait;

    public const TL = 'passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000SHA256ModPow';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $salt1,
        public string $salt2,
        public int $g,
        public string $p,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            salt1: (string) ($data['salt1'] ?? ''),
            salt2: (string) ($data['salt2'] ?? ''),
            g: (int) ($data['g'] ?? 0),
            p: (string) ($data['p'] ?? ''),
        );
    }
}
