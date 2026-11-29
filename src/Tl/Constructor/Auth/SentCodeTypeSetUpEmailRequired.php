<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The user should add and verify an email address in order to login as described here ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.sentCodeTypeSetUpEmailRequired.html
 *
 * @param bool $apple_signin_allowed Whether authorization through Apple ID is allowed
 * @param bool $google_signin_allowed Whether authorization through Google ID is allowed
 */
final readonly class SentCodeTypeSetUpEmailRequired implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCodeType
{
    use ConstructorTrait;

    public const TL = 'auth.sentCodeTypeSetUpEmailRequired';
    public const FLAG_TRUE = ['apple_signin_allowed', 'google_signin_allowed'];

    public function __construct(
        public bool $apple_signin_allowed = false,
        public bool $google_signin_allowed = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            apple_signin_allowed: (bool) ($data['apple_signin_allowed'] ?? false),
            google_signin_allowed: (bool) ($data['google_signin_allowed'] ?? false),
        );
    }
}
