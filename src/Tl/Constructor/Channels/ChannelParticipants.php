<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Channels;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents multiple channel participants
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channels.channelParticipants.html
 *
 * @param int $count Total number of participants that correspond to the given query
 * @param list<Type\ChannelParticipant> $participants Participants
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Users mentioned in participant info
 */
final readonly class ChannelParticipants implements \Bazzastyle\BazzaUserBot\Tl\Type\Channels\ChannelParticipants
{
    use ConstructorTrait;

    public const TL = 'channels.channelParticipants';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $participants,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            participants: Hydrator::list($data['participants'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipant::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
