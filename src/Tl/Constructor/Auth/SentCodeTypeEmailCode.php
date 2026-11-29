<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The code was sent via the previously configured login email »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.sentCodeTypeEmailCode.html
 *
 * @param string $email_pattern [Pattern](https://core.telegram.org/api/pattern) of the email
 * @param int $length Length of the sent verification code
 * @param bool $apple_signin_allowed Whether authorization through Apple ID is allowed
 * @param bool $google_signin_allowed Whether authorization through Google ID is allowed
 * @param int|null $reset_available_period Clients should wait for the specified amount of seconds
 *     before allowing the user to invoke
 *     [auth.resetLoginEmail](https://docs.madelineproto.xyz/API_docs/methods/auth.resetLoginEmail.html)
 *     (will be 0 for
 *     [Premium](https://core.telegram.org/api/premium) users).
 * @param int|null $reset_pending_date An email reset was already requested, and will occur at the
 *     specified date.
 */
final readonly class SentCodeTypeEmailCode implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCodeType
{
    use ConstructorTrait;

    public const TL = 'auth.sentCodeTypeEmailCode';
    public const FLAG_TRUE = ['apple_signin_allowed', 'google_signin_allowed'];

    public function __construct(
        public string $email_pattern,
        public int $length,
        public bool $apple_signin_allowed = false,
        public bool $google_signin_allowed = false,
        public ?int $reset_available_period = null,
        public ?int $reset_pending_date = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            email_pattern: (string) ($data['email_pattern'] ?? ''),
            length: (int) ($data['length'] ?? 0),
            apple_signin_allowed: (bool) ($data['apple_signin_allowed'] ?? false),
            google_signin_allowed: (bool) ($data['google_signin_allowed'] ?? false),
            reset_available_period: isset($data['reset_available_period']) ? (int) $data['reset_available_period'] : null,
            reset_pending_date: isset($data['reset_pending_date']) ? (int) $data['reset_pending_date'] : null,
        );
    }
}
