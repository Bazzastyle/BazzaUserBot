<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Future auth token » to be used on subsequent authorizations
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.loggedOut.html
 *
 * @param string|null $future_auth_token [Future auth token
 *     »](https://core.telegram.org/api/auth#future-auth-tokens)
 *     to be used on subsequent authorizations
 */
final readonly class LoggedOut implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\LoggedOut
{
    use ConstructorTrait;

    public const TL = 'auth.loggedOut';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?string $future_auth_token = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            future_auth_token: isset($data['future_auth_token']) ? (string) $data['future_auth_token'] : null,
        );
    }
}
