<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents the location of a Telegram Business ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/businessLocation.html
 *
 * @param string $address Textual description of the address (mandatory).
 * @param Type\GeoPoint|null $geo_point Geographical coordinates (optional).
 */
final readonly class BusinessLocation implements \Bazzastyle\BazzaUserBot\Tl\Type\BusinessLocation
{
    use ConstructorTrait;

    public const TL = 'businessLocation';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $address,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\GeoPoint $geo_point = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            address: (string) ($data['address'] ?? ''),
            geo_point: isset($data['geo_point']) ? Hydrator::object($data['geo_point'], \Bazzastyle\BazzaUserBot\Tl\Type\GeoPoint::class) : null,
        );
    }
}
