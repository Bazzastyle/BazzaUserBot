<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A user of the chat is now in proximity of another user
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionGeoProximityReached.html
 *
 * @param Type\Peer $from_id The user or chat that is now in proximity of `to_id`
 * @param Type\Peer $to_id The user or chat that subscribed to [live geolocation proximity
 *     alerts](https://core.telegram.org/api/live-location#proximity-alert)
 * @param int $distance Distance, in meters (0-100000)
 */
final readonly class MessageActionGeoProximityReached implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionGeoProximityReached';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $from_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $to_id,
        public int $distance,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            from_id: Hydrator::object($data['from_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            to_id: Hydrator::object($data['to_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            distance: (int) ($data['distance'] ?? 0),
        );
    }
}
