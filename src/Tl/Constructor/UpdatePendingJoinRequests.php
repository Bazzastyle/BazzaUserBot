<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Someone has requested to join a chat or channel
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updatePendingJoinRequests.html
 *
 * @param Type\Peer $peer Chat or channel
 * @param int $requests_pending Number of pending [join requests
 *     »](https://core.telegram.org/api/invites#join-requests) for the
 *     chat or channel
 * @param list<int> $recent_requesters IDs of users that have recently requested to join
 */
final readonly class UpdatePendingJoinRequests implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updatePendingJoinRequests';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $requests_pending,
        public array $recent_requesters,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            requests_pending: (int) ($data['requests_pending'] ?? 0),
            recent_requesters: (array) Hydrator::deep($data['recent_requesters'] ?? []),
        );
    }
}
