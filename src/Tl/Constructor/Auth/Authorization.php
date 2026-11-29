<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains user authorization info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.authorization.html
 *
 * @param Type\User $user Info on authorized user
 * @param bool $setup_password_required Suggests the user to set up a 2-step verification password
 *     to be able to log in again
 * @param int|null $otherwise_relogin_days If and only if setup_password_required is set and the
 *     user declines to set a 2-step verification password, they
 *     will be able to log into their account via SMS again only
 *     after this many days pass.
 * @param int|null $tmp_sessions Temporary [passport](https://core.telegram.org/passport) sessions
 * @param string|null $future_auth_token A [future auth
 *     token](https://core.telegram.org/api/auth#future-auth-tokens)
 */
final readonly class Authorization implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization
{
    use ConstructorTrait;

    public const TL = 'auth.authorization';
    public const FLAG_TRUE = ['setup_password_required'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\User $user,
        public bool $setup_password_required = false,
        public ?int $otherwise_relogin_days = null,
        public ?int $tmp_sessions = null,
        public ?string $future_auth_token = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user: Hydrator::object($data['user'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            setup_password_required: (bool) ($data['setup_password_required'] ?? false),
            otherwise_relogin_days: isset($data['otherwise_relogin_days']) ? (int) $data['otherwise_relogin_days'] : null,
            tmp_sessions: isset($data['tmp_sessions']) ? (int) $data['tmp_sessions'] : null,
            future_auth_token: isset($data['future_auth_token']) ? (string) $data['future_auth_token'] : null,
        );
    }
}
