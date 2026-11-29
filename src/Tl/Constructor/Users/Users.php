<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Users;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Describes a list of users (or bots).
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/users.users.html
 *
 * @param list<Type\User> $users Users
 */
final readonly class Users implements \Bazzastyle\BazzaUserBot\Tl\Type\Users\Users
{
    use ConstructorTrait;

    public const TL = 'users.users';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
