<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a geolocation tag attached to a story.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/mediaAreaGeoPoint.html
 *
 * @param Type\MediaAreaCoordinates $coordinates The size and position of the media area
 *     corresponding to the location sticker on top of the
 *     story media.
 * @param Type\GeoPoint $geo Coordinates of the geolocation tag.
 * @param Type\GeoPointAddress|null $address Optional textual representation of the address.
 */
final readonly class MediaAreaGeoPoint implements \Bazzastyle\BazzaUserBot\Tl\Type\MediaArea
{
    use ConstructorTrait;

    public const TL = 'mediaAreaGeoPoint';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates $coordinates,
        public \Bazzastyle\BazzaUserBot\Tl\Type\GeoPoint $geo,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\GeoPointAddress $address = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            coordinates: Hydrator::object($data['coordinates'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates::class),
            geo: Hydrator::object($data['geo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\GeoPoint::class),
            address: isset($data['address']) ? Hydrator::object($data['address'], \Bazzastyle\BazzaUserBot\Tl\Type\GeoPointAddress::class) : null,
        );
    }
}
