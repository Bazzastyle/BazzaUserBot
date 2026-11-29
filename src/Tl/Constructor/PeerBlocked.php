<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Information about a blocked peer
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/peerBlocked.html
 *
 * @param Type\Peer $peer_id Peer ID
 * @param int $date When was the peer blocked
 */
final readonly class PeerBlocked implements \Bazzastyle\BazzaUserBot\Tl\Type\PeerBlocked
{
    use ConstructorTrait;

    public const TL = 'peerBlocked';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer_id,
        public int $date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer_id: Hydrator::object($data['peer_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            date: (int) ($data['date'] ?? 0),
        );
    }
}
