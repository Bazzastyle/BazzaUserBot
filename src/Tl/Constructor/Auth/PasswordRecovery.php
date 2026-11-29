<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Recovery info of a 2FA password, only for accounts with a recovery email configured.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.passwordRecovery.html
 *
 * @param string $email_pattern The email to which the recovery code was sent must match this
 *     [pattern](https://core.telegram.org/api/pattern).
 */
final readonly class PasswordRecovery implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\PasswordRecovery
{
    use ConstructorTrait;

    public const TL = 'auth.passwordRecovery';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $email_pattern,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            email_pattern: (string) ($data['email_pattern'] ?? ''),
        );
    }
}
