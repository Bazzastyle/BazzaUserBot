<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An admin has (un)exempted this monoforum topic » from payment to send messages using
 *     account.toggleNoPaidMessagesException.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateMonoForumNoPaidException.html
 *
 * @param int $channel_id The monoforum ID.
 * @param Type\Peer $saved_peer_id The peer/topic ID.
 * @param bool $exception If set, an admin has exempted this peer, otherwise the peer was
 *     unexempted.
 */
final readonly class UpdateMonoForumNoPaidException implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateMonoForumNoPaidException';
    public const FLAG_TRUE = ['exception'];

    public function __construct(
        public int $channel_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $saved_peer_id,
        public bool $exception = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            saved_peer_id: Hydrator::object($data['saved_peer_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            exception: (bool) ($data['exception'] ?? false),
        );
    }
}
