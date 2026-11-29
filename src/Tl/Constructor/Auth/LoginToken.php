<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Login token (for QR code login)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.loginToken.html
 *
 * @param int $expires Expiration date of QR code
 * @param string $token Token to render in QR code
 */
final readonly class LoginToken implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\LoginToken
{
    use ConstructorTrait;

    public const TL = 'auth.loginToken';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $expires,
        public string $token,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            expires: (int) ($data['expires'] ?? 0),
            token: (string) ($data['token'] ?? ''),
        );
    }
}
