<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Can be used to send a venue geolocation.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaVenue.html
 *
 * @param Type\InputGeoPoint $geo_point Geolocation
 * @param string $title Venue name
 * @param string $address Physical address of the venue
 * @param string $provider Venue provider: currently only "foursquare" and "gplaces" (Google Places)
 *     need to be supported
 * @param string $venue_id Venue ID in the provider's database
 * @param string $venue_type Venue type in the provider's database
 */
final readonly class InputMediaVenue implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia
{
    use ConstructorTrait;

    public const TL = 'inputMediaVenue';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint $geo_point,
        public string $title,
        public string $address,
        public string $provider,
        public string $venue_id,
        public string $venue_type,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            geo_point: Hydrator::object($data['geo_point'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint::class),
            title: (string) ($data['title'] ?? ''),
            address: (string) ($data['address'] ?? ''),
            provider: (string) ($data['provider'] ?? ''),
            venue_id: (string) ($data['venue_id'] ?? ''),
            venue_type: (string) ($data['venue_type'] ?? ''),
        );
    }
}
