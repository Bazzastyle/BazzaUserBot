<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Full constructor of updates
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updates.html
 *
 * @param list<Type\Update> $updates List of updates
 * @param list<Type\User> $users List of users mentioned in updates
 * @param list<Type\Chat> $chats List of chats mentioned in updates
 * @param int $date Current date
 * @param int $seq Total number of sent updates
 */
final readonly class Updates implements \Bazzastyle\BazzaUserBot\Tl\Type\Updates
{
    use ConstructorTrait;

    public const TL = 'updates';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $updates,
        public array $users,
        public array $chats,
        public int $date,
        public int $seq,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            updates: Hydrator::list($data['updates'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Update::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            date: (int) ($data['date'] ?? 0),
            seq: (int) ($data['seq'] ?? 0),
        );
    }
}
