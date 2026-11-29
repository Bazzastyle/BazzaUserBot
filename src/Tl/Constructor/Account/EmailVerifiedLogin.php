<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The email was verified correctly, and a login code was just sent to it.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.emailVerifiedLogin.html
 *
 * @param string $email The verified email address.
 * @param Type\Auth\SentCode $sent_code Info about the sent [login
 *     code](https://core.telegram.org/api/auth)
 */
final readonly class EmailVerifiedLogin implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\EmailVerified
{
    use ConstructorTrait;

    public const TL = 'account.emailVerifiedLogin';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $email,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode $sent_code,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            email: (string) ($data['email'] ?? ''),
            sent_code: Hydrator::object($data['sent_code'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode::class),
        );
    }
}
