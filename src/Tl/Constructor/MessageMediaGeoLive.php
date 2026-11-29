<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates a live geolocation
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageMediaGeoLive.html
 *
 * @param Type\GeoPoint $geo Geolocation
 * @param int $period Validity period of provided geolocation
 * @param int|null $heading For [live locations](https://core.telegram.org/api/live-location), a
 *     direction in which the location moves, in degrees; 1-360
 * @param int|null $proximity_notification_radius For [live
 *     locations](https://core.telegram.org/api/live-location),
 *     a maximum distance to another chat member for
 *     proximity alerts, in meters (0-100000).
 */
final readonly class MessageMediaGeoLive implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia
{
    use ConstructorTrait;

    public const TL = 'messageMediaGeoLive';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\GeoPoint $geo,
        public int $period,
        public ?int $heading = null,
        public ?int $proximity_notification_radius = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            geo: Hydrator::object($data['geo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\GeoPoint::class),
            period: (int) ($data['period'] ?? 0),
            heading: isset($data['heading']) ? (int) $data['heading'] : null,
            proximity_notification_radius: isset($data['proximity_notification_radius']) ? (int) $data['proximity_notification_radius'] : null,
        );
    }
}
