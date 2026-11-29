<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Inactive chat list
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.inactiveChats.html
 *
 * @param list<int> $dates When was the chat last active
 * @param list<Type\Chat> $chats Chat list
 * @param list<Type\User> $users Users mentioned in the chat list
 */
final readonly class InactiveChats implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\InactiveChats
{
    use ConstructorTrait;

    public const TL = 'messages.inactiveChats';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $dates,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            dates: (array) Hydrator::deep($data['dates'] ?? []),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
