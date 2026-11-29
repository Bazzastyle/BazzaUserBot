<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Defines a GeoPoint by its coordinates.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputGeoPoint.html
 *
 * @param float $lat Latitude
 * @param float $long Longitude
 * @param int|null $accuracy_radius The estimated horizontal accuracy of the location, in meters; as
 *     defined by the sender.
 */
final readonly class InputGeoPoint implements \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint
{
    use ConstructorTrait;

    public const TL = 'inputGeoPoint';
    public const FLAG_TRUE = [];

    public function __construct(
        public float $lat,
        public float $long,
        public ?int $accuracy_radius = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            lat: (float) ($data['lat'] ?? 0),
            long: (float) ($data['long'] ?? 0),
            accuracy_radius: isset($data['accuracy_radius']) ? (int) $data['accuracy_radius'] : null,
        );
    }
}
