<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Communities;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * communities.participantJoinedChats attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/communities.participantJoinedChats.html
 *
 * @param list<int> $creator_chat_ids
 * @param list<int> $joined_chat_ids
 * @param list<Type\Chat> $chats
 * @param list<Type\User> $users
 */
final readonly class ParticipantJoinedChats implements \Bazzastyle\BazzaUserBot\Tl\Type\Communities\ParticipantJoinedChats
{
    use ConstructorTrait;

    public const TL = 'communities.participantJoinedChats';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $creator_chat_ids,
        public array $joined_chat_ids,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            creator_chat_ids: (array) Hydrator::deep($data['creator_chat_ids'] ?? []),
            joined_chat_ids: (array) Hydrator::deep($data['joined_chat_ids'] ?? []),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
