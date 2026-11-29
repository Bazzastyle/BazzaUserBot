<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Bots only: a user has changed their reactions on a message with public reactions.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotMessageReaction.html
 *
 * @param Type\Peer $peer Peer of the reacted-to message.
 * @param int $msg_id ID of the reacted-to message.
 * @param int $date Date of the change.
 * @param Type\Peer $actor The user that (un)reacted to the message.
 * @param list<Type\Reaction> $old_reactions Old reactions
 * @param list<Type\Reaction> $new_reactions New reactions
 * @param int $qts [QTS](https://core.telegram.org/api/updates) event sequence identifier
 */
final readonly class UpdateBotMessageReaction implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotMessageReaction';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $msg_id,
        public int $date,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $actor,
        public array $old_reactions,
        public array $new_reactions,
        public int $qts,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            msg_id: (int) ($data['msg_id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            actor: Hydrator::object($data['actor'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            old_reactions: Hydrator::list($data['old_reactions'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Reaction::class),
            new_reactions: Hydrator::list($data['new_reactions'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Reaction::class),
            qts: (int) ($data['qts'] ?? 0),
        );
    }
}
