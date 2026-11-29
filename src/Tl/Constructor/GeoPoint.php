<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * GeoPoint.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/geoPoint.html
 *
 * @param float $long Longitude
 * @param float $lat Latitude
 * @param int $access_hash Access hash
 * @param int|null $accuracy_radius The estimated horizontal accuracy of the location, in meters; as
 *     defined by the sender.
 */
final readonly class GeoPoint implements \Bazzastyle\BazzaUserBot\Tl\Type\GeoPoint
{
    use ConstructorTrait;

    public const TL = 'geoPoint';
    public const FLAG_TRUE = [];

    public function __construct(
        public float $long,
        public float $lat,
        public int $access_hash,
        public ?int $accuracy_radius = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            long: (float) ($data['long'] ?? 0),
            lat: (float) ($data['lat'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
            accuracy_radius: isset($data['accuracy_radius']) ? (int) $data['accuracy_radius'] : null,
        );
    }
}
