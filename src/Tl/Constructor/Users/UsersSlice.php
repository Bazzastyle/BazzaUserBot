<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Users;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Describes a partial list of users.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/users.usersSlice.html
 *
 * @param int $count Total number of users (bigger than the users specified in `users`)
 * @param list<Type\User> $users Subset of users.
 */
final readonly class UsersSlice implements \Bazzastyle\BazzaUserBot\Tl\Type\Users\Users
{
    use ConstructorTrait;

    public const TL = 'users.usersSlice';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
