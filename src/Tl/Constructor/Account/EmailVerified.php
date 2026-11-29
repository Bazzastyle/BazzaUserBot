<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The email was verified correctly.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.emailVerified.html
 *
 * @param string $email The verified email address.
 */
final readonly class EmailVerified implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\EmailVerified
{
    use ConstructorTrait;

    public const TL = 'account.emailVerified';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $email,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            email: (string) ($data['email'] ?? ''),
        );
    }
}
