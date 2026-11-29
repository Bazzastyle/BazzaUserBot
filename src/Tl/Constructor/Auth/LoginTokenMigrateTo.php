<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Repeat the query to the specified DC
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.loginTokenMigrateTo.html
 *
 * @param int $dc_id DC ID
 * @param string $token Token to use for login
 */
final readonly class LoginTokenMigrateTo implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\LoginToken
{
    use ConstructorTrait;

    public const TL = 'auth.loginTokenMigrateTo';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $dc_id,
        public string $token,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            dc_id: (int) ($data['dc_id'] ?? 0),
            token: (string) ($data['token'] ?? ''),
        );
    }
}
