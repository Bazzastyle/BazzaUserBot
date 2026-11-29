<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Venue
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageMediaVenue.html
 *
 * @param Type\GeoPoint $geo Geolocation of venue
 * @param string $title Venue name
 * @param string $address Address
 * @param string $provider Venue provider: currently only "foursquare" and "gplaces" (Google Places)
 *     need to be supported
 * @param string $venue_id Venue ID in the provider's database
 * @param string $venue_type Venue type in the provider's database
 */
final readonly class MessageMediaVenue implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia
{
    use ConstructorTrait;

    public const TL = 'messageMediaVenue';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\GeoPoint $geo,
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
            geo: Hydrator::object($data['geo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\GeoPoint::class),
            title: (string) ($data['title'] ?? ''),
            address: (string) ($data['address'] ?? ''),
            provider: (string) ($data['provider'] ?? ''),
            venue_id: (string) ($data['venue_id'] ?? ''),
            venue_type: (string) ($data['venue_type'] ?? ''),
        );
    }
}
