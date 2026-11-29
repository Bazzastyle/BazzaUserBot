<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Address optionally associated to a geoPoint.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/geoPointAddress.html
 *
 * @param string $country_iso2 Two-letter ISO 3166-1 alpha-2 country code
 * @param string|null $state State
 * @param string|null $city City
 * @param string|null $street Street
 */
final readonly class GeoPointAddress implements \Bazzastyle\BazzaUserBot\Tl\Type\GeoPointAddress
{
    use ConstructorTrait;

    public const TL = 'geoPointAddress';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $country_iso2,
        public ?string $state = null,
        public ?string $city = null,
        public ?string $street = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            country_iso2: (string) ($data['country_iso2'] ?? ''),
            state: isset($data['state']) ? (string) $data['state'] : null,
            city: isset($data['city']) ? (string) $data['city'] : null,
            street: isset($data['street']) ? (string) $data['street'] : null,
        );
    }
}
