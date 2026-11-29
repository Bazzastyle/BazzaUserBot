<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Geographical location of supergroup (geogroups)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelLocation.html
 *
 * @param Type\GeoPoint $geo_point Geographical location of supergroup
 * @param string $address Textual description of the address
 */
final readonly class ChannelLocation implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelLocation
{
    use ConstructorTrait;

    public const TL = 'channelLocation';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\GeoPoint $geo_point,
        public string $address,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            geo_point: Hydrator::object($data['geo_point'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\GeoPoint::class),
            address: (string) ($data['address'] ?? ''),
        );
    }
}
