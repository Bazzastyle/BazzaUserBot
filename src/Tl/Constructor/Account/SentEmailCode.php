<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The sent email code
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.sentEmailCode.html
 *
 * @param string $email_pattern The email (to which the code was sent) must match this
 *     [pattern](https://core.telegram.org/api/pattern)
 * @param int $length The length of the verification code
 */
final readonly class SentEmailCode implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\SentEmailCode
{
    use ConstructorTrait;

    public const TL = 'account.sentEmailCode';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $email_pattern,
        public int $length,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            email_pattern: (string) ($data['email_pattern'] ?? ''),
            length: (int) ($data['length'] ?? 0),
        );
    }
}
