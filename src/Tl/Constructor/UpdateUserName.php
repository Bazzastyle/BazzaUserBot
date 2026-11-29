<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Changes the user's first name, last name and username.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateUserName.html
 *
 * @param int $user_id User identifier
 * @param string $first_name New first name. Corresponds to the new value of **real_first_name**
 *     field of the
 *     [userFull](https://docs.madelineproto.xyz/API_docs/constructors/userFull.html)
 *     constructor.
 * @param string $last_name New last name. Corresponds to the new value of **real_last_name** field
 *     of the
 *     [userFull](https://docs.madelineproto.xyz/API_docs/constructors/userFull.html)
 *     constructor.
 * @param list<Type\Username> $usernames Usernames.
 */
final readonly class UpdateUserName implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateUserName';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public string $first_name,
        public string $last_name,
        public array $usernames,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            first_name: (string) ($data['first_name'] ?? ''),
            last_name: (string) ($data['last_name'] ?? ''),
            usernames: Hydrator::list($data['usernames'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Username::class),
        );
    }
}
