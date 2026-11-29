<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Channels;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a channel participant
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channels.channelParticipant.html
 *
 * @param Type\ChannelParticipant $participant The channel participant
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Users
 */
final readonly class ChannelParticipant implements \Bazzastyle\BazzaUserBot\Tl\Type\Channels\ChannelParticipant
{
    use ConstructorTrait;

    public const TL = 'channels.channelParticipant';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipant $participant,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            participant: Hydrator::object($data['participant'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipant::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
