<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Peer geolocated nearby
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/peerLocated.html
 *
 * @param Type\Peer $peer Peer
 * @param int $expires Validity period of current data
 * @param int $distance Distance from the peer in meters
 */
final readonly class PeerLocated implements \Bazzastyle\BazzaUserBot\Tl\Type\PeerLocated
{
    use ConstructorTrait;

    public const TL = 'peerLocated';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $expires,
        public int $distance,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            expires: (int) ($data['expires'] ?? 0),
            distance: (int) ($data['distance'] ?? 0),
        );
    }
}
