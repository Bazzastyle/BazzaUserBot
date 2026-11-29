<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Incoming messages in a monoforum topic were read
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateReadMonoForumInbox.html
 *
 * @param int $channel_id ID of the monoforum.
 * @param Type\Peer $saved_peer_id Topic ID.
 * @param int $read_max_id Position up to which all incoming messages are read.
 */
final readonly class UpdateReadMonoForumInbox implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateReadMonoForumInbox';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $saved_peer_id,
        public int $read_max_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            saved_peer_id: Hydrator::object($data['saved_peer_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            read_max_id: (int) ($data['read_max_id'] ?? 0),
        );
    }
}
