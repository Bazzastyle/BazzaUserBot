<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Phone;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about a group call, and partial info about its participants.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phone.groupCall.html
 *
 * @param Type\GroupCall $call Info about the group call
 * @param list<Type\GroupCallParticipant> $participants A partial list of participants.
 * @param string $participants_next_offset Next offset to use when fetching the remaining
 *     participants using
 *     [phone.getGroupParticipants](https://docs.madelineproto.xyz/API_docs/methods/phone.getGroupParticipants.html)
 * @param list<Type\Chat> $chats Chats mentioned in the participants vector
 * @param list<Type\User> $users Users mentioned in the participants vector
 */
final readonly class GroupCall implements \Bazzastyle\BazzaUserBot\Tl\Type\Phone\GroupCall
{
    use ConstructorTrait;

    public const TL = 'phone.groupCall';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\GroupCall $call,
        public array $participants,
        public string $participants_next_offset,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            call: Hydrator::object($data['call'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\GroupCall::class),
            participants: Hydrator::list($data['participants'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\GroupCallParticipant::class),
            participants_next_offset: (string) ($data['participants_next_offset'] ?? ''),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
