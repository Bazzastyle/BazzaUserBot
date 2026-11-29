<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Bots only: the number of reactions on a message with anonymous reactions has changed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotMessageReactions.html
 *
 * @param Type\Peer $peer Peer of the reacted-to message.
 * @param int $msg_id ID of the reacted-to message.
 * @param int $date Date of the change.
 * @param list<Type\ReactionCount> $reactions New reaction counters.
 * @param int $qts [QTS](https://core.telegram.org/api/updates) event sequence identifier
 */
final readonly class UpdateBotMessageReactions implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotMessageReactions';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $msg_id,
        public int $date,
        public array $reactions,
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
            reactions: Hydrator::list($data['reactions'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ReactionCount::class),
            qts: (int) ($data['qts'] ?? 0),
        );
    }
}
