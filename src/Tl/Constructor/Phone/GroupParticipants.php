<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Phone;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about the participants of a group call or livestream
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phone.groupParticipants.html
 *
 * @param int $count Number of participants
 * @param list<Type\GroupCallParticipant> $participants List of participants
 * @param string $next_offset If not empty, the specified list of participants is partial, and more
 *     participants can be fetched specifying this parameter as `offset` in
 *     [phone.getGroupParticipants](https://docs.madelineproto.xyz/API_docs/methods/phone.getGroupParticipants.html).
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Mentioned users
 * @param int $version Version info
 */
final readonly class GroupParticipants implements \Bazzastyle\BazzaUserBot\Tl\Type\Phone\GroupParticipants
{
    use ConstructorTrait;

    public const TL = 'phone.groupParticipants';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $participants,
        public string $next_offset,
        public array $chats,
        public array $users,
        public int $version,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            participants: Hydrator::list($data['participants'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\GroupCallParticipant::class),
            next_offset: (string) ($data['next_offset'] ?? ''),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            version: (int) ($data['version'] ?? 0),
        );
    }
}
