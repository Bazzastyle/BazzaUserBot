<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * New message reactions » are available
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateMessageReactions.html
 *
 * @param Type\Peer $peer Peer
 * @param int $msg_id Message ID
 * @param Type\MessageReactions $reactions Reactions
 * @param int|null $top_msg_id [Forum topic ID](https://core.telegram.org/api/forum#forum-topics)
 * @param Type\Peer|null $saved_peer_id If set, the reactions are in the specified [monoforum topic
 *     »](https://core.telegram.org/api/monoforum).
 */
final readonly class UpdateMessageReactions implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateMessageReactions';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $msg_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\MessageReactions $reactions,
        public ?int $top_msg_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $saved_peer_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            msg_id: (int) ($data['msg_id'] ?? 0),
            reactions: Hydrator::object($data['reactions'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\MessageReactions::class),
            top_msg_id: isset($data['top_msg_id']) ? (int) $data['top_msg_id'] : null,
            saved_peer_id: isset($data['saved_peer_id']) ? Hydrator::object($data['saved_peer_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
        );
    }
}
