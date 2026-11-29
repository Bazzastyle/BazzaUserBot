<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Live geolocation
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaGeoLive.html
 *
 * @param Type\InputGeoPoint $geo_point Current geolocation
 * @param bool $stopped Whether sending of the geolocation was stopped
 * @param int|null $heading For [live locations](https://core.telegram.org/api/live-location), a
 *     direction in which the location moves, in degrees; 1-360.
 * @param int|null $period Validity period of the current location
 * @param int|null $proximity_notification_radius For [live
 *     locations](https://core.telegram.org/api/live-location),
 *     a maximum distance to another chat member for
 *     proximity alerts, in meters (0-100000)
 */
final readonly class InputMediaGeoLive implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia
{
    use ConstructorTrait;

    public const TL = 'inputMediaGeoLive';
    public const FLAG_TRUE = ['stopped'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint $geo_point,
        public bool $stopped = false,
        public ?int $heading = null,
        public ?int $period = null,
        public ?int $proximity_notification_radius = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            geo_point: Hydrator::object($data['geo_point'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint::class),
            stopped: (bool) ($data['stopped'] ?? false),
            heading: isset($data['heading']) ? (int) $data['heading'] : null,
            period: isset($data['period']) ? (int) $data['period'] : null,
            proximity_notification_radius: isset($data['proximity_notification_radius']) ? (int) $data['proximity_notification_radius'] : null,
        );
    }
}
